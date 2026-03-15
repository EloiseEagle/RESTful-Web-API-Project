<?php

/**
 * Handle PUT and PATCH requests for presentation
 * 
 * This function updates presentation types in the database
 * A presentation_id and type_id is required
 * 
 * @author Eloise Eagle w24012224
 */

function PUT_presentation() {

    require_once 'database/execute_SQL.php';
    require_once 'database/database_connection.php';

    //SQL update statement
    $sql = "UPDATE presentation
            SET type_id = :type_id
            WHERE id = :presentation_id";
    
    $request_body = file_get_contents('php://input');
    $request_body = json_decode($request_body, true);

    if (array_key_exists('presentation_id', $request_body)) {
        $presentation_id = $request_body['presentation_id'];
    }else{
        http_response_code(400);
        echo json_encode("Error: presentation_id is required");
        exit();
    }
    if(!is_numeric($presentation_id)){
        http_response_code(400);
        echo json_encode("Error: presentation_id must be numeric");
        exit();
    }
    if($presentation_id <= 0){
        http_response_code(400);
        echo json_encode("Error: presentation_id must be greater than 0");
        exit();
    }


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

    //checks database to ensure type_id exists before changing presentation type
    $pdo = database_connection();
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM type WHERE id = ?");
    $stmt->execute([$type_id]);
    $count = $stmt->fetchColumn();
    
    if($count == 0){
        http_response_code(400);
        echo json_encode("Error: type_id not found");
        exit();
    }

    $param = [
        ':presentation_id' => $presentation_id,
        ':type_id' => $type_id
    ];

    $data = execute_SQL($sql, $param);
    echo json_encode($data);
}