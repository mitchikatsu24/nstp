<?php //route: faculty/import

//Add codes here...

use Classes\Response;
use Shuchkin\SimpleXLSX;
use Tables\Imported;


if ($xlsx = SimpleXLSX::parse($_FILES['file']['tmp_name'])) {
   $data =  $xlsx->rows();
   $arr = [];
   foreach($data as $key=>$value){
        foreach($value as $k=>$v){
            if($k == 0){
                $arr[$key]['firstname'] = $v;
            }else if($k == 1){
                $arr[$key]["lastname"] = $v;
            }
            else if($k == 2){
                $arr[$key]['course'] = $v;
            }
        }
        $check = Imported::findOne([
            "firstname" => $arr[$key]["firstname"],
            "lastname" => $arr[$key]["lastname"]
        ]);
        if($check){
            continue;
        }
        Imported::insert($arr[$key]);
   }

   Response::code(200)->data([])->send();
   
} else {
    echo SimpleXLSX::parseError();
}






?>