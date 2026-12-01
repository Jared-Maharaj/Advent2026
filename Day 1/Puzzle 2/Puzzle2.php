<?php

$filename = "input.txt";

if (!file_exists($filename)) {
    die("File not found: $filename\n");
}

$handle = fopen($filename, "r");
if (!$handle) {
    die("Unable to open file: $filename\n");
}

$counts = [];

while (($line = fgets($handle)) !== false) {
    $id = trim($line);
    if ($id === "") continue;

    if (!ctype_digit($id)) {
        continue;
    }

    $id = (string)(int)$id;
    if (!isset($counts[$id])) {
        $counts[$id] = 0;
    }
    $counts[$id]++;
}

fclose($handle);

if (count($counts) < 3) {
    die("The input must contain at least 3 different IDs.\n");
}

uksort($counts, function ($a, $b) use ($counts) {
    if ($counts[$a] !== $counts[$b]) {
        return $counts[$a] <=> $counts[$b];
    }
    return (int)$a <=> (int)$b;
});

$leastIds = array_slice(array_keys($counts), 0, 3);
$total = (int)$leastIds[0] * (int)$leastIds[1] * (int)$leastIds[2];

echo $total . PHP_EOL;
?>
