# Estado del proyecto — Web La Sala SVQ

_Actualizado: 15/12/2026_

## Arrancar en local

La carpeta del proyecto es a la vez el repositorio git y una instalación de WordPress con SQLite (sin MySQL).

1. Requisitos: PHP 8.x con `pdo_sqlite` (en Mac viene con `brew install php`).
2. `cd salasvq && php -S 127.0.0.1:8080 router.php`
3. Abrir http://127.0.0.1:8080 — admin en http://127.0.0.1:8080/wp-admin (usuario `admin`, contraseña `admin123`, solo local).
4. El tema está en `wp-content/themes/sala-svq/`.
5. Para generar la web estática / FTP: con el servidor en marcha, `scripts/build-static.sh` (crea `demo-static/` y `sala-svq-web.zip`; con `PUBLICAR_RAMA=0` no toca la rama `web-ftp`).

La URL local está fijada en `wp-config.php` (`WP_HOME`/`WP_SITEURL` = http://127.0.0.1:8080): si usas otro puerto, cámbiala ahí.

## Dónde está la web

| Qué | Dónde |
|---|---|
| Web lista para subir por FTP (siempre la última) | Rama `web-ftp` → https://github.com/nicoromovcnl-max/salasvq/archive/refs/heads/web-ftp.zip |
| Código (tema WordPress + scripts) | Rama `claude/modest-turing-wcovo9` |
| Demo en Vercel | https://sala-svq-demo.vercel.app — **pausada** (límite del plan gratuito de Vercel) |
| Regenerar la web estática | `scripts/build-static.sh` (necesita el WordPress local en marcha; actualiza también la rama `web-ftp`) |

**Cómo subirla:** descomprimir el zip y subir el *contenido* a la raíz de un dominio o subdominio (no a una subcarpeta), incluido el `.htaccess` oculto.

## Hecho

- **Páginas:** Home, Agenda (lista + calendario, filtros), Entradas (filtros, calendario, efecto de arrancar el talón), Histórico (muro de carteles por año), La Sala (año de apertura, programa, alquiler; sin ficha técnica ni aforo), Contacto (datos, mapa, formulario).
- **Eventos reales de Ticketeala, solo de La Sala:** Tu decides (26/12/2026, a la venta); Equiliquando (04/12/2026) y Combustión espontánea (01/11/2026) en Histórico. Copiados a mano en `inc/helpers.php` (`salasvq_ticketeala_eventos`).
- **Formularios que envían de verdad:** contacto, newsletter y "Más fechas en camino" → `enviar.php` (requiere hosting con PHP). Altas guardadas en `suscriptores-salasvq.csv` fuera de la carpeta pública.
- **Mascota:** rata que asoma por la A (clic = se esconde), ratas con paraguas (se pueden arrastrar; clic = cierra el paraguas, cae en picado y frena), rata del footer (se puede coger).
- **Diseño:** caja y ritmo vertical comunes, cabeceras interiores unificadas, fuera efectos de plantilla. Rendimiento: de 22 a 60 fps en la home (CPU ralentizada 6×).
- **Marca:** rojo `#fc1414` + cian `#83fbf2` sobre negro, logo en blanco y negro. Footer con logos de Ticketeala (canal oficial) y Chandrío Group («Un espacio de»).

- **Legal:** páginas Aviso legal, Política de privacidad y Política de cookies (`page-legal.php` + `template-parts/legal/`), enlaces en el footer, banner de cookies (el mapa de Google no se carga sin aceptar) y casilla de privacidad enlazada en el formulario.

## Pendiente — necesita algo de vosotros

0. **Datos legales:** razón social, CIF, domicilio, datos registrales, email y teléfono → rellenar `salasvq_legal()` en `inc/helpers.php` (ahora salen marcados en rojo como [PENDIENTE]). También el proveedor de hosting/correo en Privacidad.
1. **Email real** para recibir formularios: cambiar `$DESTINO` en `enviar.php` (ahora `hola@salasvq.demo`, que no existe). También aparece en Contacto.
2. **Histórico completo:** Instagram no se puede leer sin sesión. Hace falta la exportación de Instagram (Publicaciones, JSON) o un zip de carteles nombrados `AAAA-MM-DD Título.jpg`.
3. **Fotos reales de la sala** (10–15: público, escenario, barra) para sustituir las de stock en galería, La Sala y Contacto.
4. **Más fechas** en Ticketeala: ahora la agenda tiene un solo show.
5. **Políticas de taquilla y devoluciones** (se quitaron de Entradas hasta tenerlas).
6. **Teléfono** (se quitó el de relleno).
7. **Dónde publicar:** subdominio de Hostinger para subirla, o reactivar/pagar Vercel.
8. **Valorar** usar el lema de Instagram, «El Café Teatro de Sevilla», en la portada.

## Notas técnicas

- Los eventos no se actualizan solos desde Ticketeala: hay que copiarlos o, en la versión WordPress, darlos de alta como CPT `evento`.
- El envío de emails no se ha probado en un servidor real (en local no hay servidor de correo): hacer un envío de prueba al subirla.
- `/impro/`, `/humor/`, etc. redirigen a la Agenda filtrada (`.htaccess`).
