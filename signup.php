<?php
include_once('connect.php');

if (isset($_POST['Register'])) {
    $firstname = $_POST['FirstName'];
    $lastname  = $_POST['LastName'] ?? '';
    $password  = $_POST['password'];
    $email     = $_POST['email'];

    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $imageName = $_FILES['image']['name'];
        $imageTmp  = $_FILES['image']['tmp_name'];
        $path = './uploaded-image/' . $imageName;
        

        $query = "INSERT INTO `users` (`firstname`, `lastname`, `email`, `password`, `profileimage`) 
                  VALUES ('$firstname', '$lastname', '$email', '$password', '$path');";

        if (move_uploaded_file($imageTmp, $path)) {
            if (mysqli_query($connect, $query)) {
                echo "<script>console.log('data inserted succesfully')</script>";
            }
            echo "<script>console.log('image and Data Saved successfully')</script>";
        } else {
            echo "<script>alert('Error moving uploaded image')</script>";
        }
    } else {
        echo "<script>alert('No image uploaded')</script>";
    }

    header("Location: ./index.php");
} else {
    echo "<script>console.log('Enter Value First')</script>";
}

?>






<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Join DishDairy To Explore ultimate blogs  </title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <link rel="shortcut icon" href="./public/images/DishDiaryLogo.png" type="image/x-icon">
    <link rel="stylesheet" href="./src/css/main.css">
    <link rel="stylesheet" href="./src/css/registration.css">

    <script src="//maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js"></script>
    <script src="//code.jquery.com/jquery-1.11.1.min.js"></script>
</head>

<body class="loginbg" style="background-image: url('./public/images/loginbg.png');">


    <section >


        <div class="container px-4 py-2 py-md-5 px-md-5  text-lg-start my-0 my-md-5">
            <div class="row gx-lg-5 d-flex align-items-center justify-content-end mb-5 ">
        
                <div class="col-lg-6 mb-5 mb-lg-0 position-relative">
                    <div class="card rounded-5 shadow">
                        <div class="card-body px-4 py-5 px-md-5">
                            <form method="post" enctype="multipart/form-data">

                                <div class="row">
                                    <div class="col-md-6 mb-2">
                                        <div data-mdb-input-init class="form-outline">
                                            <label class="form-label" for="FirstName">First name</label>
                                            <input type="text" id="FirstName" name="FirstName" class="form-control" required />

                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <div data-mdb-input-init class="form-outline">
                                            <label class="form-label" for="LastName">Last name</label>
                                            <input type="text" id="LastName" name="LastName" class="form-control" required />
                                        </div>
                                    </div>
                                </div>

                                <!-- Email input -->
                                <div data-mdb-input-init class="form-outline mb-2">
                                    <label class="form-label" for="email">Email address</label>
                                    <input type="email" id="email" name="email" class="form-control" required />
                                </div>

                                <!-- Password input -->
                                <div data-mdb-input-init class="form-outline mb-2">
                                    <label class="form-label" for="password">Password</label>
                                    <input type="password" id="password" name="password" class="form-control" required>
                                </div>
                                <div data-mdb-input-init class="form-outline mb-2">
                                    <label class="form-label" for="Image">Enter Your Pfp</label>
                                    <input type="file" id="Image" name="image" class="form-control" required>
                                </div>

                                <!-- Submit button -->
                                 <div class="text-center">
                                <a href="./home.php"><input type="submit" value="Register" name="Register" class="btn buttontheme btn-block my-3  input-w"></a>
                                </div>
                                <!-- Register buttons -->
                                <div class="text-center d-block d-sm-flex">
                                    <p>Do You Already Have Account ? </p>
                                    <a href="./index.php" class="text-decoration-none text-primary"> &nbsp Log IN</a>

                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


</body>

</html>