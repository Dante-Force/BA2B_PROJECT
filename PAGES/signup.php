<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../CSS/test.css" <?php echo time();?>>
    <style>
        *{margin: 0;
          padding: 0;
          box-sizing: border-box;
        }
    </style>
    <?php
      include "../CONTOLLER/SignupController.php";
    ?>
    
</head>

    <body id="web">
        <div class="entire">
    <div class="leftbox">
        <div id="con">
       <span class="im1"><img src="../ASSETS/back.jpg" alt=""></span> 
       <span class="im2"><img src="../ASSETS/s3.png" alt=""></span>
         </div>
        
    </div>

    <div class="form-container">
        <h1>Sign <span>Up</span></h1>
        <form id="signup-form" action="../CONTOLLER/SignupController.php" method="post">

            <div class="name">
                <span>
            
                </span>
                
            </div>
            <label for="username">Full Name</label>
            <input type="text"  name="first" placeholder="Enter first here!">

            <label for="email">E-mail</label>
            <input type="email"  name="email" placeholder="Enter your e-mail here!">
            
            <label for="password">Password</label>
            <input type="password"  name="password" placeholder="Enter your password here!">
            
            
            <label for="address">address</label>
            <input type="address"  name="address" placeholder="Enter your address">

            
            
            <input type="submit" value="Submit">
        </form>
       
        <p style="color: rgb(173, 173, 163);">Already have an account? <a href="login.php">Login now</a></p>
        
    </div>
       </div>
    
</body>

</html>