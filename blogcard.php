<?php
include_once('connect.php');
$userEmail = $_SESSION['email'];



// wishlisht functn
if (isset($_POST['wishlist_blog_id'])) {
    $blogId = $_POST['wishlist_blog_id'];

    $blogquery = "SELECT * FROM blogs WHERE id='$blogId'";
    $blogData = mysqli_query($connect, $blogquery);
    $blog = mysqli_fetch_assoc($blogData);


    $chekblog = "SELECT * FROM wishlist WHERE email='$userEmail' AND blogtitle='" . $blog['title'] . "'";
    $check = mysqli_query($connect, $chekblog);



    if (mysqli_num_rows($check) > 0) {
        $dlwhishlist = "DELETE FROM wishlist WHERE email='$userEmail' AND blogtitle='" . $blog['title'] . "'";
        mysqli_query($connect, $dlwhishlist);
    } else {
        $addwish = "INSERT INTO wishlist (email, catogary, description, blogtitle, blogimage) 
        VALUES ('$userEmail', '" . $blog['catogary'] . "', '" . $blog['description'] . "', '" . $blog['title'] . "', '" . $blog['blogimage'] . "')";

        mysqli_query($connect, $addwish);
    }
}



// sleccted user blogss 

if (isset($_POST['user_selected_id'])) {

    $selected_uid = $_POST['user_selected_id'];
    echo "<script>console.log('this is id $selected_uid ')</script>";

    $userfilterquery = "SELECT * FROM `users` WHERE `id` = '$selected_uid'";
    $result = mysqli_query($connect, $userfilterquery);
    $sudetail = mysqli_fetch_assoc($result);
    $selcted_uemail = $sudetail['email'];
    // echo "<script>console.log('this is id $selcted_uemail')</script>";

    $query = "SELECT * FROM `blogs` WHERE `email` = '$selcted_uemail'";
    $blogs = mysqli_query($connect, $query);
}
// show blogs without my user
elseif (isset($_POST['search'])) {

    if ($_POST['category'] == "all") {
        $sql = "SELECT * FROM `blogs`";
        $blogs = mysqli_query($connect, $sql);
    } elseif ($_POST['category'] == "soup") {
        $sql = "SELECT * FROM `blogs` WHERE `catogary` = 'soup'";
        $blogs = mysqli_query($connect, $sql);
    } elseif ($_POST['category'] == "Veg") {
        $sql = "SELECT * FROM `blogs` WHERE `catogary` = 'Veg'";
        $blogs = mysqli_query($connect, $sql);
    } elseif ($_POST['category'] == "burger") {

        $sql = "SELECT * FROM `blogs` WHERE `catogary` = 'burger'";
        $blogs = mysqli_query($connect, $sql);
    } else {
        echo "noting";
    }
} else {

    $sql = "SELECT * FROM `blogs`";
    $blogs = mysqli_query($connect, $sql);
}



// show all user 
$sql = "SELECT * FROM `users`";
$usersR = mysqli_query($connect, $sql);

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" />
    <link rel="stylesheet" href="./src/css/main.css">
</head>

<body>
    <div class="p-3">
        <div class="rounded-4 borderclr mt-3">
            <div class="container">

                <!-- Category Filter -->
                <div class="col-lg-3 col-12">
                    <form method="post" class="mt-2">
                        <div class="d-flex">
                            <select class="form-control" name="category">
                                <option value="all" selected>All Categories</option>
                                <option value="soup">Soup</option>
                                <option value="Veg">Vegetarian</option>
                                <option value="burger">Burger</option>
                            </select>
                            <input type="submit" value="Search" name="search" class="btn buttontheme ms-1">
                        </div>
                    </form>
                </div>

                <div class="d-block d-md-flex justify-content-lg-between">


                    <!-- user  -->
                    <div class="col-md-3 col-12 shadow overflow-auto rounded-4 mb-3 gap-2">
                        <?php
                        while ($users = mysqli_fetch_assoc($usersR)) {
                            if ($users['email'] == $userEmail) {
                                continue;
                            }
                        ?> <form method="post">

                                <button class="p-2 d-flex align-items-center border-0 bg-light w-100" type="submit">
                                    <div>
                                        <img src="<?= $users['profileimage'] ?>" alt="profileimage" width="70" height="70" class="rounded-circle">
                                    </div>
                                    <div>
                                        <p class="m-0 h5"> &nbsp;<?= $users['firstname'] ?></p>
                                    </div>
                                    <input type="hidden" name="user_selected_id" value="<?= $users['id']; ?>">
                                </button>
                            </form>
                        <?php } ?>
                    </div>




                    <!-- blog cards -->
                    <div class="d-flex flex-wrap align-items-center justify-content-center justify-content-lg-start mb-3 gap-2 col-12 col-md-8">
                        <?php
                        while ($content = mysqli_fetch_assoc($blogs)) {
                            if ($content["email"] == $userEmail) {
                                continue;
                            }

                            $inwishquery = "SELECT * FROM wishlist WHERE email='$userEmail' AND blogtitle='" . $content['title'] . "'";

                            $inWishlist = mysqli_query($connect, $inwishquery);

                            if (mysqli_num_rows($inWishlist) > 0) {
                                $heartClass = "text-danger";
                            } else {
                                $heartClass = "text-light";
                            }

                        ?>
                            <div class="card borderclr rounded-4" style="width: 280px; height: 330px;">
                                <div class="position-relative">

                                    <form method="post" class="position-absolute" id="heart">
                                        <input type="hidden" name="wishlist_blog_id" value="<?= $content['id'] ?>">
                                        <button type="submit" class="btn btn-dark rounded-circle p-2">
                                            <i class="fa-solid fa-heart <?= $heartClass ?>"></i>
                                        </button>
                                    </form>

                                    <img src="<?= $content['blogimage']; ?>" class="card-img-top rounded-top-4" alt="blogimage" style="height: 200px;">
                                    <p class="mb-0 position-absolute bg-primary text-white px-2" id="spanid">
                                        Category : <?= $content['catogary']; ?>
                                    </p>
                                </div>
                                <div class="card-body">
                                    <p class="card-title text-center fw-semibold"><?= $content['title']; ?></p>
                                    <hr>
                                    <p class="card-text h5 h-75 text-center desclen"><?= $content['description']; ?></p>
                                </div>
                            </div>
                        <?php

                        } ?>
                    </div>

                </div>
            </div>
        </div>
    </div>
</body>

</html>