<?php
    require('db_config.php');
    session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Course Planner</title>
    <link rel="icon" type="image/x-icon" href="/images/insiderit.ico">
    <link rel='stylesheet' href='style.css'>
    <style>
        table, #empty-notif {
            background-color: #f9f9f9;
            border-radius: 10px;
            justify-self: center;
            padding: 40px;
            margin-bottom: 20px;
            max-width: 500px;
            box-shadow: 0 5px 10px rgba(0, 0, 0, 0.5);
            transition: transform 0.3s ease;
        }

        table:hover, #empty-notif:hover {
            transform: translateY(-10px);
        }

        .plan-button {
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

        .plan-button:hover {
            background-color: #ECE057;
            color: black;
        }

        h1, p {
            justify-self: center;
        }

        h1 {
            font-size: 2rem;
        }

        form {
            margin-top: 20px;
        }

        #plan-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-evenly;
        }

        #plans-heading {
            justify-self: center;
            margin-bottom: 30px;
            text-align: center;
            background-color: #f1f1f1;
            width: 100%;
        }

        #add-button {
            margin-left: 10px;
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
    <script defer src="dropdown.js"></script>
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
            if (isset($_SESSION['userID'])) {
                $planMAT0993 = 0;
                $planCredits = 0;
                $planCreditsMAT0993 = "";

                echo "<div id='main-content'>";
                echo "<section id='plans-heading'>";
                    echo "<h1>My Course Planner</h1>";
                    echo "<p>Welcome to your <strong>Plans</strong> page! Below, you can find each of
            the plans you have created. Click <strong>View</strong> to open one of your plans,
            or click <strong>Delete</strong> to remove one. To create a new plan, select <strong>Add a Plan</strong>.</p>";
                echo "</section>";

                $userID = $_SESSION['userID'];
                $plan = "SELECT * FROM `plans` WHERE userID=$userID";
                $planQuery = mysqli_query($conn, $plan);

                if (mysqli_num_rows($planQuery) > 0) {
                    echo "<div id='plan-container'>";
                    while ($planRow = mysqli_fetch_assoc($planQuery)) {
                        $planID = $planRow['planID'];
                        $semesters = "SELECT * FROM `plan_semesters` WHERE planID=$planID ORDER BY year";
                        $semestersQuery = mysqli_query($conn, $semesters);
                        
        ?>
                <table>
                    <tr><td><h2><?php echo $planRow['planName']; ?></h2></td></tr>
                        <?php
                            if (mysqli_num_rows($semestersQuery) > 0) {
                                while ($semestersRow = mysqli_fetch_assoc($semestersQuery)) {
                                    $planSemesterID = $semestersRow['planSemesterID'];
                                    $courses = "SELECT * FROM `courses` WHERE planSemesterID=$planSemesterID";
                                    $coursesQuery = mysqli_query($conn, $courses);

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

                                    echo "<tr><td>" . $semestersRow['season'] . " " . $semestersRow['year'] . " - " . mysqli_num_rows($coursesQuery) . " courses (" . $totalCredits . " total credits)</td></tr>";
                                }

                                if ($planMAT0993 == 1) {
                                    $planCreditsMAT0993 = ($planCredits + 3) . " or " . ($planCredits + 5);
                                }
                            } else {
                                echo "<tr><td>You have not added any semesters to this plan yet! Click <strong>View</strong> to add semesters.</td></tr>";
                            }
                        ?>
        <?php
                        if ($planMAT0993 == 1) {
                            echo "<tr><td><br></td></tr><tr><td><strong>This plan's credits:</strong> " . $planCreditsMAT0993 . "</td></tr>";
                            echo "<tr>
                                <td><form action='view_plan.php' method='POST'>
                                    <!-- Hidden input that sends ID of plan -->
                                    <input type='hidden' value='$planID' name='viewPlanID'/>
                                    <input type='submit' value='View' name='viewPlan' id='viewPlan' class='plan-button'/>
                                </form></td>
                                <td><form action='del_plan.php' method='POST'>
                                    <!-- Hidden input that sends ID of plan -->
                                    <input type='hidden' value='$planID' name='delPlanID'/>
                                    <input type='submit' value='Delete' name='delPlan' id='delPlan' class='plan-button'/>
                                </form></td>
                            </tr>";
                            echo "</table>";
                        } else {
                            echo "<tr><td><br></td></tr><tr><td><strong>This plan's credits:</strong> " . $planCredits . "</td></tr>";
                            echo "<tr>
                                <td><form action='view_plan.php' method='POST'>
                                    <!-- Hidden input that sends ID of plan -->
                                    <input type='hidden' value='$planID' name='viewPlanID'/>
                                    <input type='submit' value='View' name='viewPlan' id='viewPlan' class='plan-button'/>
                                </form></td>
                                <td><form action='del_plan.php' method='POST'>
                                    <!-- Hidden input that sends ID of plan -->
                                    <input type='hidden' value='$planID' name='delPlanID'/>
                                    <input type='submit' value='Delete' name='delPlan' id='delPlan' class='plan-button'/>
                                </form></td>
                            </tr>";
                            echo "</table>";
                        }
                        $planCredits = 0;
                        $planCreditsMAT0993 = 0;
                    }

                    echo "</div>";
                    
                    echo "<p><a href='plans.php' class='button'>Back</a>
                    <a href='add_plan.php' class='button' id='add-button'>Add a Plan</a></p>";
                } else {
                    echo "<section id='empty-notif'>";
                    echo "<p>You have not created any plans yet! Please add one using the
                    <strong>Add a Plan</strong> button below.</p>";
                    echo "<p>
                    <a href='plans.php' class='button'>Back</a>
                    <a href='add_plan.php' class='button' id='add-button'>Add a Plan</a></p></section>";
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