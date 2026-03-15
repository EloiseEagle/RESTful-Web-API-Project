<?php

/**
 * Handle DELETE requests for type
 * 
 * This function deletes types from the database
 * A type_id is required
 * 
 * @author Eloise Eagle w24012224
 */

function DELETE_type() {
    require_once 'database/execute_SQL.php';

    //SQL delete statement
    $sql = "DELETE FROM type WHERE id = :type_id";

    $request_body = file_get_contents('php://input');
    $request_body = json_decode($request_body, true);

    if (array_key_exists('type_id', $request_body)) {
        $type_id = $request_body['type_id'];
    }else{
        http_response_code(400);
        echo json_encode("Error: type_id is required");
        exit();
    }

    //checks if type_id input is numeric and greater than zero
    if(!is_numeric($type_id)){
        http_response_code(400);
        echo json_encode("Error: type_id must be numeric");
        exit();
    }
    if($type_id <= 0){
        http_response_code(400);
        echo json_encode("Error: type_id must be greater than 0");
        exit();
    }

    $param = [
        ':type_id' => $type_id,
    ];

    $data = execute_SQL($sql, $param);
    echo json_encode($data);
}