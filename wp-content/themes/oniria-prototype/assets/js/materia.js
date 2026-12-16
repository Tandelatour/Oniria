/**
 * Sitio 4 « L'art est une matière vivante » : toile de pigments derrière les grands titres.
 * Le visiteur déplace la souris ou le doigt et laisse une trace de couleur qui sèche doucement.
 * Le texte reste du HTML ordinaire ; la toile n'est qu'une couche décorative (aria-hidden).
 * Avec « réduire les animations » (système ou bouton du pied de page) : une toile fixe.
 *
 * Fluidité : la toile est peinte à demi-résolution (la couleur est floue, ça ne se voit pas),
 * les pinceaux sont des images pré-calculées, le tracé est interpolé entre deux positions
 * et tout se dessine dans requestAnimationFrame, qui s'arrête quand la toile est au repos.
 */
(function () {
	'use strict';
	var COLORES = [[41, 63, 193], [212, 81, 56], [227, 185, 64]];
	var ESCALA = 0.5;
	var txt = window.oniriaMateria || {};
	var calma = function () {
		return document.documentElement.classList.contains('calma') ||
			(window.matchMedia && matchMedia('(prefers-reduced-motion: reduce)').matches);
	};

	// Un pinceau par couleur : une tache ronde, dense au centre, qui se fond sur les bords.
	var pinceles = COLORES.map(function (c) {
		var t = 128, cv = document.createElement('canvas');
		cv.width = cv.height = t;
		var x = cv.getContext('2d'), g = x.createRadialGradient(t / 2, t / 2, 0, t / 2, t / 2, t / 2);
		g.addColorStop(0, 'rgba(' + c + ',1)');
		g.addColorStop(.45, 'rgba(' + c + ',.75)');
		g.addColorStop(1, 'rgba(' + c + ',0)');
		x.fillStyle = g; x.fillRect(0, 0, t, t);
		return cv;
	});

	function Tela(seccion, op) {
		var canvas = document.createElement('canvas');
		canvas.className = 'materia-tela';
		canvas.setAttribute('aria-hidden', 'true');
		seccion.insertBefore(canvas, seccion.firstChild);
		var ctx = canvas.getContext('2d');
		var w = 0, h = 0, color = Math.floor(Math.random() * COLORES.length);
		var puntero = null, ultimo = null, recorrido = 0, activo = false, quieto = 0, cuadro = 0;

		function medir() {
			var r = seccion.getBoundingClientRect();
			w = r.width; h = r.height;
			canvas.width = Math.max(1, Math.round(w * ESCALA)); canvas.height = Math.max(1, Math.round(h * ESCALA));
			ctx.setTransform(ESCALA, 0, 0, ESCALA, 0, 0);
			sembrar();
		}
		function mancha(x, y, radio, c, alfa) {
			ctx.globalAlpha = alfa;
			ctx.drawImage(pinceles[c], x - radio, y - radio, radio * 2, radio * 2);
		}
		// Au départ : de grands coups de pinceau francs, chacun d'une couleur, bien répartis.
		function sembrar() {
			ctx.globalAlpha = 1;
			ctx.clearRect(0, 0, w, h);
			var trazos = op.trazos, col = Math.floor(Math.random() * 3);
			for (var t = 0; t < trazos; t++) {
				var c = (col + t) % 3;
				var x = (t + .5) / trazos * w + (Math.random() - .5) * w / trazos, y = h * (.15 + Math.random() * .7);
				var a = Math.random() * Math.PI * 2;
				for (var p = 0; p < 14; p++) {
					a += (Math.random() - .5) * .8;
					x += Math.cos(a) * op.radio * .35; y += Math.sin(a) * op.radio * .35;
					mancha(x, y, op.radio * (.8 + Math.random() * .7), c, .28);
				}
			}
			ctx.globalAlpha = 1;
		}
		function pintar() {
			if (!puntero) { return; }
			if (!ultimo) { ultimo = puntero.slice(); }
			var dx = puntero[0] - ultimo[0], dy = puntero[1] - ultimo[1], d = Math.hypot(dx, dy);
			// Une tache tous les ~8 px le long du trajet : un trait continu, sans à-coups.
			var pasos = Math.max(1, Math.ceil(d / 8)), radio = op.radio * Math.min(1.25, .6 + d / 90);
			for (var i = 1; i <= pasos; i++) {
				recorrido += d / pasos;
				if (recorrido > 260) { recorrido = 0; color = (color + 1) % 3; }
				mancha(ultimo[0] + dx * i / pasos, ultimo[1] + dy * i / pasos, radio, color, .16);
			}
			ctx.globalAlpha = 1;
			ultimo = puntero.slice();
			if (d > .5) { quieto = 0; }
		}
		function secar() {
			// La peinture sèche : la toile revient lentement vers le papier.
			ctx.globalCompositeOperation = 'destination-out';
			ctx.fillStyle = 'rgba(0,0,0,.035)';
			ctx.fillRect(0, 0, w, h);
			ctx.globalCompositeOperation = 'source-over';
		}
		function bucle() {
			pintar();
			if (++cuadro % 4 === 0) { secar(); }
			// Au repos depuis ~4 s : on arrête la boucle (aucun calcul inutile).
			if (++quieto > 240) { activo = false; return; }
			requestAnimationFrame(bucle);
		}
		seccion.addEventListener('pointermove', function (e) {
			if (calma()) { return; }
			var r = canvas.getBoundingClientRect();
			puntero = [e.clientX - r.left, e.clientY - r.top];
			if (!activo) { activo = true; quieto = 0; requestAnimationFrame(bucle); }
		}, { passive: true });
		seccion.addEventListener('pointerleave', function () { puntero = null; ultimo = null; });
		window.addEventListener('resize', function () { clearTimeout(canvas._t); canvas._t = setTimeout(medir, 200); });
		medir();
		this.nueva = function () { sembrar(); };
	}

	function iniciar() {
		var heroe = document.querySelector('.axe-materia .hero');
		if (heroe) {
			var tela = new Tela(heroe, { radio: 150, trazos: 5 });
			var pie = document.createElement('div');
			pie.className = 'materia-pie';
			pie.innerHTML = '<span>' + (txt.mueve || '') + '</span>';
			var boton = document.createElement('button');
			boton.type = 'button'; boton.className = 'materia-nueva'; boton.textContent = txt.nueva || '';
			boton.addEventListener('click', function () { tela.nueva(); });
			pie.appendChild(boton);
			heroe.appendChild(pie);
		}
		document.querySelectorAll('.axe-materia .page-hero, .axe-materia .persona-hero').forEach(function (s) { new Tela(s, { radio: 110, trazos: 3 }); });
		document.querySelectorAll('.axe-materia .cta').forEach(function (s) { new Tela(s, { radio: 90, trazos: 3 }); });
	}
	if (document.readyState === 'loading') { document.addEventListener('DOMContentLoaded', iniciar); } else { iniciar(); }
})();
