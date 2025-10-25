<?php 
    //Add codes here...
    $sql = "SELECT * FROM `student_information` s, campus c, department d where s.campus = c.campus_id and s.course = d.department_id;";

    $response = execute_select($sql);

    json_response($response);


?>