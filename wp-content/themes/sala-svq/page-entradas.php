<?php
/**
 * Página "Entradas" (/entradas/): todos los próximos shows con su botón de
 * compra, en formato de entrada de papel, y la información práctica de
 * venta. El canal oficial es Ticketeala; cada evento puede tener su propio
 * enlace (campo url_entradas) y si no, se usa el general de Ajustes.
 */

get_header();

$eventos      = salasvq_get_eventos( array( 'limit' => 30 ) );
$general_url  = salasvq_option( 'url_ticketeala', salasvq_option( 'entradas_url', '#' ) );
$canal_logo   = salasvq_option( 'logo_ticketeala' );
?>
<section class="entradas-hero">
	<div class="entradas-hero__inner">
		<p class="hero__kicker">Canal oficial de venta: Ticketeala</p>
		<h1 class="entradas-hero__titular">ENTRADAS</h1>
		<p class="entradas-hero__texto">Elige el show y compra directamente en el canal oficial. Si se agota, no hay más venta: desconfía de la reventa.</p>
	</div>
</section>

<section class="section entradas-lista">
	<?php if ( ! empty( $eventos['is_demo'] ) ) : ?>
		<p class="demo-notice">Contenido de ejemplo — se sustituirá por eventos reales gestionados desde WordPress.</p>
	<?php endif; ?>

	<?php if ( empty( $eventos['items'] ) ) : ?>
		<p>Ahora mismo no hay shows a la venta. Vuelve pronto o mira el <a href="<?php echo esc_url( home_url( '/historico/' ) ); ?>">histórico</a>.</p>
	<?php else : ?>
		<?php get_template_part( 'template-parts/event/explorador-filtros', null, array( 'eventos' => $eventos['items'] ) ); ?>

		<ol class="ticket-list" data-vista-panel="lista">
			<?php foreach ( $eventos['items'] as $evento ) :
				$estado      = $evento['estado'] ?? '';
				$estado_slug = sanitize_html_class( remove_accents( strtolower( str_replace( ' ', '-', $estado ) ) ) );
				$agotado     = 'agotado' === $estado_slug;
				$proximamente = 'proximamente' === $estado_slug;
				$comprar_url = ! empty( $evento['entradas'] ) ? $evento['entradas'] : $general_url;
				?>
				<li class="ticket<?php echo $agotado ? ' is-agotado' : ''; ?>" data-tipo="<?php echo esc_attr( $evento['categoria']['slug'] ); ?>" data-mes="<?php echo esc_attr( substr( $evento['fecha_iso'] ?? '', 0, 7 ) ); ?>" data-disponible="<?php echo ( $agotado || $proximamente ) ? '0' : '1'; ?>">
					<div class="ticket__fecha">
						<span class="ticket__dia"><?php echo esc_html( $evento['fecha_dia'] ); ?></span>
						<span class="ticket__mes"><?php echo esc_html( $evento['fecha_mes'] ); ?></span>
					</div>
					<div class="ticket__cuerpo">
						<span class="event-card__cat"><?php echo esc_html( $evento['categoria']['label'] ); ?></span>
						<h2 class="ticket__titulo"><a href="<?php echo esc_url( $evento['url'] ); ?>"><?php echo esc_html( $evento['titulo'] ); ?></a></h2>
						<p class="ticket__meta">
							<?php echo esc_html( $evento['hora'] ); ?><?php echo ! empty( $evento['lugar'] ) ? ' · ' . esc_html( $evento['lugar'] ) : ''; ?>
							<?php if ( $estado && 'entradas-disponibles' !== $estado_slug ) : ?>
								· <strong><?php echo esc_html( $estado ); ?></strong>
							<?php endif; ?>
						</p>
					</div>
					<div class="ticket__talon">
						<span class="ticket__precio"><?php echo esc_html( $evento['precio'] ); ?></span>
						<?php if ( $agotado ) : ?>
							<span class="ticket__btn ticket__btn--off">Agotado</span>
						<?php elseif ( $proximamente ) : ?>
							<span class="ticket__btn ticket__btn--off">Próximamente</span>
						<?php else : ?>
							<a class="ticket__btn" href="<?php echo esc_url( $comprar_url ); ?>" target="_blank" rel="noopener">Comprar &rarr;</a>
						<?php endif; ?>
					</div>
				</li>
			<?php endforeach; ?>
		</ol>

		<?php get_template_part( 'template-parts/event/explorador-calendario', null, array( 'eventos' => $eventos['items'], 'general_url' => $general_url ) ); ?>
		<?php get_template_part( 'template-parts/event/avisame' ); ?>
	<?php endif; ?>
</section>

<section class="section entradas-info">
	<h2 class="section__titular section__titular--inline">ANTES DE VENIR</h2>
	<dl class="entradas-info__grid">
		<div>
			<dt>Dónde se compran</dt>
			<dd>Solo en Ticketeala, nuestro canal oficial. La entrada llega al email y se enseña en el móvil en la puerta.</dd>
		</div>
		<div>
			<dt>Taquilla</dt>
			<dd>[Pendiente: confirmar si hay venta en taquilla el mismo día y desde qué hora.]</dd>
		</div>
		<div>
			<dt>Cambios y devoluciones</dt>
			<dd>[Pendiente: política de devoluciones si se cancela o aplaza un show.]</dd>
		</div>
		<div>
			<dt>Dudas</dt>
			<dd>Escríbenos desde <a href="<?php echo esc_url( home_url( '/contacto/' ) ); ?>">contacto</a> indicando el show y el email de compra.</dd>
		</div>
	</dl>
</section>

<?php get_footer(); ?>
