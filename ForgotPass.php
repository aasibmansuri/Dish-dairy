<?php
session_start();

if (isset($_POST['email'])) {
    include_once('connect.php');
    $email = $_POST['email'];
    $query = "SELECT * FROM `users` WHERE email = '$email'";
    $result = mysqli_query($connect, $query);
    $numofresult = mysqli_num_rows($result);
    if ($numofresult == 1) {
        $otp = rand(5000, 9999);
        echo "<script>alert('Your OTP is $otp');</script>";
        $_SESSION['otp'] = $otp;
        $_SESSION['email'] = $_POST['email'];
        header("Location: ./otpvf.php");
    } else {
        echo "<script>alert('invalid Email !! <br>please enter valid email .')</script>";
    }
}


?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="//maxcdn.bootstrapcdn.com/bootstrap/3.3.0/css/bootstrap.min.css" rel="stylesheet">
    <script src="//code.jquery.com/jquery-1.11.1.min.js"></script>
    <link rel="stylesheet" href="./src/css/main.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.5.0/css/font-awesome.min.css">
</head>

<body>
    <div class="form-gap"></div>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="panel panel-default shadow p-4">
                    <div class="panel-body">
                        <div class="text-center">
                            <h3><i class="fa fa-lock fa-4x"></i></h3>
                            <h2 class="text-center">Forgot Password?</h2>
                            <p>You can reset your password here.</p>

                            <form id="register-form" method="post" autocomplete="off">
                                <!-- Email Field -->
                                <div class="form-group mb-3 ">
                                    <div class="input-group">
                                        <span class="input-group-addon"><i class="glyphicon glyphicon-envelope color-blue"></i></span>
                                        <input id="email" name="email" placeholder="Email address" class="form-control p-3" type="email" required />
                                    </div>
                                </div>


                                <div class="form-group mb-3">
                                    <button type="submit" class="btn btn-lg buttontheme btn-block">Send OTP</button>
                                </div>

                            </form>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>

</html>