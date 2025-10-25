<?php
use Classes\Request;
use Classes\Response;
use Tables\add_grades;

$grades = Request::post("grades");
$term = Request::post("term");
$semester = Request::post("semester");
$student = Request::post("student");

if(! $grades){
    Response::code(404)->message("grade is required")->send();
}

if(! $term){
    Response::code(404)->message("term is required")->send();
}

if(! $semester){
    Response::code(404)->message(" semester is required")->send();
}
add_grades::insert([
    "grades" => $grades,
    "term" => $term,
    "semester" => $semester,
    "student" => $student,
    "date" => now()

]);
Response::code(200)->message("grade added")->send();
