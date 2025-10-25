<?php 
    //Add codes here...
    $id = post("id");

    $delete = ["user_id" => $id];

    $result = execute_delete("student_information", $delete);

    success_response($result);

?>