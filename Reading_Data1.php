<?php
$filename = "C:\\php ex\\2midel 9 file session\\Data\\f1.txt";
$fp = fopen($filename, "r");
while ($line = fgets($fp)) {
    echo $line;
}
rewind($fp);
fseek($fp, 7);
fseek($fp, -1, SEEK_END);
while ($line = fgets($fp)) {
    echo $line;
}
fclose($fp);

$data = file($filename);
echo $data[3];
print_r($data);

echo "\n";
$data = file_get_contents($filename);
echo $data;