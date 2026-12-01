<?php
/**
 * Componente: Mascota (rata SVQ).
 * Detalle decorativo, pequeño, fijo en esquina — no interactivo, no bloquea
 * clics ni lectores de pantalla (aria-hidden). Animación idle en CSS que
 * respeta prefers-reduced-motion (ver main.css).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="mascota" aria-hidden="true">
	<svg class="mascota__svg" viewBox="0 0 120 120" width="100%" height="100%">
		<g class="mascota__tail">
			<path d="M34,78 C10,78 8,56 22,48 C34,41 34,60 24,62" fill="none" stroke="var(--yellow)" stroke-width="9" stroke-linecap="round"/>
			<path d="M34,78 C10,78 8,56 22,48 C34,41 34,60 24,62" fill="none" stroke="#1a1a1a" stroke-width="9" stroke-linecap="round" opacity="0" />
		</g>

		<g class="mascota__body">
			<ellipse cx="62" cy="80" rx="30" ry="24" fill="var(--yellow)" stroke="#1a1a1a" stroke-width="4"/>

			<circle cx="70" cy="46" r="26" fill="var(--yellow)" stroke="#1a1a1a" stroke-width="4"/>

			<ellipse cx="52" cy="24" rx="12" ry="14" fill="var(--yellow)" stroke="#1a1a1a" stroke-width="4"/>
			<ellipse cx="88" cy="24" rx="12" ry="14" fill="var(--yellow)" stroke="#1a1a1a" stroke-width="4"/>

			<g class="mascota__whiskers" stroke="var(--pink)" stroke-width="2.5" stroke-linecap="round">
				<line x1="52" y1="52" x2="28" y2="46"/>
				<line x1="52" y1="57" x2="26" y2="57"/>
				<line x1="52" y1="62" x2="28" y2="68"/>
			</g>

			<ellipse cx="60" cy="60" rx="6" ry="7" fill="#fff" stroke="#1a1a1a" stroke-width="3"/>
			<circle cx="60" cy="61" r="2.2" fill="#1a1a1a" class="mascota__eye"/>

			<ellipse cx="46" cy="64" rx="5" ry="4" fill="#d81a1a" stroke="#1a1a1a" stroke-width="3"/>
		</g>
	</svg>
</div>
