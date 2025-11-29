<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <title>Products</title>
    <style>
        .navbaralign{
            display: flex;
            justify-content: center;
        }
        #slider img {
            max-width: 100%;
            height: auto;
        }
        .product-card {
            cursor: pointer;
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

<!-- Navbar -->
<div class="navbaralign">
    <nav class="navbar navbar-expand-lg navbar-light">
        <div class="navbar-collapse">
            <ul class="navbar-nav">
                <li class="nav-item"><a class="nav-link" href="Home.html">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="About-Us.html">About Us</a></li>
                <li class="nav-item"><a class="nav-link" href="Products.html">Products</a></li>
                <li class="nav-item"><a class="nav-link" href="Contact-Us.html">Contact Us</a></li>
            </ul>
        </div>
    </nav>
</div>

<!-- Product Section -->
<div class="container mt-5">
    <h2 class="text-center">Products</h2>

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

if (!$result) {
    die("Query failed: " . $conn->error);
}

while ($row = $result->fetch_assoc()) {
    echo "<div class='col-sm-4 product-card  text-center' data-toggle='modal'>";
    echo "<div class='card'>";
    echo "<img src='" . $row['image_path'] . "' class='card-img-top'>";
    echo "<div class='card-body'>";
    echo "<p class='card-text'>{$row['caption']}</p>";
    echo "</div>";
    echo "</div>";
    echo "</div>";
}

$conn->close();
?>

    </div>
</div>


<!-- Product Modals -->
<!-- Product 1 Modal -->
<div class="modal fade" id="productModal1" tabindex="-1" role="dialog" aria-labelledby="productModalLabel1" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="productModalLabel1">Mutton Biryani</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>Indulge in the regal flavors of our signature dish, the Royal Mutton Biryani. Carefully crafted to perfection, this aromatic masterpiece is a celebration of the finest ingredients and traditional culinary expertise. Savor the richness of succulent mutton, delicately marinated and slow-cooked with fragrant basmati rice, creating a symphony of flavors that will transport you to the heart of authentic South Asian cuisine.</p>
            </div>
        </div>
    </div>
</div>
<!-- Product 2 Modal -->
<div class="modal fade" id="productModal2" tabindex="-1" role="dialog" aria-labelledby="productModalLabel2" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="productModalLabel2">spaghetti</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>Embark on a culinary journey to Italy with our Classic Italian Spaghetti, a timeless dish that captures the essence of traditional Italian flavors. Crafted with passion and precision, each strand of al dente spaghetti is generously coated in a luscious tomato and herb-infused sauce, creating a symphony of tastes that will transport you to the charming streets of Italy.</p>
            </div>
        </div>
    </div>
</div>
<!-- Product 3 Modal -->
<div class="modal fade" id="productModal3" tabindex="-1" role="dialog" aria-labelledby="productModalLabel3" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="productModalLabel3">Chicken Manchurian</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>Embark on a journey of bold and vibrant flavors with our Spicy Chicken Manchurian, a tantalizing fusion of Chinese and Indian culinary traditions. This dish is a testament to the art of balancing sweet, spicy, and tangy elements, creating an explosion of taste that will transport you to the bustling streets of Asia. Succulent pieces of chicken, perfectly seasoned and coated in a zesty sauce, make this a favorite among those who crave a delightful and spicy culinary adventure.</p>
            </div>
        </div>
    </div>
</div>
<!-- Product 4 Modal -->
<div class="modal fade" id="productModal4" tabindex="-1" role="dialog" aria-labelledby="productModalLabel4" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="productModalLabel4">Aloo Bhujia</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>Savor the irresistible flavors of our Aloo Bhujia Chaat Delight, a delightful and crunchy snack that embodies the essence of Indian street food. This popular chaat is a celebration of crispiness, spiciness, and tanginess, featuring golden-fried potato strands, vibrant chutneys, and an array of tantalizing spices. Perfect as a quick appetizer or a flavorful snack to share, our Aloo Bhujia Chaat Delight is a must-try for those seeking a burst of flavors in every bite.</p>
            </div>
        </div>
    </div>
</div>
<!-- Product 5 Modal -->
<div class="modal fade" id="productModal5" tabindex="-1" role="dialog" aria-labelledby="productModalLabel5" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="productModalLabel5">Alfredo Pasta</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>Immerse yourself in the velvety indulgence of our Creamy Alfredo Pasta Extravaganza, a culinary masterpiece that marries simplicity with sophistication. This classic Italian dish is a testament to the art of creating a rich and satisfying pasta experience. With a luscious Alfredo sauce, perfectly cooked pasta, and a symphony of complementary flavors, our Alfredo Pasta promises a luxurious journey for your taste buds.</p>
            </div>
        </div>
    </div>
</div>
<!-- Product 6 Modal -->
<div class="modal fade" id="productModal6" tabindex="-1" role="dialog" aria-labelledby="productModalLabel6" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="productModalLabel6">Kofta pulao</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>Experience the regal flavors of our Royal Kofta Pulao, a culinary masterpiece that seamlessly blends aromatic spices, tender koftas, and fragrant basmati rice. Crafted with passion and precision, each bite of this royal feast transports you to a world of indulgence and rich heritage. Savor the sophistication of our Royal Kofta Pulao—a dish fit for those seeking the pinnacle of taste and luxury in every mouthful.</p>
            </div>
        </div>
    </div>
</div>

<!-- Footer -->
<!-- Remove the container if you want to extend the Footer to full width. -->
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
