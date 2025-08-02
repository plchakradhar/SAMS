<?php 
$first_absent_list="";
$first_student_list="";
@include('config.php');
$branch = ""; // Initialize $branch variable
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get values from the form
    $branch = $_POST["branch"];
   
    $enteredname = $_POST['n'];
    $enteredpass = $_POST['p'];
    $enteredCode = $_POST['code'];



    
    $namequery = "SELECT n FROM form WHERE n='$enteredname'";
    $nameresult = mysqli_query($conn,  $namequery);
    $databasepname = mysqli_fetch_assoc($nameresult);
    
    if ($databasepname) {
        $passwordquery = "SELECT cp FROM form WHERE n='$enteredname'";
        $passwordresult = mysqli_query($conn, $passwordquery);
        $databasepassword = mysqli_fetch_assoc($passwordresult);
    
        if ($passwordresult) {
            if ($enteredpass === $databasepassword["cp"]) {
                $query = "SELECT code FROM branch WHERE bn='$branch'";
                $result = mysqli_query($conn, $query);
                $databasecode = mysqli_fetch_assoc($result);
    
                if ($result) {
                    if ($enteredCode === $databasecode["code"]) {
                        $entry = 1;
                    } else {
                        // Redirect to login page with parameter indicating invalid code
                        header("Location: login.php?invalid_code=true");
                        exit;
                    }
                }
            } else {
                // Redirect to login page with parameter indicating invalid password
                header("Location: login.php?invalid_password=t");
                exit;
            }
        }
    } else {
        // Redirect to login page with parameter indicating invalid name
        header("Location: login.php?invalid_name=n");
        exit;
    }
    
    


}






if($branch=='Computer Science Engineering')
{
    $first_absent_list="computerscience_firstyear_absentlist";
    $first_student_list="computerscience_firstyear_studentslist";

    
    $second_absent_list="computerscience_secondyear_absentlist";
    $second_student_list="computerscience_secondyear_studentslist";

    $third_absent_list="computerscience_thirdyear_absentlist";
    $third_student_list="computerscience_thirdyear_studentslist";
}

else if($branch=='Civil Engineering')
{
    $first_absent_list="civil_firstyear_absentlist";
    $first_student_list="civil_firstyear_studentslist";

    $second_absent_list="civil_secondyear_absentlist";
    $second_student_list="civil_secondyear_studentslist";

    $third_absent_list="civil_thirdyear_absentlist";
    $third_student_list="civil_thirdyear_studentslist";
}
else if($branch=='Mechanical Engineering')
{
    $first_absent_list="mechanical_firstyear_absentlist";
    $first_student_list="mechanical_firstyear_studentslist";

    $second_absent_list="mechanical_secondyear_absentlist";
    $second_student_list="mechanical_secondyear_studentslist";

    $third_absent_list="mechanical_thirdyear_absentlist";
    $third_student_list="mechanical_thirdyear_studentslist";
}
else if($branch=='Electrical And Electronics Engineering')
{
    $first_absent_list="eee_firstyear_absentlist";
    $first_student_list="eee_firstyear_studentslist";

    $second_absent_list="eee_secondyear_absentlist";
    $second_student_list="eee_secondyear_studentslist";

    $third_absent_list="eee_thirdyear_absentlist";
    $third_student_list="eee_thirdyear_studentslist";
}
else if($branch=='Electronics And Communication Engineering')
{
    $first_absent_list="ece_firstyear_absentlist";
    $first_student_list="ece_firstyear_studentslist";

    $second_absent_list="ece_secondyear_absentlist";
    $second_student_list="ece_secondyear_studentslist";

    $third_absent_list="ece_thirdyear_absentlist";
    $third_student_list="ece_thirdyear_studentslist";
}

?>



<?php 
if($entry==1)
{
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="homestyle.css">
</head>
<body>
    <header class="header">
         <img src="svgp.jpg" alt="" class="svgplogo">

         <div class="headercontent">
             <h1 class="headercontent1">SV Government Polytechnic College</h1>
             <h3 class="headercontent2" >KT Road, Tirupati, Andhra Pradesh </h3>
         </div>

         <img src="apedulogo.jpg" alt="" class="aplogo">
    </header>

    <div class="deparmentsection">
       <div class="content"> <h1><?php echo $branch ; ?></h1></div> 
    </div>

   <div class="yearscontainer">


    <form action="firstyear.php" method="POST"> 
    <div class="yearsdiv"> <input type="submit" value="First Year"></div>
    <input type="hidden" name="absent_list" value="<?php echo $first_absent_list ?>"> 
    <input type="hidden" name="student_list" value="<?php echo $first_student_list; ?>"> 
    <input type="hidden" name="branch" value="<?php echo $branch; ?>"> 

</form>

<form action="secondyear.php" method="POST"> 
    <div class="yearsdiv"> <input type="submit" value="Second year"></div>
    <input type="hidden" name="absent_list" value="<?php echo $second_absent_list ?>"> 
    <input type="hidden" name="student_list" value="<?php echo $second_student_list; ?>"> 
    <input type="hidden" name="branch" value="<?php echo $branch; ?>"> 

</form>


<form action="thirdyear.php" method="POST"> 
    <div class="yearsdiv"> <input type="submit" value="Third year"></div>
    <input type="hidden" name="absent_list" value="<?php echo $third_absent_list ?>"> 
    <input type="hidden" name="student_list" value="<?php echo $third_student_list; ?>"> 
    <input type="hidden" name="branch" value="<?php echo $branch; ?>"> 

</form>

     <!-- <a href="secondyear.php">  <div class="yearsdiv"><h1>Second Year</h1></div></a>
        <a href="thirdyear.php">   <div class="yearsdiv"><h1>Third Year</h1></div></a> -->
   </div>

</body>
</html>
<?php
}
?>

    