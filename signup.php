  <?php
session_start();
@include('config.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name  = $_POST['name'];
    $email = $_POST['email'];
    $pass  = $_POST['p'];
    $cpass = $_POST['cp'];
    $selectedBranch = $_POST['branch'];
    $enteredCode = $_POST['code'];

    // Password validation rules
    $uppercase = preg_match('@[A-Z]@', $pass);
    $lowercase = preg_match('@[a-z]@', $pass);
    $number    = preg_match('@[0-9]@', $pass);
    $specialChars = preg_match('@[^\w]@', $pass);
    $noConsecutive = !preg_match('/(\w)\1{1,}/', $pass); // No consecutive letters or numbers

    // Check if the user already exists in the database
    $sql = "SELECT * FROM form WHERE n='$name'";
    $result = mysqli_query($conn, $sql);
    $count_user = mysqli_num_rows($result);
    if ($count_user == 0) {
        // Check if the branch and code combination is valid
        $sqlBranchCode = "SELECT * FROM branch WHERE bn='$selectedBranch' AND code='$enteredCode'";
        $resultBranchCode = mysqli_query($conn, $sqlBranchCode);
        $countBranchCode = mysqli_num_rows($resultBranchCode);

        if ($countBranchCode > 0) {
            // Additional password validation checks (unchanged)

            if (!empty($name) && !empty($pass) && !empty($email) && $uppercase && $lowercase && $number && $specialChars && strlen($pass) >= 8 && $noConsecutive) {
                if ($pass == $cpass) {
                    // Hash the password
                    $hashed_password = password_hash($pass, PASSWORD_DEFAULT);

                    $query = "INSERT INTO form(n, email, p, cp)  VALUES ('$name', '$email', '$hashed_password', '$cpass')";
                    $result = mysqli_query($conn, $query);
                    if ($result) {
                        
                        echo "<script type='text/javascript'>alert('SUCCESSFULLY SIGN UP'); window.location='login.php';</script>";
                    } else {
                        echo "<script type='text/javascript'>alert('Error: Failed to insert data into the database.');</script>";
                    }
                } else {
                    echo "<script type='text/javascript'>alert('Password and Confirm Password do not match')</script>";
                }
            } else {
                echo "<script type='text/javascript'>alert('Please enter a valid password. It should be at least 8 characters long and contain at least one uppercase letter, one lowercase letter, one number, one special character, and no consecutive letters or numbers.')</script>";
            }
        } else {
            echo "<script type='text/javascript'>alert('Invalid branch and code combination')</script>";
        }
    } else {
        echo "<script type='text/javascript'>alert('User already exists!!!'); window.location='index.php';</script>";
    }
}
?> 
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="ss.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <!--eye-->  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" />
    <title>Responsive Website</title>
    <style>
        /* .login-container h2 {
            color: #000;
            font-size: 24px;
            margin-bottom: -5px;
        } */
        .login-container .input-box input{
            margin-top: 7px;
            margin-bottom: -20px;
        }
        .login-container .input-box select{
            margin-top: 7px;
        }
        .login-container  .btn{
            margin-top: 15px;
        }
        .login-container {
            padding-left: -50px;
            padding-right: -50px;
        }

        /* Additional styles */
        .login-container h2 {
            color: #000;
            font-size: 29px;
            margin-bottom: -20px;
        }

        .password-toggle {
    position: fixed;
    font-weight: 500;
    color: #000;
    font-size: 1.5em; 
     right: 2.08em;/*<--13% !important--> */
    left: 79.6%;/*79.6*/
    top: 46%;
    transform: translateY(-50%);
    cursor: pointer;
}


        
</style>


        
    </style>
</head>
<body>
   

    <div class="nav-container">
        <nav class="navbar">
            <!-- <h1 class="navbar-logo">luxco</h1> -->
            <div class="menu-toggle" id="mobile-menu">
                <span class="bar"></span>
                <span class="bar"></span>
                <span class="bar"></span>
            </div>
            <ul class="nav-menu">
                <li><a href="home.html" class="nav-links">Home</a></li>
               
                
                <li><a href="login.php" class="nav-links nav-links-btn">Login</a></li>
                <!-- <li><a href="index.php" class="nav-links nav-links-btn">Sign up</a></li> -->
            </ul>
        </nav>
    </div>

    <div class="login-container">
        <h2>SIGN UP</h2>
        <!-- Additional form fields for branch and code selection -->
        <form action="" method="POST">
            <div class="input-box">
                <input type="text" id="n" name="name" placeholder="name" required><br>
                <input type="email" id="email" name="email" placeholder="Email" required><br>
                <div></div>
                <input type="password" id="p" name="p" placeholder="Password" required><br>
                





                <input type="password" id="cp" name="cp" placeholder="Confirm Password" required><br>
                <select name="branch">
                    <option value="select">Select Branch</option>
                    <option value="computer science" name="branch" >cme</option>
                    <option value="civil Engineering" name="branch" >civil</option>
                    <option value="mechanical Engineering " name="branch" >mech</option>
                </select>
                <input type="text" name="code" placeholder="Enter Code" required>
            </div>
            <button type="submit" class="btn">SIGN UP</button>
        </form>
        
        <p class="message"><a href="login.php" class="ptag">Login here</a></p>
    </div>
    <script src="app.js"></script>
</body> 
</html>
