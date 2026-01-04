<?php
$filename = "C:\\php ex\\2midel 9 file session\\Data\\f2.txt";
$fp = fopen($filename, "r+"); // *Open file in read and write mode
$line = fgets($fp);
echo $line;
fwrite($fp, "Uranus\n");
$line = fgets($fp);
echo $line;
fseek($fp, 0); // Move pointer to the beginning
fwrite($fp, "venus");
fclose($fp);