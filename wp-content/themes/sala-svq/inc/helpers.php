<?php
/**
 * Helpers: acceso a datos de eventos (WP real o demo mock), formateo.
 *
 * Toda la capa visual (template-parts) consume estas funciones, nunca
 * WP_Query ni ACF directamente. Así, cuando el contenido real esté
 * cargado en WordPress, las plantillas no cambian.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Fotografía demo por slug: si existe un adjunto real en la biblioteca de
 * medios con ese slug (importado durante la puesta en marcha del sitio),
 * lo usa; si no, cae a la ilustración SVG generada del theme. Así las
 * plantillas de contenido fijo (La Sala, etc.) pueden pedir "una foto de
 * X" sin acoplarse a si hoy existe una foto real o solo el placeholder.
 */
function salasvq_demo_photo( $slug, $fallback_svg ) {
	$attachments = get_posts(
		array(
			'name'           => $slug,
			'post_type'      => 'attachment',
			'post_status'    => 'inherit',
			'posts_per_page' => 1,
		)
	);
	if ( ! empty( $attachments ) ) {
		return wp_get_attachment_url( $attachments[0]->ID );
	}
	return SALASVQ_URI . '/assets/img/demo/' . $fallback_svg;
}

/**
 * Categorías demo (label + color) usadas si aún no existen términos reales.
 */
function salasvq_demo_categorias() {
	return array(
		array(
			'slug'        => 'musica',
			'label'       => 'Música',
			'color'       => 'yellow',
			'descripcion' => 'Conciertos en directo, bandas emergentes y artistas consagrados sobre el escenario de Sala SVQ.',
			'imagen'      => salasvq_demo_photo( 'concert-crowd-1', 'cat-musica.svg' ),
		),
		array(
			'slug'        => 'humor',
			'label'       => 'Humor',
			'color'       => 'pink',
			'descripcion' => 'Monólogos y stand-up de la escena sevillana y nacional, en formato íntimo.',
			'imagen'      => salasvq_demo_photo( 'standup-mic-1', 'cat-humor.svg' ),
		),
		array(
			'slug'        => 'escena',
			'label'       => 'Escena',
			'color'       => 'black',
			'descripcion' => 'Teatro contemporáneo, performance e improvisación fuera de los circuitos convencionales.',
			'imagen'      => salasvq_demo_photo( 'bar-interior-1', 'cat-escena.svg' ),
		),
		array(
			'slug'        => 'sesiones',
			'label'       => 'Sesiones',
			'color'       => 'yellow',
			'descripcion' => 'Vinilos, DJs y noches de club dentro de la sala.',
			'imagen'      => salasvq_demo_photo( 'vinyl-shelf-1', 'cat-sesiones.svg' ),
		),
	);
}

/**
 * Eventos demo. SOLO PLACEHOLDER — nunca presentar como programación real.
 */
/**
 * Eventos reales de La Sala publicados en Ticketeala (canal oficial).
 * Copia local hasta que se den de alta como CPT evento en WordPress.
 */
