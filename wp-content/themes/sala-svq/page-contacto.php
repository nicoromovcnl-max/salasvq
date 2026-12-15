<?php
/**
 * Template Name: Contacto
 */

get_header();

$direccion  = salasvq_option( 'direccion_linea1', 'C. Aniceto Sáenz, 1' );
$direccion2 = salasvq_option( 'direccion_linea2', '41003 Sevilla' );
$referencia = salasvq_option( 'direccion_referencia', 'Junto a la Plaza del Pumarejo' );
$maps_query = rawurlencode( $direccion . ', ' . $direccion2 );
?>

<section class="page-hero">
	<div class="page-hero__inner">
		<p class="page-hero__kicker">Sevilla · Pumarejo</p>
		<h1 class="page-hero__titular">Contacto</h1>
		<p class="page-hero__texto">Dudas sobre un show, alquilar la sala, prensa o una propuesta artística. Te leemos.</p>
	</div>
</section>

<section class="contacto-info">
	<dl class="contacto-info__datos">
		<div><dt>Dirección</dt><dd><?php echo esc_html( $direccion ); ?>, <?php echo esc_html( $direccion2 ); ?><span><?php echo esc_html( $referencia ); ?></span></dd></div>
		<div><dt>Email</dt><dd><a href="mailto:<?php echo esc_attr( salasvq_option( 'email', 'info@lasalasvq.com' ) ); ?>"><?php echo esc_html( salasvq_option( 'email', 'info@lasalasvq.com' ) ); ?></a><span>Respondemos en menos de 48 h laborables.</span></dd></div>
		<div><dt>Horario</dt><dd>Según programación<span><a href="<?php echo esc_url( home_url( '/agenda/' ) ); ?>">Ver la agenda &rarr;</a></span></dd></div>
	</dl>
<div class="contacto-mapa" id="como-llegar">
	<div class="contacto-mapa__frame">
		<div class="contacto-mapa__aviso" data-cookies-aviso><p>El mapa de Google usa cookies de terceros.</p><button type="button" class="btn btn--outline" data-cookies-si>Aceptar y ver mapa</button></div>
		<iframe
			data-cookies-src="https://www.google.com/maps?q=<?php echo esc_attr( $maps_query ); ?>&output=embed"
			width="100%" height="100%" style="border:0;filter:grayscale(1) contrast(1.15);" loading="lazy"
			referrerpolicy="no-referrer-when-downgrade" title="Mapa Sala SVQ"></iframe>
	</div>
	<div class="contacto-mapa__llegar">
		<p class="contacto-mapa__titulo">Cómo llegar</p>
		<ul class="contacto-mapa__lista">
			<li><strong>A pie</strong> — A 10 min de la Alameda de Hércules y 15 min del centro.</li>
			<li><strong>Autobús</strong> — Líneas C3, C4, 27 (parada Plaza del Pumarejo).</li>
			<li><strong>En bici</strong> — Aparcamiento de bicicletas en la propia plaza.</li>
			<li><strong>En coche</strong> — Aparcamiento público a 5 min andando.</li>
		</ul>
		<a class="btn btn--outline" href="https://www.google.com/maps?q=<?php echo esc_attr( $maps_query ); ?>" target="_blank" rel="noopener">
			<span>Abrir en Google Maps</span>
			<svg width="18" height="18" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path d="M3 9h11M10 4l5 5-5 5" stroke="currentColor" stroke-width="1.6"/></svg>
		</a>
	</div>
</div>
</section>

