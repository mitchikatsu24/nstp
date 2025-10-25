<?php //route: graph/gendergraph

//Add codes here...

use Classes\Request;
use Classes\Response;
use Tables\Student_information;

$year = Request::post("year");
//$gender = Request::post("gender");

$female = 0;
$male = 0;

$findF = Student_information::find(["sex"=>"Female", "year_added"=>$year]);
$findM = Student_information::find(["sex"=>"Male", "year_added"=>$year]);

if($findF){
    $female = sizeof($findF);
}

if($findM){
    $male = sizeof($findM);
}

Response::code(200)->var(["female"=>$female, "male"=>$male])->send();

