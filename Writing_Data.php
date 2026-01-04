<?php
$filename = "C:\\php ex\\2midel 9 file session\\Data\\f2.txt";
// $fp = fopen($filename, "w"); // *Open file in write mode
$fp = fopen($filename, "a"); // *Open file in append mode

fwrite($fp, "Uttom.\n");
fwrite($fp, "Sorol.\n");
fwrite($fp, "Bulbul.\n");
fclose($fp);