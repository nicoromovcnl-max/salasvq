<?php
/**
 * Componente: Hero.
 * "LA SALA" gigante con la rata asomándose por encima de las letras de vez
 * en cuando, y "SVQ" en rojo debajo. Un foco que sigue al cursor vuelve
 * "LA SALA" contorno (data-hero-foco). Debajo, el próximo show.
 * Recibe $section (array normalizado del flexible content 'hero').
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( isset( $args ) && is_array( $args ) ) {
	extract( $args, EXTR_SKIP );
}

$kicker    = $section['kicker'] ?? 'El café teatro de Sevilla · humor, teatro y música · Pumarejo';
$cta_texto = $section['cta_texto'] ?? 'Ver agenda';
$cta_url   = ! empty( $section['cta_url'] ) ? $section['cta_url'] : home_url( '/agenda/' );

$proximos = salasvq_get_eventos( array( 'limit' => 8 ) );
$proximo  = $proximos['items'][0] ?? null;
?>
<section class="hero hero--rata" data-component="hero">
	<h1 class="sr-only">La Sala SVQ</h1>

	<?php
	// Ilustraciones de fondo: se añaden más soltando ilustracion-N.jpg en
	// assets/img/hero/; con una sola, solo hace el zoom lento.
	$slides = glob( SALASVQ_DIR . '/assets/img/hero/ilustracion-*.jpg' ) ?: array();
	sort( $slides );
	$n_slides = max( 1, count( $slides ) );
	// Cada imagen ocupa 1/n del ciclo con un fundido corto de entrada y salida.
	$tramo = 100 / $n_slides;
	?>
	<?php if ( $n_slides > 1 ) : ?>
		<style>@keyframes hero-slide{0%{opacity:0}<?php echo esc_html( round( $tramo * 0.15, 2 ) ); ?>%{opacity:1}<?php echo esc_html( round( $tramo, 2 ) ); ?>%{opacity:1}<?php echo esc_html( round( $tramo * 1.15, 2 ) ); ?>%{opacity:0}100%{opacity:0}}</style>
	<?php endif; ?>
	<div class="hero-slides" aria-hidden="true" style="--n:<?php echo (int) max( 1, count( $slides ) ); ?>">
		<?php foreach ( $slides as $i => $ruta ) : ?>
			<img class="hero-slides__img" style="--i:<?php echo (int) $i; ?>" src="<?php echo esc_url( SALASVQ_URI . '/assets/img/hero/' . basename( $ruta ) ); ?>" alt="" <?php echo 0 === $i ? 'fetchpriority="high"' : 'loading="lazy"'; ?>>
		<?php endforeach; ?>
	</div>

	<div class="hero-rata__escena" data-hero-foco aria-hidden="true">
		<div class="hero-rata__muro">
			<div class="hero-rata__titular"><span class="hero-rata__letra">L</span><span class="hero-rata__letra">A</span> <span class="hero-rata__letra">S</span><span class="hero-rata__letra">A</span><span class="hero-rata__letra">L</span><span class="hero-rata__letra">A</span></div>
			<div class="hero-rata__titular hero-rata__titular--calco">L<span class="hero-rata__a">A<span class="hero-rata__asoma"><span class="hero-rata__rata" style="background-image:url('<?php echo esc_url( SALASVQ_URI . '/assets/img/mascota/rata-asoma-sheet.png' ); ?>')"></span></span></span> SALA</div>
		</div>
		<div class="hero-rata__titular hero-rata__titular--svq">SVQ</div>
	</div>

	<div class="hero-rata__pie">
		<div class="hero-rata__intro">
			<p class="hero__kicker"><?php echo esc_html( $kicker ); ?></p>
			<a class="btn btn--yellow" href="<?php echo esc_url( $cta_url ); ?>">
				<span><?php echo esc_html( $cta_texto ); ?></span>
				<svg width="18" height="18" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path d="M3 9h11M10 4l5 5-5 5" stroke="currentColor" stroke-width="1.6"/></svg>
			</a>
		</div>

		<?php if ( $proximo ) : ?>
			<a class="hero-rata__proximo" href="<?php echo esc_url( $proximo['url'] ); ?>">
				<span class="hero-rata__proximo-label">Próximo show</span>
				<span class="hero-rata__proximo-fecha"><?php echo esc_html( $proximo['fecha_dia'] . ' ' . $proximo['fecha_mes'] ); ?></span>
				<span class="hero-rata__proximo-titulo"><?php echo esc_html( $proximo['titulo'] ); ?></span>
				<span class="hero-rata__proximo-meta"><?php echo esc_html( trim( $proximo['hora'] . ( ! empty( $proximo['precio'] ) ? ' · ' . $proximo['precio'] : '' ) ) ); ?></span>
				<span class="hero-rata__proximo-cta">Entradas &rarr;</span>
			</a>
		<?php endif; ?>
	</div>

	<?php if ( ! empty( $proximos['items'] ) ) : ?>
		<a class="hero-ticker" href="<?php echo esc_url( home_url( '/agenda/' ) ); ?>" aria-label="Ver la agenda">
			<span class="hero-ticker__track" aria-hidden="true">
				<?php for ( $vuelta = 0; $vuelta < 2; $vuelta++ ) : ?>
					<?php foreach ( $proximos['items'] as $ev ) : ?>
						<span class="hero-ticker__item"><b><?php echo esc_html( $ev['fecha_dia'] . ' ' . $ev['fecha_mes'] ); ?></b> <?php echo esc_html( $ev['titulo'] ); ?></span>
					<?php endforeach; ?>
				<?php endfor; ?>
			</span>
		</a>
	<?php endif; ?>
</section>
