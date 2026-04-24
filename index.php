<?php
// ── index.php — Front Controller ──────────────────────────────
require_once __DIR__.'/config/app.php';
require_once __DIR__.'/config/database.php';
require_once __DIR__.'/app/Core/DB.php';
require_once __DIR__.'/app/Core/Auth.php';
require_once __DIR__.'/app/Core/Router.php';
require_once __DIR__.'/app/Models/Plantilla.php';
require_once __DIR__.'/app/Models/Firmante.php';
require_once __DIR__.'/app/Models/Evento.php';
require_once __DIR__.'/app/Models/Participante.php';
require_once __DIR__.'/app/Models/Certificado.php';

session_name(SESSION_NAME);
session_start();

// URI relativa
$base   = '/certificados';
$uri    = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$uri    = (strpos($uri, $base) === 0) ? substr($uri, strlen($base)) : $uri;
$uri    = '/'.trim($uri, '/');
$method = $_SERVER['REQUEST_METHOD'];

$r = new Router();

// ── Auth ───────────────────────────────────────────────────────
$r->add('GET',  '/',        'AuthController', 'showLogin');
$r->add('GET',  '/login',   'AuthController', 'showLogin');
$r->add('POST', '/login',   'AuthController', 'login');
$r->add('GET',  '/logout',  'AuthController', 'logout');

// ── Eventos ────────────────────────────────────────────────────
$r->add('GET',  '/admin',                         'EventoController', 'index');
$r->add('GET',  '/admin/evento/nuevo',            'EventoController', 'nuevo');
$r->add('POST', '/admin/evento/guardar',          'EventoController', 'guardar');
$r->add('GET',  '/admin/evento/{id}/editar',      'EventoController', 'editar');
$r->add('POST', '/admin/evento/{id}/actualizar',  'EventoController', 'actualizar');

// ── Participantes ──────────────────────────────────────────────
$r->add('GET',  '/admin/evento/{eid}/participantes',        'ParticipanteController', 'lista');
$r->add('GET',  '/admin/evento/{eid}/participante/nuevo',   'ParticipanteController', 'nuevo');
$r->add('POST', '/admin/evento/{eid}/participante/guardar', 'ParticipanteController', 'guardar');
$r->add('GET',  '/admin/evento/{eid}/subir-excel',          'ParticipanteController', 'subirExcel');
$r->add('POST', '/admin/evento/{eid}/procesar-excel',       'ParticipanteController', 'procesarExcel');
$r->add('GET',  '/admin/evento/{eid}/preview-excel',        'ParticipanteController', 'previewExcel');
$r->add('POST', '/admin/evento/{eid}/importar-excel',       'ParticipanteController', 'importarExcel');
$r->add('GET',  '/admin/participante/{id}/editar',          'ParticipanteController', 'editar');
$r->add('POST', '/admin/participante/{id}/actualizar',      'ParticipanteController', 'actualizar');
$r->add('GET',  '/admin/participante/{id}/eliminar',        'ParticipanteController', 'eliminar');

// ── Certificados ───────────────────────────────────────────────
$r->add('GET',  '/admin/evento/{eid}/generar-todos',      'CertificadoController', 'generarTodos');
$r->add('GET',  '/admin/participante/{pid}/generar',      'CertificadoController', 'generarUno');
$r->add('GET',  '/admin/participante/{pid}/descargar',    'CertificadoController', 'descargar');

// ── Email ──────────────────────────────────────────────────────
$r->add('GET',  '/admin/participante/{pid}/enviar',    'EmailController', 'enviarUno');
$r->add('GET',  '/admin/evento/{eid}/enviar-todos',    'EmailController', 'enviarTodos');

// ── Plantillas ─────────────────────────────────────────────────
$r->add('GET',  '/admin/plantillas',                  'PlantillaController', 'index');
$r->add('GET',  '/admin/plantilla/nuevo',             'PlantillaController', 'nuevo');
$r->add('POST', '/admin/plantilla/guardar',           'PlantillaController', 'guardar');
$r->add('GET',  '/admin/plantilla/{id}/editar',       'PlantillaController', 'editar');
$r->add('POST', '/admin/plantilla/{id}/actualizar',   'PlantillaController', 'actualizar');
$r->add('GET',  '/admin/plantilla/{id}/eliminar',     'PlantillaController', 'eliminar');

// ── Firmantes ──────────────────────────────────────────────────
$r->add('GET',  '/admin/firmantes',                   'FirmanteController', 'index');
$r->add('GET',  '/admin/firmante/nuevo',              'FirmanteController', 'nuevo');
$r->add('POST', '/admin/firmante/guardar',            'FirmanteController', 'guardar');
$r->add('GET',  '/admin/firmante/{id}/editar',        'FirmanteController', 'editar');
$r->add('POST', '/admin/firmante/{id}/actualizar',    'FirmanteController', 'actualizar');
$r->add('GET',  '/admin/firmante/{id}/eliminar',      'FirmanteController', 'eliminar');

// ── Validación pública ─────────────────────────────────────────
$r->add('GET',  '/validar',              'ValidacionController', 'form');
$r->add('POST', '/validar/buscar',       'ValidacionController', 'buscar');
$r->add('GET',  '/validar/{codigo}',     'ValidacionController', 'ver');
$r->add('GET',  '/ver/{codigo}',         'ValidacionController', 'verCert');

$r->dispatch($uri, $method);
