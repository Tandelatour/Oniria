// Fiches de l'équipe en petit carnet. Page 0 : la couverture percée d'un trou rond, avec le nom
// et le début de la bio ; page 1 : portrait aquarelle et suite du texte ; pages suivantes : texte seul.
// Le texte est une seule colonne calée sur une grille de lignes : chaque page en montre une fenêtre.
// À chaque page, la fiche entière tourne comme une feuille de papier (courbure, ombre, dos de la page).
// Sans JavaScript, pas de couverture : la bio défile dans la fiche.

const BANDES = 10;
const DUREE = 1150;
const calme = window.matchMedia('(prefers-reduced-motion: reduce)');
const easing = (t) => (t < 0.5 ? 4 * t * t * t : 1 - Math.pow(-2 * t + 2, 3) / 2);

/** Feuille animée : copie de la fiche découpée en bandes imbriquées, pour qu'elle se courbe. */
function creerFeuille(fiche, copie) {
  const w = fiche.offsetWidth;
  const h = fiche.offsetHeight;
  const bande = w / BANDES;
  const feuille = document.createElement('div');
  feuille.className = 'feuille';
  feuille.setAttribute('aria-hidden', 'true');
  feuille.style.width = `${w}px`;
  feuille.style.height = `${h}px`;
  const ombre = document.createElement('div');
  ombre.className = 'feuille-ombre';
  const bandes = [];
  let parent = feuille;
  for (let i = 0; i < BANDES; i++) {
    const b = document.createElement('div');
    b.className = 'feuille-bande';
    b.style.width = `${bande + 0.6}px`;
    b.style.height = `${h}px`;
    b.style.left = i ? `${bande}px` : '0';
    const recto = document.createElement('div');
    recto.className = 'feuille-recto';
    const c = copie.cloneNode(true);
    c.style.cssText += `;position:absolute;top:0;left:${-i * bande}px;width:${w}px;height:${h}px;margin:0;`;
    const lumiere = document.createElement('div');
    lumiere.className = 'feuille-lumiere';
    recto.append(c, lumiere);
    const verso = document.createElement('div');
    verso.className = 'feuille-verso';
    if (i === BANDES - 1) verso.classList.add('is-bord');
    b.append(recto, verso);
    parent.append(b);
    parent = b;
    bandes.push({ b, lumiere, verso });
  }
  fiche.append(ombre, feuille);
  return { feuille, ombre, bandes, w };
}

/** Pose la feuille à l'avancement p (0 : à plat sur la fiche, 1 : tournée à gauche). */
function poser({ feuille, ombre, bandes, w }, p) {
  const angle = 178 * p;
  const courbe = Math.sin(Math.PI * p);
  let cumul = 0;
  const faces = bandes.map(({ b, verso }, i) => {
    const k = i / (BANDES - 1);
    // La base suit l'angle, le bord libre se soulève et s'enroule un peu plus.
    const local = i === 0 ? angle * (1 - 0.18 * courbe) : (angle * 0.18 * courbe / (BANDES - 1)) * (0.4 + 1.6 * k) * 0.9;
    cumul += local;
    b.style.transform = `rotateY(${-local}deg)`;
    const s = Math.abs(Math.sin((cumul * Math.PI) / 180));
    verso.style.setProperty('--ombre', String(0.22 * s));
    return cumul < 90 ? 0.3 * s * (0.6 + 0.4 * k) : 0;
  });
  // Lumière en dégradé continu d'une bande à l'autre, sans marches visibles.
  bandes.forEach(({ lumiere }, i) => {
    const a = faces[i];
    const b = faces[Math.min(i + 1, BANDES - 1)];
    lumiere.style.background = `linear-gradient(90deg, rgba(52,40,48,${a}), rgba(52,40,48,${b}))`;
  });
  feuille.style.opacity = p > 0.7 ? String(Math.max(0, 1 - (p - 0.7) / 0.3)) : '1';
  const bord = Math.max(0, w * Math.cos((angle * Math.PI) / 180));
  const force = 0.24 * Math.sin(Math.PI * Math.min(1, p * 1.15));
  ombre.style.background = `linear-gradient(90deg, transparent ${bord - 2}px, rgba(52,40,48,${force}) ${bord}px, rgba(52,40,48,${force * 0.35}) ${bord + 34}px, transparent ${bord + 90}px)`;
}

function animer(feuille, de, a, fin) {
  const debut = performance.now();
  const pas = (t) => {
    const x = Math.min(1, (t - debut) / DUREE);
    poser(feuille, de + (a - de) * easing(x));
    if (x < 1) requestAnimationFrame(pas);
    else fin();
  };
  poser(feuille, de);
  requestAnimationFrame(pas);
}

