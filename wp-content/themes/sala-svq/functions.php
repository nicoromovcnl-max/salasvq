<?php
/**
 * Sala SVQ theme bootstrap.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SALASVQ_VERSION', '0.1.0' );
define( 'SALASVQ_DIR', get_template_directory() );
define( 'SALASVQ_URI', get_template_directory_uri() );

require SALASVQ_DIR . '/inc/setup.php';
require SALASVQ_DIR . '/inc/helpers.php';
require SALASVQ_DIR . '/inc/cpt-evento.php';
require SALASVQ_DIR . '/inc/acf-fields.php';
require SALASVQ_DIR . '/inc/acf-options.php';
require SALASVQ_DIR . '/inc/section-router.php';

/**
 * La web no tiene secciones por categoría: /impro/, /musica/… llevan a la
 * agenda ya filtrada por ese tipo de show.
 */
add_action(
	'template_redirect',
	function () {
		if ( is_tax( 'categoria_evento' ) ) {
			$term = get_queried_object();
			wp_safe_redirect( add_query_arg( 'cat', $term->slug, home_url( '/agenda/' ) ), 301 );
			exit;
		}
	}
);
