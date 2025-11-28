<?php 

define( 'ABSPATH', __DIR__ . DIRECTORY_SEPARATOR );

include('config.php');

date_default_timezone_set( SITE_TIMEZONE );

global $json_params;
$json_params     = $_POST ?? [];
$content_type    = $_SERVER['CONTENT_TYPE'] ?? '';

if( $content_type && stripos( $content_type, 'application/json' ) !== false ){
    $raw_body   = file_get_contents( 'php://input' );
    $decoded    = json_decode( $raw_body, true );

    if( json_last_error() === JSON_ERROR_NONE && is_array( $decoded ) ){
        $json_params = $decoded;
    }
}

include('function-database.php');
include('database.php');
include('function-product.php');
include('function-router.php');
include('router.php');
include('routing.php');
