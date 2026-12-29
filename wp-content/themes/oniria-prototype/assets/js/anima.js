// Animations douces (v0.14.0), pensées pour un public sensible au mouvement :
// - les blocs apparaissent une seule fois, lentement, quand on arrive dessus (pas de boucle, pas de parallaxe) ;
// - rien ne bouge si le système demande « réduire les animations » ou si la personne clique sur le bouton du pied de page.
// La classe html.anim est posée dans <head> (functions.php) pour éviter tout clignotement au chargement.
(() => {
  window.oniriaAnima = true;
  const html = document.documentElement;

  // Blocs qui apparaissent seuls, et grilles dont les éléments apparaissent l'un après l'autre.
  const SEULS = '.m-bloque, .section-heading, .rotulo, .cita-sola figure, .cita-banda figure, .historia-texto, .historia-mision, .split > *, .mision-vision > *, .puente-inner, .cta-inner, .servicio-texto, .servicio-foto, .diplomado, .persona-bio-texto, .contacto-grid > *';
  const GRILLES = '.m-grid, .resumen-grid, .pilar-grid, .voces-grid, .franja, .mosaico, .equipo-grid, .formas-grid, .areas-grid, .valores-list, .preguntas-lista, .equipo-retratos, .persona-otras';

  const groupes = new Map();
  document.querySelectorAll('main :is(' + GRILLES + ')').forEach((grille) => {
    const enfants = [...grille.children];
    enfants.forEach((el, i) => { el.classList.add('revela'); el.style.setProperty('--i', Math.min(i, 5)); });
    groupes.set(grille, enfants);
  });
  document.querySelectorAll('main :is(' + SEULS + ')').forEach((el) => {
    if (el.classList.contains('revela')) return;
    el.classList.add('revela');
    groupes.set(el, [el]);
  });

  // Une fois apparu, le bloc garde seulement une transition courte (pour le survol).
  const montrer = (els) => els.forEach((el) => {
    el.addEventListener('transitionend', function fin(e) {
      if (e.target !== el) return;
      el.classList.add('fini');
      el.removeEventListener('transitionend', fin);
    });
    el.classList.add('visto');
  });
  const toutMontrer = () => groupes.forEach(montrer);

  if (html.classList.contains('anim') && 'IntersectionObserver' in window) {
    const io = new IntersectionObserver((entrees) => {
      entrees.forEach((e) => {
        if (!e.isIntersecting) return;
        montrer(groupes.get(e.target) || []);
        io.unobserve(e.target);
      });
    }, { rootMargin: '0px 0px -10% 0px' });
    groupes.forEach((_, cle) => io.observe(cle));
  } else {
    toutMontrer();
  }

  // Bouton « Réduire les animations » : choix gardé dans le navigateur (aucune donnée envoyée).
  document.querySelectorAll('.calma-toggle').forEach((bouton) => {
    bouton.setAttribute('aria-pressed', String(html.classList.contains('calma')));
    bouton.addEventListener('click', () => {
      const calme = !html.classList.contains('calma');
      html.classList.toggle('calma', calme);
      html.classList.toggle('anim', !calme && !matchMedia('(prefers-reduced-motion: reduce)').matches);
      try { calme ? localStorage.setItem('oniria-calma', '1') : localStorage.removeItem('oniria-calma'); } catch (e) { /* navigation privée */ }
      bouton.setAttribute('aria-pressed', String(calme));
      toutMontrer();
    });
  });
})();
