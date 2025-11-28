<?php 

function get_product( $id ){


    $where = " AND status IN( 'presale' , 'publish' ) ";

    $sql = "SELECT * FROM products WHERE ID = $id $where";
    $products = db_get_row($sql);

    if (!$products) return false;

    $products['ID'] = (int)$products['ID'];
    $products['price'] = (int)$products['price'];
    $products['sale_price'] = (int)$products['sale_price'];
    $products['stock'] = (int)$products['stock'];
    $products['thumbnail'] = SITE_URL . $products['thumbnail'];

    return $products;

}


function get_list_of_product(){

    $where = '1 = 1';
    $where .= " AND status IN( 'presale' , 'publish' ) ";

    if( isset( $_GET['search']  ) && $_GET['search']){
        $search = db_escape( $_GET['search'] );
        $where .= " AND title LIKE '%$search%' "; 
    }


    //order
    $valid_order_by = [ 'date', 'title', 'price', 'sale_price', 'stock' ];
    $orderby        = isset( $_GET['orderby'] ) && in_array( $_GET['orderby'] , $valid_order_by ) ? db_escape( $_GET['orderby'] ) : 'date';
    $order          = isset( $_GET['order'] ) && strtolower( $_GET['order'] ) == 'asc' ? 'ASC' : 'DESC';


    //pagination
    $page       = isset( $_GET['page'] ) ? max( 1, intval( $_GET['page'] ) ) : 1;
    $per_page   = isset( $_GET['per_page'] ) ? intval( $_GET['per_page'] ) : PER_PAGE;

    if( $per_page <= 0 ){
        $per_page = PER_PAGE;
    }

    if( $per_page > MAX_PER_PAGE ){
        $per_page = MAX_PER_PAGE;
    }

    if( isset( $_GET['min_price'] ) && $_GET['min_price'] ){
        $min_price  = intval( $_GET['min_price'] );
        $where     .= " AND price >= $min_price "; 
    }

    if( isset( $_GET['max_price'] ) && $_GET['max_price'] ){
        $max_price  = intval( $_GET['max_price'] );
        $where     .= " AND price <= $max_price "; 
    }


    $limit  = $per_page;
    $offset = ( $page - 1 ) * $per_page;

    $get_all_sql  = "SELECT 
        ID, title, thumbnail, price, sale_price, status, created_at AS date
        FROM products WHERE $where ORDER BY $orderby $order LIMIT $limit OFFSET $offset";
    $products       = db_get_results( $get_all_sql );



    $products       = array_map( function( $products ){
        
        $products['ID']         = (int) $products['ID'];
        $products['price']      = (int) $products['price'];
        $products['sale_price'] = (int) $products['sale_price'];
        $products['thumbnail']  = SITE_URL .  $products['thumbnail'];
        
        // print_r( $products );exit;
        return $products;
    } , $products );   



    $total_sql  = "SELECT COUNT(*) FROM products WHERE $where";
    $total      = (int) db_get_var( $total_sql );
    $total_page = (int) ceil( $total / $per_page );
    
    
    return [
        'products'      => $products,
        'total'         => $total,
        'total_page'    => $total_page
    ];

}

function delete_product( $id ){

    return db_delete( 
        'products',
        [
            'ID' => $id
        ]
        );

}


function get_product_data( $is_update = false ){

    global $json_params;
//    print_r($json_params);exit;

    $title          = isset( $json_params['title'] ) ? db_escape( $json_params['title'] ) : '';
    $description    = isset( $json_params['description'] ) ? db_escape( $json_params['description'] ) : '';
    $stock          = isset( $json_params['stock'] ) ? intval( $json_params['stock'] ) : '';
    $price          = isset( $json_params['price'] ) ? intval( $json_params['price'] ) : '';
    $sale_price     = isset( $json_params['sale_price'] ) ? intval( $json_params['sale_price'] ) : '';
    $status         = isset( $json_params['status'] ) ? db_escape( $json_params['status'] ) : '';


    if( ! $title && ! $is_update ){
        return false;
    }

    //created
    $thumbnail      =  '';

    if( isset( $_FILES['thumbnail'] ) && $_FILES['thumbnail']['error'] === UPLOAD_ERR_OK ){

        $file = $_FILES['thumbnail'];
        $type = $file['type'];

        if( $type == 'image/png' ){

            $upload_dir = 'uploads/' . date( 'Y/m/d' );

            if( ! file_exists( $upload_dir ) ){
                mkdir( $upload_dir , 0777, true );
            }

            $image_path = $upload_dir . rand( 1000,10000 ) . '.png';
            // die( $image_path );
            move_uploaded_file( $file['tmp_name'] , $image_path );

            $thumbnail = $image_path;
        }

    }


    if( $is_update ){

        $product_data = [];
        $product_data['updated_at'] = date('Y-m-d H:i:s');


        if( isset( $json_params['title'] ) ){
            if( ! $title ){
                return false;
            }else{
                $product_data['title'] = $title;
            }
        }
        if( isset( $json_params['description'] ) ){
                $product_data['description'] = $description;
        }
        if( $thumbnail ){
            $product_data['thumbnail'] = $thumbnail;
        }
        if( isset( $json_params['stock'] ) ){
                $product_data['stock'] = $stock;
        }
        if( isset( $json_params['price'] ) ){
                $product_data['price'] = $price;
        }
        if( isset( $json_params['sale_price'] ) ){
                $product_data['sale_price'] = $sale_price;
        }
        if( isset( $json_params['status'] ) ){
                $product_data['status'] = $status;
        }


    }else{
        $product_data = [
            'title'         => $title,
            'description'   => $description,
            'thumbnail'     => $thumbnail,
            'price'         => $price,
            'sale_price'    => $sale_price,
            'stock'         => $stock,
            'status'        => $status,
            'created_at'    => date( 'Y-m-d H:i:s' ),
            'updated_at'    => date( 'Y-m-d H:i:s' ),
        ];
    }

    return $product_data;
}









function echo_results($data, $status_code = 200)
{
    $accept_header = $_SERVER['HTTP_ACCEPT'] ?? '';
    http_response_code($status_code);

    if ( stripos( $accept_header, 'application/xml' ) !== false ) {
        header('Content-Type: application/xml; charset=utf-8');
        $xml = new \SimpleXMLElement('<?xml version="1.0" encoding="UTF-8"?><response/>');
        array_to_xml($data, $xml);
        echo $xml->asXML();
    } else {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    }

    exit;
}

function array_to_xml( $data, \SimpleXMLElement $xml ): void
{
    if ( ! is_array( $data ) ){
        $xml->addChild( 'value', htmlspecialchars( (string) $data, ENT_XML1 ) );
        return;
    }

    foreach ( $data as $key => $value ){
        $node_name = is_numeric( $key ) ? 'item' : preg_replace( '/[^a-z0-9\-_]/i', '', $key );
        $node_name = $node_name ?: 'item';

        $child = $xml->addChild( $node_name );

        if ( is_array( $value ) ){
            array_to_xml( $value, $child );
        } else {
            $child[0] = htmlspecialchars( (string) $value, ENT_XML1 );
        }
    }
}
