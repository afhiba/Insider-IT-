<?php
    require('db_config.php');
    session_start();
    $userID = $_SESSION['userID'];

    if (($_SERVER['REQUEST_METHOD'] == 'POST') && (isset($_POST['viewCourse']) || isset($_POST['viewCourseAdd']))) {
        $courseDetailsID = $_POST['viewCourseDetailsID'];
    }

    
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Course</title>
    <link rel="icon" type="image/x-icon" href="/images/insiderit.ico">
    <?php include('style.php'); ?>
    <script defer src="dropdown.js"></script>
    <style>
        #container {
            background-color: #f9f9f9;
            border-radius: 10px;
            padding: 40px;
            max-width: 550px;
            box-shadow: 0 5px 10px rgba(0, 0, 0, 0.5); 
            justify-self: center;
            margin: 20px;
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
            //display course info:
            $course = "SELECT * FROM `course_details` WHERE courseDetailsID=$courseDetailsID";
            $courseQuery = mysqli_query($conn, $course);
            $courseRow = mysqli_fetch_assoc($courseQuery);

            echo "<div id='container'>";
            echo "<h1>" . $courseRow['subject'] . " " . $courseRow['courseNumber'] . " - " . $courseRow['courseName']  . "</h1>";
            echo "<p><strong>Credits:</strong> " . $courseRow['credits'] . "</p>";
            echo "<p><strong>Availability:</strong> " . $courseRow['offeredIn'] . "</p>";
            
            if ($courseRow['attributes'] == 0) {
                echo "<p><strong>Attribute(s):</strong> None</p>";
            } else {
                echo "<p><strong>Attribute(s):</strong> " . $courseRow['attributes'] . "</p>";
            }
            
            if ($courseRow['fees'] == 0) {
                echo "<p><strong>Fee(s):</strong> None</p>";
            } else {
                echo "<p><strong>Fee(s):</strong> " . $courseRow['fees'] . "</p>";
            }
            
            if ($courseRow['requirements'] == 0) {
                echo "<p><strong>Requirement(s):</strong> None</p>";
            } else {
                echo "<p><strong>Requirement(s):</strong><br>" . $courseRow['requirements'] . "</p>";
            }

            if ($courseRow['restrictions'] == 0) {
                echo "<p><strong>Restriction(s):</strong> None</p>";
            } else {
                echo "<p><strong>Restriction(s):</strong><br>" . $courseRow['restrictions'] . "</p>";
            }
            echo "</div>";
            
            //back button:
            if (isset($_POST['viewCourse'])) {
                echo "<section><a href='view_plan_semester.php' class='button'>Back</a></section>";
            } else if (isset($_POST['viewCourseAdd'])) {
                echo "<section><a href='add_course.php' class='button'>Back</a></section>";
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