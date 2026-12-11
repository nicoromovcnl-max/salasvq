<?php
/**
 * Barra de filtros compartida (Agenda y Entradas): tipo con contador, mes,
 * "solo con entradas" y selector lista / calendario. JS: initEntradas().
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$items = $args['eventos'] ?? array();
$tipos = array();
$meses = array();
$nombres_mes = array( 'Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre' );
foreach ( $items as $ev ) {
	$slug = $ev['categoria']['slug'];
	if ( ! isset( $tipos[ $slug ] ) ) {
		$tipos[ $slug ] = array( 'label' => $ev['categoria']['label'], 'n' => 0 );
	}
	$tipos[ $slug ]['n']++;
	if ( ! empty( $ev['fecha_iso'] ) ) {
		$meses[ substr( $ev['fecha_iso'], 0, 7 ) ] = true;
	}
}
ksort( $meses );
?>
<div class="explorador" data-entradas-toolbar>
	<div class="explorador__tipos" role="group" aria-label="Filtrar por tipo de show">
		<button type="button" class="explorador__tipo is-active" data-f-tipo="todos">Todo <sup><?php echo count( $items ); ?></sup></button>
		<?php foreach ( $tipos as $slug => $t ) : ?>
			<button type="button" class="explorador__tipo" data-f-tipo="<?php echo esc_attr( $slug ); ?>"><?php echo esc_html( $t['label'] ); ?> <sup><?php echo (int) $t['n']; ?></sup></button>
		<?php endforeach; ?>
	</div>
	<div class="explorador__barra">
		<label class="explorador__mes">
			<span class="sr-only">Mes</span>
			<select data-f-mes>
				<option value="todos">Todos los meses</option>
				<?php foreach ( array_keys( $meses ) as $ym ) : ?>
					<option value="<?php echo esc_attr( $ym ); ?>"><?php echo esc_html( $nombres_mes[ (int) substr( $ym, 5, 2 ) - 1 ] . ' ' . substr( $ym, 0, 4 ) ); ?></option>
				<?php endforeach; ?>
			</select>
		</label>
		<label class="explorador__switch">
			<input type="checkbox" data-f-disponibles>
			<span class="explorador__switch-ui" aria-hidden="true"></span>
			Solo con entradas
		</label>
		<div class="explorador__vista" role="group" aria-label="Vista">
			<button type="button" class="vista-btn is-active" data-vista="lista" aria-pressed="true">
				<svg width="16" height="16" viewBox="0 0 16 16" aria-hidden="true"><path d="M1 3h14M1 8h14M1 13h14" stroke="currentColor" stroke-width="2"/></svg> Lista
			</button>
			<button type="button" class="vista-btn" data-vista="calendario" aria-pressed="false">
				<svg width="16" height="16" viewBox="0 0 16 16" aria-hidden="true"><rect x="1" y="2.5" width="14" height="12" fill="none" stroke="currentColor" stroke-width="2"/><path d="M1 6.5h14M5 1v3M11 1v3" stroke="currentColor" stroke-width="2"/></svg> Calendario
			</button>
		</div>
	</div>
</div>
<p class="entradas-vacio" data-entradas-vacio hidden>No hay shows con esos filtros.</p>