function salasvq_ticketeala_eventos() {
	$lista = array(
		array(
			'id'        => 'tk-tu-decides',
			'titulo'    => 'Tu decides',
			'subtitulo' => 'Dos cómicos y el vídeo viral definitivo',
			'categoria' => array( 'slug' => 'humor', 'label' => 'Comedia', 'color' => 'pink' ),
			'fecha_iso' => '2026-12-26',
			'hora'      => '19:00 h',
			'precio'    => '10 €',
			'estado'    => 'Entradas disponibles',
			'imagen'    => SALASVQ_URI . '/assets/img/carteles/tu-decides.jpg',
			'url'       => 'https://ticketeala.com/eventos/tu-decides/',
			'entradas'  => 'https://ticketeala.com/eventos/tu-decides/',
		),
		array(
			'id'        => 'tk-equiliquando',
			'titulo'    => 'Equiliquando',
			'subtitulo' => 'Magia & humor',
			'categoria' => array( 'slug' => 'humor', 'label' => 'Comedia', 'color' => 'pink' ),
			'fecha_iso' => '2026-12-04',
			'hora'      => '21:00 h',
			'precio'    => '10 €',
			'estado'    => 'Celebrado',
			'imagen'    => SALASVQ_URI . '/assets/img/carteles/equiliquando.jpg',
			'url'       => 'https://ticketeala.com/eventos/equiliquando-%c2%b7-magia-humor/',
			'entradas'  => 'https://ticketeala.com/eventos/equiliquando-%c2%b7-magia-humor/',
		),
		array( 'id' => 'tk-birra', 'titulo' => 'El Sentido de la Birra', 'subtitulo' => 'Ricardo Moya · entrevistas en directo', 'categoria' => array( 'slug' => 'humor', 'label' => 'Comedia', 'color' => 'pink' ), 'fecha_iso' => '2026-12-11', 'hora' => '21:00 h', 'precio' => '20 €', 'estado' => 'Entradas disponibles', 'imagen' => SALASVQ_URI . '/assets/img/carteles/birra.png', 'url' => 'https://ticketeala.com/eventos/el-sentido-de-la-birra-ricardo-moya-2/', 'entradas' => 'https://ticketeala.com/eventos/el-sentido-de-la-birra-ricardo-moya-2/', 'lugar' => 'Teatro Távora' ),
		array( 'id' => 'tk-cuentame', 'titulo' => 'Cuéntame tus mierdas', 'subtitulo' => 'Monólogo e improvisación', 'categoria' => array( 'slug' => 'humor', 'label' => 'Comedia', 'color' => 'pink' ), 'fecha_iso' => '2027-01-22', 'hora' => '20:30 h', 'precio' => '12 €', 'estado' => 'Entradas disponibles', 'imagen' => SALASVQ_URI . '/assets/img/carteles/cuentame.jpg', 'url' => 'https://ticketeala.com/eventos/cuentame-tus-mierdas/', 'entradas' => 'https://ticketeala.com/eventos/cuentame-tus-mierdas/', 'lugar' => 'Teatro La Bohemia' ),
		array( 'id' => 'tk-improv-1', 'titulo' => 'IMPROV · La Tetera Impro', 'subtitulo' => 'Impro teatral por estilos y desafíos', 'categoria' => array( 'slug' => 'impro', 'label' => 'Teatro', 'color' => 'pink' ), 'fecha_iso' => '2027-01-24', 'hora' => '19:00 h', 'precio' => '15 €', 'estado' => 'Entradas disponibles', 'imagen' => SALASVQ_URI . '/assets/img/carteles/improv.png', 'url' => 'https://ticketeala.com/eventos/improv-%c2%b7-la-tetera-impro/', 'entradas' => 'https://ticketeala.com/eventos/improv-%c2%b7-la-tetera-impro/', 'lugar' => 'Teatro La Bohemia' ),
		array( 'id' => 'tk-sombrero', 'titulo' => 'Sombrero de Tres Picos', 'subtitulo' => 'Un ballet a dos voces · Cía. Las Hermanas', 'categoria' => array( 'slug' => 'escena', 'label' => 'Teatro', 'color' => 'pink' ), 'fecha_iso' => '2027-02-12', 'hora' => '20:00 h', 'precio' => '18 €', 'estado' => 'Entradas disponibles', 'imagen' => SALASVQ_URI . '/assets/img/carteles/sombrero.jpg', 'url' => 'https://ticketeala.com/eventos/sombrero-de-tres-picos/', 'entradas' => 'https://ticketeala.com/eventos/sombrero-de-tres-picos/', 'lugar' => 'Teatro La Bohemia' ),
		array( 'id' => 'tk-improv-2', 'titulo' => 'IMPROV · La Tetera Impro', 'subtitulo' => 'Edición de febrero', 'categoria' => array( 'slug' => 'impro', 'label' => 'Teatro', 'color' => 'pink' ), 'fecha_iso' => '2027-02-21', 'hora' => '19:00 h', 'precio' => '15 €', 'estado' => 'Entradas disponibles', 'imagen' => SALASVQ_URI . '/assets/img/carteles/improv.png', 'url' => 'https://ticketeala.com/eventos/improv-%c2%b7-la-tetera-impro-2/', 'entradas' => 'https://ticketeala.com/eventos/improv-%c2%b7-la-tetera-impro-2/', 'lugar' => 'Teatro La Bohemia' ),
		array( 'id' => 'tk-improv-3', 'titulo' => 'IMPROV · La Tetera Impro', 'subtitulo' => 'Edición de marzo', 'categoria' => array( 'slug' => 'impro', 'label' => 'Teatro', 'color' => 'pink' ), 'fecha_iso' => '2027-03-14', 'hora' => '19:00 h', 'precio' => '15 €', 'estado' => 'Entradas disponibles', 'imagen' => SALASVQ_URI . '/assets/img/carteles/improv.png', 'url' => 'https://ticketeala.com/eventos/improv-%c2%b7-la-tetera-impro-3/', 'entradas' => 'https://ticketeala.com/eventos/improv-%c2%b7-la-tetera-impro-3/', 'lugar' => 'Teatro La Bohemia' ),
		array( 'id' => 'tk-improv-4', 'titulo' => 'IMPROV · La Tetera Impro', 'subtitulo' => 'Edición de mayo', 'categoria' => array( 'slug' => 'impro', 'label' => 'Teatro', 'color' => 'pink' ), 'fecha_iso' => '2027-05-16', 'hora' => '19:00 h', 'precio' => '15 €', 'estado' => 'Entradas disponibles', 'imagen' => SALASVQ_URI . '/assets/img/carteles/improv.png', 'url' => 'https://ticketeala.com/eventos/improv-%c2%b7-la-tetera-impro-4/', 'entradas' => 'https://ticketeala.com/eventos/improv-%c2%b7-la-tetera-impro-4/', 'lugar' => 'Teatro La Bohemia' ),
		array( 'id' => 'tk-improv-5', 'titulo' => 'IMPROV · La Tetera Impro', 'subtitulo' => 'Edición de junio', 'categoria' => array( 'slug' => 'impro', 'label' => 'Teatro', 'color' => 'pink' ), 'fecha_iso' => '2027-06-06', 'hora' => '19:00 h', 'precio' => '15 €', 'estado' => 'Entradas disponibles', 'imagen' => SALASVQ_URI . '/assets/img/carteles/improv.png', 'url' => 'https://ticketeala.com/eventos/improv-%c2%b7-la-tetera-impro-5/', 'entradas' => 'https://ticketeala.com/eventos/improv-%c2%b7-la-tetera-impro-5/', 'lugar' => 'Teatro La Bohemia' ),
	);
	$meses = array( 'ENE', 'FEB', 'MAR', 'ABR', 'MAY', 'JUN', 'JUL', 'AGO', 'SEP', 'OCT', 'NOV', 'DIC' );
	foreach ( $lista as &$ev ) {
		$ev['fecha_dia'] = substr( $ev['fecha_iso'], 8, 2 );
		$ev['fecha_mes'] = $meses[ (int) substr( $ev['fecha_iso'], 5, 2 ) - 1 ];
	}
	unset( $ev );
	usort( $lista, function ( $a, $b ) { return strcmp( $a['fecha_iso'], $b['fecha_iso'] ); } );
	return $lista;
}

