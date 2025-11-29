<?php
$host = "localhost"; 
$username = "root"; 
$password = ""; 
$database = "emailData"; 

$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST["name"];
    $email = $_POST["email"];
    $phone = $_POST["phone"];
    $role = $_POST["role"];
    $city = $_POST["city"];
    $message = $_POST["message"];

    $sql = "INSERT INTO customers (name, email, phone, role, city, message) VALUES ('$name','$email','$phone','$role','$city','$message')";
}
else{
   echo "error of request";
}
if ($conn->query($sql) === TRUE) {
    echo '<script>alert("Data submitted successfully!");</script>';
    } else {
    echo "Error inserting record:" .$conn->error. "\n";
    }

$conn->close();
?>
