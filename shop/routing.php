<?php

$request_uri    = parse_url( $_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH );
$script_dir     = str_replace( '\\', '/', dirname( $_SERVER['SCRIPT_NAME'] ?? '' ) );
$script_dir     = rtrim( $script_dir, '/' );

if( $script_dir && $script_dir !== '/' && str_starts_with( $request_uri, $script_dir ) ){
    $request_uri = substr( $request_uri, strlen( $script_dir ) );
}

$request_uri    = trim( $request_uri, '/' );
$request_method = strtoupper( $_SERVER['REQUEST_METHOD'] ?? 'GET' );
$route_found    = false;

foreach( $routes as $route ){

    $pattern        = $route['pattern'];
    $route_method   = strtoupper( $route['method'] );

    if( $request_method !== $route_method ){
        continue;
    }

    if( preg_match( $pattern, $request_uri, $match ) ){

        $route_found    = true;
        $callback       = $route['callback'];
        unset( $match[0] );

        if( is_callable( $callback ) ){
            $callback( ...array_values( $match ) );
        }

        exit;
    }

}

if( ! $route_found ){
    echo_results(
        [
            'message' => 'Route not found.',
            'code'    => 'not_found',
        ],
        404
    );
}
