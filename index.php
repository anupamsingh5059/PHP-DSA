<?php
  $arr= [22, 12, 15, 12, 44, 44, 15];

  echo "<pre>";
  print_r($arr);
  echo "</pre>";


  $uniqueArr= [];
    foreach($arr as $value){
        if(!in_array($value, $uniqueArr)){
        $uniqueArr[] = $value;
        }
    }
    echo "<pre>";
    print_r($uniqueArr);
    echo "</pre>";



?>