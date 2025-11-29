<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Image Upload</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            text-align: center;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }

        h2 {
            color: #333;
            margin-bottom: 20px;
        }

        #uploadForm {
            max-width: 400px;
            margin: 20px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #555;
        }

        input[type="file"],
        input[type="text"],
        input[type="submit"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 16px;
        }

        input[type="submit"] {
            background-color: #4caf50;
            color: #fff;
            cursor: pointer;
        }

        input[type="submit"]:hover {
            background-color: #45a049;
        }

        .gallery {
            max-width: 800px;
            margin: 20px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .imgs {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            margin-top: 20px;
        }

        .imgs div {
            text-align: center;
            margin: 10px;
            position: relative;
        }

        .imgs img {
            max-width: 200px;
            max-height: 200px;
            display: block;
            margin-bottom: 5px;
            border-radius: 8px;
            box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);
        }

        .imgs .caption {
            color: #555;
            margin-bottom: 10px;
        }

        .delete-btn {
            background-color: #ff5c5c;
            color: #fff;
            border: none;
            padding: 5px 10px;
            cursor: pointer;
            border-radius: 4px;
        }

        .delete-btn:hover {
            background-color: #e74c4c;
        }
    </style>
</head>
<body>
    <h2>Image Upload</h2>
    <form id="uploadForm" action="uploadimage.php" method="post" enctype="multipart/form-data">
        <label for="image">Select Image:</label>
        <input type="file" name="image" id="image" accept="image/*" required>
        
        <label for="caption">Caption:</label>
        <input type="text" name="caption" id="caption" required>

        <input type="submit" value="Upload Image">
    </form>

    <section class="gallery">
        <h2>Image Gallery</h2>
        <div class="imgs">
        <?php
        
        $servername = "localhost"; 
        $username = "root"; 
        $password = ""; 
        $dbname = "resturent"; 

       
        $conn = new mysqli($servername, $username, $password, $dbname);

      
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        
        $sql = "SELECT * FROM images";
        $result = $conn->query($sql);
        
      
        while ($row = $result->fetch_assoc()) {
           
            echo "<div>";
            echo "<img src='" . $row['image_path'] . "' alt='" . $row['caption'] . "' title='" . $row['caption'] . "' >";
            echo "<p class='caption'>" . $row['caption'] . "</p>";
            echo "<button class='delete-btn' onclick='deleteImage(" . $row['id'] . ")'>Delete</button>";
            echo "</div>";
        }
        
        $conn->close();
        ?>
    </div>

    <script>
        function deleteImage(imageId) {
            var confirmation = confirm("Are you sure you want to delete this image?");
            if (confirmation) {
                window.location.href = "deleteimage.php?id=" + imageId;
            }
        }
    </script>

    </section>
</body>
</html>
