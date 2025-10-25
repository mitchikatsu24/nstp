<?php
use Classes\Migration;


Migration::table("authorization",[
    "id" => "@primary",
    "key" => "text",
    "user" => ["int"=>11],
    "status" => ["int"=>1, "default"=>1],
]);

Migration::table("logs",[
    "id" => "@primary",
    "message" => "text",
    "type" => ["varchar"=>"20"],
]);

Migration::table("user", [
    "id" => "@primary",
    "username" => "varchar",
    "password" => "varchar",
    "fullname" => "varchar",
    "status" => ["int"=>11, "default"=>1],
]);

Migration::table_ts("faculty", [
    "id" => "@primary",
    "faculty_Fname" => "varchar",
    "faculty_Mname" => "varchar",
    "faculty_Lname" => "varchar",
    "username" => "varchar",
    "password" => "varchar",
    "campus" => "int",
    "section" => "int",
    "component" => "int"
]);
Migration::table_ts("add_grades", [
    "id" => "@primary",
    "grades"=> "float",
    "term" => "varchar",
    "semester" => "varchar",
    "student" => "int",
    "date" => "datetime"

]);













?>