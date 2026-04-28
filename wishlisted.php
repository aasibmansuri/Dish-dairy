<?php
include_once('connect.php');
session_start();

if (isset($_SESSION['email'])) {


    $currentuser_email  = $_SESSION['email'];
    // echo "<script>console.log('$currentuser_email')</script>";
    $query = "SELECT * FROM `wishlist` WHERE `email` = '$currentuser_email'";
    $wishliste_blogs = mysqli_query($connect, $query);
    
    // all code
    if(isset($_POST['wishlist_blog_id'])){
        $s_bid = $_POST['wishlist_blog_id'];
        $query = "SELECT * FROM `wishlist` WHERE `email` = '$currentuser_email' AND `id` = '$s_bid'";
        $result = mysqli_query($connect,$query);
        
        if(mysqli_fetch_row($result)>0){
            $delquery = "DELETE FROM `wishlist` WHERE `email` = '$currentuser_email'  AND `id` = '$s_bid'";
            $del = mysqli_query($connect,$delquery);
        }

    }
} else {
    header("Location: index.php");
}

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>This is Your Wishlisted blogs</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" />
    <link rel="stylesheet" href="./src/css/main.css">
    <link rel="stylesheet" href="./src/css/nav.css">
</head>

<body>

    <!-- navbarr -->
    <?php include('navbar.php'); ?>


    <!-- whishlisted blogs -->
    <div class="container margin-top py-4">
        <div class="d-flex flex-wrap gap-3 mt-2 align-items-center justify-content-center bg-light shadow rounded-4 py-4">
            <?php
            while ($w_blogs = mysqli_fetch_assoc($wishliste_blogs)) {
                if ($w_blogs["email"] == $currentuser_email) {
                        // $wishq ="SELECT * FROM `wishlist` WHERE `email` = '$' AND `id` = ''";
                        if (mysqli_num_rows($wishliste_blogs) > 0) {
                                $heartClass = "text-danger";
                            } else {
                                $heartClass = "text-light";
                            }
            ?>
                    <div class="card borderclr rounded-4" style="width: 280px !important; height: 350px;">
                        <!-- <img src="..." class="card-img-top" alt="..."> -->
                        <div class="position-relative">
                            <form method="post" class="position-absolute" id="heart">
                                <input type="hidden" name="wishlist_blog_id" value="<?= $w_blogs['id'] ?>">

                                <button type="submit" class="btn btn-dark rounded-circle p-2">
                                    <i class="fa-solid fa-heart <?= $heartClass ?>"></i>
                                </button>
                            </form>
                           
                            <img src="<?= $w_blogs['blogimage']; ?>" class="card-img-top rounded-top-4 " alt="blogiamge" style="height: 220px !important;">
                            <p class="mb-0 position-absolute buttontheme " id="spanid">cetogary : <?= $w_blogs['catogary']; ?></p>
                        </div>
                        <div class="card-body">

                            <p class="card-title text-center fw-semibold"><?= $w_blogs['blogtitle']; ?></p>
                            <hr class="m-0 mb-1">
                            <p class="card-text h5 text-center desclen"><?= $w_blogs['description']; ?></p>
                        </div>
                    </div>

            <?php
                }
            }
            ?>
        </div>
    </div>


    <!-- footer -->
    <?php
    include("footer.php");
    ?>

</body>

</html>