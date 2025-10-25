<?php 
    $username = input("email");
    $password = input("password");
    
    $result = "select * from faculty where username = ? and password = ?";
    $param = [$username,$password];
    $select = execute_select($result,$param);
    $first_row = $select['first_row'] ?? [];
    if($select['hasresults'] ?? false){
        $_SESSION['campus'] = $first_row['campus'];
        //$_SESSION['type'] = $first_row['type'];
        $_SESSION['id'] = $first_row['id'];
    }
    json_response($select);
    


?>