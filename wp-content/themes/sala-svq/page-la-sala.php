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
		<p class="ls-hero__texto">Humor, impro, teatro y música en una nave del Pumarejo. Abiertos desde 2014.</p>
	</div>
	<ul class="ls-cifras ls-cifras--uno">
		<li><strong>2014</strong><span>abriendo puertas en el Pumarejo</span></li>
	</ul>
</section>

<section class="band band--light ls-manifiesto">
	<div class="band__inner ls-manifiesto__inner">
		<p class="ls-manifiesto__cita">«Un sitio pequeño donde cada noche pasa algo distinto.»</p>
		<div class="ls-manifiesto__texto">
			<p>Sala SVQ nació para ser un sitio de cercanía, con una programación que no distingue entre humor, improvisación, teatro y música.</p>
			<p>Una nave industrial reconvertida en el corazón del Pumarejo, con la barra a un lado y el escenario muy cerca de la gente.</p>
		</div>
	</div>
</section>

<section class="ls-programa" aria-label="Lo que pasa aquí">
	<ul class="ls-programa__lista">
		<li><a href="/agenda/?cat=humor">Monólogos</a></li>
		<li><a href="/agenda/?cat=impro">Impro</a></li>
		<li><a href="/agenda/?cat=escena">Teatro</a></li>
		<li><a href="/agenda/?cat=sesiones">Sesiones</a></li>
		<li><a href="/agenda/?cat=musica">Conciertos</a></li>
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

<section class="ls-alquiler" data-component="alquiler" id="alquila-la-sala">
	<div class="ls-alquiler__inner">
		<div class="ls-alquiler__copy">
			<p class="ls-alquiler__kicker">Tu evento, nuestra sala</p>
			<h2 class="ls-alquiler__titular">Alquila<br>la sala</h2>
			<p class="ls-alquiler__texto">Presentaciones, fiestas, rodajes, eventos de empresa o tu propio ciclo. Te damos la sala, la técnica y la barra; tú pones la idea.</p>
			<a class="ls-alquiler__cta" href="/contacto/?asunto=alquiler">Pedir presupuesto <span aria-hidden="true">&rarr;</span></a>
			<p class="ls-alquiler__nota">Respuesta en menos de 48&nbsp;h laborables.</p>
		</div>
		<div class="ls-alquiler__lado">
			<ul class="ls-alquiler__formatos">
				<li>Eventos privados</li><li>Presentaciones</li><li>Rodajes</li><li>Fiestas</li>
				<li>Empresas</li><li>Ciclos culturales</li><li>Sesiones</li><li>Conciertos</li>
			</ul>
			<ol class="ls-alquiler__pasos">
				<li><span><strong>Cuéntanos</strong> fecha, formato y cuántas personas esperas.</span></li>
				<li><span><strong>Te enviamos</strong> presupuesto con técnica y barra incluidas.</span></li>
				<li><span><strong>Lo montamos</strong> contigo y abrimos puertas.</span></li>
			</ol>
		</div>
	</div>
</section>

<?php get_footer(); ?>
