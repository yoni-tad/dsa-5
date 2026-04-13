<?php

function quickSort($array, $depth = 0) {
    if (count($array) <= 1) {
        return $array;
    }
    $pivot = $array[0];
    $left = [];
    $right = [];
    for ($i = 1; $i < count($array); $i++) {
        if ($array[$i] <= $pivot) {
            $left[] = $array[$i];
        } else {
            $right[] = $array[$i];
        }
    }
    $indent = str_repeat("  ", $depth);
    echo $indent . "Pivot chosen: $pivot\n";
    echo $indent . "Left: [" . implode(", ", $left) . "] | Right: [" . implode(", ", $right) . "]\n\n";
    $sortedLeft = quickSort($left, $depth + 1);
    $sortedRight = quickSort($right, $depth + 1);
    return array_merge($sortedLeft, [$pivot], $sortedRight);
}

$array = [38, 27, 43, 3, 9, 82, 10];
echo "Original Array: [" . implode(", ", $array) . "]\n\n";

$sorted = quickSort($array);
echo "\nFinal Sorted Array: [" . implode(", ", $sorted) . "]\n";

?>