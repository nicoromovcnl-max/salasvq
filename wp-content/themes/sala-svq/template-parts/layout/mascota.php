<?php
/**
 * Componente: Mascota (rata SVQ) — la que cae con paraguas.
 * Sprite de 5 frames (balanceo de péndulo) que cae de vez en cuando desde
 * arriba de la pantalla. Decorativo: aria-hidden, sin clics. Respeta
 * prefers-reduced-motion (ver main.css). La que anda vive en el footer.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="mascota-faller" aria-hidden="true" style="background-image:url('<?php echo esc_url( SALASVQ_URI . '/assets/img/mascota/rata-paraguas-sheet.png' ); ?>')"></div>
