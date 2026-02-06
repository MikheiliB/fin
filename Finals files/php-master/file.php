<?php

$file=fopen("file.txt","r");
while(!feof($file)){
    $line=fgetc($file);
    echo $line."<br>";
}
fclose($file);



// file_exists($file);

// fwrite($file, "hellow\n");
// fclose($file);

?>