<?php

$n = 5;

for ($i = 1; $i <= $n; $i++) {

    // Print spaces
    for ($s = 1; $s <= $n - $i; $s++) {
        echo "&nbsp;&nbsp;";
    }

    // Print numbers
    for ($j = 1; $j <= $i; $j++) {
        echo $j . "&nbsp;&nbsp;";
    }

    echo "<br>";
}

?>

<!--
5-0-1=4
0<4;

<!-- 
   1
  1 2
 1 2 3
1 2 3 4
1 2 3 4 5
__________1
________1__2
______1__2__3
____1__2__3__4
__1__2__3__4__5


-->