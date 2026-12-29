/** Page temporaire « Componer mi sitio » (componer.php) : choix de la version de chaque bloc, capture et envoi. */
(function () {
  'use strict';
  const D = window.oniriaComponer, T = D.t;
  const $ = (id) => document.getElementById(id);
  const CLAVE = 'oniria-componer';
  const paginas = D.paginas.filter((p) => p.id !== 'comun');
  const comun = D.paginas.find((p) => p.id === 'comun');
  let eleccion = {};          // { pagina: { bloque: '0'…'5' } } ; '0' = sans ce bloc
  let actual = paginas[0].id;
  let vista = innerWidth < 700 ? 'm' : 'd';

  const el = (tag, props, ...hijos) => { const e = Object.assign(document.createElement(tag), props); e.append(...hijos); return e; };
  const sitio = (n) => T.sitio.replace('%s', n);
  const src = (pag, b, n, v) => `${D.base}${pag}-${b}-${n}-${v || vista}.webp?v=${D.version}`;
  const pagina = (id) => D.paginas.find((p) => p.id === id);

  /** Blocs d'une page, dans l'ordre, avec la bande de contact et le pied communs (Contacto n'a pas la bande). */
  const bloquesDe = (id) => pagina(id).bloques.map((b) => ({ pag: id, ...b }))
    .concat(comun.bloques.filter((b) => !(id === 'contacto' && b.id === 'cta')).map((b) => ({ pag: 'comun', ...b })));

  /* ---- Choix : dans l'adresse (#inicio=5512…&servicios=…) et sur l'appareil ---- */
  function partirDe(n) {
    D.paginas.forEach((p) => { eleccion[p.id] = {}; p.bloques.forEach((b) => { eleccion[p.id][b.id] = b.v[n] ? String(n) : '0'; }); });
  }
  const codigo = () => D.paginas.map((p) => p.id + '=' + p.bloques.map((b) => eleccion[p.id][b.id]).join('')).join('&');
  function leer(texto) {
    const q = new URLSearchParams(texto || '');
    if (!D.paginas.some((p) => q.has(p.id))) return false;
    partirDe(5);
    D.paginas.forEach((p) => [...(q.get(p.id) || '')].forEach((c, i) => {
      const b = p.bloques[i];
      if (b && (c === '0' || b.v[c])) eleccion[p.id][b.id] = c;
    }));
    return true;
  }
  function guardar() {
    history.replaceState(null, '', '#' + codigo());
    try { localStorage.setItem(CLAVE, codigo()); } catch (e) { /* navigation privée */ }
  }
  const enlace = () => new URL(D.url, location.href).href + '#' + codigo();

  /* ---- Affichage ---- */
  function pintarImagen(caja, b) {
    const n = eleccion[b.pag][b.id];
    if (n === '0') { caja.replaceChildren(el('div', { className: 'vacio', textContent: T.ninguno })); return; }
    const [w, h] = b.v[n][vista];
    const img = el('img', { width: w, height: h, alt: `${b.nombre}, ${sitio(n)}`, decoding: 'async' });
    img.loading = 'lazy';
    img.src = src(b.pag, b.id, n);
    caja.replaceChildren(img);
  }

  function bloque(b) {
    const caja = el('div', { className: 'imagen' });
    const nums = el('div', { className: 'nums' });
    const opciones = Object.keys(b.v);
    const marcar = () => seccion.querySelectorAll('.num').forEach((x) => x.setAttribute('aria-pressed', x.dataset.n === eleccion[b.pag][b.id]));
    const elegir = (n) => {
      eleccion[b.pag][b.id] = n;
      marcar(); pintarImagen(caja, b); guardar(); marcarToda();
      // Si la nouvelle version est plus courte, ne pas laisser la personne au milieu du bloc suivant.
      const barra = document.querySelector('.barra').getBoundingClientRect().bottom;
      if (seccion.getBoundingClientRect().bottom < barra + 160) scrollBy(0, seccion.getBoundingClientRect().top - barra);
    };
    const boton = (n, texto, clase, titulo) => {
      const x = el('button', { type: 'button', className: 'num ' + clase, textContent: texto, onclick: () => elegir(n) });
      x.dataset.n = n;
      if (titulo) x.setAttribute('aria-label', titulo);
      return x;
    };
    opciones.forEach((n) => nums.append(boton(n, n, '', sitio(n))));
    const titulo = el('h2', { textContent: b.nombre });
    if (b.pag === 'comun') titulo.append(el('small', { textContent: T.todas }));
    const panel = el('div', { className: 'panel' }, el('div', { className: 'panel-dentro' }, titulo, nums, boton('0', T.ninguno, 'sin')));
    const seccion = el('section', { className: 'bloque' }, panel, caja);
    seccion.setAttribute('aria-label', b.nombre);
    // Dès qu'on s'intéresse au bloc, charger ses autres versions pour que le changement soit immédiat.
    const precargar = () => opciones.forEach((n) => { new Image().src = src(b.pag, b.id, n); });
    let cargada = '';
    const alAcercarse = () => { if (cargada !== vista) { cargada = vista; precargar(); } };
    seccion.addEventListener('pointerenter', alAcercarse);
    seccion.addEventListener('focusin', alAcercarse);
    // Téléphone : glisser l'image à gauche ou à droite.
    let x0 = null, y0 = 0;
    caja.addEventListener('touchstart', (e) => { x0 = e.touches.length === 1 ? e.touches[0].clientX : null; y0 = e.touches[0].clientY; }, { passive: true });
    caja.addEventListener('touchend', (e) => {
      if (x0 === null) return;
      const dx = e.changedTouches[0].clientX - x0, dy = e.changedTouches[0].clientY - y0;
      if (Math.abs(dx) < 60 || Math.abs(dx) < 2 * Math.abs(dy)) return;
      const i = opciones.indexOf(eleccion[b.pag][b.id]);
      elegir(opciones[(i + (dx < 0 ? 1 : -1) + opciones.length) % opciones.length] || opciones[0]);
    });
    marcar(); pintarImagen(caja, b);
    return seccion;
  }

  function marcarToda() {
    $('toda').querySelectorAll('button').forEach((x) => {
      x.setAttribute('aria-pressed', pagina(actual).bloques.every((b) => eleccion[actual][b.id] === (b.v[x.dataset.n] ? x.dataset.n : '0')));
    });
  }
  /** Hauteur de la barre qui reste visible au défilement ; sur téléphone, seuls les onglets restent. */
  function medirBarra() {
    const barra = document.querySelector('.barra'), fila = innerWidth <= 820 ? document.querySelector('.barra-fila').offsetHeight : 0;
    barra.style.top = -fila + 'px';
    document.documentElement.style.setProperty('--barra', barra.offsetHeight - fila + 'px');
  }

  function pintar() {
    $('lienzo').className = 'lienzo vista-' + vista;
    $('lienzo').replaceChildren(...bloquesDe(actual).map(bloque));
    $('pestanas').querySelectorAll('button').forEach((x) => {
      if (x.dataset.p === actual) { x.setAttribute('aria-current', 'page'); $('pestanas').scrollLeft = x.offsetLeft - 40; } else x.removeAttribute('aria-current');
    });
    document.querySelectorAll('[data-vista]').forEach((x) => x.setAttribute('aria-pressed', x.dataset.vista === vista));
    marcarToda(); medirBarra();
  }

  let reloj;
  function avisar(texto, dura) { clearTimeout(reloj); $('aviso').textContent = texto; if (!dura) reloj = setTimeout(() => { $('aviso').textContent = ''; }, 3500); }

  /* ---- Capture de la page assemblée ---- */
  const cargar = (url) => new Promise((ok, no) => { const i = new Image(); i.onload = () => ok(i); i.onerror = no; i.src = url; });
  async function capturar() {
    const lista = bloquesDe(actual).filter((b) => eleccion[b.pag][b.id] !== '0');
    if (!lista.length) throw new Error('vacío');
    const imgs = await Promise.all(lista.map((b) => cargar(src(b.pag, b.id, eleccion[b.pag][b.id]))));
    const w = imgs[0].naturalWidth, h = imgs.reduce((s, i) => s + i.naturalHeight, 0);
    const k = Math.min(1, Math.sqrt(16e6 / (w * h)), 16000 / h); // limites de Safari sur iPhone
    const lienzo = el('canvas', { width: Math.round(w * k), height: Math.round(h * k) });
    const c = lienzo.getContext('2d');
    let y = 0;
    imgs.forEach((i) => { const a = Math.round(y * k); y += i.naturalHeight; c.drawImage(i, 0, a, lienzo.width, Math.round(y * k) - a); });
    return new Promise((ok, no) => lienzo.toBlob((b) => (b ? ok(b) : no(new Error('toBlob'))), 'image/jpeg', 0.92));
  }
  $('descargar').onclick = async () => {
    const boton = $('descargar');
    boton.disabled = true; avisar(T.preparando, true);
    try {
      const blob = await capturar();
      const nombre = `oniria-${actual}-${vista === 'm' ? 'telefono' : 'computadora'}.jpg`;
      const archivo = new File([blob], nombre, { type: 'image/jpeg' });
      let hecho = false;
      if (matchMedia('(pointer:coarse)').matches && navigator.canShare && navigator.canShare({ files: [archivo] })) {
        try { await navigator.share({ files: [archivo] }); hecho = true; } catch (e) { hecho = e.name === 'AbortError'; }
      }
      if (!hecho) {
        const a = el('a', { href: URL.createObjectURL(blob), download: nombre });
        document.body.append(a); a.click(); a.remove();
        setTimeout(() => URL.revokeObjectURL(a.href), 60000);
      }
      avisar(T.lista);
    } catch (e) { avisar(T.error); }
    boton.disabled = false;
  };

  /* ---- Envoi des choix ---- */
  function resumen() {
    return D.paginas.map((p) => {
      const valores = p.bloques.map((b) => eleccion[p.id][b.id]);
      const unico = [1, 2, 3, 4, 5].find((n) => p.bloques.every((b, i) => valores[i] === (b.v[n] ? String(n) : '0')));
      return [p.nombre || T.comun, unico ? sitio(unico) : p.bloques.map((b, i) => `${b.nombre} ${valores[i] === '0' ? '✕' : valores[i]}`).join(', ')];
    });
  }
  $('enviar').onclick = () => {
    const filas = resumen();
    $('recuento').replaceChildren(...filas.map(([a, b]) => el('div', {}, el('dt', { textContent: a }), el('dd', { textContent: b }))));
    $('whatsapp').href = 'https://wa.me/?text=' + encodeURIComponent(`${T.mensaje}\n\n${filas.map(([a, b]) => `${a}: ${b}`).join('\n')}\n\n${enlace()}`);
    $('enviar-dialogo').showModal();
  };
  $('cerrar').onclick = () => $('enviar-dialogo').close();
  $('copiar').onclick = async () => {
    try { await navigator.clipboard.writeText(enlace()); $('copiar').textContent = T.copiado; } catch (e) { prompt(T.mensaje, enlace()); }
  };

  /* ---- Commandes générales ---- */
  paginas.forEach((p) => {
    const x = el('button', { type: 'button', textContent: p.nombre, onclick: () => { actual = p.id; pintar(); scrollTo(0, 0); } });
    x.dataset.p = p.id;
    $('pestanas').append(x);
  });
  [1, 2, 3, 4, 5].forEach((n) => {
    const x = el('button', { type: 'button', className: 'num', textContent: n, onclick: () => {
      pagina(actual).bloques.forEach((b) => { eleccion[actual][b.id] = b.v[n] ? String(n) : '0'; });
      guardar(); pintar();
    } });
    x.dataset.n = n; x.setAttribute('aria-label', sitio(n));
    $('toda').append(x);
    $('partidas').append(el('button', { type: 'button', onclick: () => { partirDe(n); guardar(); pintar(); $('inicio-dialogo').close(); } },
      el('img', { src: src('inicio', 'portada', n, 'd'), alt: '' }), el('span', { textContent: sitio(n) })));
  });
  document.querySelectorAll('[data-vista]').forEach((x) => { x.onclick = () => { vista = x.dataset.vista; pintar(); }; });
  $('resultado').onclick = () => {
    const solo = document.body.classList.toggle('solo-resultado');
    $('resultado').setAttribute('aria-pressed', solo);
    $('resultado').textContent = solo ? T.editar : T.ver;
  };
  addEventListener('resize', medirBarra);
  if (document.fonts) document.fonts.ready.then(medirBarra);
  addEventListener('hashchange', () => { if (leer(location.hash.slice(1))) { guardar(); pintar(); } });

  let guardado = '';
  try { guardado = localStorage.getItem(CLAVE); } catch (e) { /* navigation privée */ }
  const conocido = leer(location.hash.slice(1)) || leer(guardado);
  if (!conocido) partirDe(5); else guardar();
  pintar();
  if (!conocido) $('inicio-dialogo').showModal();
})();
