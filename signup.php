<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SignUp</title>
    <link rel="stylesheet" href="style.css">
    <link rel="icon" href="icon.png">
</head>
<body>
    <div class="filterlogin">
        <a href="accueil.php"><img src="logo.png" alt="pictur" class="img1"></a>

        <div class="container">
        <div class="box form-box">
        <?php 
         
         include('fonction.php');
         if(isset($_POST['submit'])){
            $username = $_POST['username'];
            $email = $_POST['email'];
            $age = $_POST['age'];
            $password = $_POST['password'];


         $verify_query = mysqli_query($con,"SELECT Email FROM users WHERE Email='$email'");

         if(mysqli_num_rows($verify_query) !=0 ){
            echo "<div class='message'>
                      <p>This email is used, Try another One Please!</p>
                  </div> <br>";
            echo "<a href='javascript:self.history.back()'><button class='btn'>Go Back</button>";
         }
         else{

            mysqli_query($con,"INSERT INTO users(Username,Email,Age,Password) VALUES('$username','$email','$age','$password')") or die("Erroe Occured");

            echo "<div class='message'>
                      <p>Registration successfully!</p>
                  </div> <br>";
            echo "<a href='login.php'><button class='btn'>Login Now</button>";
            
         }

         }else{
         
        ?>
            <header>Sign Up</header>
            <form action="" method="post">
                <div class="field input">
                    <label for="username">Username</label>
                    <input type="text" name="username" id="username" autocomplete="off" required>
                </div>

                <div class="field input">
                    <label for="email">Email</label>
                    <input type="email" name="email" id="email" autocomplete="off" required>
                </div>

                <div class="field input">
                    <label for="age">Age</label>
                    <input type="number" name="age" id="age" autocomplete="off" required>
                </div>
                <div class="field input">
                    <label for="password">Password</label>
                    <input type="password" name="password" id="password" autocomplete   ="off" required>
                </div>

                <div class="field">
                    <input type="submit" class="btn" name="submit" value="Register" required>
                </div>
                <div class="links">
                    Already a member? <a class="linkks" href="login.php">Sign In</a>
                </div>
            </form>
        <?php } ?>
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