/** Copie inerte de la fiche, pour la feuille qui tourne. */
function copier(fiche) {
  const c = fiche.cloneNode(true);
  c.querySelectorAll('[id]').forEach((el) => el.removeAttribute('id'));
  c.removeAttribute('aria-labelledby');
  c.inert = true;
  c.classList.add('is-copie');
  return c;
}

document.querySelectorAll('.persona-hojas').forEach((hojas) => {
  const fiche = hojas.closest('.persona');
  const bio = hojas.querySelector('.persona-bio');
  const texte = hojas.querySelector('.persona-bio-texto');
  const nav = document.createElement('div');
  nav.className = 'carnet-nav';
  nav.innerHTML = '<button type="button" class="carnet-prev">‹</button><span class="carnet-pagina" aria-live="polite"></span><button type="button" class="carnet-next">›</button>';
  const prev = nav.querySelector('.carnet-prev');
  const next = nav.querySelector('.carnet-next');
  const numero = nav.querySelector('.carnet-pagina');
  prev.setAttribute('aria-label', hojas.dataset.anterior || '');
  next.setAttribute('aria-label', hojas.dataset.siguiente || '');
  hojas.after(nav);
  hojas.classList.add('is-paginado');

  let page = 0; // 0 : couverture ; 1 : portrait ; ensuite texte seul
  let total = 1;
  let ligne = 26;
  let debuts = [0];
  let lignes = [1, 1, 1];

  const classes = (n) => {
    fiche.classList.toggle('is-abierta', n > 0);
    fiche.classList.toggle('is-continuacion', n > 1);
  };
  const etat = (n) => {
    classes(n);
    const type = Math.min(n, 2);
    bio.style.flex = 'none';
    bio.style.height = `${lignes[type] * ligne}px`;
    texte.style.transform = `translateY(${-debuts[n] * ligne}px)`;
    numero.textContent = `${n + 1} / ${total}`;
    prev.disabled = n === 0;
    next.disabled = n === total - 1;
  };
  let enCours = false;

  const tourner = (n) => {
    n = Math.max(0, Math.min(total, n));
    if (n === page || enCours) return;
    const avant = page;
    page = n;
    if (calme.matches) { etat(n); return; }
    enCours = true;
    const fini = (feuille) => () => {
      feuille.feuille.remove();
      feuille.ombre.remove();
      etat(n);
      enCours = false;
    };
    if (n > avant) {
      // La page actuelle se soulève et tourne vers la gauche ; la suivante est déjà dessous.
      const f = creerFeuille(fiche, copier(fiche));
      etat(n);
      animer(f, 0, 1, fini(f));
    } else {
      // La page précédente revient de la gauche et se pose sur la page actuelle.
      etat(n);
      const copie = copier(fiche);
      etat(avant);
      const f = creerFeuille(fiche, copie);
      animer(f, 1, 0, fini(f));
    }
  };

  // Lignes visibles pour chaque sorte de page, puis début de chaque page dans le texte.
  const layout = () => {
    if (enCours) return;
    ligne = parseFloat(getComputedStyle(bio).lineHeight) || 26;
    bio.style.flex = '';
    bio.style.height = '';
    lignes = [0, 1, 2].map((t) => { classes(t); return Math.max(1, Math.floor(bio.clientHeight / ligne)); });
    const totalLignes = Math.round(texte.scrollHeight / ligne);
    debuts = [0];
    let fin = lignes[0];
    while (fin < totalLignes) {
      debuts.push(fin);
      fin += lignes[Math.min(debuts.length - 1, 2)];
    }
    total = debuts.length;
    page = Math.min(page, total - 1);
    etat(page);
  };

  hojas.querySelector('.persona-portada')?.addEventListener('click', () => tourner(1));
  prev.addEventListener('click', () => tourner(page - 1));
  next.addEventListener('click', () => tourner(page + 1));
  hojas.addEventListener('keydown', (e) => {
    if (e.key === 'ArrowRight') { tourner(page + 1); e.preventDefault(); }
    if (e.key === 'ArrowLeft') { tourner(page - 1); e.preventDefault(); }
  });
  let departX = null;
  fiche.addEventListener('pointerdown', (e) => { departX = e.clientX; });
  fiche.addEventListener('pointerup', (e) => {
    if (departX !== null && Math.abs(e.clientX - departX) > 40) tourner(page + (e.clientX < departX ? 1 : -1));
    departX = null;
  });

  layout();
  document.fonts?.ready.then(layout);
  let largeur = 0;
  new ResizeObserver(() => { if (hojas.clientWidth !== largeur) { largeur = hojas.clientWidth; layout(); } }).observe(hojas);
});
