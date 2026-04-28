<?php

// session_start();
include_once('connect.php');
if (isset($_SESSION['email'])) {
    $userEmail = $_SESSION['email'];
    echo "<script>console.log('Component loaded succesfully')</script>";
    // echo "<script>console.log('$userEmail')</script>";
    $query = "SELECT * FROM `users` WHERE email = '$userEmail'";
    $result = mysqli_query($connect, $query);
    $details = $result->fetch_assoc();
    // echo var_dump($details);
    // user data
    $firstname = $details['firstname'];
    $lastname = $details['lastname'];
    $email = $details['email'];
    $pfp = $details['profileimage'];


    if (isset($_POST['logout'])) {
        session_unset();

        session_destroy();


        header("Location: index.php");
        exit();
    }
}


?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://getbootstrap.com/docs/5.3/assets/css/docs.css" rel="stylesheet">
    <script defer src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="shortcut icon" href="./public/images/DishDiaryLogo.png" type="image/x-icon">
    <link rel="stylesheet" href="./src/css/main.css">
    <link rel="stylesheet" href="./src/css/nav.css">

</head>

<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg nav-bg shadow fixed-top" aria-label="Offcanvas navbar large">
        <div class="container">
            <a class="navbar-brand " href="./home.php"><img src="./public/images/DishDiaryLogo.png" alt="" height="60"></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasNavbar2" aria-controls="offcanvasNavbar2">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="offcanvas offcanvas-end text-bg-light" tabindex="-1" id="offcanvasNavbar2" aria-labelledby="offcanvasNavbar2Label">
                <div class="offcanvas-header">
                    <img src="./public/images/DishDiaryLogo.png" class="offcanvas-title" id="offcanvasNavbar2Label" alt="DishDairy" height="60">
                    <!-- <h5 >Offcanvas</h5> -->
                    <button type="button" class="btn-close btn-close-black" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                </div>
                <div class="offcanvas-body ">
                    <ul class="navbar-nav justify-content-end flex-grow-1 pe-3 gap-2">
                        <li class="nav-item">
                            <a class="nav-link nav-txt-color fs-5 links rounded-3" href="./home.php">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link nav-txt-color fs-5 links rounded-3" href="./allblogs.php">Blog</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link nav-txt-color fs-5 links rounded-3" href="./wishlisted.php">WishList</a>
                        </li>
                        <li class="nav-item">
                            <div>
                                <div class="d-flex align-items-center justify-content-center" onclick="showDiv()">
                                    <img src="<?php echo $pfp ?>" alt="profilepicture" width="55" height="50" class="nav-link text-light p-0 rounded-circle cursor ">

                                </div>

                                <!-- usser info -->
                                <div id="userdetails" class="d-none detailposition bg-clr shadow p-3 rounded-4 mt-2">
                                    <div class="d-flex justify-content-end display-n" id="close" onclick="hidediv()">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-x-circle " viewBox="0 0 16 16">
                                            <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14m0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16" />
                                            <path d="M4.646 4.646a.5.5 0 0 1 .708 0L8 7.293l2.646-2.647a.5.5 0 0 1 .708.708L8.707 8l2.647 2.646a.5.5 0 0 1-.708.708L8 8.707l-2.646 2.647a.5.5 0 0 1-.708-.708L7.293 8 4.646 5.354a.5.5 0 0 1 0-.708" />
                                        </svg>
                                    </div>
                                    <div class="d-flex justify-content-center">
                                        <img src="<?php echo $pfp ?>" alt="profilepicture" width="110" height="100" class="nav-link text-light p-0 rounded-circle border-5 border ">
                                    </div>
                                    <div class="d-flex justify-content-center ">
                                        <p class="m-0 h4"><?php echo $firstname; ?></p>
                                    </div>
                                    <div >

                                        <p class="text-center m-0" ><?php echo $email; ?></p>
                                    </div>
                                    <hr class=" mb-2">
                                    <div class="d-flex flex-column align-items-center justify-content-center">
                                        <a href="./user.php" class="text-decoration-none">Manage Account</a>
                                        <form method="post">
                                            <div class=" d-flex align-items-center justify-content-md-center rounded-3 mt-1">
                                                <input type="submit" name="logout" value="Log Out" class="nav-link align-items-center logout rounded-3  ">
                                            </div>
                                        </form>

                                    </div>


                                </div>
                            </div>
                        </li>
                        <li class="nav-item">

                        </li>

                    </ul>

                </div>
            </div>
        </div>
    </nav>


    <script>
        function showDiv() {
            let userdetails = document.getElementById("userdetails");
            userdetails.classList.remove("d-none");
            userdetails.classList.add("d-block");
        }

        function hidediv() {
            let userdetails = document.getElementById("userdetails");
            userdetails.classList.remove("d-block");
            userdetails.classList.add("d-none");
        }
    </script>


</body>

</html>