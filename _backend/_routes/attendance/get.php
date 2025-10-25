<?php //route: attendance/get

//Add codes here...
use Classes\Response;
use Tables\Tbl_attendance;
use Classes\DB;
$param = [now("Y-m-d")];
$get = DB::query("SELECT t.id, s.firstname, s.lastname, s.course, s.section, t.date FROM `students` s, tbl_attendance t where t.student_id = s.id and t.date = ?", $param);

Response::code(200)->data($get)->send();