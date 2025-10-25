<?php //route: attendance/add

//Add codes here...
use Classes\Request;
use Classes\Response;
use Tables\Tbl_attendance;
use Tables\Students;
//SELECT t.id, s.firstname, s.lastname, s.course, s.section, t.date FROM `students` s, tbl_attendance t where t.student_id = s.id and t.date = ?
$id = Request::post("id");

$check = Students::findOne(["id"=>$id]);

if(! $check){
    Response::code(201)->message("Student not exist")->send();
}

$find = Tbl_attendance::find([
    "student_id" => $id,
    "date" => now("Y-m-d")
]);

if($find){
    Response::code(201)->message("Student already present")->send();
}

Tbl_attendance::insert([
    "student_id" => $id,
    "status" => 1,
    "date" => now("Y-m-d")
]);

Response::code(200)->send();
