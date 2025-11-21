<?php

  $array = [5, 3, 8, 1, 2, 7];

  $count=count($array);
  $temp=0;

  for($i=0; $i<$count; $i++){
      for($j=0; $j<$count; $j++){
          if($array[$j] > $array[$j+1]){
              //swap
              $temp = $array[$j];
              $array[$j] = $array[$j+1];
              $array[$j+1] = $temp;
          }
      }
  }
  echo "<pre>";
  print_r($array);
  echo "</pre>";
?>