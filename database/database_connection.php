<?php

/**
 * Connect to the database
 * 
 * This function creates a database connection to the MariaDB database
 * hosted on the same server as the web application.
 * 
 * @author Eloise Eagle w24012224
 */

header('Content-Type: application.json');
header('Access-Control-Allow-Origin: *');

//This function returns a connections to the database using PDO
//The function returns the connection object or exits on error

function database_connection(){
    //Import the database credentials.
    require __DIR__."/credentials.php";

    //A try-catch block will try something and catch any exceptions
    try {
        $connection = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
        $connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        //Return database conenction
        return $connection;
    }catch(PDOException $e) {
        http_response_code(500);

        $error = "Database connection error: ".$e->getMessage();
        echo json_encode($error);

        //Stop program execution
        exit();
    }
}
