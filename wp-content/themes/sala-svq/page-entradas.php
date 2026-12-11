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
		<?php
		// Filtros: tipos y meses presentes en los shows a la venta.
		$tipos = array();
		$meses_presentes = array();
		$nombres_mes = array( 'Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre' );
		foreach ( $eventos['items'] as $ev ) {
			$tipos[ $ev['categoria']['slug'] ] = $ev['categoria']['label'];
			if ( ! empty( $ev['fecha_iso'] ) ) {
				$meses_presentes[ substr( $ev['fecha_iso'], 0, 7 ) ] = true;
			}
		}
		ksort( $meses_presentes );
		?>
		<div class="entradas-toolbar" data-entradas-toolbar>
			<div class="entradas-toolbar__grupo" role="group" aria-label="Filtrar por tipo de show">
				<span class="entradas-toolbar__label">Tipo</span>
				<button type="button" class="chip is-active" data-f-tipo="todos">Todos</button>
				<?php foreach ( $tipos as $slug => $label ) : ?>
					<button type="button" class="chip" data-f-tipo="<?php echo esc_attr( $slug ); ?>"><?php echo esc_html( $label ); ?></button>
				<?php endforeach; ?>
			</div>
			<div class="entradas-toolbar__grupo">
				<label class="entradas-toolbar__label" for="f-mes">Mes</label>
				<select id="f-mes" class="entradas-toolbar__select" data-f-mes>
					<option value="todos">Todos los meses</option>
					<?php foreach ( array_keys( $meses_presentes ) as $ym ) : ?>
						<option value="<?php echo esc_attr( $ym ); ?>"><?php echo esc_html( $nombres_mes[ (int) substr( $ym, 5, 2 ) - 1 ] . ' ' . substr( $ym, 0, 4 ) ); ?></option>
					<?php endforeach; ?>
				</select>
				<label class="entradas-toolbar__check"><input type="checkbox" data-f-disponibles> Solo con entradas</label>
			</div>
			<div class="entradas-toolbar__vista" role="group" aria-label="Vista">
				<button type="button" class="vista-btn is-active" data-vista="lista" aria-pressed="true">Lista</button>
				<button type="button" class="vista-btn" data-vista="calendario" aria-pressed="false">Calendario</button>
			</div>
		</div>
		<p class="entradas-vacio" data-entradas-vacio hidden>No hay shows con esos filtros.</p>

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
							<?php echo esc_html( $evento['hora'] ); ?>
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

		<?php
		// Vista calendario: una rejilla por mes con shows; JS muestra uno a la vez.
		$por_dia = array();
		foreach ( $eventos['items'] as $ev ) {
			if ( ! empty( $ev['fecha_iso'] ) ) {
				$por_dia[ $ev['fecha_iso'] ][] = $ev;
			}
		}
		?>
		<div class="calendario" data-vista-panel="calendario" hidden>
			<div class="calendario__nav">
				<button type="button" class="calendario__flecha" data-cal-prev aria-label="Mes anterior">&larr;</button>
				<span class="calendario__mes" data-cal-titulo></span>
				<button type="button" class="calendario__flecha" data-cal-next aria-label="Mes siguiente">&rarr;</button>
			</div>
			<?php foreach ( array_keys( $meses_presentes ) as $ym ) :
				$primer = strtotime( $ym . '-01' );
				$dias   = (int) gmdate( 't', $primer );
				$hueco  = ( (int) gmdate( 'N', $primer ) ) - 1; // lunes = 0
				$hoy    = gmdate( 'Y-m-d', (int) current_time( 'timestamp' ) );
				?>
				<div class="calendario__rejilla" data-cal-mes="<?php echo esc_attr( $ym ); ?>" data-cal-nombre="<?php echo esc_attr( $nombres_mes[ (int) substr( $ym, 5, 2 ) - 1 ] . ' ' . substr( $ym, 0, 4 ) ); ?>" hidden>
					<?php foreach ( array( 'L', 'M', 'X', 'J', 'V', 'S', 'D' ) as $d ) : ?>
						<span class="calendario__dow"><?php echo esc_html( $d ); ?></span>
					<?php endforeach; ?>
					<?php for ( $i = 0; $i < $hueco; $i++ ) : ?>
						<span class="calendario__dia is-vacio" aria-hidden="true"></span>
					<?php endfor; ?>
					<?php for ( $d = 1; $d <= $dias; $d++ ) :
						$iso = sprintf( '%s-%02d', $ym, $d );
						$evs = $por_dia[ $iso ] ?? array();
						?>
						<div class="calendario__dia<?php echo $evs ? ' tiene-show' : ''; ?><?php echo $iso === $hoy ? ' es-hoy' : ''; ?><?php echo $iso < $hoy ? ' es-pasado' : ''; ?>">
							<span class="calendario__num"><?php echo (int) $d; ?></span>
							<?php foreach ( $evs as $ev ) :
								$est = sanitize_html_class( remove_accents( strtolower( str_replace( ' ', '-', $ev['estado'] ?? '' ) ) ) );
								$off = in_array( $est, array( 'agotado', 'proximamente' ), true );
								$url = $off ? $ev['url'] : ( ! empty( $ev['entradas'] ) ? $ev['entradas'] : $general_url );
								?>
								<a class="calendario__show<?php echo 'agotado' === $est ? ' is-agotado' : ''; ?>" href="<?php echo esc_url( $url ); ?>"<?php echo $off ? '' : ' target="_blank" rel="noopener"'; ?> data-tipo="<?php echo esc_attr( $ev['categoria']['slug'] ); ?>" data-disponible="<?php echo $off ? '0' : '1'; ?>">
									<span class="calendario__show-cat"><?php echo esc_html( $ev['categoria']['label'] ); ?> · <?php echo esc_html( $ev['hora'] ); ?></span>
									<span class="calendario__show-titulo"><?php echo esc_html( $ev['titulo'] ); ?></span>
									<span class="calendario__show-precio"><?php echo esc_html( 'agotado' === $est ? 'Agotado' : $ev['precio'] ); ?></span>
								</a>
							<?php endforeach; ?>
						</div>
					<?php endfor; ?>
					<?php for ( $i = ( $hueco + $dias ) % 7; $i > 0 && $i < 7; $i++ ) : ?>
						<span class="calendario__dia is-vacio" aria-hidden="true"></span>
					<?php endfor; ?>
				</div>
			<?php endforeach; ?>
		</div>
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
