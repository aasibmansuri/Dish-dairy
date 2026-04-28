<?php
session_start();
include_once('connect.php');
$currentdate = $_SESSION['currentdate'];



// fetch data from database
if (isset($_SESSION['email'])) {
    $userEmail = $_SESSION['email'];
    echo "<script>console.log('$userEmail')</script>";
    // echo "<script>console.log('$userEmail')</script>";
    $query = "SELECT * FROM `users` WHERE email = '$userEmail'";
    $result = mysqli_query($connect, $query);
    $data = $result->fetch_assoc();


    // echo var_dump($data);
    $firstname = $data['firstname'];
    $lastname = $data['lastname'];
    $email = $data['email'];
    $image = $data['profileimage'];
    $name = ucfirst($firstname);
    echo "<script>console.log('$image')</script>";
}



// this is  profile edit section
if (isset($_POST['savechanegs'])) {

    if (!empty($_FILES['newimagename']['name'])) {

        $newfirstname = $_POST['newfistname'];
        $newlastname = $_POST['newlastname'];
        $newemail = $_POST['newemail'];
        $newimagename = $_FILES['newimagename']['name'];
        $currentemail = $_SESSION['email'];
        $newimage = "./uploaded-Image/user-newIamge/" . $newimagename;
        $newimagetmp = $_FILES['newimagename']['tmp_name'];
        echo "<script>console.log('$newemail')</script>";
        echo "<script>console.log('My Image','$newimagename')</script>";

        if (isset($_FILES['newimagename'])) {
            if (move_uploaded_file($newimagetmp, $newimage)) {
                $query = "UPDATE `users` SET `firstname`='$newfirstname',`lastname`='$newlastname',`email`='$newemail',`profileimage`='$newimage' WHERE `email` = '$currentemail'";
                $result = mysqli_query($connect, $query);
            } else {
                echo "<script>alert('we cant get your image')</script>";
            }
        }
    } else {
        $newfirstname = $_POST['newfistname'];
        $newlastname = $_POST['newlastname'];
        $newemail = $_POST['newemail'];
        $currentemail = $_SESSION['email'];

        $query = "UPDATE `users` SET `firstname`='$newfirstname',`lastname`='$newlastname',`email`='$newemail' WHERE `email` = '$currentemail'";
        if (mysqli_query($connect, $query)) {
            echo "<script>alert('data updated succes fully')</script>";
            $_SESSION['email'] = $newemail;
        } else {
            echo "<script>alert('something went wrong<br> try again')</script>";
        }
    }
    echo "<script>window.location.href = 'user.php'</script>";
}



// this is blog ssubmit section 
if (isset($_POST['blogsubmit'])) {
    // echo "hellofrom blog section";

    $blogemail = $_SESSION['email'];
    $blogtitle = $_POST['blogtitle'];
    $blogdate =  $currentdate;
    $blogcatogary = $_POST['catogary'];
    $description = $_POST['description'];
    $bimage = $_FILES['image']['name'];
    $bimagetemp = $_FILES['image']['tmp_name'];
    $blogimagepath = "./blog-image/" . $bimage;
    echo "<script>console.log('$blogdate')</script>";
    $query = "INSERT INTO `blogs`( `title`, `catogary`, `description`, `blogimage`, `date`, `email`) VALUES ('$blogtitle','$blogcatogary','$description','$blogimagepath','$blogdate','$blogemail')";
    if (mysqli_query($connect, $query)) {
        if (move_uploaded_file($bimagetemp, $blogimagepath)) {
            echo "<script>alert('blog added succesfully')";
        } else {
            echo "<script>alert('something went wrong <br> we cant able to store your image')";
        }
    } else {
        echo "<script>alert('invalid creitial')";
    }

    // echo "<script>console.log('$bimage')</script>";
    echo "<script>console.log('hellofrom blog section')</script>";
}


