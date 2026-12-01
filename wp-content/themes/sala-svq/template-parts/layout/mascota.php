<?php
/**
 * Componente: Mascota (rata SVQ) — la que cae con paraguas.
 * Una sola pose con balanceo de péndulo continuo (pivotando en la punta
 * del paraguas) mientras desciende: el contenedor exterior baja, la imagen
 * interior se balancea. Decorativo: aria-hidden, sin clics. Respeta
 * prefers-reduced-motion (ver main.css).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="mascota-faller" aria-hidden="true">
	<img class="mascota-faller__rata" src="<?php echo esc_url( SALASVQ_URI . '/assets/img/mascota/rata-paraguas.png' ); ?>" alt="">
</div>
