(function () {
	"use strict";

	function initMobileMenu() {
		var toggle = document.querySelector("[data-menu-toggle]");
		var nav = document.querySelector("[data-mobile-nav]");
		if (!toggle || !nav) return;

		toggle.addEventListener("click", function () {
			var isOpen = nav.classList.toggle("is-open");
			toggle.setAttribute("aria-expanded", isOpen ? "true" : "false");
			document.body.classList.toggle("has-mobile-nav-open", isOpen);
		});
	}

	function initFilterBar() {
		var bars = document.querySelectorAll("[data-filter-bar]");

		bars.forEach(function (bar) {
			var grid = bar.closest("section").querySelector("[data-events-grid]");
			if (!grid) return;

			var items = grid.querySelectorAll(".event-grid__item, .agenda-cartelera__item");
			var buttons = bar.querySelectorAll("[data-filter]");
			var isAgenda = grid.closest(".agenda-list") !== null;

			function applyFilter(filter, updateUrl) {
				var target = null;
				buttons.forEach(function (b) {
					var match = b.getAttribute("data-filter") === filter;
					b.classList.toggle("is-active", match);
					if (match) target = b;
				});
				if (!target) return;

				items.forEach(function (item) {
					var match = filter === "todos" || item.getAttribute("data-category") === filter;
					item.hidden = !match;
				});
				bar.dispatchEvent(new CustomEvent("filterchange"));

				if (updateUrl && isAgenda && window.history && window.history.replaceState) {
					var url = new URL(window.location.href);
					if (filter === "todos") {
						url.searchParams.delete("cat");
					} else {
						url.searchParams.set("cat", filter);
					}
					window.history.replaceState(null, "", url);
				}
			}

			buttons.forEach(function (button) {
				button.addEventListener("click", function () {
					applyFilter(button.getAttribute("data-filter"), true);
				});
			});

			if (isAgenda) {
				var initial = new URLSearchParams(window.location.search).get("cat");
				if (initial && bar.querySelector('[data-filter="' + initial + '"]')) {
					applyFilter(initial, false);
				}
			}
		});
	}

	function initRevealOnLoad() {
		var titles = document.querySelectorAll(
			".hero__titular-line, .section__titular span, .cta-strip__titular span, " +
			".evento-poster__titular span, .lasala-palabras__lista li, .cat-hero__titular, " +
			".contacto-cover__titular"
		);

		if (!("IntersectionObserver" in window)) return;
		var reduceMotion = window.matchMedia && window.matchMedia("(prefers-reduced-motion: reduce)").matches;
		if (reduceMotion) return;

		titles.forEach(function (el, i) {
			el.style.opacity = "0";
			el.style.transform = "translateY(0.4em)";
			el.style.transition =
				"opacity 0.6s cubic-bezier(0.22,1,0.36,1) " + Math.min(i % 6, 5) * 0.06 + "s, " +
				"transform 0.6s cubic-bezier(0.22,1,0.36,1) " + Math.min(i % 6, 5) * 0.06 + "s";
		});

		var observer = new IntersectionObserver(
			function (entries, obs) {
				entries.forEach(function (entry) {
					if (entry.isIntersecting) {
						entry.target.style.opacity = "1";
						entry.target.style.transform = "translateY(0)";
						obs.unobserve(entry.target);
					}
				});
			},
			{ threshold: 0.2 }
		);

		titles.forEach(function (el) {
			observer.observe(el);
		});
	}

	// Etiqueta de cursor editorial: un pequeño círculo con "VER" que sigue al
	// puntero sobre fotografías interactivas. Inspirado en patrones de
	// "cursor label" habituales en sitios de estudios de diseño, pero
	// reimplementado aquí en CSS + Vanilla JS (sin librerías, sin 3D).
	function initCursorLabel() {
		if (window.matchMedia && window.matchMedia("(prefers-reduced-motion: reduce)").matches) return;
		if (window.matchMedia && window.matchMedia("(hover: none)").matches) return;

		var targets = document.querySelectorAll(
			".event-card__media, .event-card--destacado, .cat-destacado__media, .lasala-gallery__item, .gallery__item"
		);
		if (!targets.length) return;

		var label = document.createElement("div");
		label.className = "cursor-label";
		label.textContent = "VER";
		document.body.appendChild(label);

		var raf = null;
		var x = 0;
		var y = 0;

		function move(e) {
			x = e.clientX;
			y = e.clientY;
			if (raf) return;
			raf = requestAnimationFrame(function () {
				label.style.transform = "translate(" + x + "px, " + y + "px) translate(-50%, -50%) scale(1)";
				raf = null;
			});
		}

		targets.forEach(function (el) {
			el.addEventListener("mouseenter", function (e) {
				label.classList.add("is-active");
				move(e);
			});
			el.addEventListener("mousemove", move);
			el.addEventListener("mouseleave", function () {
				label.classList.remove("is-active");
			});
		});
	}

	// Detalle de firma: ligerísimo tilt 3D de la fotografía al pasar el
	// cursor por encima. Nada de efectos de tarjeta SaaS: solo 3-4 grados,
	// desactivado si el visitante prefiere menos movimiento.
	function initImageTilt() {
		if (window.matchMedia && window.matchMedia("(prefers-reduced-motion: reduce)").matches) return;
		if (window.matchMedia && window.matchMedia("(hover: none)").matches) return;

		var selectors = ".event-card__media, .category-card__media, .cat-destacado__media, .lasala-gallery__item";
		var containers = document.querySelectorAll(selectors);
		var MAX_DEG = 4;

		containers.forEach(function (el) {
			var img = el.querySelector("img");
			if (!img) return;
			var raf = null;

			el.addEventListener("mousemove", function (e) {
				var rect = el.getBoundingClientRect();
				var px = (e.clientX - rect.left) / rect.width - 0.5;
				var py = (e.clientY - rect.top) / rect.height - 0.5;

				if (raf) cancelAnimationFrame(raf);
				raf = requestAnimationFrame(function () {
					var rx = (-py * MAX_DEG).toFixed(2);
					var ry = (px * MAX_DEG).toFixed(2);
					img.style.transform =
						"scale(1.06) rotateX(" + rx + "deg) rotateY(" + ry + "deg)";
				});
			});

			el.addEventListener("mouseleave", function () {
				if (raf) cancelAnimationFrame(raf);
				img.style.transform = "";
			});
		});
	}

	// Botones "magnéticos": el texto se desplaza unos px hacia el cursor
	// dentro del propio botón, como en los sitios de estudios de diseño.
	// Nada de físicas raras: solo 6-8px de recorrido máximo.
	function initMagneticButtons() {
		if (window.matchMedia && window.matchMedia("(prefers-reduced-motion: reduce)").matches) return;
		if (window.matchMedia && window.matchMedia("(hover: none)").matches) return;

		var buttons = document.querySelectorAll(".btn");
		var MAX_PX = 7;

		buttons.forEach(function (btn) {
			btn.addEventListener("mousemove", function (e) {
				var rect = btn.getBoundingClientRect();
				var px = (e.clientX - rect.left) / rect.width - 0.5;
				var py = (e.clientY - rect.top) / rect.height - 0.5;
				btn.style.transform = "translate(" + (px * MAX_PX).toFixed(1) + "px, " + (py * MAX_PX).toFixed(1) + "px)";
			});
			btn.addEventListener("mouseleave", function () {
				btn.style.transform = "";
			});
		});
	}

	// Aparición escalonada de tarjetas/fotos al hacer scroll (no solo
	// titulares): cada elemento entra con un pequeño retardo respecto al
	// anterior dentro de su mismo contenedor, para dar ritmo de "cartelera".
	function initStaggerReveal() {
		if (!("IntersectionObserver" in window)) return;
		if (window.matchMedia && window.matchMedia("(prefers-reduced-motion: reduce)").matches) return;

		var groups = document.querySelectorAll(
			".event-grid, .agenda-cartelera, .category-grid, .lasala-gallery, .gallery__track"
		);

		groups.forEach(function (group) {
			var items = group.children;
			Array.prototype.forEach.call(items, function (el, i) {
				el.style.opacity = "0";
				el.style.transform = "translateY(1.25rem)";
				el.style.transition =
					"opacity 0.55s cubic-bezier(0.22,1,0.36,1) " + Math.min(i % 8, 7) * 0.07 + "s, " +
					"transform 0.55s cubic-bezier(0.22,1,0.36,1) " + Math.min(i % 8, 7) * 0.07 + "s";
			});

			var observer = new IntersectionObserver(
				function (entries, obs) {
					entries.forEach(function (entry) {
						if (entry.isIntersecting) {
							entry.target.style.opacity = "1";
							entry.target.style.transform = "translateY(0)";
							obs.unobserve(entry.target);
						}
					});
				},
				{ threshold: 0.15 }
			);

			Array.prototype.forEach.call(items, function (el) {
				observer.observe(el);
			});
		});

		// Red de seguridad: si por lo que sea el observer no llega a disparar
		// para algún elemento (捕获 automatizadas, timing raro, etc.), a los
		// 2.5s se fuerza la visibilidad de todo. Preferible a arriesgarse a
		// contenido invisible.
		window.setTimeout(function () {
			document.querySelectorAll(
				".event-grid > *, .agenda-cartelera > *, .category-grid > *, .lasala-gallery > *, .gallery__track > *, " +
				".hero__titular-line, .section__titular span, .cta-strip__titular span, .evento-poster__titular span, " +
				".lasala-palabras__lista li, .cat-hero__titular, .contacto-cover__titular"
			).forEach(function (el) {
				el.style.opacity = "1";
				el.style.transform = "none";
			});
		}, 2500);
	}

	// Parallax muy sutil en la foto del hero: se mueve un poco más lento
	// que el scroll, físico, no un efecto de cine.
	function initHeroParallax() {
		var media = document.querySelector(".hero__figure img");
		if (!media) return;
		if (window.matchMedia && window.matchMedia("(prefers-reduced-motion: reduce)").matches) return;

		var ticking = false;
		window.addEventListener("scroll", function () {
			if (ticking) return;
			ticking = true;
			requestAnimationFrame(function () {
				var y = Math.min(window.scrollY, 600);
				media.style.transform = "translateY(" + (y * 0.12).toFixed(1) + "px) scale(1.08)";
				ticking = false;
			});
		}, { passive: true });
	}

	// Flashlight text reveal: una "linterna" circular que sigue al cursor
	// sobre el titular de portada, revelando una copia en color de acento
	// del mismo texto por debajo. Basado en el patrón de 21st.dev
	// "flashlight text reveal", reimplementado con mask-image + JS.
	function initFlashlightText() {
		if (window.matchMedia && window.matchMedia("(hover: none)").matches) return;

		var wrap = document.querySelector("[data-flashlight-text]");
		if (!wrap) return;
		var target = wrap.querySelector(".hero__titular");
		if (!target) return;

		var glow = target.cloneNode(true);
		glow.classList.add("hero__titular--glow");
		glow.setAttribute("aria-hidden", "true");
		// El clon copia los estilos inline que el scroll-reveal aplicó al
		// original (opacity 0 en cada línea hasta que entra en viewport);
		// como el clon nunca es observado, hay que limpiarlos a mano.
		glow.style.opacity = "";
		glow.querySelectorAll("*").forEach(function (el) {
			el.style.opacity = "1";
			el.style.transform = "none";
			el.style.transition = "none";
		});
		wrap.appendChild(glow);

		wrap.addEventListener("mousemove", function (e) {
			var rect = glow.getBoundingClientRect();
			glow.style.setProperty("--mx", e.clientX - rect.left + "px");
			glow.style.setProperty("--my", e.clientY - rect.top + "px");
			wrap.classList.add("is-lit");
		});
		wrap.addEventListener("mouseleave", function () {
			wrap.classList.remove("is-lit");
		});
	}

	// Pixelated image reveal: ciclo automático entre fotos de próximos
	// shows en la portada. Cada cambio se resuelve desde bloques de píxel
	// grandes hasta nitidez, dibujado en un <canvas> (patrón de 21st.dev
	// "pixelated image reveal", reimplementado sin librerías).
	// Foco de escenario en el hero: la capa sólida de "LA SALA" tiene un
	// agujero que sigue al cursor (variables --mx/--my) y deja ver el
	// contorno de debajo.
	// Ratas con paraguas: de vez en cuando (16–45 s, una a la vez)
	// con posición, tamaño, velocidad y deriva distintos.
	function initLluviaRatas() {
		var tpl = document.querySelector(".mascota-faller .mascota-faller__sprite");
		if (!tpl) return;
		if (window.matchMedia && window.matchMedia("(prefers-reduced-motion: reduce)").matches) return;
		var vivas = 0;
		function rnd(a, b) { return a + Math.random() * (b - a); }
		function soltar() {
			if (vivas < 1 && !document.hidden) {
				var movil = window.innerWidth < 640;
				var s = Math.round(movil ? rnd(34, 58) : rnd(44, 110));
				var el = document.createElement("div");
				el.className = "mascota-lluvia";
				el.setAttribute("aria-hidden", "true");
				el.style.setProperty("--x", rnd(3, 92) + "%");
				el.style.setProperty("--s", s + "px");
				// Las pequeñas caen más despacio: parecen más lejanas.
				el.style.setProperty("--t", (rnd(14, 19) + (110 - s) / 8).toFixed(1) + "s");
				el.style.setProperty("--d", rnd(1, 4).toFixed(1) + "vw");
				el.style.setProperty("--b", rnd(1.3, 1.8).toFixed(2) + "s");
				if (s < 60) el.style.opacity = "0.85";
				// Dos capas del mismo sprite: la tela del paraguas (arriba) y el
				// cuerpo, para poder plegar el paraguas al hacer clic.
				// Abierta (sprite de balanceo) + cerrada (tu dibujo, 2 frames de
				// patas agitándose) que solo se ve durante el picado.
				var abierta = tpl.cloneNode(true); abierta.classList.add("mascota-lluvia__abierta");
				var cerrada = document.createElement("div"); cerrada.className = "mascota-lluvia__cerrada";
				var estela = document.createElement("div"); estela.className = "mascota-lluvia__estela";
				el.appendChild(abierta); el.appendChild(estela); el.appendChild(cerrada);
				var fuera = false;
				function quitar() { if (!fuera) { fuera = true; el.remove(); vivas--; } }
				el.addEventListener("animationend", function (e) {
					if (e.target === el) quitar();
				});
				arrastrable(el, s, quitar);
				document.body.appendChild(el);
				vivas++;
			}
			setTimeout(soltar, rnd(16000, 45000));
		}
		setTimeout(soltar, rnd(5000, 12000));
	}

	// Arrastrar: se coge la rata y se sube o baja; al soltarla sigue
	// cayendo con el paraguas abierto desde ahí. Un clic sin mover = picado.
	function arrastrable(el, s, quitar) {
		var cogida = false, movida = false, ox = 0, oy = 0, sx = 0, sy = 0, anim = null, picada = false;
		function pos() { var m = new DOMMatrixReadOnly(getComputedStyle(el).transform); return [m.m41, m.m42]; }
		el.style.touchAction = "none";
		el.addEventListener("pointerdown", function (e) {
			if (picada) return;
			e.preventDefault();
			var p = pos();
			if (anim) anim.cancel();
			el.style.animation = "none";
			el.style.transform = "translate(" + p[0] + "px," + p[1] + "px)";
			ox = e.clientX - p[0]; oy = e.clientY - p[1]; sx = e.clientX; sy = e.clientY;
			cogida = true; movida = false;
			el.classList.add("is-cogida");
			el.setPointerCapture(e.pointerId);
		});
		el.addEventListener("pointermove", function (e) {
			if (!cogida) return;
			if (Math.abs(e.clientX - sx) + Math.abs(e.clientY - sy) > 6) movida = true;
			el.style.transform = "translate(" + (e.clientX - ox) + "px," + (e.clientY - oy) + "px)";
		});
		function soltarla() {
			if (!cogida) return;
			cogida = false;
			el.classList.remove("is-cogida");
			if (!movida) { picada = true; picado(el, s, quitar); return; }
			var p = pos(), salida = window.innerHeight + s * 1.6;
			anim = el.animate(
				[
					{ transform: "translate(" + p[0] + "px," + p[1] + "px)" },
					{ transform: "translate(" + p[0] + "px," + salida + "px)" }
				],
				{ duration: Math.max(1500, (salida - p[1]) * 16), easing: "linear", fill: "forwards" }
			);
			anim.onfinish = quitar;
		}
		el.addEventListener("pointerup", soltarla);
		el.addEventListener("pointercancel", soltarla);
	}

	// Rata que asoma por la A: al hacer clic se agacha de golpe y vuelve
	// a asomar desde el principio pasados unos segundos.
	function initRataAsoma() {
		var win = document.querySelector(".hero-rata__asoma");
		var rata = win && win.querySelector(".hero-rata__rata");
		if (!rata) return;
		var t = null;
		win.addEventListener("click", function () {
			if (win.classList.contains("is-escondida")) return;
			win.classList.add("is-escondida");
			clearTimeout(t);
			t = setTimeout(function () {
				rata.style.animation = "none";
				void rata.offsetWidth;
				rata.style.animation = "";
				win.classList.remove("is-escondida");
			}, 3500);
		});
	}

	// Rata del footer: se puede coger y mover; al soltarla cae al suelo del
	// footer con un rebote y sigue su paseo.
	function initRataFooter() {
		var r = document.querySelector(".site-footer__mascota-runner");
		if (!r || !r.animate) return;
		var cogida = false, ox = 0, oy = 0, x = 0, y = 0, anim = null;
		r.style.touchAction = "none";
		r.addEventListener("pointerdown", function (e) {
			e.preventDefault();
			var m = new DOMMatrixReadOnly(getComputedStyle(r).transform);
			x = m.m41; y = m.m42;
			if (anim) anim.cancel();
			r.classList.add("is-cogida");
			r.style.transform = "translate(" + x + "px," + y + "px)" + (m.a < 0 ? " scaleX(-1)" : "");
			r.dataset.flip = m.a < 0 ? "1" : "";
			ox = e.clientX - x; oy = e.clientY - y;
			cogida = true;
			r.setPointerCapture(e.pointerId);
		});
		r.addEventListener("pointermove", function (e) {
			if (!cogida) return;
			x = e.clientX - ox; y = Math.min(0, e.clientY - oy);
			r.style.transform = "translate(" + x + "px," + y + "px)" + (r.dataset.flip ? " scaleX(-1)" : "");
		});
		function soltar() {
			if (!cogida) return;
			cogida = false;
			var f = r.dataset.flip ? " scaleX(-1)" : "";
			var tr = function (yy, sc) { return "translate(" + x + "px," + yy + "px)" + f + (sc || ""); };
			anim = r.animate(
				[
					{ transform: tr(y), easing: "cubic-bezier(.5,0,1,.6)" },
					{ transform: tr(0, " scale(1.08,.9)"), offset: 0.7, easing: "ease-out" },
					{ transform: tr(-12), offset: 0.85, easing: "ease-in" },
					{ transform: tr(0) }
				],
				{ duration: Math.max(450, Math.sqrt(Math.abs(y)) * 45), fill: "forwards" }
			);
			anim.onfinish = function () {
				anim.cancel(); anim = null;
				r.style.transform = "";
				// Retoma el paseo desde donde la dejaste.
				var vw = window.innerWidth, prog = Math.max(0, Math.min(1, (x + 80) / (vw + 100)));
				r.style.animationDelay = (-(prog * 0.33 * 48)).toFixed(2) + "s, 0s";
				r.classList.remove("is-cogida");
			};
		}
		r.addEventListener("pointerup", soltar);
		r.addEventListener("pointercancel", soltar);
	}

	// Clic en una rata: cierra el paraguas, cae en picado, lo reabre justo
	// antes del suelo y aterriza con un pequeño rebote.
	function picado(el, s, quitar) {
		if (!el.animate) return;
		var m = new DOMMatrixReadOnly(getComputedStyle(el).transform);
		var op = getComputedStyle(el).opacity;
		el.style.animation = "none";
		el.style.transform = m.toString();
		el.style.opacity = op;
		el.classList.add("is-picado", "is-cerrado");
		var x = m.m41, y = m.m42;
		var suelo = window.innerHeight - s * (269 / 207) - 6;
		if (suelo < y) suelo = y;
		var dist = suelo - y;
		// Caída sutil: acelera poco a poco (no a plomo), sin giros ni saltos.
		var tCaida = Math.max(1100, Math.min(2200, dist * 2.6));
		var yAbre = y + dist * 0.6;
		var cae = el.animate(
			[
				{ transform: "translate(" + x + "px," + y + "px)" },
				{ transform: "translate(" + x + "px," + yAbre + "px)" }
			],
			{ duration: tCaida, easing: "cubic-bezier(.5,0,.9,.55)", fill: "forwards" }
		);
		cae.onfinish = function () {
			// Reabre el paraguas y sigue bajando como si nada hasta salir.
			el.classList.remove("is-cerrado");
			var salida = window.innerHeight + s * 1.6;
			// Frenazo: el paraguas agarra aire, la rata rebota un poco hacia
			// arriba (con un leve achatado) y luego sigue bajando despacio.
			var rebote = yAbre - s * 0.4;
			var t = "translate(" + x + "px,";
			var sigue = el.animate(
				[
					{ transform: t + yAbre + "px) scale(1,1)", easing: "cubic-bezier(.2,.8,.3,1)" },
					{ transform: t + rebote + "px) scale(1.05,.93)", offset: 0.07, easing: "ease-in-out" },
					{ transform: t + (rebote + s * 0.06) + "px) scale(1,1)", offset: 0.14, easing: "cubic-bezier(.4,0,.6,1)" },
					{ transform: t + salida + "px) scale(1,1)" }
				],
				{ duration: Math.max(2600, (salida - yAbre) * 15), fill: "forwards" }
			);
			sigue.onfinish = quitar;
		};
	}

	// Entradas: filtros (tipo, mes, disponibles) + vista lista/calendario.
	function initEntradas() {
		var bar = document.querySelector("[data-entradas-toolbar]");
		if (!bar) return;
		var tipo = "todos", mes = "todos", solo = false, vista = "lista";
		var tickets = [].slice.call(document.querySelectorAll('[data-vista-panel="lista"] > li'));
		var shows = [].slice.call(document.querySelectorAll(".calendario__show"));
		var rejillas = [].slice.call(document.querySelectorAll("[data-cal-mes]"));
		var titulo = document.querySelector("[data-cal-titulo]");
		var vacio = document.querySelector("[data-entradas-vacio]");
		var idx = 0;

		function pasa(el, conMes) {
			if (tipo !== "todos" && el.dataset.tipo !== tipo) return false;
			if (solo && el.dataset.disponible !== "1") return false;
			if (conMes && mes !== "todos" && el.dataset.mes !== mes) return false;
			return true;
		}
		function pintarCal() {
			rejillas.forEach(function (r, i) { r.hidden = i !== idx; });
			if (titulo && rejillas[idx]) titulo.textContent = rejillas[idx].dataset.calNombre;
			var prev = document.querySelector("[data-cal-prev]"), next = document.querySelector("[data-cal-next]");
			if (prev) prev.disabled = idx <= 0;
			if (next) next.disabled = idx >= rejillas.length - 1;
		}
		function aplicar() {
			var visibles = 0;
			tickets.forEach(function (t) { var ok = pasa(t, true); t.hidden = !ok; if (ok) visibles++; });
			shows.forEach(function (sh) { sh.hidden = !pasa(sh, false); });
			if (mes !== "todos") {
				rejillas.forEach(function (r, i) { if (r.dataset.calMes === mes) idx = i; });
			}
			pintarCal();
			if (vacio) vacio.hidden = vista !== "lista" || visibles > 0;
		}

		var inicialCat = new URLSearchParams(window.location.search).get("cat");
		if (inicialCat && bar.querySelector('[data-f-tipo="' + inicialCat + '"]')) {
			tipo = inicialCat;
			bar.querySelectorAll("[data-f-tipo]").forEach(function (x) { x.classList.toggle("is-active", x.dataset.fTipo === tipo); });
		}
		bar.querySelectorAll("[data-f-tipo]").forEach(function (b) {
			b.addEventListener("click", function () {
				bar.querySelectorAll("[data-f-tipo]").forEach(function (x) { x.classList.toggle("is-active", x === b); });
				tipo = b.dataset.fTipo; aplicar();
			});
		});
		var sel = bar.querySelector("[data-f-mes]");
		if (sel) sel.addEventListener("change", function () { mes = sel.value; aplicar(); });
		var chk = bar.querySelector("[data-f-disponibles]");
		if (chk) chk.addEventListener("change", function () { solo = chk.checked; aplicar(); });
		bar.querySelectorAll("[data-vista]").forEach(function (b) {
			b.addEventListener("click", function () {
				vista = b.dataset.vista;
				bar.querySelectorAll("[data-vista]").forEach(function (x) {
					var on = x === b; x.classList.toggle("is-active", on); x.setAttribute("aria-pressed", on ? "true" : "false");
				});
				document.querySelectorAll("[data-vista-panel]").forEach(function (p) { p.hidden = p.dataset.vistaPanel !== vista; });
				aplicar();
			});
		});
		var prev = document.querySelector("[data-cal-prev]"), next = document.querySelector("[data-cal-next]");
		if (prev) prev.addEventListener("click", function () { if (idx > 0) { idx--; pintarCal(); } });
		if (next) next.addEventListener("click", function () { if (idx < rejillas.length - 1) { idx++; pintarCal(); } });
		aplicar();
	}

	function initHeroFoco() {
		var escena = document.querySelector("[data-hero-foco]");
		if (!escena) return;
		if (window.matchMedia && window.matchMedia("(hover: none)").matches) return;
		var hero = escena.closest(".hero") || escena;
		hero.addEventListener("pointermove", function (e) {
			var muro = escena.querySelector(".hero-rata__muro") || escena;
			var r = muro.getBoundingClientRect();
			escena.style.setProperty("--mx", (e.clientX - r.left) + "px");
			escena.style.setProperty("--my", (e.clientY - r.top) + "px");
		});
		hero.addEventListener("pointerleave", function () {
			escena.style.setProperty("--mx", "-9999px");
			escena.style.setProperty("--my", "-9999px");
		});
	}

	// Entradas: al pulsar "Comprar" se arranca el talón (copia que sale
	// volando girando), la entrada queda con el borde rasgado y pasa a
	// confirmación. El enlace sigue su curso normal (nueva pestaña), así la
	// apertura de Ticketeala no depende de la animación.
	function initTicketTear() {
		var reduce = window.matchMedia && window.matchMedia("(prefers-reduced-motion: reduce)").matches;
		document.querySelectorAll(".ticket a.ticket__btn").forEach(function (btn) {
			btn.addEventListener("click", function () {
				var ticket = btn.closest(".ticket");
				if (!ticket || ticket.classList.contains("is-arrancada")) return;
				var talon = ticket.querySelector(".ticket__talon");
				if (talon && !reduce) {
					var r = talon.getBoundingClientRect();
					var vuela = talon.cloneNode(true);
					vuela.classList.add("ticket__talon--vuela");
					vuela.style.left = r.left + "px";
					vuela.style.top = r.top + "px";
					vuela.style.width = r.width + "px";
					vuela.style.height = r.height + "px";
					document.body.appendChild(vuela);
					setTimeout(function () { vuela.remove(); }, 1200);
				}
				ticket.classList.add("is-arrancada");
				var meta = ticket.querySelector(".ticket__meta");
				if (meta) {
					var ok = document.createElement("p");
					ok.className = "ticket__ok";
					ok.innerHTML = "&#10003; Abierto en Ticketeala";
					var otra = document.createElement("a");
					otra.href = btn.href;
					otra.target = "_blank";
					otra.rel = "noopener";
					otra.textContent = "Volver a abrir";
					ok.appendChild(document.createTextNode(" · "));
					ok.appendChild(otra);
					meta.insertAdjacentElement("afterend", ok);
				}
			});
		});
	}

	function initHeroPixelReveal() {
		var figure = document.querySelector(".hero__figure[data-rotate-images]");
		if (!figure) return;
		var img = figure.querySelector("img");
		if (!img) return;
		if (window.matchMedia && window.matchMedia("(prefers-reduced-motion: reduce)").matches) return;

		var extra;
		try {
			extra = JSON.parse(figure.getAttribute("data-rotate-images") || "[]");
		} catch (err) {
			extra = [];
		}
		var images = [img.currentSrc || img.src].concat(extra);
		if (images.length < 2) return;

		var canvas = document.createElement("canvas");
		canvas.className = "hero__pixel-canvas";
		figure.appendChild(canvas);
		var ctx = canvas.getContext("2d");
		var off = document.createElement("canvas");
		var offCtx = off.getContext("2d");

		var badge = document.querySelector("[data-hero-badge]");
		var idx = 0;
		var busy = false;

		function resize() {
			canvas.width = figure.clientWidth;
			canvas.height = figure.clientHeight;
		}
		resize();
		window.addEventListener("resize", resize);

		function loadImage(src) {
			return new Promise(function (resolve) {
				var im = new Image();
				im.crossOrigin = "anonymous";
				im.onload = function () {
					resolve(im);
				};
				im.onerror = function () {
					resolve(null);
				};
				im.src = src;
			});
		}

		function cover(im, w, h) {
			var ratio = Math.max(w / im.width, h / im.height);
			var iw = im.width * ratio;
			var ih = im.height * ratio;
			return { x: (w - iw) / 2, y: (h - ih) / 2, w: iw, h: ih };
		}

		function revealTo(src) {
			loadImage(src).then(function (im) {
				if (!im) {
					busy = false;
					return;
				}
				var w = canvas.width;
				var h = canvas.height;
				var pos = cover(im, w, h);
				var steps = [40, 26, 16, 9, 4, 1];
				var i = 0;
				canvas.style.opacity = "1";

				function drawStep() {
					var block = steps[i];
					var sw = Math.max(1, Math.round(w / block));
					var sh = Math.max(1, Math.round(h / block));
					off.width = sw;
					off.height = sh;
					offCtx.imageSmoothingEnabled = true;
					offCtx.drawImage(im, pos.x * (sw / w), pos.y * (sh / h), pos.w * (sw / w), pos.h * (sh / h));
					ctx.imageSmoothingEnabled = false;
					ctx.clearRect(0, 0, w, h);
					ctx.drawImage(off, 0, 0, sw, sh, 0, 0, w, h);
					i++;
					if (i < steps.length) {
						window.setTimeout(drawStep, 85);
					} else {
						img.src = src;
						canvas.style.opacity = "0";
						busy = false;
					}
				}
				drawStep();
			});
		}

		window.setInterval(function () {
			if (busy) return;
			busy = true;
			idx = (idx + 1) % images.length;
			if (badge) {
				badge.textContent = "0" + (idx + 1) + " / 0" + images.length;
			}
			revealTo(images[idx]);
		}, 4500);
	}

	// Preselecciona "Tipo de consulta" en el formulario de contacto cuando
	// se llega con ?asunto=alquiler (enlace desde "Alquila la sala").
	// Cookies: solo hay de terceros en el mapa de Google. Sin aceptar, el
	// iframe no se carga. La elección se guarda 12 meses en localStorage.
	function initCookies() {
		var banner = document.querySelector("[data-cookies]");
		var KEY = "salasvq_cookies";
		function leer() {
			try { var v = JSON.parse(localStorage.getItem(KEY)); if (v && v.t > Date.now() - 31536e6) return v.ok; } catch (e) {}
			return null;
		}
		function guardar(ok) { try { localStorage.setItem(KEY, JSON.stringify({ ok: ok, t: Date.now() })); } catch (e) {} }
		function aplicar(ok) {
			document.querySelectorAll("iframe[data-cookies-src]").forEach(function (f) {
				if (ok) { if (!f.src) f.src = f.getAttribute("data-cookies-src"); } else { f.removeAttribute("src"); }
				f.hidden = !ok;
			});
			document.querySelectorAll("[data-cookies-aviso]").forEach(function (a) { a.hidden = !!ok; });
		}
		function decidir(ok) { guardar(ok); aplicar(ok); if (banner) banner.hidden = true; }
		var actual = leer();
		aplicar(actual === true);
		if (banner && actual === null) banner.hidden = false;
		document.addEventListener("click", function (e) {
			var t = e.target.closest("[data-cookies-si],[data-cookies-no],[data-cookies-abrir]");
			if (!t) return;
			if (t.hasAttribute("data-cookies-si")) decidir(true);
			else if (t.hasAttribute("data-cookies-no")) decidir(false);
			else if (banner) banner.hidden = false;
		});
	}

	// Envío real a /enviar.php (hosting con PHP). Si no hay servidor, lo dice
	// y da el email directo: nunca finge que se ha enviado.
	function enviarForm(form) {
		var url = form.getAttribute("action") || "/enviar.php";
		return fetch(url, { method: "POST", body: new FormData(form), headers: { Accept: "application/json" } })
			.then(function (res) { return res.json().catch(function () { throw new Error(); }); })
			.catch(function () {
				return { ok: false, mensaje: "Ahora mismo no se ha podido enviar. Escríbenos a info@lasalasvq.com." };
			});
	}

	function initEnvios() {
		document.querySelectorAll("form[data-envio]").forEach(function (form) {
			var msg = form.querySelector(".envio-msg");
			form.addEventListener("submit", function (e) {
				e.preventDefault();
				var btn = form.querySelector("button[type=submit]");
				if (btn) btn.disabled = true;
				enviarForm(form).then(function (r) {
					if (msg) { msg.textContent = r.mensaje; msg.hidden = false; msg.classList.toggle("is-error", !r.ok); }
					if (r.ok) form.reset();
					if (btn) btn.disabled = false;
				});
			});
		});
	}

	// Formulario de contacto: asunto en píldoras (con ?asunto= de la URL),
	// campos extra según el asunto, contador y validación en línea.
	function initContactoAsunto() {
		var form = document.querySelector("[data-cform]");
		if (!form) return;
		var radios = form.querySelectorAll('input[name="asunto"]');
		var extras = form.querySelectorAll("[data-solo]");
		function actualizar() {
			var v = (form.querySelector('input[name="asunto"]:checked') || {}).value;
			extras.forEach(function (e) { e.hidden = e.dataset.solo !== v; });
		}
		var inicial = new URLSearchParams(window.location.search).get("asunto");
		radios.forEach(function (r) {
			if (inicial && r.value === inicial) r.checked = true;
			r.addEventListener("change", actualizar);
		});
		actualizar();

		var ta = form.querySelector("textarea"), cont = form.querySelector("[data-contador]");
		if (ta && cont) ta.addEventListener("input", function () { cont.textContent = ta.value.length + " / 1000"; });

		function valido(el) {
			if (el.type === "checkbox") return el.checked;
			if (el.type === "email") return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(el.value.trim());
			if (el.tagName === "TEXTAREA") return el.value.trim().length >= 10;
			return el.value.trim().length > 0;
		}
		function marcar(el) {
			var ok = valido(el);
			var cont = el.type === "checkbox" ? form.querySelector(".cform__privacidad") : el.closest(".cform__campo");
			if (cont) cont.classList.toggle("is-error", !ok);
			el.setAttribute("aria-invalid", ok ? "false" : "true");
			return ok;
		}
		var req = form.querySelectorAll("[required]");
		req.forEach(function (el) {
			el.addEventListener("blur", function () { if (el.value || el.type === "checkbox") marcar(el); });
			el.addEventListener("input", function () { if (el.getAttribute("aria-invalid") === "true") marcar(el); });
			el.addEventListener("change", function () { if (el.type === "checkbox") marcar(el); });
		});
		form.addEventListener("submit", function (e) {
			e.preventDefault();
			var primero = null;
			req.forEach(function (el) { if (!marcar(el) && !primero) primero = el; });
			if (primero) { primero.focus(); return; }
			var ok = form.querySelector(".cform__ok");
			var btn = form.querySelector(".cform__enviar");
			btn.disabled = true;
			enviarForm(form).then(function (r) {
				ok.textContent = r.mensaje;
				ok.classList.toggle("is-error", !r.ok);
				ok.hidden = false;
				if (r.ok) form.classList.add("is-enviado"); else btn.disabled = false;
			});
		});
	}

	// Estado vacío cuando un filtro de Agenda no tiene eventos.
	function initEmptyFilterState() {
		var bars = document.querySelectorAll("[data-filter-bar]");
		bars.forEach(function (bar) {
			var section = bar.closest("section");
			var grid = section && section.querySelector("[data-events-grid]");
			if (!grid) return;
			var empty = document.createElement("p");
			empty.className = "agenda-empty-state";
			empty.hidden = true;
			empty.textContent = "No hay eventos en esta categoría por ahora. Vuelve pronto o consulta \"Todos\".";
			grid.insertAdjacentElement("afterend", empty);
			bar.addEventListener("filterchange", function () {
				var visible = grid.querySelectorAll(
					".event-grid__item:not([hidden]), .agenda-cartelera__item:not([hidden])"
				);
				empty.hidden = visible.length > 0;
			});
		});
	}

	// Barra de compra fija en móvil (Single Evento): aparece cuando el CTA
	// original de la ficha sale de la pantalla al hacer scroll.
	function initStickyBuy() {
		var cta = document.querySelector("[data-buy-cta]");
		var sticky = document.querySelector("[data-sticky-buy]");
		if (!cta || !sticky || !("IntersectionObserver" in window)) return;

		var observer = new IntersectionObserver(
			function (entries) {
				entries.forEach(function (entry) {
					sticky.hidden = entry.isIntersecting;
				});
			},
			{ threshold: 0 }
		);
		observer.observe(cta);
	}

	document.addEventListener("DOMContentLoaded", function () {
		initMobileMenu();
		initFilterBar();
		initEmptyFilterState();
		initContactoAsunto();
		initStickyBuy();
		initHeroFoco();
		initLluviaRatas();
		initEnvios();
		initCookies();
		initRataAsoma();
		initRataFooter();
		initEntradas();
		initTicketTear();
	});
})();
