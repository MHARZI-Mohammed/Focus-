<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Change Profile</title>
    <link rel="stylesheet" href="style.css">
    <link rel="icon" href="./images/icon.png">
</head>
<body>
    <div class="filterlogin">
        <a href="accueil.php"><img src="./images/logo.png" alt="pictur" class="img1"></a>
        <a href="logout.php" class="linka">Sign Out</a>
        <div class="container">
            <div class="box form-box">
            <?php 
               if(isset($_POST['submit'])){
                $username = $_POST['username'];
                $email = $_POST['email'];
                $age = $_POST['age'];

                $id = $_SESSION['id'];

                $edit_query = mysqli_query($con,"UPDATE users SET Username='$username', Email='$email', Age='$age' WHERE Id=$id ") or die("error occurred");

                if($edit_query){
                    echo "<div class='message'>
                    <p>Profile Updated!</p>
                </div> <br>";
              echo "<a href='home.php'><button class='btn'>Go Home</button>";
       
                }
               }else{

                $id = $_SESSION['id'];
                $query = mysqli_query($con,"SELECT*FROM users WHERE Id='$id'");

                while($result = mysqli_fetch_assoc($query)){
                    $res_Uname = $result['Username'];
                    $res_Email = $result['Email'];
                    $res_Age = $result['Age'];
                }

            ?>
             <header>Change Profile</header>
            <form action="" method="post">
                <div class="field input">
                    <label for="username">Username</label>
                    <input type="text" name="username" id="username" value="<?php echo $res_Uname; ?>" autocomplete="off" required>
                </div>

                <div class="field input">
                    <label for="email">Email</label>
                    <input type="text" name="email" id="email" value="<?php echo $res_Email; ?>" autocomplete="off" required>
                </div>

                <div class="field input">
                    <label for="age">Age</label>
                    <input type="number" name="age" id="age" value="<?php echo $res_Age; ?>" autocomplete="off" required>
                </div>
                
                <div class="field">
                    <input type="submit" class="btn" name="submit" value="Update" required>
                </div>
                
            </form>
            </div>
        </div>
        <?php } ?>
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