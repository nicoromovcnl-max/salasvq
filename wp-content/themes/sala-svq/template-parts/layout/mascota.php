<?php
/**
 * Componente: Mascota (rata SVQ) — la que cae con paraguas.
 * 4 frames dibujados (péndulo: recta, inclinada, recta, inclinada al otro
 * lado; sin girarse), alineados por su centro de masa y encadenados con un
 * fundido corto para que no haya cortes secos. Decorativo: aria-hidden.
 * Respeta prefers-reduced-motion (ver main.css).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="mascota-faller" aria-hidden="true">
	<div class="mascota-faller__rig">
		<?php for ( $i = 1; $i <= 4; $i++ ) : ?>
			<img class="mascota-faller__frame" style="--i:<?php echo (int) ( $i - 1 ); ?>" src="<?php echo esc_url( SALASVQ_URI . '/assets/img/mascota/rata-paraguas-' . $i . '.png' ); ?>" alt="">
		<?php endfor; ?>
	</div>
</div>
