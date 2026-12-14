<?php
/**
 * Archivo de eventos — página "Agenda" (/agenda/).
 * Usa la misma capa de datos que la home (salasvq_get_eventos), así que
 * en cuanto haya eventos reales en WP esta página los pinta igual.
 */

get_header();

$paged    = max( 1, get_query_var( 'paged' ) ? get_query_var( 'paged' ) : 1 );
$eventos  = salasvq_get_eventos( array( 'limit' => 40 ) );
$categorias = salasvq_get_categorias();

$filtros = array_merge(
	array( array( 'slug' => 'todos', 'label' => 'Todos' ) ),
	array_map(
		function ( $cat ) {
			return array( 'slug' => $cat['slug'], 'label' => $cat['label'] );
		},
		$categorias['items']
	)
);
?>
<section class="agenda-hero" data-component="agenda-hero">
	<div class="agenda-hero__inner">
		<span class="agenda-hero__kicker">CARTELERA <?php echo esc_html( gmdate( 'Y' ) . ' — ' . ( gmdate( 'Y' ) + 1 ) ); ?></span>
		<h1 class="agenda-hero__titular">AGENDA</h1>
		<p class="agenda-hero__texto">Conciertos, monólogos, improvisación y otras propuestas culturales en el corazón de Sevilla.</p>
	</div>
	<div class="agenda-hero__media">
		<img src="<?php echo esc_url( salasvq_demo_photo( 'bar-interior-2', 'la-sala-1.svg' ) ); ?>" alt="">
	</div>
</section>

<section class="section band--light cartelera agenda-list" data-component="agenda-list">
	<?php get_template_part( 'template-parts/event/explorador-filtros', null, array( 'eventos' => $eventos['items'] ) ); ?>

	<?php if ( ! empty( $eventos['is_demo'] ) ) : ?>
		<p class="demo-notice">Contenido de ejemplo — se sustituirá por eventos reales gestionados desde WordPress.</p>
	<?php endif; ?>

	<ol class="cartelera__lista" data-vista-panel="lista">
		<?php foreach ( $eventos['items'] as $evento ) :
			$estado      = $evento['estado'] ?? '';
			$estado_slug = sanitize_html_class( remove_accents( strtolower( str_replace( ' ', '-', $estado ) ) ) );
			?>
			<li class="cartelera__fila<?php echo 'agotado' === $estado_slug ? ' is-agotado' : ''; ?>" data-tipo="<?php echo esc_attr( $evento['categoria']['slug'] ); ?>" data-mes="<?php echo esc_attr( substr( $evento['fecha_iso'] ?? '', 0, 7 ) ); ?>" data-disponible="<?php echo in_array( $estado_slug, array( 'agotado', 'proximamente' ), true ) ? '0' : '1'; ?>">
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

	<?php get_template_part( 'template-parts/event/explorador-calendario', null, array( 'eventos' => $eventos['items'], 'general_url' => salasvq_option( 'url_ticketeala', salasvq_option( 'entradas_url', '#' ) ) ) ); ?>
	<?php get_template_part( 'template-parts/event/avisame' ); ?>

	<?php if ( empty( $eventos['is_demo'] ) ) : ?>
		<div class="agenda-list__pagination">
			<?php
			echo wp_kses_post(
				paginate_links(
					array(
						'current'   => $paged,
						'total'     => max( 1, ceil( wp_count_posts( 'evento' )->publish / 12 ) ),
						'prev_text' => '←',
						'next_text' => '→',
					)
				)
			);
			?>
		</div>
	<?php endif; ?>
</section>

<?php get_footer(); ?>
