<?php
/**
 * Página "Histórico" (/historico/): eventos pasados, los más recientes
 * primero. Misma capa de datos y misma tarjeta (event-row) que Agenda,
 * sin destacados grandes: aquí es un archivo, no una vitrina.
 */

get_header();

$paged   = max( 1, get_query_var( 'paged' ) ? get_query_var( 'paged' ) : 1 );
$eventos = salasvq_get_eventos(
	array(
		'limit'        => 60,
		'temporalidad' => 'pasados',
		'paged'        => $paged,
	)
);
?>
<section class="page-hero">
	<div class="page-hero__inner">
		<p class="page-hero__kicker">Archivo</p>
		<h1 class="page-hero__titular">Histórico</h1>
		<p class="page-hero__texto">Todo lo que ha pasado por La Sala, cartel a cartel.</p>
	</div>
</section>

<section class="hist" data-component="historico-list">
	<?php if ( ! empty( $eventos['is_demo'] ) ) : ?>
		<p class="demo-notice">Los carteles marcados como «ejemplo» son de relleno hasta cargar el archivo completo.</p>
	<?php endif; ?>
	<?php if ( empty( $eventos['items'] ) ) : ?>
		<p>Todavía no hay eventos pasados registrados.</p>
	<?php else :
		$por_anio = array();
		foreach ( $eventos['items'] as $ev ) {
			$por_anio[ substr( $ev['fecha_iso'] ?? '', 0, 4 ) ?: '—' ][] = $ev;
		}
		foreach ( $por_anio as $anio => $lista ) : ?>
			<div class="hist__anio">
				<h2 class="hist__anio-num"><?php echo esc_html( $anio ); ?></h2>
				<ul class="hist__muro">
					<?php foreach ( $lista as $ev ) : ?>
						<li class="hist__cartel<?php echo ! empty( $ev['ejemplo'] ) ? ' is-ejemplo' : ''; ?>">
							<a href="<?php echo esc_url( $ev['url'] ); ?>">
								<img src="<?php echo esc_url( $ev['imagen'] ); ?>" alt="Cartel de <?php echo esc_attr( $ev['titulo'] ); ?>" loading="lazy">
								<span class="hist__titulo"><?php echo esc_html( $ev['titulo'] ); ?></span>
								<?php if ( ! empty( $ev['ejemplo'] ) ) : ?><span class="hist__ejemplo">Ejemplo</span><?php endif; ?>
								<span class="hist__fecha"><?php echo esc_html( ltrim( $ev['fecha_dia'], '0' ) . ' ' . $ev['fecha_mes'] ); ?></span>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
		<?php endforeach; ?>
	<?php endif; ?>
</section>

<?php get_footer(); ?>
