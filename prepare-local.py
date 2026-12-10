"""Extrait les fichiers utiles de la sauvegarde dans wp-content, en local."""

import argparse
import shutil
import stat
from pathlib import Path, PurePosixPath, PureWindowsPath
from tempfile import TemporaryDirectory
from zipfile import BadZipFile, ZipFile

ROOT = Path(__file__).resolve().parent
HOSTING_PLUGINS = {"hostinger", "hostinger-easy-onboarding", "litespeed-cache"}
UPLOAD_TYPES = {".css", ".jpeg", ".jpg", ".json", ".png", ".svg", ".webp", ".woff2", ".zip"}


def import_archive(archive_path):
    with ZipFile(archive_path) as archive, TemporaryDirectory(
        dir=ROOT, prefix=".oniria-import-"
    ) as stage:
        if "wp-includes/version.php" not in archive.namelist():
            raise ValueError("Le ZIP doit contenir les fichiers WordPress Ã  sa racine.")

        staged = Path(stage)
        destinations = set()
        count = 0

        for member in archive.infolist():
            path = PurePosixPath(member.filename)
            if member.is_dir() or len(path.parts) < 3 or path.parts[0] != "wp-content":
                continue

            section, slug = path.parts[1:3]
            if section in {"themes", "plugins"}:
                if len(path.parts) < 4 or (section == "plugins" and slug in HOSTING_PLUGINS):
                    continue
                group = Path(section, slug)
            elif section == "uploads" and path.suffix.lower() in UPLOAD_TYPES:
                group = Path(section)
            else:
                continue

            relative_parts = path.parts[1:]
            if any(
                part == ".." or "\\" in part or ":" in part
                or part.endswith((".", " ")) or PureWindowsPath(part).is_reserved()
                for part in relative_parts
            ) or stat.S_ISLNK(member.external_attr >> 16):
                raise ValueError(f"Chemin inattendu dans le ZIP : {member.filename}")

            target = staged.joinpath(*relative_parts)
            target.parent.mkdir(parents=True, exist_ok=True)
            with archive.open(member) as source, target.open("xb") as output:
                shutil.copyfileobj(source, output)
            destinations.add(group)
            count += 1

        if not destinations:
            raise ValueError("Aucun fichier WordPress utilisable trouvÃ©.")

        content = ROOT / "wp-content"
        for group in sorted(destinations):
            target = content / group
            if target.exists() or target.is_symlink():
                raise FileExistsError(f"Le dossier {group} existe dÃ©jÃ  dans wp-content.")

        moved = []
        try:
            for group in sorted(destinations):
                target = content / group
                target.parent.mkdir(parents=True, exist_ok=True)
                (staged / group).rename(target)
                moved.append(group)
        except OSError:
            for group in reversed(moved):
                (content / group).rename(staged / group)
            raise

        print(f"{count} fichiers importÃ©s localement dans {content}")


if __name__ == "__main__":
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument("archive", type=Path, help="Chemin de Oniria-public_html.zip")
    args = parser.parse_args()
    try:
        import_archive(args.archive)
    except (OSError, ValueError, BadZipFile) as error:
        parser.exit(1, f"Import interrompu : {error}\n")
