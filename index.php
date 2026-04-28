<!-- <?php
include_once('connect.php');
session_start();
$currentDate = date('Y-m-d');
$_SESSION['currentdate'] = $currentDate;
// echo "<script>console.log('data inserted succesfully')</script>";

if (isset($_SESSION['email'])) {
    header("Location: ./home.php");
} else {


    if (isset($_POST['login'])) {

        echo "<script>console.log('data got succesfully')</script>";

        $_SESSION['email'] = $_POST['email'];
        $email = $_POST['email'];

        $password = $_POST['password'];

        $query = "SELECT * FROM `users` WHERE email = '$email' AND password = '$password'";
        $result = mysqli_query($connect, $query);
        $numofresult = mysqli_num_rows($result);
        if ($numofresult == 1) {
            header("Location: ./home.php");
        } else {
            echo "<script>alert('invalid details')</script>";
        }
    }
}
?> -->


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WelcomeBack ! to DishDairy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <link rel="shortcut icon" href="./public/images/DishDiaryLogo.png" type="image/x-icon">
    <link rel="stylesheet" href="./src/css/main.css">
    <link rel="stylesheet" href="./src/css/login.css">

    <script src="//maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js"></script>
    <script src="//code.jquery.com/jquery-1.11.1.min.js"></script>
</head>

<body class="loginbg" style="background-image: url(./public/images/loginbg.png);">


    <section>


        <div class="container px-4 py-2 py-md-5 px-md-5 text-center text-lg-start my-0 my-md-5">
            <div class="row d-flex gx-lg-5 align-items-center justify-content-end mb-5 ">


                <div class="col-lg-6 mb-5 mb-lg-0 position-relative">


                    <div class="card rounded-5 shadow">
                        <div class="card-body px-4 py-5 px-md-5 justify-content-center ">
                            <form method="post" enctype="multipart/form-data">
                                <div class="text-center ">
                                    <h4 class="fw-bolder mb-4">Welcome Back !!</h4>
                                </div>



                                <!-- Email input -->
                                <div data-mdb-input-init class="form-outline mb-2 d-flex align-content-center justify-content-center mb-4">

                                    <input type="email" name="email" class="form-control input-w" placeholder="Enter Your Email" required />
                                </div>

                                <!-- Password input -->
                                <div data-mdb-input-init class="form-outline mb-2 d-flex justify-content-center align-content-center">
                                    <input type="password" name="password" class="form-control input-w" placeholder="Enter Your Password" required>
                                </div>
                                <div class=" flex-column d-sm-flex text-center">
                                    <a href="./ForgotPass.php" class="text-decoration-none text-danger ">Forget Password ?</a>
                                </div>

                                <div class="d-flex align-content-center justify-content-center">
                                    <input type="submit" value="Log In" name="login" class="btn buttontheme w-100 btn-block my-3 input-w">
                                </div>

                                <div class="text-start flex-column d-flex text-center">
                                    <p>Do Not Have a Account ? <a href="./signup.php" class="text-decoration-none text-primary"> &nbsp Register</a></p>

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