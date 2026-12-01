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
		'limit'        => 12,
		'temporalidad' => 'pasados',
		'paged'        => $paged,
	)
);
?>
<section class="agenda-hero" data-component="agenda-hero">
	<div class="agenda-hero__inner">
		<span class="agenda-hero__kicker">ARCHIVO</span>
		<h1 class="agenda-hero__titular">HISTÓRICO</h1>
		<p class="agenda-hero__texto">Todo lo que ya ha pasado por Sala SVQ: conciertos, monólogos, sesiones y escena, en orden cronológico inverso.</p>
	</div>
</section>

<section class="section agenda-list" data-component="historico-list">
	<?php if ( empty( $eventos['items'] ) ) : ?>
		<p class="demo-notice">Todavía no hay eventos pasados registrados.</p>
	<?php else : ?>
		<div class="agenda-cartelera agenda-cartelera--historico" data-events-grid>
			<?php foreach ( $eventos['items'] as $evento ) : ?>
				<div class="agenda-cartelera__item agenda-cartelera__item--compacto" data-category="<?php echo esc_attr( $evento['categoria']['slug'] ); ?>">
					<?php get_template_part( 'template-parts/event/card', null, array( 'evento' => $evento, 'size' => 'compacto' ) ); ?>
				</div>
			<?php endforeach; ?>
		</div>

		<?php if ( empty( $eventos['is_demo'] ) ) : ?>
			<div class="agenda-list__pagination">
				<?php
				echo wp_kses_post(
					paginate_links(
						array(
							'current'   => $paged,
							'prev_text' => '←',
							'next_text' => '→',
						)
					)
				);
				?>
			</div>
		<?php endif; ?>
	<?php endif; ?>
</section>

<?php get_footer(); ?>
