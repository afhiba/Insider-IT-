<?php
    require('db_config.php');
    session_start();
    $userID = $_SESSION['userID'];

    if (isset($_SESSION['planID'])) {
        $planID = $_SESSION['planID'];
    }

    if (($_SERVER['REQUEST_METHOD'] == 'POST') && (isset($_POST['viewPlan']))) {
        $_SESSION['planID'] = $_POST['viewPlanID'];
        $planID = $_SESSION['planID'];
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Plan</title>
    <link rel="icon" type="image/x-icon" href="/images/insiderit.ico">
    <?php include('style.php'); ?>
    <script defer src="dropdown.js"></script>
    <style>
        table, #empty-notif {
            background-color: #f9f9f9;
            border-radius: 10px;
            justify-self: center;
            padding: 30px;
            max-width: 400px;
            margin-bottom: 20px;
            box-shadow: 0 5px 10px rgba(0, 0, 0, 0.5);
            transition: transform 0.3s ease; 
        }

        table:hover, #empty-notif:hover {
            transform: translateY(-10px);
        }

        .semester-button {
            padding: 10px 20px;
            background-color: #085E55;
            color: white;
            text-decoration: none;
            border-radius: 20px;
            font-size: 1.1rem;
            transition: background-color 0.3s ease;
            cursor: pointer;
            border: none;
        }

        .semester-button:hover {
            background-color: #ECE057;
            color: black;
        }

        #plan-heading {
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

        a {
            margin-left: 10px;
        }

        h1 {
            font-size: 2rem;
        }

        h3 {
            justify-self: center;
        }

        form {
            margin-top: 20px;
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
            $planMAT0993 = 0;
            $planCredits = 0;
            $planCreditsMAT0993 = "";

            $planSemester = "SELECT * FROM `plan_semesters` WHERE planID=$planID";
            $planSemesterQuery = mysqli_query($conn, $planSemester);

            $plan = "SELECT * FROM `plans` WHERE planID=$planID";
            $planQuery = mysqli_query($conn, $plan);
            $planRow = mysqli_fetch_assoc($planQuery);

            echo "<div id='main-content'>";
            echo "<section id='plan-heading'>";
            echo "<h1>" . $planRow['planName'] . "</h1>";
            echo "<p>" . $planRow['description'] . "</p>";
            echo "<a href='edit_plan.php' class='button'>Edit Name or Description</a>";
            echo "</section>";

            if (mysqli_num_rows($planSemesterQuery) > 0) {
                echo "<div id='semester-container'>";
                while ($planSemesterRow = mysqli_fetch_assoc($planSemesterQuery)) {
                    $planSemesterID = $planSemesterRow['planSemesterID'];
                    $outline = "SELECT * FROM `courses` WHERE planSemesterID=$planSemesterID";
                    $outlineQuery = mysqli_query($conn, $outline);

                    $totalCredits = 0;
                    $semesterMAT0993 = 0;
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
                                $semesterMAT0993 = 1;
                                $planMAT0993 = 1;
                            }
                        }
                    } else {
                        $totalCredits = 0;
                    }

                    $planCredits = $planCredits + $totalCredits;

                    if ($semesterMAT0993 == 1) {
                        $beginning = $totalCredits + 3;
                        $end = $totalCredits + 5;
                        $totalCredits = $beginning . " or " . $end;
                    }
    ?>
                    <!-- Print out the tables -->
                    <table>
                        <tr><td><h2><?php echo $planSemesterRow['season'] . " " . $planSemesterRow['year'] . " (" . $totalCredits . " total credits)";?></h2></td></tr>
                        <?php
                        if (mysqli_num_rows($outlineQuery) > 0) {
                            while ($outlineRow = mysqli_fetch_assoc($outlineQuery)) {
                                $courseDetailsID = $outlineRow['courseDetailsID'];

                                $course = "SELECT * FROM `course_details` WHERE courseDetailsID=$courseDetailsID";
                                $courseQuery = mysqli_query($conn, $course);
                                $courseRow = mysqli_fetch_assoc($courseQuery);

                                echo "<tr><td>" . $courseRow['subject'] . " " . $courseRow['courseNumber'] . " (" . $courseRow['credits'] . " credits)</td></tr>";
                            }
                        } else {
                            echo "<tr><td>You have not added any courses to this semester yet! Click <strong>View</strong> to add courses.</td></tr>";
                        }
                        ?>
                        </tr>
                        <tr>
                            <td><form action='view_plan_semester.php' method='POST'>
                                <!-- Hidden input that sends ID of semester -->
                                <input type='hidden' value='<?php echo $planSemesterID; ?>' name='viewPlanSemesterID'/>
                                <input type='submit' value='View' name='viewPlanSemester' id='viewPlanSemester' class='semester-button'/>
                            </form></td>
                            <td><form action='del_plan_semester.php' method='POST'>
                                <!-- Hidden input that sends ID of semester -->
                                <input type='hidden' value='<?php echo $planSemesterID; ?>' name='delPlanSemesterID'/>
                                <input type='submit' value='Delete' name='delPlanSemester' id='delPlanSemester' class='semester-button'/>
                            </form></td>
                        </tr>
                    </table>
    <?php
                }

                echo "</div>";
                
                if ($planMAT0993 == 1) {
                    $planCreditsMAT0993 = ($planCredits + 3) . " or " . ($planCredits + 5);
                    echo "<h3>This plan's credits: " . $planCreditsMAT0993 . "</h3>";
                } else {
                    echo "<h3>This plan's credits: " . $planCredits . "</h3>";
                }

                echo "<section>";
                    echo "<a href='my_plans.php' class='button'>Back</a>";
                    echo "<a href='add_plan_semester.php' class='button'>Add a Semester</a>";
                echo "</section>";
            } else {
    ?>
                <section id='empty-notif'>
                    <p>You have not added any semesters to your plan yet! Please add one using the <strong>Add a Semester</strong>
                    button below.</p><br>
                    <a href='my_plans.php' class='button'>Back</a>
                    <a href='add_plan_semester.php' class='button'>Add a Semester</a>
                </section>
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