<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LogIn</title>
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
               $email = mysqli_real_escape_string($con,$_POST['email']);
               $password = mysqli_real_escape_string($con,$_POST['password']);

               $result = mysqli_query($con,"SELECT * FROM users WHERE Email='$email' AND Password='$password' ") or die("Select Error");
               $row = mysqli_fetch_assoc($result);

               if(is_array($row) && !empty($row)){
                   $_SESSION['valid'] = $row['Email'];
                   $_SESSION['username'] = $row['Username'];
                   $_SESSION['age'] = $row['Age'];
                   $_SESSION['id'] = $row['Id'];
               }else{
                   echo "<div class='message'>
                     <p>Wrong Username or Password</p>
                      </div> <br>";
                  echo "<a href='login.php'><button class='btn'>Go Back</button>";
        
               }
               if(isset($_SESSION['valid'])){
                   header("Location: home.php");
               }
             }else{

           ?>
            <header>Login</header>
            <form action="" method="post">
                <div class="field input">
                    <label for="email">Email</label>
                    <input class="inp" type="email" name="email" id="email" autocomplete="off" required>
                </div>

                <div class="field input">
                    <label for="password">Password</label>
                    <input class="inp" type="password" name="password" id="password" autocomplete="off" required>
                </div>

                <div class="field">
                    <input type="submit" class="btn" name="submit" value="Login" required>
                </div>
                <div class="links">
                    Don't have account? <a class="linkks" href="signup.php">Sign Up Now</a>
                </div>
            </form>
        </div>
        <?php } ?>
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