<?php
/**
 * Vista calendario compartida (Agenda y Entradas). Una rejilla por mes con
 * shows; JS (initEntradas) muestra un mes cada vez.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$items       = $args['eventos'] ?? array();
$general_url = $args['general_url'] ?? '#';
$nombres_mes = array( 'Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre' );
$meses_presentes = array();
foreach ( $items as $ev ) {
	if ( ! empty( $ev['fecha_iso'] ) ) {
		$meses_presentes[ substr( $ev['fecha_iso'], 0, 7 ) ] = true;
	}
}
ksort( $meses_presentes );
?>
<?php
// Vista calendario: una rejilla por mes con shows; JS muestra uno a la vez.
		$por_dia = array();
		foreach ( $items as $ev ) {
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
