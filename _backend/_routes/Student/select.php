<?php 
    //Add codes here...

    $sql = "select * from users";
    $result = execute_select($sql);

    success_response($result);

?>