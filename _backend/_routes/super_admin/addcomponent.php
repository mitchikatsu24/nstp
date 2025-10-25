<?php 
    //Add codes here...

    $data = postdata();

    $result = execute_insert("component", $data);

    success_response($result);


?>