<?php
    require('db_config.php');
    session_start();
    $userID = $_SESSION['userID'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Course</title>
    <link rel="icon" type="image/x-icon" href="/images/insiderit.ico">
    <?php include('style.php'); ?>
    <script defer src="dropdown.js"></script>
    <style>
        h1, h2, table, p {
            justify-self: center;
        }

        .button {
            padding: 10px 40px;
            background-color: #085E55;
            color: white;
            text-decoration: none;
            border-radius: 20px;
            font-size: 1.1rem;
            transition: background-color 0.3s ease;
            cursor: pointer;
            border: none;
        }

        .button:hover {
            background-color: #ECE057;
            color: black;
        }

        #container {
            background-color: #f9f9f9;
            border-radius: 10px;
            padding: 40px;
            max-width: 550px;
            box-shadow: 0 5px 10px rgba(0, 0, 0, 0.5); 
            justify-self: center;
            margin-top: 20px;
            margin-bottom: 50px;
            text-align: center;
            transition: transform 0.3s ease;
        }

        #container:hover {
            transform: translateY(-10px);
        }

        footer {
            position: fixed;
            bottom: 0;
            width: 100%;
        }
    </style>
</head>
<body>
    <!-- Header Section -->
    <header>
        <a href="index.php"><img src="images/websitelogo.png" alt="Website Logo"></a>
        <!-- Hamburger Menu Icon -->
        <div class="menu-icon" onclick="toggleMenu()">
            &#9776; <!-- Unicode for the three-bar menu -->
        </div>
    </header>

   <!-- Navigation Menu for Smaller Devices -->
   <div class="menu-icon">&#9776;</div>
    <nav class="dropdown-menu">
        <a href="index.php">Home</a>
        <a href="degree_req.php">Degree Requirements</a>
        <a href="over_prereq.php">Prerequisites & Overrides</a>
        <a href="schedule.php">Scheduling</a>
        <a href="advising.php">Advising</a>
        <a href="plans.php">Planner & Checklists</a>
        <a href="breakdowns.php">Course Breakdowns</a>
        <a href="insights.php">Insider Insights</a>
        <?php
            if (!isset($_SESSION['userID'])) {
                echo "<a href='login.php'>Log In</a>
                    <a href='signup.php'>Sign Up</a>";
            } else {
                echo "<a href='logout.php'>Log Out</a>";
            }
        ?>
    </nav>

    <!-- Navigation Bar -->
    <nav>
        <div>
            <a href="index.php">Home</a>
            <a href="degree_req.php" class="degree-link">Degree Requirements</a>
            <a href="over_prereq.php" class="overrides-link">Prerequisites & Overrides</a>
            <a href="schedule.php" class="schedule-link">Scheduling</a>
            <a href="advising.php" class="advising-link">Advising</a>
            <a href="plans.php" class="plans-link">Planner & Checklists</a>
            <a href="breakdowns.php" class="breakdowns-link">Course Breakdowns</a>
            <a href="insights.php" class="insights-link">Insider Insights</a>
            <?php
                if (!isset($_SESSION['userID'])) {
                    echo "<a href='login.php' class='login-signup'>Log In</a>
                        <a href='signup.php' class='login-signup'>Sign Up</a>";
                } else {
                    echo "<a href='logout.php' class='login-signup'>Log Out</a>";
                }
            ?>
        </div>
    </nav>
<?php
    if (isset($userID)) {
        $courseDetailsID = "";
        $planSemesterID = "";
        $undo = 0;

        if (($_SERVER['REQUEST_METHOD'] == 'POST') && (isset($_POST['delCourse']))) {

            $courseDetailsID = $_POST['delCourseDetailsID'];
            $planSemesterID = $_POST['planSemesterID'];
            if (isset($_POST['undo'])) {
                $undo = 1;
            }

            $courseInfo = "SELECT * FROM `course_details` WHERE courseDetailsID=$courseDetailsID";
            $courseInfoQuery = mysqli_query($conn, $courseInfo);
            $courseInfoRow = mysqli_fetch_assoc($courseInfoQuery);

?>
        <div id='container'>
        <h1>Confirm Deleting This Course</h1>
        <h2>Are you sure you want to remove <?php echo $courseInfoRow['subject'] . " " . $courseInfoRow['courseNumber']; ?> from your plan?</h2>
        <p>Note: Any course that has a corequisite will remove both courses.</p>
        
        <form action='confirm_del.php' method='POST'>
            <input type='hidden' value='<?php echo $courseDetailsID; ?>' name='courseDetailsID'/>
            <input type='hidden' value='<?php echo $planSemesterID; ?>' name='planSemesterID'/>
            <input type='hidden' value='<?php echo $undo; ?>' name='undo'/>
            <table>
                <tr>
                    <?php
                        if ($undo == 1) {
                            echo "<td><a href='add_course.php' class='button'>Cancel</a></td>";
                        } else {
                            echo "<td><a href='view_plan_semester.php' class='button'>Cancel</a></td>";
                        }
                    ?>
                    <td><input type='submit' class='button' value='Confirm' name='confirmDelCourse'/></td>
                </tr>
            </table>
        </form>
        </div>
<?php
            
        }
    } else {
        header("location:signup.php");
    }
?>

    <!-- Footer Section -->
    <footer>
        <p>Insider IT, 2025</p>
        <p>Helping IT Students Succeed</p>
    </footer>

    </body>
    </html>

<?php

    mysqli_close($conn);

?>