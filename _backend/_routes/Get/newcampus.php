<?php
//Add codes here...

use Classes\Request;
use Classes\Response;
use Classes\DB;

$sql = "select * from campus";

$campus = DB::query($sql);

Response::code(200)->var(["campus"=>$campus])->send();