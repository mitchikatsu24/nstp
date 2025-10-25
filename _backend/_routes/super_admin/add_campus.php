<?php 
    //Add codes here...

    $data = postdata();

    $result = execute_insert("campus", $data);

    success_response($result);


?>