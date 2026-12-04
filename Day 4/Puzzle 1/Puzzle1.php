<?php

$filename = "input.txt";

if (!file_exists($filename)) {
    die("File not found: $filename\n");
}

$handle = fopen($filename, "r");
if (!$handle) {
    die("Unable to open file: $filename\n");
}

$totalInstructions = 0;

while (($line = fgets($handle)) !== false) {
    $barcode = trim($line);
    if ($barcode === "") continue;

    $length = strlen($barcode);
    $minimumInstructions = $length;

    for ($period = 1; $period <= $length; $period++) {
        $instructions = array_fill(0, $period, null);
        $matches = true;

        for ($i = 0; $i < $length; $i++) {
            $color = $barcode[$i];
            if ($color === "?") continue;

            $position = $i % $period;
            if ($instructions[$position] !== null && $instructions[$position] !== $color) {
                $matches = false;
                break;
            }

            $instructions[$position] = $color;
        }

        if ($matches) {
            $minimumInstructions = $period;
            break;
        }
    }

    $totalInstructions += $minimumInstructions;
}

fclose($handle);

echo $totalInstructions . PHP_EOL;
?>
