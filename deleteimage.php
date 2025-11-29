<?php


if (isset($_GET['id'])) {
    $imageId = $_GET['id'];



    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "resturent";

    $conn = new mysqli($servername, $username, $password, $dbname);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    
    $sql = "DELETE FROM images WHERE id = $imageId";

    if ($conn->query($sql) === TRUE) {
        echo "Image deleted successfully!";
    } else {
        echo "Error deleting image: " . $conn->error;
    }

    $conn->close();
} else {
    echo "Image ID not provided.";
}
?>
