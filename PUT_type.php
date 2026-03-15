<?php

/**
 * Handle PUT and PATCH requests for type
 * 
 * This function updates name of a type in the database
 * A type_id and name are required
 * 
 * @author Eloise Eagle w24012224
 */

function PUT_type() {
    require_once 'database/execute_SQL.php';
    require_once 'database/database_connection.php';

    //SQL update statement
    $sql = "UPDATE type
            SET name = :name
            WHERE id = :type_id";

    $request_body = file_get_contents('php://input');
    $request_body = json_decode($request_body, true);

    if (array_key_exists('type_id', $request_body)) {
        $type_id = $request_body['type_id'];
    }else{
        http_response_code(400);
        echo json_encode("Error: type_id is required");
        exit();
    }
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


    if (array_key_exists('name', $request_body)) {
        $name = $request_body['name'];
    }else{
        http_response_code(400);
        echo json_encode("Error: name is required");
        exit();
    }

    //checks database table to ensure name is unique to prevent duplicates
    $pdo = database_connection();
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM type WHERE name = ?");
    $stmt->execute([$name]);
    $count = $stmt->fetchColumn();
    
    if($count > 0){
        http_response_code(400);
        echo json_encode("Error: name must be unique");
        exit();
    }

    $param = [
        ':type_id' => $type_id,
        ':name' => $name
    ];

    $data = execute_SQL($sql, $param);
    echo json_encode($data);
}