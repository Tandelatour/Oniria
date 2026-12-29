/**
 * Photographie chaque bloc de chaque page des Sitios 1 à 5, pour la page « Componer » (inc/componer.php).
 * À relancer quand un des sites change. Le thème doit être servi en local (WordPress, ou le routeur d'aperçu).
 *
 *   node capturar.js [http://127.0.0.1:8090] [pages séparées par des virgules]
 *
 * Écrit wp-content/themes/oniria-prototype/assets/comparador/{pagina}-{bloque}-{sitio}-{d|m}.webp et bloques.json.
 * Demande Playwright et Python avec Pillow (conversion en WebP).
 */
const { chromium } = require('playwright');
const { execFileSync } = require('child_process');
const fs = require('fs');
const os = require('os');
const path = require('path');

const BASE = process.argv[2] || 'http://127.0.0.1:8090';
const SOLO = (process.argv[3] || '').split(',').filter(Boolean);
const OUT = path.resolve(__dirname, '../../wp-content/themes/oniria-prototype/assets/comparador');
const SITIOS = [1, 2, 3, 4, 5];
const VISTAS = { d: { width: 1440, height: 900, dpr: 1 }, m: { width: 390, height: 844, dpr: 2 } };

// Bloc => sélecteurs des sections qui le composent (les absentes sont ignorées ; aucune présente = pas de version dans ce site).
// L'en-tête est posé sur la première section : il fait partie de « portada ».
const PORTADA = ['.hero', '.m-taller', '.page-hero', '.subnav'];
const PAGINAS = {
  inicio: { url: '/', bloques: {
    portada: PORTADA, resumen: ['#resumen', '.m-universo', '.m-cartela'], pilares: ['.pilares', '.m-pilares'],
    voces: ['.voces', '.m-voces'], franja: ['.franja'], historia: ['.historia', '.m-historia', '.m-mision'],
    preguntas: ['.preguntas', '.m-preguntas'], paginas: ['.paginas'] } },
  servicios: { url: '/servicios/', bloques: { portada: PORTADA, servicios: ['.servicio'], areas: ['.areas'], puente: ['.puente'] } },
  formacion: { url: '/formacion/', bloques: { portada: PORTADA, diplomados: ['.diplomados'] } },
  nosotras: { url: '/nosotras/', bloques: { portada: PORTADA, historia: ['#historia', '.cita-sola'], mision: ['#mision', '#valores'], equipo: ['#equipo'], puente: ['#sumate'] } },
  equipo: { url: '/equipo/', bloques: { portada: PORTADA, personas: ['main > .equipo'] } },
  sumate: { url: '/sumate/', bloques: { portada: PORTADA, formas: ['.formas'] } },
  contacto: { url: '/contacto/', bloques: { portada: PORTADA, datos: ['.contacto-grid', '.contacto-privacidad'] } },
  // Blocs identiques sur toutes les pages, photographiés une fois sur l'accueil.
  comun: { url: '/', bloques: { cta: ['.cta'], pie: ['.site-footer'] } },
};

const CSS = `
  .site-header { position:absolute !important; }
  .sitio-insignia { display:none !important; }
  body { position:relative; }
  body::after { position:absolute !important; }
  /* Marges que le site supprime entre deux sections de même fond : à rétablir, le voisin peut changer ici. */
  .preguntas { padding-top:clamp(56px,7vw,100px) !important; }
  .m-cartela { padding-bottom:clamp(48px,6vw,90px) !important; }
`;

(async () => {
  fs.mkdirSync(OUT, { recursive: true });
  const tmp = fs.mkdtempSync(path.join(os.tmpdir(), 'comparador-'));
  const json = path.join(OUT, 'bloques.json');
  const datos = fs.existsSync(json) ? JSON.parse(fs.readFileSync(json, 'utf8')) : {};
  const navegador = await chromium.launch();
  for (const [pagina, { url, bloques }] of Object.entries(PAGINAS)) {
    if (SOLO.length && !SOLO.includes(pagina)) continue;
    datos[pagina] = Object.fromEntries(Object.keys(bloques).map((b) => [b, {}]));
    // Les dix rendus d'une page (5 sites × 2 écrans) en parallèle, quatre à la fois.
    const tareas = SITIOS.flatMap((sitio) => Object.entries(VISTAS).map(([vista, v]) => async () => {
      const contexto = await navegador.newContext({ viewport: { width: v.width, height: v.height }, deviceScaleFactor: v.dpr, reducedMotion: 'reduce', isMobile: vista === 'm', hasTouch: vista === 'm' });
      const p = await contexto.newPage();
      await p.goto(`${BASE}${url}?sitio=${sitio}`, { waitUntil: 'networkidle' });
      await p.addStyleTag({ content: CSS });
      await p.evaluate(async () => {
        document.querySelectorAll('img[loading=lazy]').forEach((i) => { i.loading = 'eager'; });
        await Promise.all([...document.images].map((i) => i.decode().catch(() => {})));
        await document.fonts.ready;
      });
      await p.waitForTimeout(500);
      for (const [bloque, selectores] of Object.entries(bloques)) {
        const caja = await p.evaluate(({ selectores, bloque }) => {
          const els = selectores.flatMap((s) => [...document.querySelectorAll(s)]).filter((e) => e.offsetHeight);
          if (!els.length) return null;
          const r = els.map((e) => e.getBoundingClientRect());
          const y0 = bloque === 'portada' ? 0 : Math.round(Math.min(...r.map((q) => q.top)) + scrollY);
          return { y: y0, h: Math.round(Math.max(...r.map((q) => q.bottom)) + scrollY) - y0 };
        }, { selectores, bloque });
        if (!caja) continue;
        const nombre = `${pagina}-${bloque}-${sitio}-${vista}`;
        await p.screenshot({ path: path.join(tmp, nombre + '.png'), fullPage: true, clip: { x: 0, y: caja.y, width: v.width, height: caja.h } });
        (datos[pagina][bloque][sitio] ??= {})[vista] = [v.width * v.dpr, caja.h * v.dpr];
      }
      await contexto.close();
    }));
    await Promise.all(Array.from({ length: 4 }, async () => { while (tareas.length) await tareas.shift()(); }));
    // Ordre stable des numéros, quel que soit l'ordre d'arrivée.
    for (const b of Object.keys(bloques)) datos[pagina][b] = Object.fromEntries(Object.entries(datos[pagina][b]).sort());
    console.log(pagina);
  }
  await navegador.close();
  execFileSync('python3', ['-c', `
import sys, pathlib
from PIL import Image
for f in pathlib.Path(sys.argv[1]).glob('*.png'):
    Image.open(f).convert('RGB').save(pathlib.Path(sys.argv[2]) / (f.stem + '.webp'), quality=80, method=5)
`, tmp, OUT], { stdio: 'inherit' });
  fs.rmSync(tmp, { recursive: true });
  fs.writeFileSync(json, JSON.stringify(datos) + '\n');
})();
