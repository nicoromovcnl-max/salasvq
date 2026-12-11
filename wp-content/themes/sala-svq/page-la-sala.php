<?php
/**
 * Template Name: La Sala
 * Página editorial completa sobre el espacio + sección "Alquila la sala".
 * Contenido fijo en el template (no depende de ACF Pro): esta página no
 * necesita flexible content, es contenido propio de La Sala.
 */

get_header();
?>

<section class="ls-hero" data-component="lasala-hero">
	<img class="ls-hero__img" src="<?php echo esc_url( salasvq_demo_photo( 'bar-interior-2', 'la-sala-1.svg' ) ); ?>" alt="" id="lasala-hero-img">
	<div class="ls-hero__copy">
		<p class="band__label">Sala SVQ · Pumarejo, Sevilla</p>
		<h1 class="ls-hero__titular">La Sala</h1>
		<p class="ls-hero__texto">Música, humor, escena e impro en una nave del Pumarejo. Desde 2014, con el público a un metro del escenario.</p>
	</div>
	<ul class="ls-cifras">
		<li><strong>220</strong><span>personas de pie</span></li>
		<li><strong>1&nbsp;m</strong><span>del público al escenario</span></li>
		<li><strong>2014</strong><span>abriendo puertas</span></li>
		<li><strong>32</strong><span>canales de mesa digital</span></li>
	</ul>
</section>

<section class="band band--light ls-manifiesto">
	<div class="band__inner ls-manifiesto__inner">
		<p class="ls-manifiesto__cita">«El público está a un metro del escenario, y eso lo cambia&nbsp;todo.»</p>
		<div class="ls-manifiesto__texto">
			<p>Sala SVQ nació para ser un sitio de cercanía: aforo reducido, sonido cuidado y una programación que no distingue entre música, humor e improvisación.</p>
			<p>Una nave industrial reconvertida: la barra a un lado, el escenario elevado apenas unos centímetros y una acústica que sirve igual para un trío acústico que para una sesión de vinilos hasta la madrugada.</p>
		</div>
	</div>
</section>

<section class="ls-programa" aria-label="Lo que pasa aquí">
	<ul class="ls-programa__lista">
		<li><a href="/agenda/?cat=musica">Conciertos</a></li>
		<li><a href="/agenda/?cat=humor">Monólogos</a></li>
		<li><a href="/agenda/?cat=impro">Impro</a></li>
		<li><a href="/agenda/?cat=escena">Escena</a></li>
		<li><a href="/agenda/?cat=sesiones">Sesiones</a></li>
	</ul>
</section>

<section class="lasala-gallery" data-component="lasala-gallery">
	<figure class="lasala-gallery__item lasala-gallery__item--tall lasala-gallery__item--tilt-left">
		<img src="<?php echo esc_url( salasvq_demo_photo( 'standup-mic-1', 'evento-4.svg' ) ); ?>" alt="Escenario" id="lasala-img-escenario">
		<span class="tape-mark tape-mark--corner" aria-hidden="true"></span>
		<figcaption>Escenario</figcaption>
	</figure>
	<figure class="lasala-gallery__item">
		<img src="<?php echo esc_url( salasvq_demo_photo( 'concert-crowd-1', 'la-sala-1.svg' ) ); ?>" alt="Público" id="lasala-img-publico">
		<figcaption>Público</figcaption>
	</figure>
	<figure class="lasala-gallery__item">
		<img src="<?php echo esc_url( salasvq_demo_photo( 'venue-empty-1', 'evento-3.svg' ) ); ?>" alt="Barra" id="lasala-img-barra">
		<figcaption>Barra</figcaption>
	</figure>
	<figure class="lasala-gallery__item lasala-gallery__item--wide lasala-gallery__item--tilt-right">
		<img src="<?php echo esc_url( salasvq_demo_photo( 'bar-interior-1', 'la-sala-2.svg' ) ); ?>" alt="Interior" id="lasala-img-interior">
		<span class="tape-mark tape-mark--corner" aria-hidden="true"></span>
		<figcaption>Interior</figcaption>
	</figure>
	<figure class="lasala-gallery__item">
		<img src="<?php echo esc_url( salasvq_demo_photo( 'neon-sign-1', 'evento-2.svg' ) ); ?>" alt="Detalle" id="lasala-img-detalle">
		<figcaption>Detalle</figcaption>
	</figure>
