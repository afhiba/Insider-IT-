<?php
    require('db_config.php');
    session_start();
    $userID = $_SESSION['userID'];

    if (isset($_SESSION['planSemesterID'])) {
        $planSemesterID = $_SESSION['planSemesterID'];
    }
    
    $planID = $_SESSION['planID'];

    if (($_SERVER['REQUEST_METHOD'] == 'POST') && (isset($_POST['viewPlanSemesterID']))) {
        $_SESSION['planSemesterID'] = $_POST['viewPlanSemesterID'];
        $planSemesterID = $_SESSION['planSemesterID'];
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Semester From Your Plan</title>
    <link rel="icon" type="image/x-icon" href="/images/insiderit.ico">
    <?php include('style.php'); ?>
    <script defer src="dropdown.js"></script>
    <style>
        table, #empty-notif {
            background-color: #f9f9f9;
            border-radius: 10px;
            justify-self: center;
            padding: 40px;
            margin-bottom: 20px;
            max-width: 600px;
            box-shadow: 0 5px 10px rgba(0, 0, 0, 0.5); 
            transition: transform 0.3s ease;
        }

        table:hover, #empty-notif:hover {
            transform: translateY(-10px);
        }

        h3, form {
            text-align: center;
        }

        a {
            margin-left: 10px;
        }

        #delCourse {
            border: none;
        }

        h1 {
            font-size: 2rem;
        }

        #semester-heading {
            justify-self: center;
            margin-bottom: 30px;
            text-align: center;
            background-color: #f1f1f1;
            width: 100%;
        }

        #semester-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-evenly;
        }

        footer {
            height: 30px;
            bottom: 0;
            width: 100%;
        }

        #main-content {
            padding-bottom: 60px;
            position: relative;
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
            $totalCredits = 0;
            $mat0993 = 0;
            $credits = "SELECT * FROM `courses` WHERE planSemesterID=$planSemesterID";
            $creditsQuery = mysqli_query($conn, $credits);

            
            if (mysqli_num_rows($creditsQuery) > 0) {
                while ($creditsRow = mysqli_fetch_assoc($creditsQuery)) {
                    if ($creditsRow['courseDetailsID'] != 60) {
                        $courseDetailsID = $creditsRow['courseDetailsID'];
                        $courseInfo = "SELECT * FROM `course_details` WHERE courseDetailsID=$courseDetailsID";
                        $courseInfoQuery = mysqli_query($conn, $courseInfo);
                        $courseInfoRow = mysqli_fetch_assoc($courseInfoQuery);

                        $courseCredits = $courseInfoRow['credits'];
                        $totalCredits = $totalCredits + $courseCredits;
                    } else {
                        $mat0993 = 1;
                    }
                }
            } else {
                $totalCredits = 0;
            }

            if ($mat0993 == 1) {
                $beginning = $totalCredits + 3;
                $end = $totalCredits + 5;
                $totalCredits = $beginning . " or " . $end;
            }

            $semester = "SELECT * FROM `plan_semesters` WHERE planSemesterID='$planSemesterID'";
            $semesterQuery = mysqli_query($conn, $semester);
            $semesterRow = mysqli_fetch_assoc($semesterQuery);

            echo "<div id='main-content'>";
            echo "<section id='semester-heading'>";
                echo "<h1>" . $semesterRow['season'] . " " . $semesterRow['year'] . " (" . $totalCredits . " total credits)</h1>";
                echo "<p>Below, you can find all of the courses that you have added to this semester.
                You can remove a course from your plan by selecting <strong>Delete</strong>. Click
                <strong>Add a Course</strong> to add a course to this plan.</p>";
            echo "</section>";

            $course = "SELECT * FROM `courses` WHERE planSemesterID=$planSemesterID";
            $courseQuery = mysqli_query($conn, $course);

            if (mysqli_num_rows($courseQuery) > 0) {
                echo "<div id='semester-container'>";
                while ($courseRow = mysqli_fetch_assoc($courseQuery)) {
                    $courseDetailsID = $courseRow['courseDetailsID'];
                    $courseInfo = "SELECT * FROM `course_details` WHERE courseDetailsID=$courseDetailsID";
                    $courseInfoQuery = mysqli_query($conn, $courseInfo);
                    $courseInfoRow = mysqli_fetch_assoc($courseInfoQuery);
    ?>

                <!-- Print out the courses -->
                <table>
                    <tr><td><h3><?php echo $courseInfoRow['subject'] . " " . $courseInfoRow['courseNumber'] . " (" . $courseInfoRow['credits'] . " credits)"; ?></h3></td></tr>
                    <tr><td>
                        <?php
                        echo "<p><strong>Availability:</strong> " . $courseInfoRow['offeredIn'] . "</p>";
                
                        if ($courseInfoRow['attributes'] == 0) {
                            echo "<p><strong>Attribute(s):</strong> None</p>";
                        } else {
                            echo "<p><strong>Attribute(s):</strong> " . $courseInfoRow['attributes'] . "</p>";
                        }
                        
                        if ($courseInfoRow['fees'] == 0) {
                            echo "<p><strong>Fee(s):</strong> None</p>";
                        } else {
                            echo "<p><strong>Fee(s):</strong> " . $courseInfoRow['fees'] . "</p>";
                        }
                        
                        if ($courseInfoRow['requirements'] == 0) {
                            echo "<p><strong>Requirement(s):</strong> None</p>";
                        } else {
                            echo "<p><strong>Requirement(s):</strong><br>" . $courseInfoRow['requirements'] . "</p>";
                        }

                        if ($courseInfoRow['restrictions'] == 0) {
                            echo "<p><strong>Restriction(s):</strong> None</p>";
                        } else {
                            echo "<p><strong>Restriction(s):</strong><br>" . $courseInfoRow['restrictions'] . "</p>";
                        }
                        ?>
                    </td></tr>
                    <tr><td><form action='del_course.php' method='POST'>
                            <!-- Hidden input that sends IDs of course and semester -->
                            <input type='hidden' value='<?php echo $courseDetailsID; ?>' name='delCourseDetailsID'/>
                            <input type='hidden' value='<?php echo $planSemesterID; ?>' name='planSemesterID'/>
                            <input type='submit' value='Delete' name='delCourse' id='delCourse' class='button'/>
                    </form></td></tr>
                </table>
    <?php
                }
                echo "</div>";
                //If not exceeding max credits for a semester:
                echo "<section>";
                    echo "<br><a href='view_plan.php' class='button'>Back</a>";
                    echo "<a href='add_course.php' class='button'>Add a Course</a>";
                echo "</section>";
            } else {
    ?>
                <section id='empty-notif'>
                    <p>You have not added any courses to this semester yet! Please add one using 
                    the <strong>Add a Course</strong> button below.</p><br>
                    <a href='view_plan.php' class='button'>Back</a>
                    <a href='add_course.php' class='button'>Add a Course</a>
                </section>
    <?php
            }
            echo "</div>";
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