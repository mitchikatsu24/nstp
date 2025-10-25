<?php 
    //Add codes here...
    $id = post("id");
    $sql = "SELECT * FROM `student_information` s, campus c, department d where s.campus = c.campus_id and s.course = d.department_id and s.id = ?;";
    $param = [$id];
    $response = execute_select($sql, $param);

    json_response($response);


?>