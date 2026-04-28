<?php
session_start();
include_once('connect.php');

if (isset($_SESSION['email'])) {


    $email = $_SESSION['email'];
    echo $email . "<br>";
    if (isset($_POST['submit'])) {

        $newpass = $_POST['newpass'];
        $cnfpass = $_POST['cnfpass'];

        if ($cnfpass == $newpass) {
            echo $newpass;
            $query = "UPDATE `users` SET `password`='$newpass' WHERE email = '$email'";
            $result = mysqli_query($connect, $query);
            header("Location: ./index.php   ");
        } else {
            echo "<script>alert('both field must same')</script>";
        }
    }
}else{
    header("Location: ./ForgotPass.php");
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
                <div class="panel panel-default shadow p-4 rounded-4">
                    <div class="panel-body">
                        <div class="text-center">

                            <h2 class="text-center">Enter Your New Password</h2>
                            <p>Please Enter Strong Password</p>

                            <form id="register-form" method="post" autocomplete="off">

                                <div class="form-group mb-3 ">
                                    <div class="input-group">
                                        <input id="EnterNewPassword" name="newpass" placeholder="EnterNewPassword" class="form-control p-3 rounded-3" type="password" required />
                                    </div>
                                </div>
                                <div class="form-group mb-3 ">
                                    <div class="input-group">

                                        <input id="cnfpass" name="cnfpass" placeholder="Confirm Password" class="form-control p-3 rounded-3" type="text" required />
                                    </div>
                                </div>


                                <div class="form-group mb-3">
                                    <input type="submit" name="submit" value="Change Password" class="btn btn-lg buttontheme btn-block"></button>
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