function salasvq_demo_eventos( $pasados = false ) {
	$lista = array(
		array(
			'id'         => 'demo-1',
			'offset'     => 6,
			'titulo'     => 'Los Estanques',
			'subtitulo'  => 'Concierto especial',
			'categoria'  => array( 'slug' => 'musica', 'label' => 'Música', 'color' => 'yellow' ),
			'fecha_dia'  => '17',
			'fecha_mes'  => 'OCT',
			'hora'       => '21:00 h',
			'precio'     => '16 €',
			'estado'     => 'Entradas disponibles',
			'imagen'     => salasvq_demo_photo( 'singer-portrait-1', 'evento-1.svg' ),
			'url'        => '#',
		),
		array(
			'id'         => 'demo-2',
			'offset'     => 13,
			'titulo'     => 'Galder Varas',
			'subtitulo'  => 'Nuevo show',
			'categoria'  => array( 'slug' => 'humor', 'label' => 'Humor', 'color' => 'pink' ),
			'fecha_dia'  => '25',
			'fecha_mes'  => 'OCT',
			'hora'       => '20:30 h',
			'precio'     => '18 €',
			'estado'     => 'Entradas disponibles',
			'imagen'     => salasvq_demo_photo( 'bar-interior-1', 'evento-2.svg' ),
			'url'        => '#',
		),
		array(
			'id'         => 'demo-3',
			'offset'     => 20,
			'titulo'     => 'Club SVQ',
			'subtitulo'  => 'Vinilos toda la noche',
			'categoria'  => array( 'slug' => 'sesiones', 'label' => 'Sesiones', 'color' => 'yellow' ),
			'fecha_dia'  => '08',
			'fecha_mes'  => 'NOV',
			'hora'       => '23:00 h',
			'precio'     => '10 €',
			'estado'     => 'Últimas entradas',
			'imagen'     => salasvq_demo_photo( 'vinyl-shelf-1', 'evento-3.svg' ),
			'url'        => '#',
		),
		array(
			'id'         => 'demo-4',
			'offset'     => 27,
			'titulo'     => 'Impro Sevilla',
			'subtitulo'  => 'Historias que no existían',
			'categoria'  => array( 'slug' => 'impro', 'label' => 'Impro', 'color' => 'black' ),
			'fecha_dia'  => '16',
			'fecha_mes'  => 'NOV',
			'hora'       => '20:30 h',
			'precio'     => '12 €',
			'estado'     => 'Entradas disponibles',
			'imagen'     => salasvq_demo_photo( 'headphones-1', 'evento-4.svg' ),
			'url'        => '#',
		),
		array(
			'id'         => 'demo-5',
			'offset'     => 34,
			'titulo'     => 'Ruido Local',
			'subtitulo'  => 'Bandas emergentes de Sevilla',
			'categoria'  => array( 'slug' => 'musica', 'label' => 'Música', 'color' => 'yellow' ),
			'fecha_dia'  => '29',
			'fecha_mes'  => 'NOV',
			'hora'       => '21:00 h',
			'precio'     => '10 €',
			'estado'     => 'Agotado',
			'imagen'     => salasvq_demo_photo( 'concert-crowd-1', 'evento-5.svg' ),
			'url'        => '#',
		),
		array(
			'id'         => 'demo-6',
			'offset'     => 41,
			'titulo'     => 'La Tangente',
			'subtitulo'  => 'Performance en vivo',
			'categoria'  => array( 'slug' => 'escena', 'label' => 'Escena', 'color' => 'black' ),
			'fecha_dia'  => '13',
			'fecha_mes'  => 'DIC',
			'hora'       => '20:30 h',
			'precio'     => '14 €',
			'estado'     => 'Próximamente',
			'imagen'     => salasvq_demo_photo( 'bar-interior-1', 'evento-6.svg' ),
			'url'        => '#',
		),
		array(
			'id' => 'demo-7', 'offset' => 48, 'titulo' => 'Noche de Micro Abierto', 'subtitulo' => 'Cómicos nuevos, cinco minutos cada uno',
			'categoria' => array( 'slug' => 'humor', 'label' => 'Humor', 'color' => 'pink' ),
			'hora' => '21:30 h', 'precio' => '6 €', 'estado' => 'Entradas disponibles',
			'imagen' => salasvq_demo_photo( 'standup-mic-1', 'evento-2.svg' ), 'url' => '#',
		),
		array(
			'id' => 'demo-8', 'offset' => 55, 'titulo' => 'Trío Alameda', 'subtitulo' => 'Jazz en formato íntimo',
			'categoria' => array( 'slug' => 'musica', 'label' => 'Música', 'color' => 'yellow' ),
			'hora' => '21:00 h', 'precio' => '15 €', 'estado' => 'Entradas disponibles',
			'imagen' => salasvq_demo_photo( 'concert-crowd-1', 'evento-1.svg' ), 'url' => '#',
		),
	);

	// Histórico de ejemplo: fechas ya pasadas, claramente marcadas como demo.
	if ( $pasados ) {
		$lista = array(
			array( 'id' => 'demo-p1', 'offset' => -9, 'titulo' => 'Maryland', 'subtitulo' => 'Gira de presentación', 'categoria' => array( 'slug' => 'musica', 'label' => 'Música', 'color' => 'yellow' ), 'hora' => '21:00 h', 'precio' => '14 €', 'estado' => 'Celebrado', 'imagen' => salasvq_demo_photo( 'concert-crowd-1', 'evento-1.svg' ), 'url' => '#' ),
			array( 'id' => 'demo-p2', 'offset' => -16, 'titulo' => 'Impro Sevilla', 'subtitulo' => 'Especial invierno', 'categoria' => array( 'slug' => 'impro', 'label' => 'Impro', 'color' => 'black' ), 'hora' => '20:30 h', 'precio' => '12 €', 'estado' => 'Celebrado', 'imagen' => salasvq_demo_photo( 'headphones-1', 'evento-4.svg' ), 'url' => '#' ),
			array( 'id' => 'demo-p3', 'offset' => -23, 'titulo' => 'Club SVQ', 'subtitulo' => 'Aniversario', 'categoria' => array( 'slug' => 'sesiones', 'label' => 'Sesiones', 'color' => 'yellow' ), 'hora' => '23:00 h', 'precio' => '10 €', 'estado' => 'Celebrado', 'imagen' => salasvq_demo_photo( 'vinyl-shelf-1', 'evento-3.svg' ), 'url' => '#' ),
			array( 'id' => 'demo-p4', 'offset' => -37, 'titulo' => 'Galder Varas', 'subtitulo' => 'Work in progress', 'categoria' => array( 'slug' => 'humor', 'label' => 'Humor', 'color' => 'pink' ), 'hora' => '20:30 h', 'precio' => '16 €', 'estado' => 'Celebrado', 'imagen' => salasvq_demo_photo( 'standup-mic-1', 'evento-2.svg' ), 'url' => '#' ),
			array( 'id' => 'demo-p5', 'offset' => -52, 'titulo' => 'Los Estanques', 'subtitulo' => '', 'categoria' => array( 'slug' => 'musica', 'label' => 'Música', 'color' => 'grey' ), 'hora' => '', 'precio' => '', 'estado' => 'Celebrado', 'imagen' => salasvq_demo_photo( 'singer-portrait-1', 'evento-1.svg' ), 'url' => '#' ),
			array( 'id' => 'demo-p6', 'offset' => -66, 'titulo' => 'Noche de Micro Abierto', 'subtitulo' => '', 'categoria' => array( 'slug' => 'humor', 'label' => 'Humor', 'color' => 'grey' ), 'hora' => '', 'precio' => '', 'estado' => 'Celebrado', 'imagen' => salasvq_demo_photo( 'standup-mic-1', 'evento-1.svg' ), 'url' => '#' ),
			array( 'id' => 'demo-p7', 'offset' => -80, 'titulo' => 'La Tangente', 'subtitulo' => '', 'categoria' => array( 'slug' => 'escena', 'label' => 'Escena', 'color' => 'grey' ), 'hora' => '', 'precio' => '', 'estado' => 'Celebrado', 'imagen' => salasvq_demo_photo( 'bar-interior-1', 'evento-1.svg' ), 'url' => '#' ),
			array( 'id' => 'demo-p8', 'offset' => -95, 'titulo' => 'Ruido Local', 'subtitulo' => '', 'categoria' => array( 'slug' => 'musica', 'label' => 'Música', 'color' => 'grey' ), 'hora' => '', 'precio' => '', 'estado' => 'Celebrado', 'imagen' => salasvq_demo_photo( 'concert-crowd-1', 'evento-1.svg' ), 'url' => '#' ),
			array( 'id' => 'demo-p9', 'offset' => -120, 'titulo' => 'Impro Sevilla', 'subtitulo' => '', 'categoria' => array( 'slug' => 'impro', 'label' => 'Impro', 'color' => 'grey' ), 'hora' => '', 'precio' => '', 'estado' => 'Celebrado', 'imagen' => salasvq_demo_photo( 'headphones-1', 'evento-1.svg' ), 'url' => '#' ),
			array( 'id' => 'demo-p10', 'offset' => -150, 'titulo' => 'Club SVQ', 'subtitulo' => '', 'categoria' => array( 'slug' => 'sesiones', 'label' => 'Sesiones', 'color' => 'grey' ), 'hora' => '', 'precio' => '', 'estado' => 'Celebrado', 'imagen' => salasvq_demo_photo( 'vinyl-shelf-1', 'evento-1.svg' ), 'url' => '#' ),
			array( 'id' => 'demo-p11', 'offset' => -190, 'titulo' => 'Trío Alameda', 'subtitulo' => '', 'categoria' => array( 'slug' => 'musica', 'label' => 'Música', 'color' => 'grey' ), 'hora' => '', 'precio' => '', 'estado' => 'Celebrado', 'imagen' => salasvq_demo_photo( 'neon-sign-1', 'evento-1.svg' ), 'url' => '#' ),
			array( 'id' => 'demo-p12', 'offset' => -240, 'titulo' => 'Galder Varas', 'subtitulo' => '', 'categoria' => array( 'slug' => 'humor', 'label' => 'Humor', 'color' => 'grey' ), 'hora' => '', 'precio' => '', 'estado' => 'Celebrado', 'imagen' => salasvq_demo_photo( 'bar-interior-2', 'evento-1.svg' ), 'url' => '#' ),
			array( 'id' => 'demo-p13', 'offset' => -300, 'titulo' => 'Maryland', 'subtitulo' => '', 'categoria' => array( 'slug' => 'musica', 'label' => 'Música', 'color' => 'grey' ), 'hora' => '', 'precio' => '', 'estado' => 'Celebrado', 'imagen' => salasvq_demo_photo( 'venue-empty-1', 'evento-1.svg' ), 'url' => '#' ),
			array( 'id' => 'demo-p14', 'offset' => -380, 'titulo' => 'Club SVQ', 'subtitulo' => '', 'categoria' => array( 'slug' => 'sesiones', 'label' => 'Sesiones', 'color' => 'grey' ), 'hora' => '', 'precio' => '', 'estado' => 'Celebrado', 'imagen' => salasvq_demo_photo( 'vinyl-shelf-1', 'evento-1.svg' ), 'url' => '#' ),
			array( 'id' => 'demo-p15', 'offset' => -420, 'titulo' => 'Impro Sevilla', 'subtitulo' => '', 'categoria' => array( 'slug' => 'impro', 'label' => 'Impro', 'color' => 'grey' ), 'hora' => '', 'precio' => '', 'estado' => 'Celebrado', 'imagen' => salasvq_demo_photo( 'headphones-1', 'evento-1.svg' ), 'url' => '#' ),
		);
	}

	// Fechas relativas a hoy para que la demo nunca quede caducada.
	$meses = array( 'ENE', 'FEB', 'MAR', 'ABR', 'MAY', 'JUN', 'JUL', 'AGO', 'SEP', 'OCT', 'NOV', 'DIC' );
	$hoy   = (int) current_time( 'timestamp' );
	foreach ( $lista as &$ev ) {
		$ts               = strtotime( ( $ev['offset'] >= 0 ? '+' : '' ) . $ev['offset'] . ' days', $hoy );
		$ev['fecha_iso']  = gmdate( 'Y-m-d', $ts );
		$ev['fecha_dia']  = gmdate( 'd', $ts );
		$ev['fecha_mes']  = $meses[ (int) gmdate( 'n', $ts ) - 1 ];
		unset( $ev['offset'] );
	}
	unset( $ev );
	return $lista;
}