// cetogary filter 
if (isset($_POST['catogaryfilter'])) {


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




// edit blog section

// if (isset($_POST['edit_selctedblog'])) {
//     $current_bid  = $_POST['edit_selctedblog'];
//     echo "<script>console.log('$current_bid')</script>";
//     $query = "SELECT * FROM `blogs` WHERE `id` = '$current_bid'";
//     $current_blogsql = mysqli_query($connect, $query);
//     $current_blog = mysqli_fetch_assoc($current_blogsql);

//     echo "<script>console.log('" . $current_blog['title'] . $current_blog['catogary'] . $current_blog['description'] . "')</script>";
// }


?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://getbootstrap.com/docs/5.3/assets/css/docs.css" rel="stylesheet">
    <script defer src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="./src/css/user.css">
    <link rel="stylesheet" href="./src/css/main.css">
    <link rel="shortcut icon" href="<?php echo $image; ?>" type="image/x-icon">
    <title>User Control</title>
</head>

<body class="bg-light">
    <?php
    include("navbar.php");
    ?>

    <div class="container mt-5 ">
        <div><a href="./home.php" class="d-flex text-decoration-none text-warning"><svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" fill="currentColor" class="bi bi-arrow-left-circle" viewBox="0 0 16 16">
                    <path fill-rule="evenodd" d="M1 8a7 7 0 1 0 14 0A7 7 0 0 0 1 8m15 0A8 8 0 1 1 0 8a8 8 0 0 1 16 0m-4.5-.5a.5.5 0 0 1 0 1H5.707l2.147 2.146a.5.5 0 0 1-.708.708l-3-3a.5.5 0 0 1 0-.708l3-3a.5.5 0 1 1 .708.708L5.707 7.5z" />
                </svg></a></div>
    </div>

    <!-- user dratils -->
    <div class="p-3">
        <div class="rounded-4  borderclr  mt-3   ">
            <div class="container d-flex justify-content-between flex-wrap py-3">
                <div>
                    <div>
                        <img src="<?php echo $image ?>" alt="profilepicture" width="130" height="120" class="nav-link text-light p-0 rounded-circle border-2 border border-dark">
                    </div>
                    <div>
                        <p class="h3">Mr. <?php echo $name; ?></p>
                    </div>
                    <div>
                        <p class="h5"><?php echo $email; ?></p>
                    </div>
                </div>
                <div class="d-flex align-items-center ">

                    <!-- edit profile -->
                    <div class="cursor d-flex flex-column align-items-center me-5"><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="67" height="67" viewBox="0 0 67 67" fill="none">
                            <rect width="67" height="67" fill="url(#pattern0_20_867)" />
                            <defs>
                                <pattern id="pattern0_20_867" patternContentUnits="objectBoundingBox" width="1" height="1">
                                    <use xlink:href="#image0_20_867" transform="scale(0.0078125)" />
                                </pattern>
                                <image id="image0_20_867" width="128" height="128" preserveAspectRatio="none" xlink:href="data:image/png;base64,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" />
                            </defs>
                        </svg>



                        <!-- Button trigger modal -->
                        <button type="button" class="btn buttontheme mt-1" data-bs-toggle="modal" data-bs-target="#editprofile">
                            Edit Profile
                        </button>

                        <!-- Modal -->
                        <div class="modal fade" id="editprofile" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h1 class="modal-title fs-5" id="exampleModalLabel">Make Changes in Profile</h1>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <!-- body -->
                                        <form method="post" enctype="multipart/form-data">
                                            <div class="d-flex align-items-center gap-3">
                                                <img src="<?php echo $image ?>" alt="profilepicture" width="130" height="120" class="nav-link text-light p-0 rounded-circle border-2 border border-dark">
                                                <input type="file" id="Image" name="newimagename" class="form-control w-50 h-25" />
                                            </div>

                                            <div class="row">
                                                <div class="col-md-6 mb-2">
                                                    <div data-mdb-input-init class="form-outline">
                                                        <label class="form-label" for="FirstName">First name</label>
                                                        <input type="text" id="FirstName" name="newfistname" value="<?php echo $firstname ?>" class="form-control" required />

                                                    </div>
                                                </div>
                                                <div class="col-md-6 mb-2">
                                                    <div data-mdb-input-init class="form-outline">
                                                        <label class="form-label" for="LastName">Last name</label>
                                                        <input type="text" id="LastName" name="newlastname" value="<?php echo $lastname ?>" class="form-control" required />
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Email input -->
                                            <div data-mdb-input-init class="form-outline mb-2">
                                                <label class="form-label" for="email">Email address</label>
                                                <input type="email" id="email" name="newemail" value="<?php echo $email ?>" class="form-control" required />
                                            </div>
                                            <div class="d-flex justify-content-end gap-3">

                                                <button type="button" class="btn btn-outline-danger" data-bs-dismiss="modal">Close</button>
                                                <input type="submit" value="Save changes" name="savechanegs" class="btn btn-outline-success">
                                            </div>

                                        </form>




                                    </div>

                                </div>
                            </div>
                        </div>

                    </div>

                    <!-- add blog -->
                    <div class="d-flex flex-column cursor align-items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="67" height="67" viewBox="0 0 85 85" fill="none">
                            <rect width="80" height="80" fill="url(#pattern0_20_865)" />
                            <defs>
                                <pattern id="pattern0_20_865" patternContentUnits="objectBoundingBox" width="1" height="1">
                                    <use xlink:href="#image0_20_865" transform="scale(0.0078125)" />
                                </pattern>
                                <image id="image0_20_865" width="128" height="128" preserveAspectRatio="none" xlink:href="data:image/png;base64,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" />
                            </defs>
                        </svg>
                        <!-- Button trigger modal -->
                        <button type="button" class="btn buttontheme" data-bs-toggle="modal" data-bs-target="#addblogmodel">
                            Add Blog
                        </button>

                        <!-- Modal -->
                        <div class="modal fade" id="addblogmodel" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h1 class="modal-title fs-5" id="exampleModalLabel"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-journal-plus" viewBox="0 0 16 16">
                                                <path fill-rule="evenodd" d="M8 5.5a.5.5 0 0 1 .5.5v1.5H10a.5.5 0 0 1 0 1H8.5V10a.5.5 0 0 1-1 0V8.5H6a.5.5 0 0 1 0-1h1.5V6a.5.5 0 0 1 .5-.5" />
                                                <path d="M3 0h10a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2v-1h1v1a1 1 0 0 0 1 1h10a1 1 0 0 0 1-1V2a1 1 0 0 0-1-1H3a1 1 0 0 0-1 1v1H1V2a2 2 0 0 1 2-2" />
                                                <path d="M1 5v-.5a.5.5 0 0 1 1 0V5h.5a.5.5 0 0 1 0 1h-2a.5.5 0 0 1 0-1zm0 3v-.5a.5.5 0 0 1 1 0V8h.5a.5.5 0 0 1 0 1h-2a.5.5 0 0 1 0-1zm0 3v-.5a.5.5 0 0 1 1 0v.5h.5a.5.5 0 0 1 0 1h-2a.5.5 0 0 1 0-1z" />
                                            </svg> Add Blog</h1>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <!-- body -->
                                        <form method="post" enctype="multipart/form-data">




                                            <div data-mdb-input-init class="form-outline mb-2">
                                                <!-- <label class="form-label" for="email">Email address</label> -->
                                                <input type="text" id="blogtitle" name="blogtitle" class="form-control" placeholder="Enter Your Title" required />
                                            </div>

                                            <select class="form-control w-50" name="catogary">
                                                <option value="all" selected>All Categories</option>
                                                <hr>

                                                <option value="burger">burger</option>
                                                <option value="Veg">Veg</option>
                                                <option value="soup">soup</option>
                                                <option value="sandwich">Sandwich</option>
                                            </select>





                                            <!-- Password input -->
                                            <div class="form-group">
                                                <label for="description" class="form-label">Description</label>
                                                <textarea class="form-control" id="description" rows="4" name="description" placeholder="Enter Your Description........"></textarea>
                                            </div>

                                            <div data-mdb-input-init class="form-outline mb-2">
                                                <label class="form-label" for="Image">Enter BlogImage</label>
                                                <input type="file" id="Image" name="image" class="form-control" required>
                                            </div>



                                            <div class="d-flex justify-content-end gap-3">
                                                <button type="button" class="btn btn-outline-danger" data-bs-dismiss="modal">Close</button>
                                                <input type="submit" value="Add Blog" name="blogsubmit" class="btn btn-outline-success">
                                            </div>
                                        </form>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- blog  container -->

    <div class="p-3">
        <div class="rounded-4  borderclr  mt-3 ">
            <div class="container">
                <form method="post" class="mt-2">
                    <div class="d-flex">
                        <select class="form-control w-25" name="category">
                            <option value="all" selected>All Categories</option>
                            <option value="soup">soup</option>
                            <option value="Veg">Vagetarian</option>
                            <option value="burger">burger</option>
                            <option value="4"></option>
                        </select>
                        <input type="submit" value="Search" name="catogaryfilter" class="btn buttontheme ms-1">
                    </div>

                    <!-- bolg card -->
                    <div class="d-flex flex-wrap gap-3 mt-4 align-items-center justify-content-center">
                        <?php
                        while ($content = mysqli_fetch_assoc($blogs)) {
                            if ($content["email"] == $userEmail) {


                        ?>
                                <div class="card borderclr rounded-4" style="width: 280px !important; height: 370px;">
                                    <!-- <img src="..." class="card-img-top" alt="..."> -->
                                    <div class="position-relative">
                                        <p class="mb-0 position-absolute buttontheme " id="spanid">cetogary : <?php echo $content['catogary']; ?></p>
                                        <img src="<?php echo $content['blogimage']; ?>" class="card-img-top rounded-top-4 " alt="blogiamge" style="height: 220px !important;">

                                        <!--  -->
                                    </div>
                                    <div class="card-body">

                                        <p class="card-title text-center fw-semibold"><?php echo $content['title']; ?></p>
                                        <hr class="m-0 mb-1">
                                        <p class="card-text h5 text-center desclen"><?php echo $content['description']; ?></p>
                                        <div class="text-center mt-2">

                                            <a href="./editblogs.php?id=<?php echo $content['id']; ?>" class="btn buttontheme px-3 ">Edit Blog</a>
                                        </div>



                                    </div>
                                </div>

                        <?php
                            }
                        }
                        ?>
                    </div>


                </form>
            </div>
        </div>
    </div>


    <!-- footer -->
    <?php include("footer.php"); ?>

</body>

</html>