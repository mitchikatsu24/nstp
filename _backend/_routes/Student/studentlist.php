<?php 
    //Add codes here...

    use Classes\Request;
    use Tables\Faculty;

    $id = post("id");

    $faculty = Faculty::findOne(["id"=>$id]);
    $campus = $faculty['campus'];
    $component = $faculty['component'];


    $sql = "select s.id, s.firstname, s.lastname,camp.name 'campus', s.section, c.name 'component' from students s, component c, campus camp where s.component = c.component_id and s.campus = camp.campus_id and s.component = ? and s.campus = ?";
    $result = execute_select($sql, [$component, $campus]);

    success_response($result);

?>