<?php //route: graph/count_lts

//Add codes here...
use Classes\Request;
use Classes\Response;
use Tables\Student_information;

$count = Student_information::count(["nstp_component" => "LTS"]);

Response::code(200)->var(["count"=>$count])->send();