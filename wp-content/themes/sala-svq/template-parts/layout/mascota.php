<?php
/**
 * Componente: Mascota (rata SVQ) — la que cae con paraguas.
 * Detalle decorativo, no interactivo, no bloquea clics ni lectores de
 * pantalla (aria-hidden). Cae desde arriba de la pantalla de vez en cuando
 * (ver @keyframes mascota-fall en main.css); respeta prefers-reduced-motion.
 * La rata que corre por el footer vive en template-parts/layout/footer.php,
 * recortada al ancho del footer en vez de a toda la pantalla.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<img class="mascota-faller" src="<?php echo esc_url( SALASVQ_URI . '/assets/img/mascota/rata-paraguas.png' ); ?>" alt="" aria-hidden="true" loading="lazy">
