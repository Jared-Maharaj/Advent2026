<?php

$filename = "input.txt";

if (!file_exists($filename)) {
    die("File not found: $filename\n");
}

$barcode = file_get_contents($filename);
if ($barcode === false) {
    die("Unable to open file: $filename\n");
}

$barcode = preg_replace('/\s+/', '', $barcode);
$length = strlen($barcode);

if ($length === 0) {
    die("The barcode is empty.\n");
}

$knownPositions = [];
$knownColors = [];
for ($i = 0; $i < $length; $i++) {
    if ($barcode[$i] !== "?") {
        $knownPositions[] = $i;
        $knownColors[] = $barcode[$i];
    }
}

$minimumInstructions = $length;

for ($period = 1; $period <= $length; $period++) {
    $instructions = [];
    $matches = true;

    foreach ($knownPositions as $index => $position) {
        $slot = $position % $period;
        $color = $knownColors[$index];

        if (isset($instructions[$slot]) && $instructions[$slot] !== $color) {
            $matches = false;
            break;
        }

        $instructions[$slot] = $color;
    }

    if ($matches) {
        $minimumInstructions = $period;
        break;
    }
}

echo $minimumInstructions . PHP_EOL;
?>
