<?php
$myfile = fopen("newfile.txt", "w") or die("Unable to open file!");
$txt = "Chatmongkhon\n";
fwrite($myfile, $txt);
$txt = "PingPing\n";
fwrite($myfile, $txt);
fclose($myfile);
echo "บันทึกข้อมูลเรียบร้อย"
?>