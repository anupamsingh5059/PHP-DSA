<?php



$st = "hello world hello php hello world";

echo $st . "<br>";

$words = explode(" ", $st);
echo "<pre>";
print_r($words);
echo "</pre>";
$uniqueWords = [];

foreach ($words as $word) {
    if (!in_array($word, $uniqueWords)) {
        $uniqueWords[] = $word;
    }
}

$st = implode(" ", $uniqueWords);

echo $st;

?>