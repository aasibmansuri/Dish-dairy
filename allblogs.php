<?php
session_start();
include_once('connect.php');

if (!isset($_SESSION['email'])) {
    header("Location: index.php");
}
$sql = "SELECT * FROM `blogs`";
$blogs = mysqli_query($connect, $sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <title>all blogs stay there !!</title>
</head>

<body>


    <!-- nav bar -->
    <?php
    include("navbar.php");
    ?>


    <!-- Veg  -->
    <div id="Vegetarian" class="container margin-top pt-3">
        <div class="d-flex align-items-center ">

            <div class="w-75">

                <div class="w-75 buttontheme ps-3">

                    <nav aria-label="breadcrumb ">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item ">Blogs</li>
                            <li class="breadcrumb-item">Catogary</li>
                            <li class="breadcrumb-item">Vegetable</li>
                        </ol>
                    </nav>
                </div>

            </div>

        </div>
        <div class="d-flex flex-wrap gap-3 mb-3">
            <?php
            while ($content = mysqli_fetch_assoc($blogs)) {
                if ($content["email"] == $userEmail) {
                    continue;
                }
                if ($content['catogary'] != "Veg") {

                    continue;
                } else {



            ?>
                    <div class="card borderclr rounded-4 " style="width: 280px !important; height: 350px !important ;">
                        <!-- <img src="..." class="card-img-top" alt="..."> -->
                        <div class="position-relative ">




                            <img src="<?php echo $content['blogimage']; ?>" class="card-img-top rounded-top-4 " alt="blogiamge" style="height: 200px !important;">
                            <p class="mb-0 position-absolute buttontheme" id="spanid">cetogary : <?php echo $content['catogary']; ?></p>
                        </div>
                        <div class="card-body">

                            <p class="card-title text-center fw-semibold"><?php echo $content['title']; ?></p>
                            <hr>
                            <p class="card-text h5 h-75 text-center"><?php echo $content['description']; ?></p>


                        </div>
                    </div>


            <?php
                }
            }
            ?>
        </div>

    </div>


    <!-- burger -->
    <div id="burger" class="container">
        <div class="d-flex align-items-center">

            <div class="w-75">

                <div class="w-75 buttontheme ps-3">

                    <nav aria-label="breadcrumb ">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item ">Blogs</li>
                            <li class="breadcrumb-item">Catogary</li>
                            <li class="breadcrumb-item">Burger</li>
                        </ol>
                    </nav>
                </div>

            </div>
        </div>

        <div class="d-flex flex-wrap gap-3 mb-3">
            <?php
            while ($bur = mysqli_fetch_assoc($blogs)) {
                if ($bur["email"] == $userEmail) {
                    continue;
                }
                if ($bur['catogary'] != "burger") {

                    continue;
                } else {



            ?>
                    <div class="card borderclr rounded-4 " style="width: 280px !important; height: 350px !important ;">
                        <!-- <img src="..." class="card-img-top" alt="..."> -->
                        <div class="position-relative ">




                            <img src="<?php echo $bur['blogimage']; ?>" class="card-img-top rounded-top-4 " alt="blogiamge" style="height: 200px !important;">
                            <p class="mb-0 position-absolute buttontheme" id="spanid">cetogary : <?php echo $bur['catogary']; ?></p>
                        </div>
                        <div class="card-body">

                            <p class="card-title text-center fw-semibold"><?php echo $bur['title']; ?></p>
                            <hr>
                            <p class="card-text h5 h-75 text-center"><?php echo $bur['description']; ?></p>


                        </div>
                    </div>


            <?php
                }
            }
            ?>
        </div>
    </div>

    <!-- sandwich -->
    <div id="sandwich" class="container">
        <div class="d-flex align-items-center">

            <div class="w-75">

                <div class="w-75 buttontheme ps-3">

                    <nav aria-label="breadcrumb ">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item ">Blogs</li>
                            <li class="breadcrumb-item">Catogary</li>
                            <li class="breadcrumb-item">Sandwich</li>
                        </ol>
                    </nav>
                </div>

            </div>
        </div>
    </div>


    <!-- soups -->
    <div id="soups" class="container">
        <div class="d-flex align-items-center">

            <div class="w-75">

                <div class="w-75 buttontheme ps-3">

                    <nav aria-label="breadcrumb ">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item ">Blogs</li>
                            <li class="breadcrumb-item">Catogary</li>
                            <li class="breadcrumb-item">Soups</li>
                        </ol>
                    </nav>
                </div>

            </div>
        </div>
    </div>


            <!-- footer -->
    <?php
    include("footer.php");
    ?>
</body>

</html>