/**
 * Devuelve eventos normalizados: reales desde WP si existen, si no, demo.
 *
 * @param array $args { limit, categoria_slug }
 * @return array{ items: array, is_demo: bool }
 */
function salasvq_get_eventos( $args = array() ) {
	$defaults = array(
		'limit'          => 8,
		'categoria_slug' => '',
		// 'futuros' (agenda, por defecto) o 'pasados' (Histórico): el mismo
		// listado de eventos, solo cambia el filtro y el orden de fecha.
		'temporalidad'   => 'futuros',
	);
	$args = wp_parse_args( $args, $defaults );

	$es_pasado = 'pasados' === $args['temporalidad'];

	$query_args = array(
		'post_type'      => 'evento',
		'posts_per_page' => $args['limit'],
		'post_status'    => 'publish',
		'paged'          => isset( $args['paged'] ) ? (int) $args['paged'] : 1,
		'meta_key'       => 'fecha_evento',
		'orderby'        => 'meta_value',
		'order'          => $es_pasado ? 'DESC' : 'ASC',
		'meta_query'     => array(
			array(
				'key'     => 'fecha_evento',
				'value'   => current_time( 'Y-m-d H:i:s' ),
				'compare' => $es_pasado ? '<' : '>=',
				'type'    => 'DATETIME',
			),
		),
	);

	if ( ! empty( $args['categoria_slug'] ) && 'todos' !== $args['categoria_slug'] ) {
		$query_args['tax_query'] = array(
			array(
				'taxonomy' => 'categoria_evento',
				'field'    => 'slug',
				'terms'    => $args['categoria_slug'],
			),
		);
	}

	$query = new WP_Query( $query_args );

	if ( ! $query->have_posts() ) {
		// En "pasados" no hay demo propio: los eventos demo representan
		// próximas fechas, así que mostrarlos como "histórico" sería falso.
		// Mejor un listado vacío real que una fecha pasada inventada.
		// Sin eventos en WP: eventos reales de La Sala publicados en
		// Ticketeala; en el histórico se completan con ejemplos marcados.
		$hoy   = gmdate( 'Y-m-d', (int) current_time( 'timestamp' ) );
		$items = array_values(
			array_filter(
				salasvq_ticketeala_eventos(),
				function ( $ev ) use ( $hoy, $es_pasado ) {
					return $es_pasado ? $ev['fecha_iso'] < $hoy : $ev['fecha_iso'] >= $hoy;
				}
			)
		);
		if ( $es_pasado ) {
			usort( $items, function ( $a, $b ) { return strcmp( $b['fecha_iso'], $a['fecha_iso'] ); } );
			foreach ( salasvq_demo_eventos( true ) as $ej ) {
				$ej['ejemplo'] = true;
				$items[]       = $ej;
			}
		}
		if ( ! empty( $args['categoria_slug'] ) && 'todos' !== $args['categoria_slug'] ) {
			$items = array_values(
				array_filter(
					$items,
					function ( $item ) use ( $args ) {
						return $item['categoria']['slug'] === $args['categoria_slug'];
					}
				)
			);
		}
		return array(
			'items'   => array_slice( $items, 0, $args['limit'] ),
			'is_demo' => $es_pasado,
		);
	}

	$items = array();
	foreach ( $query->posts as $post ) {
		$items[] = salasvq_normalize_evento( $post );
	}

	return array(
		'items'   => $items,
		'is_demo' => false,
	);
}

