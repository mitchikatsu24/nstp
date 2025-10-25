<?php
use Classes\DB;
use Classes\Request;
use Classes\Response;
use Tables\Student_information;

$data = postdata();

$first_name = Request::post("first_name");
$middle_name = Request::post("middle_name");
$last_name = Request::post("last_name");

$find = Student_information::findOne([
    "first_name" => $first_name,
    "middle_name" => $middle_name,
    "last_name" => $last_name
]);

if($find == true){
    Response::code(202)->message("Student already exist")->send();
}

$result =  DB::insert("student_information", $data);
//$result = execute_insert("student_information", $data);

Response::code(200)->message("Data inserted")->send();
?>