<?php

/**
 * Handle POST requests for type
 * 
 * This function inserts a new type into the database.
 * A type_id and unique name are required.
 * 
 * @author Eloise Eagle w24012224
 */

function POST_type(){
    require_once 'database/execute_SQL.php';
    require_once 'database/database_connection.php';

    //SQL insert statement
    $sql = "INSERT INTO type (name) VALUES(:name)";

    $request_body = file_get_contents('php://input');
    $request_body = json_decode($request_body, true);

    if($request_body === null){
        http_response_code(400);
        echo json_encode("Error: Invalid JSON in request body");
        exit();
    }

    if(array_key_exists('name', $request_body)){
        $name = $request_body['name'];
    }else{
        http_response_code(400);
        echo json_encode("Error: name is required");
        exit();
    }

    //checks database table to ensure name is unique/doesnt already exist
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
        ':name' => $name
    ];

    $data = execute_SQL($sql, $param);
    echo json_encode($data);
}