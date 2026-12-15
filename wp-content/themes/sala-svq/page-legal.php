<?php
/**
 * Template Name: Legal
 * Páginas legales: /aviso-legal/, /privacidad/, /cookies/.
 * El texto vive en template-parts/legal/<slug>.php. Los datos del titular
 * se rellenan en salasvq_legal(): mientras falten, se ven marcados.
 */
get_header();
$slug   = get_post_field( 'post_name', get_queried_object_id() );
$titulos = array(
	'aviso-legal' => 'Aviso legal',
	'privacidad'  => 'Política de privacidad',
	'cookies'     => 'Política de cookies',
);
?>
<section class="page-hero">
	<div class="page-hero__inner">
		<p class="page-hero__kicker">Información legal</p>
		<h1 class="page-hero__titular page-hero__titular--sm"><?php echo esc_html( $titulos[ $slug ] ?? get_the_title() ); ?></h1>
		<p class="page-hero__texto">Última actualización: <?php echo esc_html( salasvq_legal( 'fecha' ) ); ?></p>
	</div>
</section>
<section class="legal">
	<nav class="legal__nav" aria-label="Páginas legales">
		<?php foreach ( $titulos as $s => $t ) : ?>
			<a href="<?php echo esc_url( home_url( '/' . $s . '/' ) ); ?>"<?php echo $s === $slug ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $t ); ?></a>
		<?php endforeach; ?>
	</nav>
	<div class="legal__texto">
		<?php get_template_part( 'template-parts/legal/' . sanitize_file_name( $slug ) ); ?>
	</div>
</section>
<?php get_footer(); ?>
