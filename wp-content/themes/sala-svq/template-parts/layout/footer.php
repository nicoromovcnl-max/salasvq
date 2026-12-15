<?php
/**
 * Componente: Footer.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$dir1     = salasvq_option( 'direccion_linea1', 'C. Aniceto Sáenz, 1' );
$dir2     = salasvq_option( 'direccion_linea2', '41003 Sevilla' );
$dir3     = salasvq_option( 'direccion_referencia', 'Junto a la Plaza del Pumarejo' );
$ig       = salasvq_option( 'url_instagram', '#' );
$tiktok   = salasvq_option( 'url_tiktok', '#' );
$spotify  = salasvq_option( 'url_spotify', '#' );
$youtube  = salasvq_option( 'url_youtube', '#' );
$logo     = salasvq_option( 'logo', SALASVQ_URI . '/assets/img/brand/logo-bn.svg' );

$logo_ticketeala = salasvq_option( 'logo_ticketeala' );
$url_ticketeala   = salasvq_option( 'url_ticketeala', 'https://ticketeala.com/' );
$logo_chandrio    = salasvq_option( 'logo_chandrio' );
$url_chandrio     = salasvq_option( 'url_chandrio', '#' );
?>
<footer class="site-footer" data-component="footer">
	<div class="site-footer__top">
		<div class="site-footer__brand">
			<?php if ( $logo ) : ?>
				<img src="<?php echo esc_url( $logo ); ?>" alt="Sala SVQ" class="site-footer__logo-img">
			<?php else : ?>
				<span>SALA</span>
				<span>SVQ</span>
			<?php endif; ?>
		</div>

		<address class="site-footer__address">
			<?php echo esc_html( $dir1 ); ?><br>
			<?php echo esc_html( $dir2 ); ?><br>
			<?php echo esc_html( $dir3 ); ?>
		</address>

		<nav class="site-footer__nav" aria-label="Navegación footer">
			<?php
			if ( has_nav_menu( 'footer' ) ) {
				wp_nav_menu(
					array(
						'theme_location' => 'footer',
						'container'      => false,
						'items_wrap'     => '%3$s',
						'depth'          => 1,
					)
				);
			} else {
				?>
				<a href="<?php echo esc_url( home_url( '/agenda/' ) ); ?>">Agenda</a>
				<a href="<?php echo esc_url( home_url( '/la-sala/' ) ); ?>">La Sala</a>
				<a href="<?php echo esc_url( home_url( '/historico/' ) ); ?>">Histórico</a>
				<a href="<?php echo esc_url( home_url( '/contacto/' ) ); ?>">Contacto</a>
				<?php
			}
			?>
		</nav>

		<div class="site-footer__newsletter">
			<p>Suscríbete a la newsletter</p>
			<form class="newsletter-form" action="/enviar.php" method="post" data-envio>
				<input type="hidden" name="tipo" value="newsletter">
				<input type="text" name="web" class="hp" tabindex="-1" autocomplete="off" aria-hidden="true">
				<label class="sr-only" for="newsletter-email">Tu email</label>
				<input type="email" id="newsletter-email" name="email" placeholder="Tu email" required>
				<button type="submit" aria-label="Suscribirse">
					<svg width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.5"/></svg>
				</button>
				<p class="envio-msg" role="status" hidden></p>
			</form>
		</div>
	</div>

	<div class="site-footer__marcas">
		<div class="site-footer__marca">
			<span class="site-footer__marca-label">Canal oficial de venta de entradas</span>
			<a href="<?php echo esc_url( $url_ticketeala ); ?>" target="_blank" rel="noopener">
				<img src="<?php echo esc_url( $logo_ticketeala ?: SALASVQ_URI . '/assets/img/partners/ticketeala.png' ); ?>" alt="Ticketeala" class="site-footer__marca-logo site-footer__marca-logo--ticketeala" width="600" height="103">
			</a>
		</div>
		<div class="site-footer__marca">
			<span class="site-footer__marca-label">Un espacio de</span>
			<a href="<?php echo esc_url( $url_chandrio ); ?>"<?php echo '#' !== $url_chandrio ? ' target="_blank" rel="noopener"' : ''; ?>>
				<img src="<?php echo esc_url( $logo_chandrio ?: SALASVQ_URI . '/assets/img/partners/chandrio.png' ); ?>" alt="Chandrío Group" class="site-footer__marca-logo site-footer__marca-logo--chandrio" width="600" height="125">
			</a>
		</div>
	</div>

	<div class="site-footer__bottom">
		<p>© <?php echo esc_html( gmdate( 'Y' ) ); ?> Sala SVQ. Todos los derechos reservados.</p>
		<nav class="site-footer__legal" aria-label="Legal">
			<a href="<?php echo esc_url( home_url( '/aviso-legal/' ) ); ?>">Aviso legal</a>
			<a href="<?php echo esc_url( home_url( '/privacidad/' ) ); ?>">Privacidad</a>
			<a href="<?php echo esc_url( home_url( '/cookies/' ) ); ?>">Cookies</a>
			<button type="button" data-cookies-abrir>Configurar cookies</button>
		</nav>

		<?php
		// Solo se muestra cada red si hay una URL real configurada: un icono
		// que enlaza a "#" es peor que no mostrarlo.
		$redes = array(
			'Instagram' => array( 'url' => $ig, 'label' => 'IG' ),
			'TikTok'    => array( 'url' => $tiktok, 'label' => 'TT' ),
			'Spotify'   => array( 'url' => $spotify, 'label' => 'SP' ),
			'YouTube'   => array( 'url' => $youtube, 'label' => 'YT' ),
		);
		$redes_activas = array_filter( $redes, function ( $red ) {
			return ! empty( $red['url'] ) && '#' !== $red['url'];
		} );
		?>
		<?php if ( ! empty( $redes_activas ) ) : ?>
			<div class="site-footer__social">
				<?php foreach ( $redes_activas as $nombre => $red ) : ?>
					<a href="<?php echo esc_url( $red['url'] ); ?>" aria-label="<?php echo esc_attr( $nombre ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $red['label'] ); ?></a>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>

	<div class="site-footer__mascota-runner" aria-hidden="true" style="background-image:url('<?php echo esc_url( SALASVQ_URI . '/assets/img/mascota/rata-walk-sheet.png' ); ?>')"></div>
</footer>

<div class="cookies" data-cookies role="dialog" aria-live="polite" aria-label="Cookies" hidden>
	<p class="cookies__texto">Usamos solo lo imprescindible. El mapa de Google en Contacto instala cookies de terceros: ¿lo cargamos? <a href="<?php echo esc_url( home_url( '/cookies/' ) ); ?>">Más info</a></p>
	<div class="cookies__botones">
		<button type="button" class="cookies__btn" data-cookies-no>Rechazar</button>
		<button type="button" class="cookies__btn cookies__btn--si" data-cookies-si>Aceptar</button>
	</div>
</div>
