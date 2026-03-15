<?php
/**
 * Handles GET requests for presentation
 * 
 * This function allows user access to presentation table from chi2025 database and can 
 * narrow their search using author_id and presentation_id parameters
 * 
 * @author Eloise Eagle w24012224
 */

function GET_presentation() {
    //Import execute_sql function
    require_once 'database/execute_SQL.php';

    //Base SQL query
    $sql = "SELECT DISTINCT presentation.id AS presentation_id, title, abstract, doi, video, type.name as type
            FROM presentation
            JOIN type ON presentation.type_id = type.id
            LEFT JOIN presentation_has_author ON (presentation.id = presentation_has_author.presentation_id)
            WHERE 1=1";

    //Access parameters in the URL
    $author_id = $_GET['author_id'] ?? '';
    $presentation_id = $_GET['presentation_id'] ?? '';
    $size = $_GET['size'] ?? '';
    $page = $_GET['page'] ?? '';

    $param = [];

    //Author_id condition if parameter is not empty
    if(!empty($author_id)) {
        if(!is_numeric($author_id)) {
            //Bad request
            http_response_code(400);
            echo json_encode("author_id parameter must be an integer");
            exit();
        }
        if($author_id <= 0 ) {
            //Bad request
            http_response_code(400);
            echo json_encode("author_id parameter must be greater than zero");
            exit();
        }
        $sql .=" AND presentation_has_author.author_id = :author_id";
        $param[':author_id'] = $author_id;
    }

    if(!empty($presentation_id)) {
        if(!is_numeric($presentation_id)) {
            //Bad request
            http_response_code(400);
            echo json_encode("presentation_id parameter must be an integer");
            exit();
        }
        if($presentation_id <= 0) {
            //Bad request
            http_response_code(400);
            echo json_encode("presentation_id parameter must be greater than zero");
            exit();
        }
        $sql .= " AND presentation.id = :presentation_id";
        $param[':presentation_id'] = $presentation_id;
    }

    if (!empty($page) || $page === '0') {
        //check if page number is numeric
        if(!is_numeric($page)) {
            //Bad request
            http_response_code(400);
            echo json_encode("Page parameter must be an integer");
            exit();
        }
        if($page <= 0) {
            //Bad request
            http_response_code(400);
            echo json_encode("Page parameter must be greater than zero");
            exit();
        }
        if (empty($size)){
            $size = 10;
        }else{
            if(!is_numeric($size)) {
                //Bad request
                http_response_code(400);
                echo json_encode("Size parameter must be an integer");
                exit();
            }
            if($size <= 0) {
                //Bad request
                http_response_code(400);
                echo json_encode("Size parameter must be greater than zero");
                exit();
            }
        }
    
        $offset = ($page - 1) * $size;

        $sql .=" ORDER BY presentation.id LIMIT $size OFFSET $offset";

    }else{
        $page = 1;
        $size = 8000;
        $offset = ($page - 1) * $size;

        $sql .=" ORDER BY presentation.id LIMIT $size OFFSET $offset";
    }

    $data = execute_SQL($sql, $param);

    echo json_encode($data);

}
