// Fiches de l'équipe en petit carnet : la bio se lit page par page, et la couverture
// percée (portrait dans le rond) s'ouvre dès qu'on tourne la première page.
// Sans JavaScript, la bio reste lisible en défilant dans la fiche.

const GAP = 40;

document.querySelectorAll('.persona-bio').forEach((bio) => {
  const fiche = bio.closest('.persona');
  const texte = bio.querySelector('.persona-bio-texto');
  const nav = document.createElement('div');
  nav.className = 'carnet-nav';
  nav.innerHTML = '<button type="button" class="carnet-prev">‹</button><span class="carnet-pagina" aria-live="polite"></span><button type="button" class="carnet-next">›</button>';
  const prev = nav.querySelector('.carnet-prev');
  const next = nav.querySelector('.carnet-next');
  const numero = nav.querySelector('.carnet-pagina');
  prev.setAttribute('aria-label', bio.dataset.anterior || '');
  next.setAttribute('aria-label', bio.dataset.siguiente || '');
  bio.after(nav);
  bio.classList.add('is-paginado');

  let page = 0;
  let total = 1;
  const show = (n, anim = true) => {
    page = Math.max(0, Math.min(total - 1, n));
    texte.style.transition = anim ? '' : 'none';
    texte.style.transform = `translateX(${-page * (bio.clientWidth + GAP)}px)`;
    numero.textContent = `${page + 1} / ${total}`;
    prev.disabled = page === 0;
    next.disabled = page === total - 1;
    fiche.classList.toggle('is-abierta', page > 0);
  };
  const layout = () => {
    texte.style.columnWidth = `${bio.clientWidth}px`;
    texte.style.columnGap = `${GAP}px`;
    total = Math.max(1, Math.round((texte.scrollWidth + GAP) / (bio.clientWidth + GAP)));
    show(page, false);
  };

  fiche.querySelector('.persona-portada')?.addEventListener('click', () => show(1));
  prev.addEventListener('click', () => show(page - 1));
  next.addEventListener('click', () => show(page + 1));
  bio.addEventListener('keydown', (e) => {
    if (e.key === 'ArrowRight') { show(page + 1); e.preventDefault(); }
    if (e.key === 'ArrowLeft') { show(page - 1); e.preventDefault(); }
  });
  let startX = null;
  bio.addEventListener('pointerdown', (e) => { startX = e.clientX; });
  bio.addEventListener('pointerup', (e) => {
    if (startX !== null && Math.abs(e.clientX - startX) > 40) show(page + (e.clientX < startX ? 1 : -1));
    startX = null;
  });

  layout();
  document.fonts?.ready.then(layout);
  new ResizeObserver(layout).observe(bio);
});
