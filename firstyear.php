
<?php 



$absent_list= ""; 
$student_list= "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get values from the form
    $absent_list = $_POST["absent_list"];
    $student_list = $_POST["student_list"];
    $branch = $_POST["branch"];

    
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="firstyear.css">
</head>
<body>


            <!-- All HTML content goes here -->
            <header class="header">
                <img src="svgp.jpg" alt="" class="svgplogo">
                <div class="headercontent">
                    <h1 class="headercontent1">SV Government Polytechnic College</h1>
                    <h3 class="headercontent2" >KT Road, Tirupati, Andhra Pradesh </h3>
                </div>
                <img src="apedulogo.jpg" alt="" class="aplogo">
            </header>

            <div class="deparmentsection">
                <div class="content"><h1><?php echo  $branch; ?></h1></div>
            </div>

            <div class="firstyear">
                <div class="fisrtyear_container">
                    <h1>First Year</h1>
                    <div class="lastday_absent_list">
                        <?php
                        $dbHost = 'localhost';
                        $dbUser = 'root';
                        $dbPass = '';
                        $dbName = 'project_excel';
                        $con = mysqli_connect($dbHost, $dbUser, $dbPass, $dbName);
                        if (!$con) {
                            die("Connection failed: " . mysqli_connect_error());
                        }
                        //$date=date('Y-m-d');
                        $query = "SELECT pin, name FROM $absent_list WHERE date= CURRENT_DATE()";

                        $result = $con->query($query);
                        if (!$result) {
                            die("Query failed: " . $con->error);
                        }
                        echo "<table border='2'  class='absent_list_table'>
                                <tr>
                                    <th class='pinheader_absent_list_col1'>PIN</th>
                                    <th class='pinheader_absent_list_col1'>Name</th>
                                </tr>";
                        while ($row = $result->fetch_assoc()) {
                            echo "<tr>
                            <td class='pin_absent_list_col1'>{$row['pin']}</td>
                            <td class='pin_absent_list_col2'>{$row['name']}</td>
                          </tr>";
                        }
                        echo "</table>";
                        $con->close();
                        ?>
                    </div>
                </div>
            </div>

            <div class="absentsection">
                <div class="absentsectioncontainer">
                    <div class="dropdown">
                        <button onclick="toggleDropdown()"><h2>Select pin numbers </h2><i class="fa-solid fa-angle-down"></i></button>
                        <div id="dropdownContent" class="dropdown-content" >
                            <input type="text" id="searchInput" class="search-input" placeholder="Search...">
                            <form action="send_sms.php" method="post" >
                                <input type="text" class="tabledisplaynone" name="table" value="<?php echo  $student_list; ?>">
                                <input type="text" class="tabledisplaynone" name="absenttable" value="<?php echo  $absent_list; ?>">
                                <?php
                                $host = "localhost";
                                $username = "root";
                                $password = "";
                                $database = "project_excel";
                                $con = mysqli_connect($host, $username, $password, $database);
                                if (!$con) {
                                    die("Connection failed: " . mysqli_connect_error());
                                }
                                $data = mysqli_query($con, "SELECT * FROM $student_list");
                                while ($row = mysqli_fetch_assoc($data)) {
                                    echo '<label class="checkbox-label">';
                                    echo '<input type="checkbox" name="selectedPins[]" value="' . $row['pin'] . '"> ' . $row['pin'];
                                    echo '</label>';
                                }
                                ?>
                               
                        </div>
                    </div>
                </div>
                 <textarea name="messagetext" id="" cols="30" rows="3" class="messagetext"  placeholder="enter the message"  value="dear sir/madam your student is absent today "></textarea>
                                <button class="pin_submit"  type="submit"   >Submit</button>
                            </form>
            </div>

            <div class="fileupload">
                <form action="insert_data_into_database.php" method="post" enctype="multipart/form-data" >
                    <label for="excelFile" >Choose Excel File:</label><br>
                    <input type="file" class="excelFile" id="excelFile" name="excelFile" placeholder="choosefile"><br><br>
                    <input type="text" class="tabledisplaynone" name="table" value="<?php echo  $student_list; ?>">
                    <input type="submit" value="Upload" name="submit"  class="fileupload_upload">
                </form>
            </div>

            <div class="display_data">
                <form action="display_data.php" method="post">
                    <label for="date">Enter Date:</label>
                    <input type="text" id="date" name="date" placeholder="yyyy-mm-dd">
                    <input type="text" class="tabledisplaynone" name="display_data_absent" value="<?php echo  $absent_list; ?>">
                    <button type="submit" id="display_data_submit">Fetch Data</button>
                </form>
            </div> 

            <!-- <form action="display_montly_absent_list.php" method="post">
                <div class="monthlyabsentbox">
                    <label for="">from</label>
                    <input type="text" name="from" placeholder="YYYY-MM-DD">
                    <br>
                    <br>
                    <label for="">to</label>
                    <input type="text" name="to" placeholder="YYYY-MM-DD">
                    <button value="submit">submit</button>
                    <input type="text" class="tabledisplaynone" name="display_data_absent" value="value="<?php echo  $absent_list; ?>">
                </div>
            </form> -->

            <script>
                function toggleDropdown() {
                    var dropdownContent = document.getElementById("dropdownContent");
                    dropdownContent.style.display = (dropdownContent.style.display === "block") ? "none" : "block";
                }
                // Search functionality
                document.getElementById("searchInput").addEventListener("input", function() {
                    var input, filter, labels, i, txtValue;
                    input = document.getElementById("searchInput");
                    filter = input.value.toUpperCase();
                    labels = document.querySelectorAll(".checkbox-label");
                    for (i = 0; i < labels.length; i++) {
                        txtValue = labels[i].innerText;
                        if (txtValue.toUpperCase().indexOf(filter) > -1) {
                            labels[i].style.display = "";
                        } else {
                            labels[i].style.display = "none";
                        }
                    }
                });
            </script>
        <?php
       

?>
</body>
</html>
