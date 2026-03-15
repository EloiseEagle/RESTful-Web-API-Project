<?php

/**
 * Type endpoint
 * 
 * Allows user access to type table from chi2025 database and can 
 * make GET, POST, PATCH, PUT and DELETE requests utilising type_id and name parameters
 * 
 * @author Eloise Eagle w24012224
 */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, PATCH, DELETE');

$request_method = $_SERVER['REQUEST_METHOD'];

switch($request_method){
    case 'GET':
        require_once 'GET_type.php';
        GET_type();
        break;
    case 'POST':
        require_once 'POST_type.php';
        POST_type();
        break;
    case 'PUT':
    case 'PATCH':
        //This function will be triggered if a PUT or PATCH request is used
        require_once 'PUT_type.php';
        PUT_type();
        break;
    case 'DELETE':
        require_once 'DELETE_type.php';
        DELETE_type();
        break;
    case 'OPTIONS':
        http_response_code(200);
        break;
    default:
    http_response_code(405);
    echo json_encode("Method Not Allowed");
    break;
}