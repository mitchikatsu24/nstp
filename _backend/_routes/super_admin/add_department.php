<?php 
    //Add codes here...

    $data = postdata();

    $result = execute_insert("department", $data);

    success_response($result);


?>