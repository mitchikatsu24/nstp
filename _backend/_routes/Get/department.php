<?php 
    //Add codes here...
    $sql = "select * from department";

    $response = execute_select($sql);

    json_response($response);


?>