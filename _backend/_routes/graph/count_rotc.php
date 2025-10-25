<?php //route: graph/count_rotc

//Add codes here...

//Add codes here...

//Add codes here...
use Classes\Request;
use Classes\Response;
use Tables\Student_information;

$count = Student_information::count(["nstp_component" => "ROTC"]);

Response::code(200)->var(["count"=>$count])->send();