<?php 
    //Add codes here...

    $sql = "select * from campus";

    $response = execute_select($sql);

    json_response($response);

?>