/**
 * Normaliza un WP_Post de tipo evento al mismo shape que los datos demo.
 */
function salasvq_normalize_evento( $post ) {
	$fecha_raw = get_field( 'fecha_evento', $post->ID );
	$timestamp = $fecha_raw ? strtotime( $fecha_raw ) : strtotime( $post->post_date );

	$terms     = get_the_terms( $post->ID, 'categoria_evento' );
	$categoria = array( 'slug' => 'otros', 'label' => 'Otros', 'color' => 'grey' );
	if ( $terms && ! is_wp_error( $terms ) ) {
		$term            = $terms[0];
		$categoria = array(
			'slug'  => $term->slug,
			'label' => $term->name,
			'color' => get_term_meta( $term->term_id, 'color', true ) ?: 'grey',
		);
	}

	return array(
		'id'        => $post->ID,
		'titulo'    => get_the_title( $post ),
		'subtitulo' => get_field( 'subtitulo_evento', $post->ID ) ?: '',
		'categoria' => $categoria,
		'fecha_iso' => $timestamp ? gmdate( 'Y-m-d', $timestamp ) : '',
		'fecha_dia' => $timestamp ? date_i18n( 'd', $timestamp ) : '',
		'fecha_mes' => $timestamp ? mb_strtoupper( date_i18n( 'M', $timestamp ) ) : '',
		'hora'      => get_field( 'hora_evento', $post->ID ) ?: '',
		'precio'    => get_field( 'precio_evento', $post->ID ) ?: '',
		'estado'    => get_field( 'estado_evento', $post->ID ) ?: 'Entradas disponibles',
		'imagen'    => get_the_post_thumbnail_url( $post, 'evento-card' ) ?: salasvq_demo_photo( 'singer-portrait-1', 'evento-1.svg' ),
		'url'       => get_permalink( $post ),
		'entradas'  => get_field( 'url_entradas', $post->ID ) ?: '',
	);
}

