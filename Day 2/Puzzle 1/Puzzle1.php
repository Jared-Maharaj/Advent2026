<?php

$filename = "input.txt";

if (!file_exists($filename)) {
    die("File not found: $filename\n");
}

$handle = fopen($filename, "r");
if (!$handle) {
    die("Unable to open file: $filename\n");
}

$program = trim(stream_get_contents($handle));
fclose($handle);

$waypoints = ["r" => 0, "o" => 1, "y" => 2, "g" => 3, "b" => 4, "v" => 5];
$currentPosition = 0;
$distance = 0;

for ($i = 0; $i < strlen($program); $i++) {
    $color = $program[$i];
    if (!isset($waypoints[$color])) {
        continue;
    }

    $targetPosition = $waypoints[$color];
    $stepDistance = ($targetPosition - $currentPosition + 6) % 6;
    if ($stepDistance === 0) {
        $stepDistance = 6;
    }

    $distance += $stepDistance;
    $currentPosition = $targetPosition;
}

echo $distance;
