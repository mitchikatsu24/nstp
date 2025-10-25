<?php 
    //Add codes here...

    $data = postdata();

    $data['type'] = "coordinator";
    $result = execute_insert("tbl_admin", $data);

    success_response($result);


?>