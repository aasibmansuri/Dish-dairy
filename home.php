<?php
session_start();
include_once('connect.php');

if (!isset($_SESSION['email'])) {
    header("Location: index.php");
}
?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <link rel="shortcut icon" href="./public/images/DishDiaryLogo.png" type="image/x-icon">
    <title>welcome to DishDairy fatch your recipe</title>
</head>

<body class="bg-light">
    <!-- nav bar -->
    <?php
    include("navbar.php");
    ?>
    <!-- slider -->
    <?php
    include("slider.php");
    ?>

    <div class="container mt-3">
        <div class="d-flex gap-4 justify-content-md-center align-content-center p-3 bg-light rounded-5 overflow-auto">
            <div class="rounded-circle cursor" onclick="">
                <a href="./allblogs.php#Vegetarian" class="text-decoration-none txt-clr">
                    <img src="./public/images/vegdish.jpeg" alt="" class="rounded-circle cetogary-selecter">
                    <p class="text-center h5 ">Vegetarian</p>
                </a>
            </div>
            <div class="rounded-circle">
                <a href="./allblogs.php#burger" class="txt-clr text-decoration-none">
                    <img src="./public/images/burger-cet.webp" alt="burger" class="rounded-circle cetogary-selecter" >
                    <p class="text-center h5 ">Burger</p>
                </a>
            </div>
            <div class="rounded-circle">
                <a href="./allblogs.php#sandwich" class="txt-clr text-decoration-none">
                    <img src="./public/images/sandwich.jpeg" alt="snadwich" class="rounded-circle cetogary-selecter">
                    <p class="text-center h5 ">Sandwich</p>
                </a>
            </div>
                <!-- <div class="rounded-circle">
                    <a href="" class="txt-clr text-decoration-none">
                        <img src="./public/images/nonvegdish.jpeg" alt="non-veg" class="rounded-circle cetogary-selecter">
                        <p class="text-center h5 ">Non-Vag</p>
                    </a>
                </div> -->
            <div>
                <a href="./allblogs.php#soups" class="txt-clr text-decoration-none">
                    <img src="./public/images/soupp.jpeg" alt="soups"  class="rounded-circle cetogary-selecter">
                    <p class="text-center h5 ">Soups</p>
                </a>
            </div>
        </div>
    </div>





    <!-- blogs -->
    <?php
    include("blogcard.php");
    ?>





    <?php
    include("footer.php");
    ?>


</body>

</html>