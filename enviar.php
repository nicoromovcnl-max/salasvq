<?php
/**
 * Receptor de formularios de la web estática (contacto, newsletter y
 * "avísame de nuevas fechas"). Se sube junto a index.html al hosting.
 *
 * CONFIGURA AQUÍ el email que recibe los mensajes:
 */
$DESTINO   = 'info@lasalasvq.com';
$REMITENTE = 'web@' . preg_replace( '/^www\./', '', $_SERVER['HTTP_HOST'] ?? 'localhost' );
$LISTA_CSV = __DIR__ . '/../suscriptores-salasvq.csv'; // fuera de la carpeta pública si se puede

header( 'Content-Type: application/json; charset=utf-8' );

function responder( $ok, $msg, $code = 200 ) {
	http_response_code( $code );
	echo json_encode( array( 'ok' => $ok, 'mensaje' => $msg ) );
	exit;
}

if ( 'POST' !== ( $_SERVER['REQUEST_METHOD'] ?? '' ) ) {
	responder( false, 'Método no permitido', 405 );
}
// Honeypot antispam: campo oculto que una persona no rellena.
if ( ! empty( $_POST['web'] ) ) {
	responder( true, 'ok' );
}
// Freno simple: un envío cada 20 s por IP.
$ip   = $_SERVER['REMOTE_ADDR'] ?? '0';
$lock = sys_get_temp_dir() . '/salasvq_' . md5( $ip );
if ( file_exists( $lock ) && time() - filemtime( $lock ) < 20 ) {
	responder( false, 'Espera unos segundos antes de volver a enviar.', 429 );
}
touch( $lock );

$limpio = function ( $k, $max = 200 ) {
	$v = trim( (string) ( $_POST[ $k ] ?? '' ) );
	$v = str_replace( array( "\r", "\n" ), ' ', $v );
	return mb_substr( strip_tags( $v ), 0, $max );
};

$tipo  = $limpio( 'tipo', 20 );
$email = filter_var( $limpio( 'email' ), FILTER_VALIDATE_EMAIL );
if ( ! $email ) {
	responder( false, 'El email no es válido.', 422 );
}

if ( in_array( $tipo, array( 'newsletter', 'avisame' ), true ) ) {
	$fila = array( date( 'c' ), $tipo, $email );
	$fh   = @fopen( $LISTA_CSV, 'a' );
	if ( $fh ) {
		fputcsv( $fh, $fila );
		fclose( $fh );
	}
	$asunto = 'avisame' === $tipo ? 'Nuevo aviso de fechas' : 'Nueva suscripción a la newsletter';
	@mail( $DESTINO, '=?UTF-8?B?' . base64_encode( "[Web Sala SVQ] $asunto" ) . '?=', "Email: $email\nFecha: " . date( 'd/m/Y H:i' ), "From: $REMITENTE\r\nContent-Type: text/plain; charset=UTF-8" );
	responder( true, 'avisame' === $tipo ? '¡Hecho! Te avisamos en cuanto haya fechas nuevas.' : '¡Suscrito! Gracias.' );
}

// Contacto.
$nombre  = $limpio( 'nombre', 120 );
$mensaje = mb_substr( strip_tags( trim( (string) ( $_POST['mensaje'] ?? '' ) ) ), 0, 1000 );
if ( '' === $nombre || mb_strlen( $mensaje ) < 10 ) {
	responder( false, 'Faltan datos del formulario.', 422 );
}
$asuntos = array( 'general' => 'Consulta general', 'entradas' => 'Entradas', 'alquiler' => 'Alquiler de la sala', 'colaboracion' => 'Propuesta artística', 'prensa' => 'Prensa' );
$motivo  = $asuntos[ $limpio( 'asunto', 30 ) ] ?? 'Consulta general';
$extra   = '';
foreach ( array( 'fecha' => 'Fecha', 'aforo' => 'Personas', 'show' => 'Show' ) as $k => $label ) {
	if ( '' !== $limpio( $k ) ) {
		$extra .= "$label: " . $limpio( $k ) . "\n";
	}
}
$cuerpo = "Motivo: $motivo\nNombre: $nombre\nEmail: $email\n$extra\n$mensaje\n";
$ok     = @mail( $DESTINO, '=?UTF-8?B?' . base64_encode( "[Web Sala SVQ] $motivo — $nombre" ) . '?=', $cuerpo, "From: $REMITENTE\r\nReply-To: $email\r\nContent-Type: text/plain; charset=UTF-8" );
$ok ? responder( true, '¡Recibido! Te contestamos en menos de 48 h laborables.' ) : responder( false, 'No se pudo enviar. Escríbenos directamente a ' . $DESTINO, 500 );
