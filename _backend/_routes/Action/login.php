<?php 
    $username = input("email");
    $password = input("password");
    
    $result = "select * from tbl_admin where email = ? and password = ?";
    $param = [$username,$password];
    $select = execute_select($result,$param);
    $first_row = $select['first_row'] ?? [];
    if($select['hasresults'] ?? false){
        $_SESSION['campus'] = $first_row['campus'];
        $_SESSION['type'] = $first_row['type'];
        $_SESSION['admin_id'] = $first_row['admin_id'];
    }
    json_response($select);
    


?>