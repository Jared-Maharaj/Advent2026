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
$counts = array_fill_keys(array_keys($waypoints), 0);

for ($i = 0; $i < strlen($program); $i++) {
    $color = $program[$i];
    if (isset($counts[$color])) {
        $counts[$color]++;
    }
}

$currentPosition = 0;
$distance = 0;

while (array_sum($counts) > 0) {
    $bestColor = null;
    $bestDistance = -1;

    foreach ($waypoints as $color => $targetPosition) {
        if ($counts[$color] === 0) {
            continue;
        }

        $stepDistance = ($targetPosition - $currentPosition + 6) % 6;
        if ($stepDistance === 0) {
            $stepDistance = 6;
        }

        if ($stepDistance > $bestDistance) {
            $bestDistance = $stepDistance;
            $bestColor = $color;
        }
    }

    $distance += $bestDistance;
    $currentPosition = $waypoints[$bestColor];
    $counts[$bestColor]--;
}

echo $distance;
