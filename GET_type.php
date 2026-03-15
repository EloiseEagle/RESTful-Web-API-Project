<?php

/**
 * Handle GET requests for type
 * 
 * This function returns a list of presentation types in JSON format.
 * It supports filtering by type_id.
 * 
 * @author Eloise Eagle w24012224
 */

function GET_type(){
    require_once 'database/execute_SQL.php';

    //base SQL query to get the actors
    $sql = "SELECT DISTINCT id AS type_id, name
            FROM type
            WHERE 1=1";

    //get parameters from URL
    $type_id = $_GET['type_id'] ?? '';

    $param = [];

    if(!empty($type_id)) {
        if(!is_numeric($type_id)) {
            //Bad request
            http_response_code(400);
            echo json_encode("type_id parameter must be an integer");
            exit();
        }
        if($type_id <= 0 ) {
            //Bad request
            http_response_code(400);
            echo json_encode("type_id parameter must be greater than zero");
            exit();
        }
    $sql .=" AND type.id = :type_id";
    $param[':type_id'] = $type_id;
    }

    $data = execute_SQL($sql, $param);
    echo json_encode($data);
    
}