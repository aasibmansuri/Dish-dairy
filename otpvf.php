<?php
session_start();
if (isset($_SESSION['email'])) {
    
    $generatedOtp = isset($_SESSION['otp']) ? $_SESSION['otp'] : null;
    $email = $_SESSION['email'];
    echo $email . "<br>";
    echo $generatedOtp . "<br>";

    if (isset($_POST['submit'])) {
        $enteredOtp = $_POST['enterdOtp'];
        if ($enteredOtp == $generatedOtp) {
            header("Location: ./changepass.php");
        } else {
            echo "<script>alert('enter valid otp')</script>";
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

                            <h2 class="text-center">Enter Your OTP</h2>
                            <p>enter your otp here that you recived</p>

                            <form id="register-form" method="post" autocomplete="off">

                                <div class="form-group mb-3 ">
                                    <div class="input-group">

                                        <input id="enterdOtp" name="enterdOtp" placeholder="Enter OTP" class="form-control p-3 rounded-3" type="number" required />
                                    </div>
                                </div>


                                <div class="form-group mb-3">
                                    <input type="submit" name="submit" value="Verify" class="btn btn-lg buttontheme btn-block"></button>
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