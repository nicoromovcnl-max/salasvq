<?php
/**
 * "Más fechas en camino": captación de email cuando hay pocos shows.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<aside class="avisame">
	<div class="avisame__texto">
		<p class="avisame__kicker">Más fechas en camino</p>
		<p class="avisame__titular">Que no se te escape<br>el próximo show</p>
		<p class="avisame__sub">Te escribimos solo cuando salgan entradas nuevas. Nada de spam.</p>
	</div>
	<form class="avisame__form" action="/enviar.php" method="post" data-envio>
		<input type="hidden" name="tipo" value="avisame">
		<input type="text" name="web" class="hp" tabindex="-1" autocomplete="off" aria-hidden="true">
		<label class="sr-only" for="avisame-email-<?php echo esc_attr( wp_unique_id() ); ?>">Tu email</label>
		<input type="email" name="email" placeholder="tu@email.com" required>
		<button type="submit">Avísame <span aria-hidden="true">&rarr;</span></button>
		<p class="envio-msg" role="status" hidden></p>
	</form>
</aside>
