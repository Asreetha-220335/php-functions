<?php
if (isset($_POST["upload"])){
    $filename=$_FILES['myfile']['name'];
    $tmpfile=$_FILES["myfile"]['tmp_name'];
    $folder="uploads/".$filename;
    if(move_uploaded_file($tmpfile,$folder)){
        echo "File uploaded successfully";
        echo "<a href='upload.php?file=$filename'>
            <button>Download file</button></a>";
    }
    else{
        echo "Failed to upload file";
    }
}
if(isset($_GET['file'])){
     $file="uploads/".$_GET['file'];
    if(file_exists($file)){
        header('Content-Description: File Transfer');
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="'.basename($file).'"');

        header('Content-Length: ' . filesize($file));
        readfile($file);
        exit;
    }
}

?>