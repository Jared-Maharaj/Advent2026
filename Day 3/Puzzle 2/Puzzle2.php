<?php

$filename = "input.txt";

if (!file_exists($filename)) {
    die("File not found: $filename\n");
}

$handle = fopen($filename, "r");
if (!$handle) {
    die("Unable to open file: $filename\n");
}

$trees = [];
$treePositions = [];
$row = 0;

while (($line = fgets($handle)) !== false) {
    $line = rtrim($line, "\r\n");
    for ($column = 0; $column < strlen($line); $column++) {
        if ($line[$column] === "#") {
            $key = $column . "," . $row;
            $trees[$key] = true;
            $treePositions[] = [$column, $row];
        }
    }
    $row++;
}

fclose($handle);

$treeCount = count($treePositions);
$squareCandidates = 0;

for ($i = 0; $i < $treeCount; $i++) {
    [$x1, $y1] = $treePositions[$i];

    for ($j = $i + 1; $j < $treeCount; $j++) {
        [$x2, $y2] = $treePositions[$j];
        $dx = $x2 - $x1;
        $dy = $y2 - $y1;

        foreach ([[-$dy, $dx], [$dy, -$dx]] as [$offsetX, $offsetY]) {
            $x3 = $x1 + $offsetX;
            $y3 = $y1 + $offsetY;
            $x4 = $x2 + $offsetX;
            $y4 = $y2 + $offsetY;

            if (
                isset($trees[$x3 . "," . $y3]) &&
                isset($trees[$x4 . "," . $y4])
            ) {
                $squareCandidates++;
            }
        }
    }
}

$squareCount = (int)($squareCandidates / 4);

echo $squareCount;
