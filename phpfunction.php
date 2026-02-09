<?php
$filename="file.txt";
$file=fopen("file.txt",'w');
echo fwrite($file,"Hello Buddies");
echo fwrite($file,"Welcome to PHP programming");
$file=fopen("file.txt","r");
echo fread($file,filesize($filename));
fclose($file);

// file_put_contents
file_put_contents("Sample.txt","This is a sample file created using  function");
echo "Created successfully";

echo file_get_contents("Sample.txt");

$lines=file("file.txt");
print_r($lines);
echo "<br>";

// File information
$filename = "file.txt";
echo "Exists:".file_exists($filename)."<br>";
echo "Size:".filesize($filename)."<br>";
echo "Type:".filetype($filename)."<br>";
echo "Last Accessed:".date("d-m-Y H:i:s", fileatime($filename))."<br>";
echo "Last Modified:".date("d-m-Y H:i:s", filemtime($filename))."<br>";
echo "Change time:".date("d-m-Y H:i:s", filectime($filename))."<br>";
echo "Permissions:".substr(sprintf('%o', fileperms($filename)), -4)."<br>";
echo "owner:".fileowner($filename)."<br>";
echo "Group:".filegroup($filename)."<br>";

// file and folder
mkdir("myfolders");
echo "created successfully";
copy("file.txt","myfile.txt");
rename("myfile.txt","newfile.txt");
unlink("newfile.txt");
rmdir("myfolders");  

echo is_file("sample.txt");
echo is_dir("myfolders");
$dir=".";
$files=scandir($dir);
print_r($files);
$dir = opendir(".");
while(($file = readdir($dir)) !== false){
    echo $file . "<br>";
}
closedir($dir);
echo "Current Directory: " . getcwd();

$file = fopen("file.txt", "a");   
if (flock($file, LOCK_EX)) {     
    fwrite($file, "Hello, this line is safely written\n");
    flock($file, LOCK_UN);
}

?>