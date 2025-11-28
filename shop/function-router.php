<?php

function router_get_all_product(){

    $list = get_list_of_product();

    header( 'X-Total-Pages: ' . $list['total_page'] );
    header( 'X-Total-Items: ' . $list['total'] );

    $result = [
        'items'        => $list['products'],
        'total'        => $list['total'],
        'total_pages'  => $list['total_page'],
    ];

    echo_results( $result, 200 );

}

function router_get_product( $product_id ){

    $product_id = (int) $product_id;
    $product    = get_product( $product_id );

    if( ! $product ){
        echo_results(
            [
                'message' => 'Product not found.',
                'code'    => 'product_not_found',
            ],
            404
        );
    }

    echo_results( $product, 200 );

}

function router_delete_product( $product_id ){

    $product_id = (int) $product_id;
    $product    = get_product( $product_id );

    if( ! $product ){
        echo_results(
            [
                'message' => 'Product not found.',
                'code'    => 'product_not_found',
            ],
            404
        );
    }

    $deleted = delete_product( $product_id );

    if( $deleted === false ){
        echo_results(
            [
                'message' => 'Unable to delete the requested product.',
                'code'    => 'operation_error',
            ],
            500
        );
    }

    echo_results(
        [
            'message' => 'Product removed successfully.',
        ],
        200
    );
}

function router_edit_product( $product_id ){

    $product_id = (int) $product_id;
    $product    = get_product( $product_id );

    if( ! $product ){
        echo_results(
            [
                'message' => 'Product not found.',
                'code'    => 'product_not_found',
            ],
            404
        );
    }

    $product_data = get_product_data( true );

    if( $product_data === false || count( $product_data ) <= 1 ){
        echo_results(
            [
                'message' => 'No valid fields were provided for update.',
                'code'    => 'invalid_payload',
            ],
            400
        );
    }

    $updated = db_update( 'products', $product_data, [ 'ID' => $product_id ] );

    if( $updated === false ){
        echo_results(
            [
                'message' => 'Unable to update the requested product.',
                'code'    => 'operation_error',
            ],
            500
        );
    }

    $fresh_product = get_product( $product_id );

    echo_results(
        [
            'message' => 'Product updated successfully.',
            'product' => $fresh_product,
        ],
        200
    );
}

function router_create_product(){

    $product_data = get_product_data( false );

    if( $product_data === false ){
        echo_results(
            [
                'message' => 'A product title is required.',
                'code'    => 'invalid_title',
            ],
            400
        );
    }

    $product_id = db_insert( 'products', $product_data );

    if( $product_id === false ){
        echo_results(
            [
                'message' => 'Unable to store the product.',
                'code'    => 'operation_error',
            ],
            500
        );
    }

    $fresh_product = get_product( $product_id );

    echo_results(
        [
            'message' => 'Product created successfully.',
            'product' => $fresh_product,
        ],
        201
    );
}