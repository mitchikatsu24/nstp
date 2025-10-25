<?php //route: grades/get

//Add codes here...

use Classes\DB;
use Classes\Response;

$grades = DB::query("select s.firstname, s.lastname, s.course, s.section, s.campus, c.name, g.grades, g.term, g.semester from add_grades g, component c, students s where g.student = s.id and c.component_id = s.component;");

Response::code(200)->data($grades)->send();