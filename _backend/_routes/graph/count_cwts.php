<?php //route: graph/count_cwts

//Add codes here...

//Add codes here...
use Classes\Request;
use Classes\Response;
use Tables\Student_information;

$count = Student_information::count(["nstp_component" => "CWTS"]);

Response::code(200)->var(["count"=>$count])->send();