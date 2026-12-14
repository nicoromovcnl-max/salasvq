<?php
/**
 * Componente: Cartelera (sección "Próximos shows").
 * Franja clara con filas tipográficas, como el programa pegado en la
 * puerta de una sala: fecha enorme, show, hora/precio y entradas.
 * Recibe $section (array normalizado del flexible content 'eventos').
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( isset( $args ) && is_array( $args ) ) {
	extract( $args, EXTR_SKIP );
}

$limite  = ! empty( $section['limite'] ) ? (int) $section['limite'] : 5;
$eventos = salasvq_get_eventos( array( 'limit' => $limite ) );
?>
<section class="band band--light cartelera" data-component="cartelera" id="agenda">
	<div class="band__inner">
		<header class="cartelera__head">
			<p class="band__label">Cartelera</p>
			<h2 class="band__titular">Próximos<br>shows</h2>
			<a class="cartelera__todo" href="<?php echo esc_url( home_url( '/agenda/' ) ); ?>">Toda la agenda &rarr;</a>
		</header>

		<?php if ( ! empty( $eventos['is_demo'] ) ) : ?>
			<p class="demo-notice">Contenido de ejemplo — se sustituirá por eventos reales gestionados desde WordPress.</p>
		<?php endif; ?>

		<ol class="cartelera__lista">
			<?php foreach ( $eventos['items'] as $evento ) :
				$estado      = $evento['estado'] ?? '';
				$estado_slug = sanitize_html_class( remove_accents( strtolower( str_replace( ' ', '-', $estado ) ) ) );
				?>
				<li class="cartelera__fila<?php echo 'agotado' === $estado_slug ? ' is-agotado' : ''; ?>">
					<a class="cartelera__link" href="<?php echo esc_url( $evento['url'] ); ?>">
						<span class="cartelera__fecha">
							<span class="cartelera__dia"><?php echo esc_html( $evento['fecha_dia'] ); ?></span>
							<span class="cartelera__mes"><?php echo esc_html( $evento['fecha_mes'] ); ?></span>
						</span>
						<span class="cartelera__show">
							<span class="cartelera__cat"><?php echo esc_html( $evento['categoria']['label'] ); ?></span>
							<span class="cartelera__titulo"><?php echo esc_html( $evento['titulo'] ); ?></span>
						<?php if ( ! empty( $evento['lugar'] ) ) : ?><span class=\"cartelera__lugar\"><?php echo esc_html( $evento['lugar'] ); ?></span><?php endif; ?>
							<?php if ( ! empty( $evento['subtitulo'] ) ) : ?>
								<span class="cartelera__sub"><?php echo esc_html( $evento['subtitulo'] ); ?></span>
							<?php endif; ?>
						</span>
						<span class="cartelera__meta">
							<span><?php echo esc_html( $evento['hora'] ); ?></span>
							<span class="cartelera__precio"><?php echo esc_html( $evento['precio'] ); ?></span>
						</span>
						<span class="cartelera__estado">
							<?php echo esc_html( $estado && 'entradas-disponibles' !== $estado_slug ? $estado : 'Entradas' ); ?> &rarr;
						</span>
					</a>
				</li>
			<?php endforeach; ?>
		</ol>
		<?php get_template_part( 'template-parts/event/avisame' ); ?>
	</div>
</section>
