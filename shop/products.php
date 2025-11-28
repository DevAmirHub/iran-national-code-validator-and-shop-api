<?php
//print_r($_SERVER);exit;
$json_params = array();
if( isset( $_SERVER['CONTENT_TYPE'] ) && str_starts_with( $_SERVER['CONTENT_TYPE'], 'application/json' ) ){
    $body           = file_get_contents('php://input');
    $json_params    = json_decode($body,true);
}
//print_r( $json_params );exit;

$result         = false; 

$id             = isset( $_GET['id'] ) ? intval( $_GET['id'] ) : 0;
$status_code    = 200;

if( $id ){

    $where = " AND status IN( 'presale' , 'publish' ) ";

    $sql        = "SELECT * FROM products WHERE ID = $id $where";
    $products   = get_product( $id );

    if( $products ){

        if( strtoupper($method) === 'GET' ){
            
            $result = $products;

        }elseif( $method == 'DELETE' ){

           
        }elseif( $method == 'PUT' ){

            $product_data = get_product_data(true ,$json_params);
//            print_r($json_params);exit;


            unset( $product_data['created_at'] );

            $updated = db_update( 'products' , $product_data , [ 'ID' => $id ] );
            if( $updated ){
                $result = 'محصول با موفقعیت بروز شد';
            }else{
                $status_code = 500;
                $result = [
                    'message' => 'خطا در بروزرسانی محصول',
                    'code'    => 'operation_error'
                ];

            }    
        }

    }else{

        

    }
    // print_r( $products );exit; 

}else{

    if( $method == strtoupper('GET') ){

    

    }elseif( $method == strtoupper( 'POST' ) ){

        $product_data = get_product_data(false ,$json_params);
//        print_r($json_params);exit;

        if( $product_data ){
            
            $product_id = db_insert( 'products',$product_data );

            if( $product_id ){
                $status_code = 201;
                $result = [
                    'message'   => 'داده با موفقغیت ثبت شد',
                    'id'      => $product_id
                ];
            }else{

                    $result         = [
                    'message'   => 'خطا در ثبت داده',
                    'code'      => 'operation_error'
                ];
            }
        }else{

            $status_code    = 400;
            $result         = [
                'message'   => 'عنوان را وارد کنید',
                'code'      => 'invalid title'
            ];

        }
    }

    
    if( ! $result ){
        $status_code = 400;
        $result = [
            'message'   => 'درخواست نا معتبر است',
            'code'      => 'invalid_request'
        ];
    }

}


echo_results( $result, $status_code );