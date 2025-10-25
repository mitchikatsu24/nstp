<?php //route: student/registration

//Add codes here...

use Classes\Request;
use Classes\Response;
use Tables\Students;
use Tables\Imported;
use Classes\Mail;
use Classes\Random;


$firstname = Request::input("firstname");
$lastname = Request::input("lastname");
$course = Request::input("course");
$section = Request::input("section");
$component = Request::input("component");
$gmail = Request::input("gmail");
$campus = Request::input("campus");

if(! $firstname){
    Response::code(300)->message("firstname is required")->send();
}
if(! $campus){
    Response::code(300)->message("campus is required")->send();
}
if(! $lastname){
    Response::code(300)->message("lastname is required")->send();
}
if(! $course){
    Response::code(300)->message("course is required")->send();
}
if(! $section){
    Response::code(300)->message("section is required")->send();
}
if(! $component){
    Response::code(300)->message("component is required")->send();
}
if(! $gmail){
    Response::code(300)->message("gmail is required")->send();
}

$check = Imported::findOne([
    "firstname" => $firstname,
    "lastname" => $lastname
]);

if(! $check){
    Response::code(300)->message("Your name is not on the list")->send();
}

$password = Random::integer(8);


$findgmail = Students::findOne([
    "gmail" => $gmail
]);

if($findgmail){
    Response::code(300)->message("gmail already in use, please ty diffirent one")->send();
}

Students::insert([
    "firstname" => $firstname,
    "lastname" => $lastname,
    "course" => $course,
    "section" => $section,
    "component" => $component,
    "gmail" => $gmail,
    "password" => $password, 
    "campus" => $campus
]);



try{
    Mail::send_email($gmail, "You are already registered", "Your password is: $password", "NSTP");
}catch(Throwable $e){
    
}

Response::code(200)->message("Inserted Successfuly")->send();











?>