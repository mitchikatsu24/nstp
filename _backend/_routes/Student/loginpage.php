<?php //route: student/loginpage

//Add codes here...

use Tables\Students;
use Classes\Request;
use Classes\Response;

$gmail = Request::input("gmail");
$password = Request::post("password");

if(! $gmail){
    Response::code(300)->message("gmail is required")->send();
}
if(! $password){
    Response::code(300)->message("password is required")->send();
}

$login = Students::findOne([
    "gmail" => $gmail,
    "password" => $password
]);

if(! $login){
    Response::code(300)->message("Incorrect username & password")->send();
}

Response::code(200)->message("Login success")->data($login)->send();









?>