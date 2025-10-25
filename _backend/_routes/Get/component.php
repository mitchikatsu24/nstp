<?php //route: get/component

//Add codes here...
use Tables\Component;
use Classes\Response;

$all = Component::all();

Response::code(200)->var(["components"=>$all])->send();












?>