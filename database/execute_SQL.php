<?php

/**
 * Execute an SQL query
 * 
 * This function executes and SQL query and returns the results as an array.
 * It uses the database connection function to connect to the database and 
 * prepares and executes teh SQL query using PDO. If there is an error, it
 * returns a JSON-encoded message.
 * 
 * @author Eloise Eagle w24012224 
 */

header('Content-Type: application.json');
header('Access-Control-Allow-Origin: *');

function execute_SQL($sql = "", $param = []) {
    //Import the database function.
    require_once __DIR__."/database_connection.php";

    try {
        //Connect to database
        $conn = database_connection();
        //Prepare and execute SQL statement, passing in the parameters
        $result = $conn->prepare($sql);
        $result->execute($param);

        //Fetch the results as an associative array and return it
        $data = $result->fetchAll(PDO::FETCH_ASSOC);
        return $data;
    }catch(PDOException $e) {
        //If there is an exception, output the error message
        $error = "SQL Error: ".$e->getMessage();
        echo json_encode($error);
        exit();
    }
}