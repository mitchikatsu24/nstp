<?php //route: faculty/add

//Add codes here...

use Classes\Request;
use Classes\Response;
use Tables\Faculty;

$faculty_Fname = Request::post("faculty_Fname");
$faculty_Mname = Request::post("faculty_Mname");
$faculty_Lname = Request::post("faculty_Lname");
$username = Request::post("username");
$password = Request::post("password");
$campus = Request::post("campus");
$section = Request::post("section");
$component = Request::post("component");

if(! $faculty_Fname){
    Response::code(404)->message("Firstname is required")->send();
}

if(! $faculty_Lname){
    Response::code(404)->message("Lastname is required")->send();
}

if(! $username || ! $password){
    Response::code(404)->message("Username & Password is required")->send();
}

if(! $campus){
    Response::code(404)->message("Campus is required")->send();
}

if(! $section){
    Response::code(404)->message("Section is required")->send();
}


Faculty::insert([
    "faculty_Fname" => $faculty_Fname,
    "faculty_Mname" => $faculty_Mname,
    "faculty_Lname" => $faculty_Lname,
    "username" => $username,
    "password" => $password,
    "campus" => $campus,
    "section" => $section,
    "component" => $component,
    "type" => "instructor"
]);

Response::code(200)->message("Faculty added")->send();
