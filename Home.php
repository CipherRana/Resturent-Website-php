<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <title>Home</title>
    <style>
        #slider img {
            max-width: 100%; /* Make sure the image does not exceed its container */
            height: auto; /* Maintain the aspect ratio */
        }
        .nav-item {
           margin-right:10%; 
}
        
    </style>
</head>
<body>

<!-- Logo -->
<div class="logo-container">
    <a class="navbar-brand" href="#"><img src="https://img.freepik.com/premium-vector/restaurant-logo-design-template_79169-56.jpg" width="50px" height="50px" alt="Logo"></a>
    <i class="fa-brands fa-facebook"></i>
    <i class="fa-brands fa-youtube"></i>
    <i class="fa-brands fa-instagram"></i>
    <i class="fa-brands fa-twitter"></i>
</div>

<div class="container-fluid bg-dark">
    <div class="row">
        <div class="col-12">
            <nav class="navbar navbar-expand-lg navbar-dark">

                <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav"
                        aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav">
                        <li class="nav-item ">
                            <a class="nav-link" href="Home.php">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="About-Us.html">About</a>
                        </li>
                        <li class="nav-item ">
                            <a class="nav-link" href="Products.php">Products</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="proccess_form.php">Contact</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="Admin.php">Admin</a>
                        </li>
                    </ul>
                </div>
            </nav>
        </div>
    </div>
</div>

<!-- Navbar -->
<!-- <div class="navbaralign">
<nav class="navbar navbar-expand-lg navbar-light">
    <div class="navbar-collapse">
        <ul class="navbar-nav">
            <li class="nav-item"><a class="nav-link" href="Home.html">Home</a></li>
            <li class="nav-item"><a class="nav-link" href="About-Us.html">About Us</a></li>
            <li class="nav-item"><a class="nav-link" href="Products.php">Products</a></li>
            <li class="nav-item"><a class="nav-link" href="Contact-Us.html">Contact Us</a></li>
            <li class="nav-item"><a class="nav-link" href="adminLogin.html">Admin</a></li>
        </ul>
    </div>
</nav>
</div> -->
<!-- Slider -->
<div id="slider" class="carousel slide" data-ride="carousel">
    <div class="carousel-inner">
        <div class="carousel-item active">
            <img class="slider1" src="https://images6.alphacoders.com/439/439410.jpg" class="d-block w-100" alt="Slide 1">
            <div class="carousel-caption d-none d-md-block">
                <h3>Roasted Chicken</h3>
                <p>Delicious Pakistani Recipe</p>
            </div>
        </div>
        <div class="carousel-item">
            <img src="https://i.pinimg.com/originals/83/36/7e/83367edbb31320a70802583eccd00240.jpg" class="d-block w-100" alt="Slide 2">
            <div class="carousel-caption d-none d-md-block">
                <h3>Tandoori Sajji</h3>
                <p>Special Recipe Coated with Olive Oil</p>
            </div>
        </div>
        <!-- Add more carousel items as needed -->
    </div>
    <a class="carousel-control-prev" href="#slider" role="button" data-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="sr-only">Previous</span>
    </a>
    <a class="carousel-control-next" href="#slider" role="button" data-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="sr-only">Next</span>
    </a>
</div>


<!-- Headings -->
<div class="container mt-3">
    <h1 class="text-center">Restaurant Special Meals</h1>
    <h2 class="text-center">Recently Added to the Menu</h2>

    <!-- Product Images -->
    <div class="row">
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
            
            echo "<div class='col-sm-4 text-center'>";
            echo "<img src='" . $row['image_path'] . "' alt='" . $row['caption'] . "' title='" . $row['caption'] . "' style='width: 250px; height: 250px;'>";
            echo "<h4>" . $row['caption'] . "</h4>";
            echo "</div>";
        }

        $conn->close();
        ?>
    </div>
</div>



<!-- Footer -->

<div class="my-5">

    <footer class="text-center text-lg-start" style="background-color: #db6930;">
      <div class="container d-flex justify-content-center py-5">
        <button type="button" class="btn btn-primary btn-lg btn-floating mx-2" style="background-color: #54456b;">
          <i class="fab fa-facebook-f"></i>
        </button>
        <button type="button" class="btn btn-primary btn-lg btn-floating mx-2" style="background-color: #54456b;">
          <i class="fab fa-youtube"></i>
        </button>
        <button type="button" class="btn btn-primary btn-lg btn-floating mx-2" style="background-color: #54456b;">
          <i class="fab fa-instagram"></i>
        </button>
        <button type="button" class="btn btn-primary btn-lg btn-floating mx-2" style="background-color: #54456b;">
          <i class="fab fa-twitter"></i>
        </button>
      </div>
  
      <!-- Copyright -->
      <div class="text-center text-white p-3" style="background-color: rgba(0, 0, 0, 0.2);">
        © 2023 Copyright:
        <a class="text-white" href="https://mdbootstrap.com/">Rajpoot.com</a>
      </div>
      <!-- Copyright -->
    </footer>
    
  </div>
  <!-- End of .container -->

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.10.2/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

</body>
</html>