<section class="band band--light contacto-form-band">
	<div class="band__inner contacto-form">
		<div class="contacto-form__intro">
			<p class="band__label">Escríbenos</p>
			<h2 class="band__titular">¿Hablamos?</h2>
			<p class="contacto-form__texto">Dudas sobre un show, alquilar la sala, prensa o una propuesta artística. Contestamos en menos de 48&nbsp;h laborables.</p>
			<ul class="contacto-form__atajos">
				<li><span>¿Problema con una entrada?</span> Indica el show y el email de compra.</li>
				<li><span>¿Alquiler?</span> Cuéntanos fecha y cuántas personas esperas y te pasamos presupuesto.</li>
			</ul>
		</div>

		<form class="cform" action="/enviar.php" method="post" novalidate data-cform>
			<input type="hidden" name="tipo" value="contacto">
			<input type="text" name="web" class="hp" tabindex="-1" autocomplete="off" aria-hidden="true">
			<fieldset class="cform__asunto">
				<legend class="cform__label">¿Sobre qué nos escribes?</legend>
				<div class="cform__pills">
					<?php
					$asuntos = array(
						'general'      => 'Consulta general',
						'entradas'     => 'Entradas',
						'alquiler'     => 'Alquiler de la sala',
						'colaboracion' => 'Propuesta artística',
						'prensa'       => 'Prensa',
					);
					$i = 0;
					foreach ( $asuntos as $val => $txt ) :
						?>
						<label class="cform__pill"><input type="radio" name="asunto" value="<?php echo esc_attr( $val ); ?>"<?php echo 0 === $i++ ? ' checked' : ''; ?>><span><?php echo esc_html( $txt ); ?></span></label>
					<?php endforeach; ?>
				</div>
			</fieldset>

			<div class="cform__fila">
				<div class="cform__campo">
					<label class="cform__label" for="c-nombre">Nombre</label>
					<input type="text" id="c-nombre" name="nombre" autocomplete="name" required>
					<span class="cform__error">Dinos cómo te llamas.</span>
				</div>
				<div class="cform__campo">
					<label class="cform__label" for="c-email">Email</label>
					<input type="email" id="c-email" name="email" autocomplete="email" required>
					<span class="cform__error">Necesitamos un email válido para responderte.</span>
				</div>
			</div>

			<div class="cform__fila cform__extra" data-solo="alquiler" hidden>
				<div class="cform__campo">
					<label class="cform__label" for="c-fecha">Fecha que te interesa</label>
					<input type="date" id="c-fecha" name="fecha">
				</div>
				<div class="cform__campo">
					<label class="cform__label" for="c-aforo">Personas aprox.</label>
					<input type="number" id="c-aforo" name="aforo" min="1" inputmode="numeric">
				</div>
			</div>

			<div class="cform__fila cform__extra" data-solo="entradas" hidden>
				<div class="cform__campo">
					<label class="cform__label" for="c-show">¿Qué show?</label>
					<input type="text" id="c-show" name="show">
				</div>
			</div>

			<div class="cform__campo">
				<label class="cform__label" for="c-mensaje">Mensaje <span class="cform__contador" data-contador>0 / 1000</span></label>
				<textarea id="c-mensaje" name="mensaje" rows="5" maxlength="1000" required></textarea>
				<span class="cform__error">Escribe al menos unas palabras.</span>
			</div>

			<label class="cform__privacidad">
				<input type="checkbox" name="privacidad" required>
				<span>He leído y acepto la <a href="<?php echo esc_url( home_url( '/privacidad/' ) ); ?>" target="_blank">política de privacidad</a>.</span>
			</label>
			<span class="cform__error cform__error--priv">Tienes que aceptar la política de privacidad.</span>

			<div class="cform__pie">
				<button type="submit" class="cform__enviar">Enviar mensaje <span aria-hidden="true">&rarr;</span></button>
				<p class="cform__alt">o directamente a <a href="mailto:<?php echo esc_attr( salasvq_option( 'email', 'info@lasalasvq.com' ) ); ?>"><?php echo esc_html( salasvq_option( 'email', 'info@lasalasvq.com' ) ); ?></a></p>
			</div>
			<p class="cform__ok" role="status" hidden></p>
		</form>
	</div>
</section>

<section class="section contacto-faq">
	<h2 class="section__titular section__titular--tight"><span>PREGUNTAS</span><span>FRECUENTES</span></h2>
	<div class="faq-list">
		<details class="faq-item">
			<summary>¿Cómo puedo comprar entradas?</summary>
			<p>Desde la ficha de cada evento en la <a href="/agenda/">agenda</a>, o directamente en taquilla el día del show si quedan disponibles.</p>
		</details>
		<details class="faq-item">
			<summary>¿Se puede reservar la sala para un evento privado?</summary>
			<p>Sí — mira la sección <a href="/la-sala/#alquila-la-sala">Alquila la sala</a> más arriba y escríbenos contándonos qué necesitas.</p>
		</details>
		<details class="faq-item">
			<summary>¿Hay acceso para personas con movilidad reducida?</summary>
			<p>Sí, la sala es accesible desde la entrada principal, sin escalones. Escríbenos si necesitas más información concreta.</p>
		</details>
	</div>
</section>

<?php get_footer(); ?>
