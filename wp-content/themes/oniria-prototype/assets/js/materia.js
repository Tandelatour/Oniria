/**
 * Sitio 4 « L'art est une matière vivante » : toile de pigments derrière les grands titres.
 * Le visiteur déplace la souris ou le doigt et laisse une trace de couleur qui s'efface doucement.
 * Le texte reste du HTML ordinaire ; la toile n'est qu'une couche décorative (aria-hidden).
 * Avec « réduire les animations » (système ou bouton du pied de page) : une toile fixe, sans fondu.
 */
(function () {
	'use strict';
	var colores = ['41,63,193', '212,81,56', '227,185,64', '41,63,193', '212,81,56'];
	var txt = window.oniriaMateria || {};
	var calma = function () {
		return document.documentElement.classList.contains('calma') ||
			(window.matchMedia && matchMedia('(prefers-reduced-motion: reduce)').matches);
	};

	function Tela(seccion, opciones) {
		var canvas = document.createElement('canvas');
		canvas.className = 'materia-tela';
		canvas.setAttribute('aria-hidden', 'true');
		seccion.insertBefore(canvas, seccion.firstChild);
		var ctx = canvas.getContext('2d');
		var dpr = Math.min(window.devicePixelRatio || 1, 1.5);
		var w = 0, h = 0, n = Math.floor(Math.random() * colores.length), ultimo = null, latido = null;

		function medir() {
			var r = seccion.getBoundingClientRect();
			w = r.width; h = r.height;
			canvas.width = Math.round(w * dpr); canvas.height = Math.round(h * dpr);
			ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
			sembrar();
		}
		function mancha(x, y, radio, color, alfa) {
			var g = ctx.createRadialGradient(x, y, 0, x, y, radio);
			g.addColorStop(0, 'rgba(' + color + ',' + alfa + ')');
			g.addColorStop(.55, 'rgba(' + color + ',' + alfa * .55 + ')');
			g.addColorStop(1, 'rgba(' + color + ',0)');
			ctx.fillStyle = g;
			ctx.beginPath(); ctx.arc(x, y, radio, 0, Math.PI * 2); ctx.fill();
		}
		function pincel(x, y, fuerza) {
			var color = colores[n++ % colores.length];
			for (var i = 0; i < 3; i++) {
				var r = (opciones.radio || 90) * (.5 + Math.random()) * fuerza;
				mancha(x + (Math.random() - .5) * r, y + (Math.random() - .5) * r, r, color, .2);
			}
		}
		// Quelques coups de pinceau au départ, pour que la toile ne soit jamais vide.
		function sembrar() {
			ctx.clearRect(0, 0, w, h);
			ctx.globalCompositeOperation = 'source-over';
			var trazos = opciones.trazos || 7;
			for (var t = 0; t < trazos; t++) {
				var x = Math.random() * w, y = Math.random() * h, a = Math.random() * Math.PI * 2;
				for (var p = 0; p < 9; p++) {
					a += (Math.random() - .5) * .9;
					x += Math.cos(a) * 46; y += Math.sin(a) * 46;
					pincel(x, y, 1.1);
				}
			}
		}
		function secar() {
			// La peinture « sèche » : la toile revient lentement vers le papier.
			ctx.globalCompositeOperation = 'destination-out';
			ctx.fillStyle = 'rgba(0,0,0,.018)';
			ctx.fillRect(0, 0, w, h);
			ctx.globalCompositeOperation = 'source-over';
		}
		seccion.addEventListener('pointermove', function (e) {
			if (calma()) { return; }
			var r = canvas.getBoundingClientRect(), x = e.clientX - r.left, y = e.clientY - r.top;
			var d = ultimo ? Math.hypot(x - ultimo[0], y - ultimo[1]) : 0;
			if (ultimo && d < 14) { return; }
			ultimo = [x, y];
			pincel(x, y, Math.min(1.4, .7 + d / 120));
			if (!latido) { latido = setInterval(secar, 90); }
		}, { passive: true });
		seccion.addEventListener('pointerleave', function () { ultimo = null; });
		window.addEventListener('resize', function () { clearTimeout(canvas._t); canvas._t = setTimeout(medir, 200); });
		medir();
		this.nueva = function () { clearInterval(latido); latido = null; sembrar(); };
	}

	function iniciar() {
		var heroe = document.querySelector('.axe-materia .hero');
		if (heroe) {
			var tela = new Tela(heroe, { radio: 110, trazos: 9 });
			var pie = document.createElement('div');
			pie.className = 'materia-pie';
			pie.innerHTML = '<span>' + (txt.mueve || '') + '</span>';
			var boton = document.createElement('button');
			boton.type = 'button'; boton.className = 'materia-nueva'; boton.textContent = txt.nueva || '';
			boton.addEventListener('click', function () { tela.nueva(); });
			pie.appendChild(boton);
			heroe.appendChild(pie);
		}
		document.querySelectorAll('.axe-materia .page-hero, .axe-materia .persona-hero').forEach(function (s) { new Tela(s, { radio: 80, trazos: 5 }); });
		document.querySelectorAll('.axe-materia .cta').forEach(function (s) { new Tela(s, { radio: 70, trazos: 4 }); });
	}
	if (document.readyState === 'loading') { document.addEventListener('DOMContentLoaded', iniciar); } else { iniciar(); }
})();
