<?php 
    //Add codes here...

    $post = post("search");
    $filter = "%".$post."%";
    $sql = "select * from campus where name like ? or address like ?";
    $param = [$filter, $filter];
    $result = execute_select($sql, $param);

    success_response($result);

?>