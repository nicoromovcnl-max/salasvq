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
<svg width="0" height="0" style="position:absolute" aria-hidden="true" focusable="false">
	<filter id="rata-motion-blur" x="-20%" y="-60%" width="140%" height="220%">
		<feGaussianBlur in="SourceGraphic" stdDeviation="0 14" result="estela"/>
		<feOffset in="estela" dy="-18" result="estelaArriba"/>
		<feColorMatrix in="estelaArriba" type="matrix" values="1 0 0 0 0  0 1 0 0 0  0 0 1 0 0  0 0 0 .55 0" result="estelaSuave"/>
		<feGaussianBlur in="SourceGraphic" stdDeviation="0 2.5" result="cuerpo"/>
		<feMerge><feMergeNode in="estelaSuave"/><feMergeNode in="cuerpo"/></feMerge>
	</filter>
</svg>
