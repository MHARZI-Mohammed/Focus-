<?php
    include('fonction.php');
    if(isset($_POST['submit'])){
        $file_name = $_FILES['image']['name'];
        $tempname = $_FILES['image']['tmp_name'];
        $folder = 'images/'.$file_name;

        $query = mysqli_query($con, "INSERT INTO images (file) VALUES ('$file_name')");

        if(move_uploaded_file($tempname, $folder)){
            echo "<h2>File Uploaded successfully</h2>";
        }else{
            echo "<h2>File Not Uploaded</h2>";
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
    <link rel="stylesheet" href="stylehome.css">
    <link rel="icon" href="./images/icon.png">
</head>
<body>
    <div class="filterhome">
        <div class="header">
            <a href="accueil.php"><img src="./images/logo.png" alt="pictur" class="img1"></a>
            <a href="logout.php" class="linka">Sign Out</a>
        </div>
        <div class="container">
            <div class="row">
                <div class="searching">
                    <form method="POST" enctype="multipart/form-data">
                        <input class="inp" type="file" name="image">
                        <button class="sub" type="submit" name="submit">Submit</button>
                    </form>
                </div>
                <div class="box">

                    <div class="right">

                        <div class="listing">

                            <div class="division">
                                <img class="i9ona" src="./images/edit.png" alt="">
                                <a class="rabiit" href="edit.php">Edit Profile</a>
                            </div><br>

                            <div class="division">
                                <img class="i9ona" src="./images/aboutus.png" alt="">
                                <a class="rabiit" href="blog.php">Blog</a>
                            </div><br>

                            <div class="division">
                                <img class="i9ona" src="./images/contact.png" alt="">
                                <a class="rabiit" href="contact.php">Contact</a>
                            </div><br>

                            <div class="division">
                                <img class="i9ona" src="./images/faq.png" alt="">
                                <a class="rabiit" href="faq.php">FaQ</a>
                            </div><br>

                            <div class="division">
                                <img class="i9onaa" src="./images/favoris.png" alt="">
                                <a class="rabiit" href="">Favoris</a>
                            </div><br>

                        </div>
                    </div>


                    <div class="left">
                        <?php 
                            $res = mysqli_query($con, "SELECT * FROM images");
                            while($row = mysqli_fetch_assoc($res)){
                        ?>
                        <div class="cart">
                            <img class="tswira" src="images/<?php echo $row['file']?>">

                            <div class="card__data">
                                <span class="card__description">Photography</span>
                                <h2 class="card__title">Title</h2>
                                <h2 class="card__title">Category</h2>
                                <h2 class="card__title">Camera Used</h2>
                            </div>
                        </div>
                        <?php } ?>
                    </div>

                    
                </div>
            </div>
        </div>
    </div>
    <footer>
        <div class="khalfia">
            <h1 class="anwan">Join our community today</h1>
            <p class="nass">Do you love photography? Want to constantly stay inspired and be surrounded by millions of like-minded creators?<br>
            Sign-up today! </p>
            <a href="signup.php" class="linkq">SignUp</a>
            <div class="flot">
                <h3 class="anwann">This is <span>FOCUS</span> website</h3>
                <p class="nasss">Copyright &copy; 2024 Focus All rights are save.</p>
                <p class="nassss">Designed by MHARZI Mohammed</p>
            </div>
        </div>
    </footer>
</body>
</html>