<?php

$filename = "input.txt";

if (!file_exists($filename)) {
    die("File not found: $filename\n");
}

$handle = fopen($filename, "r");
if (!$handle) {
    die("Unable to open file: $filename\n");
}

$grid = [];
while (($line = fgets($handle)) !== false) {
    $line = trim($line);
    if ($line === "") continue;
    $grid[] = $line;
}

fclose($handle);

$height = count($grid);
if ($height === 0) {
    echo "0";
    exit;
}

$width = strlen($grid[0]);
$squareCount = 0;

for ($top = 0; $top < $height; $top++) {
    for ($left = 0; $left < $width; $left++) {
        if ($grid[$top][$left] !== "#") continue;

        for ($side = 1; $top + $side < $height && $left + $side < $width; $side++) {
            if (
                $grid[$top][$left + $side] === "#" &&
                $grid[$top + $side][$left] === "#" &&
                $grid[$top + $side][$left + $side] === "#"
            ) {
                $squareCount++;
            }
        }
    }
}

echo $squareCount;
