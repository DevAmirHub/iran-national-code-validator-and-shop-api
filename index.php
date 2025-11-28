<?php

function check_validation_national_code( $code )
{
    if( strlen( $code ) != 10 ){
        return false;
    }

    if( ! ctype_digit( $code ) ){
        return false;
    }

    // Reject codes where all digits are the same.
    if( preg_match( '/^(\d)\1{9}$/', $code ) ){
        return false;
    }

    $digits = str_split( $code );
    $checksum = (int) $digits[9];
    $total    = 0;

    foreach( $digits as $index => $digit ){
        if( $index < 9 ){
            $rate   = 10 - $index;
            $total += $digit * $rate;
        }
    }

    $mode = $total % 11;

    if( $mode < 2 ){
        return $mode === $checksum;
    }

    return ( 11 - $mode ) === $checksum;
}

function send_json( $data , $status_code = 200 )
{
    header( 'content-Type: application/json; charset=utf-8' );
    http_response_code( $status_code );
    echo json_encode( $data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT );
    exit;
}

$code = isset( $_GET['code'] ) ? trim( $_GET['code'] ) : '';

if( $code === '' ){
    send_json(
        [
            'message' => 'The `code` query parameter is required.',
        ], 400
    );
}

if( strlen( $code ) !== 10 ){
    send_json(
        [
            'message' => 'National ID codes must contain exactly 10 digits.',
        ], 400
    );
}

if( ! check_validation_national_code( $code ) ){
    send_json(
        [
            'message' => 'The provided national code is not valid.',
        ], 400
    );
}

$cities     = include( 'national_code_cities.php' );
$city_code  = substr( $code, 0, 3 );
$city       = $cities[$city_code] ?? 'unknown';

send_json(
    [
        'message'   => 'National code is valid.',
        'city'      => $city,
    ], 200
);