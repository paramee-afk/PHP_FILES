<?php
$filename = "newfile.txt";
$text = "อะไรวะ เรียบร้อยแล้ว" . date("H:i:s") . "\n";

$file = fopen($filename, "a");
fwrite($file, $text);
fclose($file);

echo "เขียนข้อมูลไฟล์ให้แล้ว";
?>