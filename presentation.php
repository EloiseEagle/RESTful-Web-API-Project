<?php
/**
 * Presentation Endpoint
 * 
 * Allows user access to presentation table from chi2025 database and can 
 * narrow their search using author_id and presentation_id parameters
 * 
 * @author Eloise Eagle w24012224
 */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, PUT, PATCH');

$request_method = $_SERVER['REQUEST_METHOD'];

switch($request_method){
    case 'GET':
        require_once 'GET_presentation.php';
        GET_presentation();
        break;
    case 'PUT':
    case 'PATCH':
        require_once 'PUT_presentation.php';
        PUT_presentation();
        break;
    case 'OPTIONS':
        http_response_code(200);
        break;
    default:
        http_response_code(405);
        echo json_encode("Method Not Allowed");
        break;
}

