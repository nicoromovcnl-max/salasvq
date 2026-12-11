<?php
/**
 * Componente: Mascota (rata SVQ) — la que cae con paraguas.
 * Sprite de 12 frames (balanceo de péndulo con cambios pequeños entre
 * frames) mientras desciende de vez en cuando. Decorativo: aria-hidden.
 * Respeta prefers-reduced-motion (ver main.css).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="mascota-faller" aria-hidden="true">
	<div class="mascota-faller__sprite" style="background-image:url('<?php echo esc_url( SALASVQ_URI . '/assets/img/mascota/rata-paraguas-sheet.png' ); ?>')"></div>
</div>