/**
 * Categorías reales si existen, si no, demo.
 */
function salasvq_get_categorias() {
	$terms = get_terms(
		array(
			'taxonomy'   => 'categoria_evento',
			'hide_empty' => false,
		)
	);

	if ( is_wp_error( $terms ) || empty( $terms ) ) {
		return array(
			'items'   => salasvq_demo_categorias(),
			'is_demo' => true,
		);
	}

	// Si una categoría real aún no tiene imagen propia, usa la foto de su
	// equivalente demo antes que el SVG de relleno.
	$demo_por_slug = array_column( salasvq_demo_categorias(), null, 'slug' );

	$items = array();
	foreach ( $terms as $term ) {
		$imagen = get_term_meta( $term->term_id, 'imagen_categoria', true );
		if ( ! $imagen ) {
			$imagen = isset( $demo_por_slug[ $term->slug ] ) ? $demo_por_slug[ $term->slug ]['imagen'] : ( SALASVQ_URI . '/assets/img/demo/cat-' . $term->slug . '.svg' );
		}
		$items[] = array(
			'slug'        => $term->slug,
			'label'       => $term->name,
			'color'       => get_term_meta( $term->term_id, 'color', true ) ?: 'grey',
			'descripcion' => get_term_meta( $term->term_id, 'descripcion_categoria', true ) ?: $term->description,
			'imagen'      => $imagen,
			'url'         => get_term_link( $term ),
		);
	}

	return array(
		'items'   => $items,
		'is_demo' => false,
	);
}
