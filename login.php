
<?php
// Include this at the top of home.php
if (isset($_GET['invalid_code']) && $_GET['invalid_code'] == 'true') {
    echo "<script>alert('Invalid code for entered branch');</script>";
}

if (isset($_GET['invalid_password']) && $_GET['invalid_password'] == 't') {
    echo "<script>alert('Invalid Password');</script>";
}

if (isset($_GET['invalid_name']) && $_GET['invalid_name'] == 'n') {
    echo "<script>alert('No user found');</script>";
}
?>




 
 
 <?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
@include('config.php');



// Create connection


// Check if the form is submitted





















if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['n'];
    $pass = $_POST['p'];
    $enteredBranch = $_POST['branch'];
    $enteredCode = $_POST['code'];
    header("Location: home.php");

        // if (!empty($name) && !empty($pass) && !is_numeric($name)) {
        //     // Check if the branch and code combination is valid
        //     $sqlBranchCode = "SELECT * FROM branch WHERE bn='$enteredBranch' AND code='$enteredCode'";
        //     $resultBranchCode = mysqli_query($conn, $sqlBranchCode);
        //     $countBranchCode = mysqli_num_rows($resultBranchCode);
    
        //     if ($countBranchCode > 0) {
        //         $query = "SELECT * FROM form WHERE n = '$name'";
        //         $result = mysqli_query($conn, $query);
        //         $row = mysqli_fetch_array($result, MYSQLI_ASSOC);
    
        //         if ($row) {
        //             // Verify the hashed password
        //             if (password_verify($pass, $row["p"])) {
        //                 // Redirect to s.php upon successful login
        //                 header("Location: home.php");
        //                 exit; // Make sure to exit after redirection
        //             } else {
        //                 echo "<script type='text/javascript'>alert('Wrong username or password')</script>";
        //             }
        //         } else {
        //             echo "<script type='text/javascript'>alert('No user found with the provided username')</script>";
        //         }
        //     } else {
        //         echo "<script type='text/javascript'>alert('Invalid branch and code combination')</script>";
        //     }
        // } else {
        //     echo "<script type='text/javascript'>alert('Username or password are empty')</script>";
        // }
    }
    
   




?> 

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="ss.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <title>Responsive Website</title>
    <style>
      
    </style>
</head>
<body>


    <div class="nav-container">
        <nav class="navbar">
           
            <div class="menu-toggle" id="mobile-menu">
                <span class="bar"></span>
                <span class="bar"></span>
                <span class="bar"></span>
            </div>
            <ul class="nav-menu">
                <li><a href="#" class="nav-links">Home</a></li>
                <!-- <li><a href="#" class="nav-links">Service</a></li>
                <li><a href="#" class="nav-links">About</a></li>
                <li><a href="#" class="nav-links">Contact</a></li>
                <li><a href="login.php" class="nav-links nav-links-btn">Login</a></li> -->
                
                <li><a href="index.php" class="nav-links nav-links-btn">Sign up</a></li>
            </ul>
        </nav>
    </div>


    <div class="login-container" id="login">
        <h2>Login</h2>
        
        <form action="home.php" method="POST">
            <div class="input-box">
                <input type="text" id="n" name="n" placeholder="Username" required>
                <input type="password" id="p" name="p" placeholder="Password" required>
                <select name="branch">
                    <option value="select">Select Branch</option>
                    <option value="Computer Science Engineering" name="branch" >Computer Science Engineering</option>
                    <option value="Civil Engineering" name="branch" >Civil Engineering</option>
                    <option value="Mechanical Engineering" name="branch" >Mechanical Engineering</option>
                    <option value="Electrical And Electronics Engineering" name="branch" >Electrical And Electronics Engineering</option>
                    <option value="Electronics And Communication Engineering" name="branch" >Electronics And Communication Engineering</option>
                </select>
                <input type="text" name="code" placeholder="Enter Code" required>
            </div>

            <!-- <div class="remember-forgot">
                <a href="forgot_password.php">Forgot password?</a>
            </div> -->
            <button type="submit" class="btn">Login</button>
        </form>
        <p><a href="signup.php" class="loginpage_signupbutton">Sign Up</a></p>
    </div>

    <!-- HTML content for footer -->
    <!-- ... (existing HTML code) ... -->

    <script src="app.js"></script>
</body>
</html>
