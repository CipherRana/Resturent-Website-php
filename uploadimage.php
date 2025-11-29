<?php
$servername = "localhost"; 
$username = "root"; 
$password = ""; 
$dbname = "resturent"; 


$conn = new mysqli($servername, $username, $password, $dbname);


if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $caption = $_POST["caption"];

    
    $targetDir = "Admin/";
    $targetFile = $targetDir . basename($_FILES["image"]["name"]);
    $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));


    $check = getimagesize($_FILES["image"]["tmp_name"]);
    if ($check !== false) {
    
        
        $sql = "INSERT INTO images (caption, image_path) VALUES ('$caption', '$targetFile')";
        if ($conn->query($sql) === TRUE) {
            echo "Image uploaded successfully!";
        } else {
            echo "Error: " . $sql . "<br>" . $conn->error;
        }
    } else {
        echo "File is not an image.";
    }
}

$conn->close();
?>
