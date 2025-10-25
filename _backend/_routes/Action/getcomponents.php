<?php

$sql = "select * from component";
$result = execute_select($sql);
json_response($result);
?>