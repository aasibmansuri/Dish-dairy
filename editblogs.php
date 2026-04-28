<?php
include_once("connect.php");
session_start();



// if (isset($_POST['edit_selctedblog'])) {
$current_bid  = $_GET['id'];

$query = "SELECT * FROM `blogs` WHERE `id` = '$current_bid'";
$current_blogsql = mysqli_query($connect, $query);
$current_blog = mysqli_fetch_assoc($current_blogsql);
$current_image = $current_blog['blogimage'];
echo "<script>console.log('$current_image')</script>";


echo "<script>console.log('" . $current_blog['title'] . $current_blog['catogary'] . $current_blog['description'] . "')</script>";



if (isset($_POST['changeblog'])) {
    if (!empty($_FILES['newblogimage']['name'])) {
        $newtitle = $_POST['newtitle'];
        $newcatogary = $_POST['newcatogary'];
        $newdesc = $_POST['newdesc'];

        $newimagename = $_FILES['newblogimage']['name'];
        $storingpath = "./blog-image/new-blogimage/" . $newimagename;
        $newimagetmp = $_FILES['newblogimage']['tmp_name'];

        // echo "<script>console.log('My Image','$storingpath')</script>";
        if (move_uploaded_file($newimagetmp, $storingpath)) {
            
            $query = "UPDATE `blogs` SET `title`='$newtitle',`catogary`='$newcatogary',`description`='$newdesc',`blogimage`='$storingpath' WHERE `id` = '$current_bid'";
            unlink($current_image);
            if (mysqli_query($connect, $query)) {
                echo "<script>alert('Data updated success fully ')</script>";
                
            } else {
                echo "<script>alert('something wrong we cant update ')</script>";
            }
            header("Location: ./user.php");
        } else {
            echo "<script>alert('we cant get your image')</script>";
        }
    } 
    
    else {
        $newtitle = $_POST['newtitle'];
        $newcatogary = $_POST['newcatogary'];
        $newdesc = $_POST['newdesc'];


        $allowed = ['burger', 'Veg', 'soup', 'sandwich'];
        if (in_array($newcatogary, $allowed)) {
            $updateQuery = "UPDATE `blogs` SET `title`='$newtitle',`catogary`='$newcatogary',`description`='$newdesc' WHERE `id` = '$current_bid'";
            if ($result = mysqli_query($connect, $updateQuery)) {

                echo "<script>alert('Data updated success fully expect Iamge')</script>";
            } else {
                echo "<script>alert('something wrong we cant update ')</script>";
            }
            header("Location: ./user.php");
        } else {
            echo "<script>alert('your category is not available')</script>";
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Here u can edit your blogs </title>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js" integrity="sha384-G/EV+4j2dNv+tEPo3++6LCgdCROaejBqfUeNjuKAiuXbjrxilcCdDz6ZAVfHWe1Y" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="./src/css/main.css">
    <link rel="stylesheet" href="./src/css/nav.css">
</head>

<body>
    <!-- navbar -->
    <?php include("navbar.php"); ?>

    <!--edit form -->
    <div class="container margin-top pt-5">
        <section>


            <div class="container text-lg-start my-0 my-md-5 ">
                <div class="row gx-lg-5 d-flex align-items-center justify-content-center mb-5 ">

                    <div class="col-lg-6 mb-5 mb-lg-0 position-relative">
                        <div class="card rounded-5 shadow">
                            <div class="card-body px-4 py-5 px-md-5">
                                <form method="post" enctype="multipart/form-data">
                                    <div class="mb-2">
                                        <a href="./user.php"><svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" fill="currentColor" class="bi bi-arrow-left-circle nav-txt-color" viewBox="0 0 16 16">
                                                <path fill-rule="evenodd" d="M1 8a7 7 0 1 0 14 0A7 7 0 0 0 1 8m15 0A8 8 0 1 1 0 8a8 8 0 0 1 16 0m-4.5-.5a.5.5 0 0 1 0 1H5.707l2.147 2.146a.5.5 0 0 1-.708.708l-3-3a.5.5 0 0 1 0-.708l3-3a.5.5 0 1 1 .708.708L5.707 7.5z" />
                                            </svg></a>
                                    </div>

                                    <div class="d-flex align-items-center gap-3">
                                        <img src="<?php echo $current_blog['blogimage']; ?>" alt="profilepicture" width="130" height="120" class="nav-link text-light p-0 rounded-circle border-2 border border-dark">
                                        <input type="file" id="Image" name="newblogimage" class="form-control w-50 h-25 p-0" />
                                    </div>


                                    <!-- Email input -->
                                    <div data-mdb-input-init class="form-outline mb-2">
                                        <label class="form-label" for="Title">Title</label>
                                        <input type="text" id="Title" name="newtitle" class="form-control" value="<?php echo $current_blog['title']; ?>" required />
                                    </div>



                                    <div data-mdb-input-init class="form-outline mb-2">
                                        <label class="form-label" for="Catogary">Catogary</label>
                                        <input type="text" id="Catogary" name="newcatogary" class="form-control" value="<?php echo $current_blog['catogary']; ?>" required>
                                    </div>
                                    <div data-mdb-input-init class="form-outline mb-2">
                                        <label class="form-label" for="Description"><span class="text-danger">*</span> only : burger | Veg | soup | sandwich |,is Allowed <span class="text-danger">*</span></label>
                                        <input type="text" id="Description" name="newdesc" class="form-control" value="<?php echo $current_blog['description']; ?>" required>
                                    </div>






                                    <!-- Submit button -->
                                    <div class="text-center">
                                        <input type="submit" value="Save Changes" name="changeblog" class="btn buttontheme btn-block my-3  input-w">
                                    </div>


                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>


    <!-- footer -->
    <?php include("footer.php"); ?>
</body>

</html>