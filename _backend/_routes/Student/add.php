<?php 
    //Add codes here...

    $data = postdata();

    $result = execute_insert("users", $data);

    success_response($result);


?>