</section>

<section class="ls-ficha" id="ficha-tecnica">
	<div class="ls-ficha__inner">
		<header class="ls-ficha__head">
			<p class="band__label">Para artistas, técnicos y promotores</p>
			<h2 class="ls-ficha__titular">Ficha<br>técnica</h2>
			<a class="btn btn--outline" href="/contacto/?asunto=colaboracion">Pedir rider completo <span aria-hidden="true">&rarr;</span></a>
		</header>
		<div class="ls-ficha__aforo">
			<span class="ls-ficha__big">220</span>
			<span class="ls-ficha__big-label">aforo de pie</span>
			<span class="ls-ficha__big ls-ficha__big--sec">120</span>
			<span class="ls-ficha__big-label">sentadas</span>
		</div>
		<dl class="ls-ficha__tabla">
			<div><dt>Sonido</dt><dd>PA line array · mesa digital de 32 canales</dd></div>
			<div><dt>Luces</dt><dd>Iluminación DMX</dd></div>
			<div><dt>Backline</dt><dd>Básico, bajo petición</dd></div>
			<div><dt>Escenario</dt><dd>Elevado, a un metro del público</dd></div>
			<div><dt>Barra</dt><dd>Cócteles de autor, cerveza artesana local, opciones sin alcohol</dd></div>
			<div><dt>Acceso</dt><dd>Entrada principal sin escalones</dd></div>
			<div><dt>Dirección</dt><dd>C. Aniceto Sáenz, 1 · junto a la Plaza del Pumarejo · <a href="/contacto/#como-llegar">cómo llegar &rarr;</a></dd></div>
		</dl>
	</div>
</section>

<section class="ls-alquiler" data-component="alquiler" id="alquila-la-sala">
	<div class="ls-alquiler__inner">
		<div class="ls-alquiler__copy">
			<p class="ls-alquiler__kicker">Tu evento, nuestra sala</p>
			<h2 class="ls-alquiler__titular">Alquila<br>la sala</h2>
			<p class="ls-alquiler__texto">Presentaciones, fiestas, rodajes, eventos de empresa o tu propio ciclo. Te damos la sala, el equipo técnico y la barra; tú pones la idea.</p>
			<a class="ls-alquiler__cta" href="/contacto/?asunto=alquiler">Pedir presupuesto <span aria-hidden="true">&rarr;</span></a>
			<p class="ls-alquiler__nota">Respuesta en menos de 48&nbsp;h laborables.</p>
		</div>
		<div class="ls-alquiler__lado">
			<ul class="ls-alquiler__formatos">
				<li>Conciertos</li><li>Eventos privados</li><li>Presentaciones</li><li>Rodajes</li>
				<li>Fiestas</li><li>Empresas</li><li>Ciclos culturales</li><li>Sesiones</li>
			</ul>
			<ol class="ls-alquiler__pasos">
				<li><span><strong>Cuéntanos</strong> fecha, formato y aforo aproximado.</span></li>
				<li><span><strong>Te enviamos</strong> presupuesto con técnica y barra incluidas.</span></li>
				<li><span><strong>Lo montamos</strong> contigo y abrimos puertas.</span></li>
			</ol>
		</div>
	</div>
	<div class="ls-alquiler__rata" aria-hidden="true" style="background-image:url('<?php echo esc_url( SALASVQ_URI . '/assets/img/mascota/rata-paraguas-cerrado.png' ); ?>')"></div>
</section>

<?php get_footer(); ?>
