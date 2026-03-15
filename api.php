<?php

/**
 * 
 * 
 * 
 */

//Set response headers
header('Access-Control-Allow-Headers: Authorization, Content-Type');
header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json');

//Get the headers from the request
$allHeaders = getallheaders();

//Convert header keys to lowercase and convert for case-insensitive access
$allHeaders = array_change_key_case($allHeaders, CASE_LOWER);

//Check for presence of the authorisation header
if (array_key_exists('authorization', $allHeaders)) {
    $authorizationHeader = $allHeaders['authorization'];
} else {
    http_response_code(401);
    exit("Authorization Header Not Found");
}

//Extract the API key from the authorization header
$api_key = str_replace('Bearer ', '', $authorizationHeader);

if($api_key !== 'w24012224') {
    http_response_code(401);
    echo json_encode("Unauthorised");
    exit();
}

//returns the path from the requested URL
$endpoint = parse_url($_SERVER['REQUEST_URI'])['path'];

//allows for neater URLs by requesting required endpoints without needing '.php' in URL
switch($endpoint){
    case '/KV5035_Assignment/about':
        require_once 'about.php';
        break;
    case '/KV5035_Assignment/author':
        require_once 'author.php';
        break;
    case '/KV5035_Assignment/presentation':
        require_once 'presentation.php';
        break;
    case '/KV5035_Assignment/type':
        require_once 'type.php';
        break;
    default:
        require_once 'exception_handler.php';
        throw new Exception("Endpoint not found", 404);
        break;
}