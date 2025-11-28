<?php
$routes =  [
    [
        'pattern'   => '/^products\/?$/i',
        'method'    => 'GET',
        'callback'  => 'router_get_all_product',
    ],
    [
        'pattern'   => '/^products\/?$/i',
        'method'    => 'POST',
        'callback'  => 'router_create_product',
    ],
    [
        'pattern'   => '/^products\/(\d+)$/i',
        'method'    => 'GET',
        'callback'  => 'router_get_product',
    ],
    [
        'pattern'   => '/^products\/(\d+)$/i',
        'method'    => 'PUT',
        'callback'  => 'router_edit_product',
    ],
    [
        'pattern'   => '/^products\/(\d+)$/i',
        'method'    => 'DELETE',
        'callback'  => 'router_delete_product',
    ],
];