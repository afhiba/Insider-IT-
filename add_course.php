<?php
    require('db_config.php');
    session_start();
    $userID = $_SESSION['userID'];
    $planSemesterID = $_SESSION['planSemesterID'];
    $planID = $_SESSION['planID'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add a Course</title>
    <link rel="icon" type="image/x-icon" href="/images/insiderit.ico">
    <?php include('style.php'); ?>
    <script defer src="dropdown.js"></script>
    <script>
        function toggleCourseGroup(id) {
            var groupElements = document.getElementById(id);

            if ((groupElements.style.visibility == "hidden") && (groupElements.style.position == "absolute")) {
                groupElements.style.visibility = "visible";
                groupElements.style.position = "static";
            } else if ((groupElements.style.visibility == "visible") && (groupElements.style.position == "static")) {
                groupElements.style.visibility = "hidden";
                groupElements.style.position = "absolute";
            }

            // Learned how to adjust CSS properties using JavaScript from W3Schools (n.d.)
        }
    </script>
    <style>
        h1, h2, p, div, table {
            justify-self: center;
        }

        .details-popup {
            background-color: #f9f9f9;
            border-radius: 20px;
            max-width: 600px;
            padding: 20px;
            box-shadow: 0 5px 10px rgba(0, 0, 0, 0.5); 
            margin-bottom: 50px;
            transition: transform 0.3s ease;
        }

        .details-popup:hover {
            transform: translateY(-10px);
        }

        button {
            padding: 10px 40px;
            background-color: #085E55;
            color: white;
            text-decoration: none;
            font-size: 1.1rem;
            transition: background-color 0.3s ease;
            cursor: pointer;
            border: none;
            width: 100%;
            text-align: center;
            border-bottom: 2px solid rgba(0, 0, 0, 0.5);
        }

        .undo-button {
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

        #course-selection-container {
            background-color: #f9f9f9;
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 5px 10px rgba(0, 0, 0, 0.5); 
            max-width: 600px;

        }

        #course-selection {
            border-radius: 20px;
            position: relative;
            box-shadow: 0 5px 10px rgba(0, 0, 0, 0.5); 
            text-align: center;
        }

        .override-button {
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

        .course-dropdown {
            border: none;
            border-collapse: collapse;
        }

        #ACC, #AFS, #BE, #CSC, 
        #ECO, #EET, #ENG, #ET,
        #MAT, #MGT, #MKT, #PSY, #TIS {
            overflow-y: auto;
            max-height: 150px;
            width: 100%;
            background-color: white;
        }

        .course-dropdown input {
            border: none;
            text-decoration: none;
            padding: 20px;
            font-size: 1rem;
            background-color: white;
            transition: color 0.3s ease;
        }

        .course-dropdown input:hover {
            cursor: pointer;
            color: #ffcc00;
        }

        button:hover, .undo-button:hover, .override-button:hover {
            cursor: pointer;
            background-color: #ECE057;
            color: black;
        }

        h1 {
            font-size: 2rem;
        }

        #add-course-heading {
            justify-self: center;
            margin-bottom: 30px;
            text-align: center;
            background-color: #f1f1f1;
            width: 100%;
        }

        p a {
            color: black;
            transition: color 0.3s;
        }

        p a:hover {
            color: #ffcc00;
        }
    </style>
</head>

<?php
function requirements($id, $db, $semester) {
    $prereq = "SELECT * FROM `course_details` WHERE courseDetailsID=$id";
    $prereqQuery = mysqli_query($db, $prereq);
    $prereqRow = mysqli_fetch_assoc($prereqQuery);

    echo "<div class='details-popup'>";
    echo "<h2>Course Requirements</h2>";
    echo "<p style='color: red;'><strong>Warning:</strong> " . $prereqRow['subject'] . " " . $prereqRow['courseNumber'] . " has one or more prerequisite requirements that you have not yet fulfilled in your plan!</p>";
    echo "<p><strong>Please review the following information and add the below course(s) first:</strong></p>";

    echo $prereqRow['requirements'];

    echo "<br><br><p><a href='view_plan.php'>Return to this plan's main page</a> to add the above requirement(s).</p>";

    echo "<hr><p><strong>Have you already fulfilled the course requirement(s) for " . $prereqRow['subject'] . " " . $prereqRow['courseNumber'] . "?</strong>";
    echo " Click the button below to override the planner's warning and add the course to this semester.</p>";

    echo "<form action='"; echo htmlspecialchars($_SERVER['PHP_SELF']); echo "' method='POST'>
            <input type='hidden' value='" . $id . "' name='courseDetailsID'/>
             <table>
            <tr>
            <td><a href='add_course.php' class='override-button'>Cancel Adding This Course</a></td>
            <td><input type='submit' value='Override Warning' name='prereqWarningSubmit' id='prereqWarningSubmit' class='override-button'/></td>
            </tr>
            </table>
        </form>
        
        </div>";
}

function notify($id, $db, $semester, $exceeded) {
    $notifyDetails = "SELECT * FROM `course_details` WHERE courseDetailsID=$id";
    $notifyDetailsQuery = mysqli_query($db, $notifyDetails);
    $notifyDetailsRow = mysqli_fetch_assoc($notifyDetailsQuery);

    echo "<div class='details-popup'";
    echo "<section>";
    if ($id == 30) {
        echo "<h2>TIS 2300 Added!</h2>";
        echo "<p>Since this course has a corequisite of TIS 1500, it has also been added to this semester's plan.</p>";
    } else if ($id == 31) {
        echo "<h2>TIS 1500 Added!</h2>";
        echo "<p>Since this course has a corequisite of TIS 2300, it has also been added to this semester's plan.</p>";
    } else {
        echo "<h2>" . $notifyDetailsRow['subject'] . " " . $notifyDetailsRow['courseNumber'] . " Added!</h2>";
    }
    echo "</section>";

    // (Wayne State University, n.d.-b)

    echo "<hr>";
    
    if ($exceeded == true) {
        echo "<p style='color: red;'><strong>Note:</strong> You cannot take more than 18 credits within a semester without the Dean's or your advisor's approval!
        <br>When you are registering for classes, please reach out to these individuals to discuss your schedule.</p><br>";
    }

    // (Wayne State University, n.d.-a)

    echo "<p style='color: red;'><strong>Note:</strong> If you are planning to take a course and its prerequisite(s) in the same
    semester, please discuss this first with your advisor before attempting to register for these courses.</p>";

    echo "<hr>";
    
    if (($notifyDetailsRow['requirements'] != "0") || ($notifyDetailsRow['restrictions'] != "0") || ($notifyDetailsRow['fees'] != "0")) {
        
        echo "<p><strong>Please review the following important information about " . $notifyDetailsRow['subject'] . " " . $notifyDetailsRow['courseNumber'] . ":</strong></p>";

        if ($notifyDetailsRow['requirements'] != "0") {
            echo "<p>This course may have prerequisite(s), corequisite(s), or a linked section. See below:<br>";
            echo $notifyDetailsRow['requirements'] . "</p>";
        }

        if ($notifyDetailsRow['restrictions'] != "0") {
            echo "<p>This course has restrictions that may prevent you from registering. Ensure that you meet these requirements or that you apply for the appropriate overrides. See below:<br>";
            echo $notifyDetailsRow['restrictions'] . "</p>";
        }

        if ($notifyDetailsRow['fees'] != "0") {
            echo "<p>This course has a fee. Ensure that you take this into account when applying for financial aid and paying your eBill. See below:<br>";
            echo $notifyDetailsRow['fees'] . "</p>";
        }
    } else {
        echo "<p>There are no requirements, restrictions, or fees for this course!</p>";
    }

    echo "<hr>";

    echo "<p>You can add more courses to this semester, return to <a href='view_plan_semester.php'>this semester's page</a>, or return to <a href='view_plan.php'>this plan's main page</a>.</p>";

    echo "<form action='del_course.php' method='POST'>
        <input type='hidden' value='$id' name='delCourseDetailsID'/>
        <input type='hidden' value='$semester' name='planSemesterID'/>
        <input type='hidden' value='Undo' name='undo'/>
        <p><input type='submit' value='Undo' name='delCourse' id='delCourse' class='undo-button'/></p>
    </form>";

    echo "</div>";
}
?>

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
            echo "<section id='add-course-heading'><h1>Add a Course</h1>";
            echo "<p>To add a course to your plan, locate the course's subject from the <strong>Course Selection</strong> menu and select it. 
            There, you will find all courses that an IT student may need to take under that subject.
            You can either add your desired course or view more details about it.</p></section>";

            if (isset($_POST['courseSubmit'])) {
                $courseDetailsID = $_POST['courseAdd'];
    
                $plan2 = "SELECT * FROM `plan_semesters` WHERE planID=$planID";
                $planQuery2 = mysqli_query($conn, $plan2);
    
                $semesters = array();
                while ($planRow2 = mysqli_fetch_assoc($planQuery2)) {
                    array_push($semesters, $planRow2['planSemesterID']);
                }
    
                $courses = array();
                foreach ($semesters as $i) {
                    $plannedCourses = "SELECT * FROM `courses` WHERE planSemesterID=$i";
                    $plannedCoursesQuery = mysqli_query($conn, $plannedCourses);

                    while ($plannedCoursesRow = mysqli_fetch_assoc($plannedCoursesQuery)) {
                        if (!in_array($plannedCoursesRow['courseDetailsID'], $courses)) { //NEWLY ADDED
                            array_push($courses, $plannedCoursesRow['courseDetailsID']);
                        }
                    }
                }
    
                if (!in_array($courseDetailsID, $courses)) {
                    // Prerequisite(s) for CSC 3020:
                    if (($courseDetailsID == 2) && ( (!in_array(47, $courses) && !in_array(3, $courses) && !in_array(61, $courses)) || !in_array(9, $courses) )) {
                        requirements(2, $conn, $planSemesterID);
                    } 
                    // Prerequisite(s) for MAT 2010:
                    else if (($courseDetailsID == 3) && !in_array(47, $courses)) {
                        requirements(3, $conn, $planSemesterID);
                    }
    
                    // Prerequisite(s) for ET 3850:
                    else if (($courseDetailsID == 4) && ( !in_array(47, $courses) && !in_array(3, $courses) && !in_array(48, $courses) )) {
                        requirements(4, $conn, $planSemesterID);
                    }
    
                    // Prerequisite(s) for ENG 3060:
                    else if (($courseDetailsID == 5) && ( !in_array(49, $courses) && !in_array(52, $courses) && !in_array(28, $courses) && !in_array(53, $courses) && !in_array(29, $courses) )) {
                        requirements(5, $conn, $planSemesterID);
                    }
    
                    // Prerequisite(s) for CSC 1050
                    else if (($courseDetailsID == 6) && ( !in_array(47, $courses) && !in_array(61, $courses) && !in_array(65, $courses) )) {
                        requirements(6, $conn, $planSemesterID);
                    }
    
                    // Prerequisite(s) for CSC 1100
                    else if (($courseDetailsID == 8) && ( !in_array(7, $courses) || ( !in_array(47, $courses) && !in_array(3, $courses) && !in_array(61, $courses) && !in_array(65, $courses) ) )) {
                        requirements(8, $conn, $planSemesterID);
                    }
    
                    // Prerequisite(s) for CSC 2110:
                    else if (($courseDetailsID == 9) && (!in_array(8, $courses) || !in_array(3, $courses))) {
                        requirements(9, $conn, $planSemesterID);
                    }
    
                    // Prerequisite(s) for CSC 3010, CSC 3400, CSC 4310, and CSC 4320:
                    else if (( ($courseDetailsID == 10) || ($courseDetailsID == 11) || 
                    ($courseDetailsID == 14) || ($courseDetailsID == 15) ) && 
                    (!in_array(9, $courses))) {
                        requirements(10, $conn, $planSemesterID);
                    }
    
                    // Prerequisite(s) for CSC 3750:
                    else if (($courseDetailsID == 12) && (!in_array(8, $courses))) {
                        requirements(12, $conn, $planSemesterID);
                    }
    
                    // Prerequisite(s) for CSC 4190:
                    else if (($courseDetailsID == 13) && (!in_array(9, $courses) || !in_array(20, $courses))) {
                        requirements(13, $conn, $planSemesterID);
                    }
    
                    // Prerequisite(s) for CSC 4330:
                    else if (($courseDetailsID == 16) && (!in_array(9, $courses) || !in_array(2, $courses))) {
                        requirements(16, $conn, $planSemesterID);
                    }
    
                    // Prerequisite(s) for CSC 5272:
                    else if (($courseDetailsID == 17) && (!in_array(62, $courses) && !in_array(2, $courses))) {
                        requirements(17, $conn, $planSemesterID);
                    }
    
                    // Prerequisite(s) for CSC 5290:
                    else if (($courseDetailsID == 18) && (!in_array(13, $courses) && !in_array(66, $courses))) {
                        requirements(18, $conn, $planSemesterID);
                    }

                    // Prerequisite(s) for CSC 5750:
                    else if (($courseDetailsID == 19) && (!in_array(12, $courses) || !in_array(3, $courses))) {
                        requirements(19, $conn, $planSemesterID);
                    }
    
                    // Prerequisite(s) for EET 2720:
                    else if (($courseDetailsID == 20) && (!in_array(6, $courses) && !in_array(54, $courses))) {
                        requirements(20, $conn, $planSemesterID);
                    }
    
                    // Prerequisite(s) for ET 4999:
                    else if (($courseDetailsID == 21) && (!in_array(29, $courses) && !in_array(5, $courses))) {
                        requirements(21, $conn, $planSemesterID);
                    }
    
                    // Prerequisite(s) for ACC 3010:
                    else if (($courseDetailsID == 24) && (!in_array(30, $courses) && !in_array(4, $courses))) {
                        requirements(24, $conn, $planSemesterID);
                    }
    
                    // Prerequisite(s) for MGT 2530:
                    else if (($courseDetailsID == 25) && (!in_array(56, $courses) && !in_array(57, $courses))) {
                        requirements(25, $conn, $planSemesterID);
                    }
    
                    // Prerequisite(s) for MKT 2300:
                    else if (($courseDetailsID == 26) && (!in_array(22, $courses))) {
                        requirements(26, $conn, $planSemesterID);
                    }
    
                    // Prerequisite(s) for ENG 3010 or ENG 3050:
                    else if (( ($courseDetailsID == 28) || ($courseDetailsID == 29) ) && (!in_array(51, $courses))) {
                        requirements(28, $conn, $planSemesterID);
                    }
    
                    // Prerequisite(s) for TIS 4575-TIS 6997:
                    else if (( ($courseDetailsID == 32) || ($courseDetailsID == 33) || ($courseDetailsID == 34) || ($courseDetailsID == 35) || 
                    ($courseDetailsID == 36) || ($courseDetailsID == 37) || ($courseDetailsID == 38) || ($courseDetailsID == 39) || 
                    ($courseDetailsID == 40) || ($courseDetailsID == 41) || ($courseDetailsID == 42) || ($courseDetailsID == 43) || 
                    ($courseDetailsID == 44) || ($courseDetailsID == 45) ) && 
                    (!in_array(27, $courses))) {
                        requirements(32, $conn, $planSemesterID);
                    }
    
                    // Prerequisite(s) for MAT 1800:
                    else if (($courseDetailsID == 47) && (!in_array(59, $courses))) {
                        requirements(47, $conn, $planSemesterID);
                    }
    
                    // Prerequisite(s) for ET 3430:
                    else if (($courseDetailsID == 48) && (!in_array(47, $courses))) {
                        requirements(48, $conn, $planSemesterID);
                    }
    
                    // Prerequisite(s) for AFS 2390:
                    else if (($courseDetailsID == 49) && (!in_array(50, $courses) && !in_array(51, $courses))) {
                        requirements(49, $conn, $planSemesterID);
                    }
    
                    // Prerequisite(s) for ENG 2390 and ENG 3020:
                    else if (( ($courseDetailsID == 52) || ($courseDetailsID == 53) ) && (!in_array(51, $courses))) {
                        requirements(52, $conn, $planSemesterID);
                    }
    
                    // Prerequisite(s) for ET 2160:
                    else if (($courseDetailsID == 54) && (!in_array(55, $courses))) {
                        requirements(54, $conn, $planSemesterID);
                    }
    
                    // Prerequisite(s) for EET 2000:
                    else if (($courseDetailsID == 55) && (!in_array(47, $courses))) {
                        requirements(55, $conn, $planSemesterID);
                    }
    
                    // Prerequisite(s) for MAT 1070:
                    else if (($courseDetailsID == 59) && (!in_array(60, $courses))) {
                        requirements(59, $conn, $planSemesterID);
                    }
    
                    // Prerequisite(s) for MAT 2020:
                    else if (($courseDetailsID == 61) && (!in_array(3, $courses))) {
                        requirements(61, $conn, $planSemesterID);
                    }
    
                    // Prerequisite(s) for CSC 2200:
                    else if (($courseDetailsID == 62) && (!in_array(63, $courses) || !in_array(9, $courses) || !in_array(3, $courses) || !in_array(64, $courses))) {
                        requirements(62, $conn, $planSemesterID);
                    }
    
                    // Prerequisite(s) for CSC 1500:
                    else if (($courseDetailsID == 63) && (!in_array(8, $courses) || !in_array(3, $courses))) {
                        requirements(63, $conn, $planSemesterID);
                    }
                    
                    // Prerequisite(s) for BE 1200:
                    else if (($courseDetailsID == 64) && (!in_array(59, $courses) && !in_array(47, $courses) && !in_array(3, $courses) && !in_array(61, $courses) && !in_array(65, $courses))) {
                        requirements(64, $conn, $planSemesterID);
                    }
    
                    // Prerequisite(s) for MAT 2030:
                    else if (($courseDetailsID == 65) && (!in_array(61, $courses))) {
                        requirements(65, $conn, $planSemesterID);
                    }

                    // Prerequisite(s) for CSC 4420:
                    else if (($courseDetailsID == 66) && (!in_array(62, $courses) || !in_array(67, $courses))) {
                        requirements(66, $conn, $planSemesterID);
                    }

                    // Prerequisite(s) for CSC 3100:
                    else if (($courseDetailsID == 67) & (!in_array(62, $courses) || !in_array(3, $courses))) {
                        requirements(67, $conn, $planSemesterID);
                    }
    
                    else {
                        // Handling TIS 1500 and TIS 2300 Corequisites:
                        if ($courseDetailsID == 30) {
                            // Find total credits in semester
                            $totalCredits = 0;
                            $beginning = 0;
                            $end = 0;
                            $mat0993 = 0;
                            $credits = "SELECT * FROM `courses` WHERE planSemesterID=$planSemesterID";
                            $creditsQuery = mysqli_query($conn, $credits);

                            
                            if (mysqli_num_rows($creditsQuery) > 0) {
                                while ($creditsRow = mysqli_fetch_assoc($creditsQuery)) {
                                    if ($creditsRow['courseDetailsID'] != 60) {
                                        $id = $creditsRow['courseDetailsID'];
                                        $courseInfo = "SELECT * FROM `course_details` WHERE courseDetailsID=$id";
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
                            }

                            $addCoreq1a = "INSERT INTO `courses` (planSemesterID, courseDetailsID) VALUES ('$planSemesterID', '30')";
                            $addCoreq2a = "INSERT INTO `courses` (planSemesterID, courseDetailsID) VALUES ('$planSemesterID', '31')";
    
                            $addCoreq1aQuery = mysqli_query($conn, $addCoreq1a);
                            $addCoreq2aQuery = mysqli_query($conn, $addCoreq2a);
    
                            if ($addCoreq1aQuery && $addCoreq2aQuery) {
                                $selectedCourseCredits = "SELECT * FROM `course_details` WHERE courseDetailsID=$courseDetailsID";
                                $selectedCourseQuery = mysqli_query($conn, $selectedCourseCredits);
                                $selectedCourseRow = mysqli_fetch_assoc($selectedCourseQuery);
                                $selectedCourse = intval($selectedCourseRow['credits']);

                                /* Adding beginning/end of range (due to MAT 0993 being 3 or 5 credits), the chosen course's credits, and the corequisite's credits to determine 
                                    whether total credits are above 18 */
                                if ((($beginning + $selectedCourse + 3) > 18) || (($end + $selectedCourse + 3) > 18) || (($totalCredits + $selectedCourse + 3) > 18)) {
                                    $creditsExceeded = true;
                                } else {
                                    $creditsExceeded = false;
                                }

                                notify($courseDetailsID, $conn, $planSemesterID, $creditsExceeded);

                            } else {
                                echo "Error occurred!";
                            }
                            
                        } else if ($courseDetailsID == 31) {
                            // Find total credits in semester
                            $totalCredits = 0;
                            $beginning = 0;
                            $end = 0;
                            $mat0993 = 0;
                            $credits = "SELECT * FROM `courses` WHERE planSemesterID=$planSemesterID";
                            $creditsQuery = mysqli_query($conn, $credits);

                            
                            if (mysqli_num_rows($creditsQuery) > 0) {
                                while ($creditsRow = mysqli_fetch_assoc($creditsQuery)) {
                                    if ($creditsRow['courseDetailsID'] != 60) {
                                        $id = $creditsRow['courseDetailsID'];
                                        $courseInfo = "SELECT * FROM `course_details` WHERE courseDetailsID=$id";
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
                            }

                            $addCoreq1b = "INSERT INTO `courses` (planSemesterID, courseDetailsID) VALUES ('$planSemesterID', '30')";
                            $addCoreq2b = "INSERT INTO `courses` (planSemesterID, courseDetailsID) VALUES ('$planSemesterID', '31')";
    
                            $addCoreq1bQuery = mysqli_query($conn, $addCoreq1b);
                            $addCoreq2bQuery = mysqli_query($conn, $addCoreq2b);
    
                            if ($addCoreq1bQuery && $addCoreq2bQuery) {
                                $selectedCourseCredits = "SELECT * FROM `course_details` WHERE courseDetailsID=$courseDetailsID";
                                $selectedCourseQuery = mysqli_query($conn, $selectedCourseCredits);
                                $selectedCourseRow = mysqli_fetch_assoc($selectedCourseQuery);
                                $selectedCourse = intval($selectedCourseRow['credits']);

                                /* Adding beginning/end of range (due to MAT 0993 being 3 or 5 credits), the chosen course's credits, and the corequisite's credits to determine 
                                    whether total credits are above 18 */
                                if ((($beginning + $selectedCourse + 3) > 18) || (($end + $selectedCourse + 3) > 18) || (($totalCredits + $selectedCourse + 3) > 18)) {
                                    $creditsExceeded = true;
                                } else {
                                    $creditsExceeded = false;
                                }

                                notify($courseDetailsID, $conn, $planSemesterID, $creditsExceeded);

                            } else {
                                echo "Error occurred!";
                            }
                        } else {
                            // Find total credits in semester
                            $totalCredits = 0;
                            $beginning = 0;
                            $end = 0;
                            $mat0993 = 0;
                            $credits = "SELECT * FROM `courses` WHERE planSemesterID=$planSemesterID";
                            $creditsQuery = mysqli_query($conn, $credits);

                            
                            if (mysqli_num_rows($creditsQuery) > 0) {
                                while ($creditsRow = mysqli_fetch_assoc($creditsQuery)) {
                                    if ($creditsRow['courseDetailsID'] != 60) {
                                        $id = $creditsRow['courseDetailsID'];
                                        $courseInfo = "SELECT * FROM `course_details` WHERE courseDetailsID=$id";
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
                            }

                            $addCourse = "INSERT INTO `courses` (planSemesterID, courseDetailsID) VALUES ('$planSemesterID', '$courseDetailsID')";
                            $addCourseQuery = mysqli_query($conn, $addCourse);
    
                            if ($addCourseQuery) {
                                $selectedCourseCredits = "SELECT * FROM `course_details` WHERE courseDetailsID=$courseDetailsID";
                                $selectedCourseQuery = mysqli_query($conn, $selectedCourseCredits);
                                $selectedCourseRow = mysqli_fetch_assoc($selectedCourseQuery);
                                $selectedCourse = intval($selectedCourseRow['credits']);

                                if ((($beginning + $selectedCourse) > 18) || (($end + $selectedCourse) > 18) || (($totalCredits + $selectedCourse) > 18)) {
                                    $creditsExceeded = true;
                                } else {
                                    $creditsExceeded = false;
                                }
                                
                                notify($courseDetailsID, $conn, $planSemesterID, $creditsExceeded);
                            } else {
                                echo 'Error occurred!';
                            }
                        }
                    }
                } else {
                    echo "<div class='details-popup'>";
                        echo "<h2>Notice</h2>";
                        echo "<p style='color: red;'><strong>Warning:</strong> You have already added this course to your plan!</p>";
                    echo "</div>";
                }
            }

            if (isset($_POST['prereqWarningSubmit'])) {
                $courseDetailsID = $_POST['courseDetailsID'];

                // Find total credits in semester
                $totalCredits = 0;
                $beginning = 0;
                $end = 0;
                $mat0993 = 0;
                $credits = "SELECT * FROM `courses` WHERE planSemesterID=$planSemesterID";
                $creditsQuery = mysqli_query($conn, $credits);

                
                if (mysqli_num_rows($creditsQuery) > 0) {
                    while ($creditsRow = mysqli_fetch_assoc($creditsQuery)) {
                        if ($creditsRow['courseDetailsID'] != 60) {
                            $id = $creditsRow['courseDetailsID'];
                            $courseInfo = "SELECT * FROM `course_details` WHERE courseDetailsID=$id";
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
                }

                $duplicateCourse = "SELECT * FROM `courses` WHERE courseDetailsID=$courseDetailsID AND planSemesterID=$planSemesterID";
                $duplicateCourseQuery = mysqli_query($conn, $duplicateCourse);

                if (mysqli_num_rows($duplicateCourseQuery) == 0) {
                    $addCourse2 = "INSERT INTO `courses` (planSemesterID, courseDetailsID) VALUES ('$planSemesterID', '$courseDetailsID')";
                    $addCourseQuery2 = mysqli_query($conn, $addCourse2);
            
                    if ($addCourseQuery2) {
                        $selectedCourseCredits = "SELECT * FROM `course_details` WHERE courseDetailsID=$courseDetailsID";
                        $selectedCourseQuery = mysqli_query($conn, $selectedCourseCredits);
                        $selectedCourseRow = mysqli_fetch_assoc($selectedCourseQuery);
                        $selectedCourse = intval($selectedCourseRow['credits']);

                        if ((($beginning + $selectedCourse) > 18) || (($end + $selectedCourse) > 18) || (($totalCredits + $selectedCourse) > 18)) {
                            $creditsExceeded = true;
                        } else {
                            $creditsExceeded = false;
                        }

                        notify($courseDetailsID, $conn, $planSemesterID, $creditsExceeded);
                    } else {
                        echo 'Error occurred!';
                    }
                } else {
                    echo "<div class='details-popup'>";
                        echo "<h2>Notice</h2>";
                        echo "<p style='color: red;'><strong>Warning:</strong> You have already added this course to your plan!</p>";
                    echo "</div>";
                }
            }

            $plan1 = "SELECT * FROM `plan_semesters` WHERE planID=$planID AND planSemesterID=$planSemesterID";
            $planQuery1 = mysqli_query($conn, $plan1);
            $planRow1 = mysqli_fetch_assoc($planQuery1);

            if ($planRow1['season'] == "Fall") {
                $courseDetailsACC = "SELECT * FROM `course_details` WHERE subject='ACC' ORDER BY subject, courseNumber";
                $courseDetailsAFS = "SELECT * FROM `course_details` WHERE subject='AFS' ORDER BY subject, courseNumber";
                $courseDetailsBA = "SELECT * FROM `course_details` WHERE subject='BA' ORDER BY subject, courseNumber";
                $courseDetailsBE = "SELECT * FROM `course_details` WHERE subject='BE' ORDER BY subject, courseNumber";
                $courseDetailsCSC = "SELECT * FROM `course_details` WHERE subject='CSC' ORDER BY subject, courseNumber";
                $courseDetailsECO = "SELECT * FROM `course_details` WHERE subject='ECO' ORDER BY subject, courseNumber";
                $courseDetailsEET = "SELECT * FROM `course_details` WHERE subject='EET' ORDER BY subject, courseNumber";
                $courseDetailsENG = "SELECT * FROM `course_details` WHERE subject='ENG' ORDER BY subject, courseNumber";
                $courseDetailsET = "SELECT * FROM `course_details` WHERE subject='ET' ORDER BY subject, courseNumber";
                $courseDetailsMAT = "SELECT * FROM `course_details` WHERE subject='MAT' ORDER BY subject, courseNumber";
                $courseDetailsMGT = "SELECT * FROM `course_details` WHERE subject='MGT' ORDER BY subject, courseNumber";
                $courseDetailsMKT = "SELECT * FROM `course_details` WHERE subject='MKT' ORDER BY subject, courseNumber";
                $courseDetailsPSY = "SELECT * FROM `course_details` WHERE subject='PSY' ORDER BY subject, courseNumber";
                $courseDetailsTIS = "SELECT * FROM `course_details` WHERE subject='TIS' ORDER BY subject, courseNumber";
            } else if ($planRow1['season'] == "Spring/Summer") {
                $courseDetailsACC = "SELECT * FROM `course_details` WHERE subject='ACC' AND NOT (offeredIn='Fall' OR offeredIn='Fall, Winter') ORDER BY subject, courseNumber";
                $courseDetailsAFS = "SELECT * FROM `course_details` WHERE subject='AFS' AND NOT (offeredIn='Fall' OR offeredIn='Fall, Winter') ORDER BY subject, courseNumber";
                $courseDetailsBA = "SELECT * FROM `course_details` WHERE subject='BA' AND NOT (offeredIn='Fall' OR offeredIn='Fall, Winter') ORDER BY subject, courseNumber";
                $courseDetailsBE = "SELECT * FROM `course_details` WHERE subject='BE' AND NOT (offeredIn='Fall' OR offeredIn='Fall, Winter') ORDER BY subject, courseNumber";
                $courseDetailsCSC = "SELECT * FROM `course_details` WHERE subject='CSC' AND NOT (offeredIn='Fall' OR offeredIn='Fall, Winter') ORDER BY subject, courseNumber";
                $courseDetailsECO = "SELECT * FROM `course_details` WHERE subject='ECO' AND NOT (offeredIn='Fall' OR offeredIn='Fall, Winter') ORDER BY subject, courseNumber";
                $courseDetailsEET = "SELECT * FROM `course_details` WHERE subject='EET' AND NOT (offeredIn='Fall' OR offeredIn='Fall, Winter') ORDER BY subject, courseNumber";
                $courseDetailsENG = "SELECT * FROM `course_details` WHERE subject='ENG' AND NOT (offeredIn='Fall' OR offeredIn='Fall, Winter') ORDER BY subject, courseNumber";
                $courseDetailsET = "SELECT * FROM `course_details` WHERE subject='ET' AND NOT (offeredIn='Fall' OR offeredIn='Fall, Winter') ORDER BY subject, courseNumber";
                $courseDetailsMAT = "SELECT * FROM `course_details` WHERE subject='MAT' AND NOT (offeredIn='Fall' OR offeredIn='Fall, Winter') ORDER BY subject, courseNumber";
                $courseDetailsMGT = "SELECT * FROM `course_details` WHERE subject='MGT' AND NOT (offeredIn='Fall' OR offeredIn='Fall, Winter') ORDER BY subject, courseNumber";
                $courseDetailsMKT = "SELECT * FROM `course_details` WHERE subject='MKT' AND NOT (offeredIn='Fall' OR offeredIn='Fall, Winter') ORDER BY subject, courseNumber";
                $courseDetailsPSY = "SELECT * FROM `course_details` WHERE subject='PSY' AND NOT (offeredIn='Fall' OR offeredIn='Fall, Winter') ORDER BY subject, courseNumber";
                $courseDetailsTIS = "SELECT * FROM `course_details` WHERE subject='TIS' AND NOT (offeredIn='Fall' OR offeredIn='Fall, Winter') ORDER BY subject, courseNumber";
            } else if ($planRow1['season'] == "Winter") {
                $courseDetailsACC = "SELECT * FROM `course_details` WHERE subject='ACC' AND NOT offeredIn='Fall' ORDER BY subject, courseNumber";
                $courseDetailsAFS = "SELECT * FROM `course_details` WHERE subject='AFS' AND NOT offeredIn='Fall' ORDER BY subject, courseNumber";
                $courseDetailsBA = "SELECT * FROM `course_details` WHERE subject='BA' AND NOT offeredIn='Fall' ORDER BY subject, courseNumber";
                $courseDetailsBE = "SELECT * FROM `course_details` WHERE subject='BE' AND NOT offeredIn='Fall' ORDER BY subject, courseNumber";
                $courseDetailsCSC = "SELECT * FROM `course_details` WHERE subject='CSC' AND NOT offeredIn='Fall' ORDER BY subject, courseNumber";
                $courseDetailsECO = "SELECT * FROM `course_details` WHERE subject='ECO' AND NOT offeredIn='Fall' ORDER BY subject, courseNumber";
                $courseDetailsEET = "SELECT * FROM `course_details` WHERE subject='EET' AND NOT offeredIn='Fall' ORDER BY subject, courseNumber";
                $courseDetailsENG = "SELECT * FROM `course_details` WHERE subject='ENG' AND NOT offeredIn='Fall' ORDER BY subject, courseNumber";
                $courseDetailsET = "SELECT * FROM `course_details` WHERE subject='ET' AND NOT offeredIn='Fall' ORDER BY subject, courseNumber";
                $courseDetailsMAT = "SELECT * FROM `course_details` WHERE subject='MAT' AND NOT offeredIn='Fall' ORDER BY subject, courseNumber";
                $courseDetailsMGT = "SELECT * FROM `course_details` WHERE subject='MGT' AND NOT offeredIn='Fall' ORDER BY subject, courseNumber";
                $courseDetailsMKT = "SELECT * FROM `course_details` WHERE subject='MKT' AND NOT offeredIn='Fall' ORDER BY subject, courseNumber";
                $courseDetailsPSY = "SELECT * FROM `course_details` WHERE subject='PSY' AND NOT offeredIn='Fall' ORDER BY subject, courseNumber";
                $courseDetailsTIS = "SELECT * FROM `course_details` WHERE subject='TIS' AND NOT offeredIn='Fall' ORDER BY subject, courseNumber";
            }

            $courseDetailsQueryACC = mysqli_query($conn, $courseDetailsACC);
            $courseDetailsQueryAFS = mysqli_query($conn, $courseDetailsAFS);
            $courseDetailsQueryBA = mysqli_query($conn, $courseDetailsBA);
            $courseDetailsQueryBE = mysqli_query($conn, $courseDetailsBE);
            $courseDetailsQueryCSC = mysqli_query($conn, $courseDetailsCSC);
            $courseDetailsQueryECO = mysqli_query($conn, $courseDetailsECO);
            $courseDetailsQueryEET = mysqli_query($conn, $courseDetailsEET);
            $courseDetailsQueryENG = mysqli_query($conn, $courseDetailsENG);
            $courseDetailsQueryET = mysqli_query($conn, $courseDetailsET);
            $courseDetailsQueryMAT = mysqli_query($conn, $courseDetailsMAT);
            $courseDetailsQueryMGT = mysqli_query($conn, $courseDetailsMGT);
            $courseDetailsQueryMKT = mysqli_query($conn, $courseDetailsMKT);
            $courseDetailsQueryPSY = mysqli_query($conn, $courseDetailsPSY);
            $courseDetailsQueryTIS = mysqli_query($conn, $courseDetailsTIS);
    ?>
            <div id='course-selection-container'>
            <h2>Course Selection</h2>
            <div id='course-selection'>
    <?php
            // ACC course:
            if (mysqli_num_rows($courseDetailsQueryACC) > 0) {
    ?>
                <button onclick="toggleCourseGroup('ACC')">ACC</button><br>
                <div id='ACC' style='visibility: hidden; position: absolute;'>
    <?php
                while ($courseDetailsRowACC = mysqli_fetch_assoc($courseDetailsQueryACC)) {      
    ?>
                    <table class='course-dropdown'>
                        <tr>
                            <td><form action='<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>' method='POST'>
                                <input type='hidden' value='<?php echo $courseDetailsRowACC['courseDetailsID']; ?>' name='courseAdd'/>
                                <input type='submit' value='Add <?php echo $courseDetailsRowACC['subject'] . " " . $courseDetailsRowACC['courseNumber'] . " (" . $courseDetailsRowACC['credits'] . " credits)"; ?>' name='courseSubmit'/>
                            </form></td>
                            <td><form action='view_course.php' method='POST'>
                                <input type='hidden' value='<?php echo $courseDetailsRowACC['courseDetailsID']; ?>' name='viewCourseDetailsID'/>
                                <input type='submit' value='View' name='viewCourseAdd'/>
                            </form></td>
                        </tr>
                    </table>   
    <?php    
                }
                echo "</div>";
            }
            // AFS course:
            if (mysqli_num_rows($courseDetailsQueryAFS) > 0) {
    ?>
                <button onclick="toggleCourseGroup('AFS')">AFS</button>
                <div id='AFS' style='visibility: hidden; position: absolute;'>
    <?php
                while ($courseDetailsRowAFS = mysqli_fetch_assoc($courseDetailsQueryAFS)) {  
    ?>
                    <table class='course-dropdown'>
                        <tr>
                            <td><form action='<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>' method='POST'>
                                <input type='hidden' value='<?php echo $courseDetailsRowAFS['courseDetailsID']; ?>' name='courseAdd'/>
                                <input type='submit' value='Add <?php echo $courseDetailsRowAFS['subject'] . " " . $courseDetailsRowAFS['courseNumber'] . " (" . $courseDetailsRowAFS['credits'] . " credits)"; ?>' name='courseSubmit'/>
                            </form></td>
                            <td><form action='view_course.php' method='POST'>
                                <input type='hidden' value='<?php echo $courseDetailsRowAFS['courseDetailsID']; ?>' name='viewCourseDetailsID'/>
                                <input type='submit' value='View' name='viewCourseAdd'/>
                            </form></td>
                        </tr>
                    </table>   
    <?php
                }
                echo "</div>";
            }
            
            // BE courses:
            if (mysqli_num_rows($courseDetailsQueryBE) > 0) {
    ?>
                <button onclick="toggleCourseGroup('BE')">BE</button>
                <div id='BE' style='visibility: hidden; position: absolute;'>
    <?php
                while ($courseDetailsRowBE = mysqli_fetch_assoc($courseDetailsQueryBE)) {  
    ?>
                    <table class='course-dropdown'>
                        <tr>
                            <td><form action='<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>' method='POST'>
                                <input type='hidden' value='<?php echo $courseDetailsRowBE['courseDetailsID']; ?>' name='courseAdd'/>
                                <input type='submit' value='Add <?php echo $courseDetailsRowBE['subject'] . " " . $courseDetailsRowBE['courseNumber'] . " (" . $courseDetailsRowBE['credits'] . " credits)"; ?>' name='courseSubmit'/>
                            </form></td>
                            <td><form action='view_course.php' method='POST'>
                                <input type='hidden' value='<?php echo $courseDetailsRowBE['courseDetailsID']; ?>' name='viewCourseDetailsID'/>
                                <input type='submit' value='View' name='viewCourseAdd'/>
                            </form></td>
                        </tr>
                    </table>
    <?php
                }
                echo "</div>";
            }

            // CSC courses:
            if (mysqli_num_rows($courseDetailsQueryCSC) > 0) {
    ?>
                <button onclick="toggleCourseGroup('CSC')">CSC</button>
                <div id='CSC' style='visibility: hidden; position: absolute;'>
    <?php
            
                while ($courseDetailsRowCSC = mysqli_fetch_assoc($courseDetailsQueryCSC)) {  
    ?>
                    <table class='course-dropdown'>
                        <tr>
                            <td><form action='<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>' method='POST'>
                                <input type='hidden' value='<?php echo $courseDetailsRowCSC['courseDetailsID']; ?>' name='courseAdd'/>
                                <input type='submit' value='Add <?php echo $courseDetailsRowCSC['subject'] . " " . $courseDetailsRowCSC['courseNumber'] . " (" . $courseDetailsRowCSC['credits'] . " credits)"; ?>' name='courseSubmit'/>
                            </form></td>
                            <td><form action='view_course.php' method='POST'>
                                <input type='hidden' value='<?php echo $courseDetailsRowCSC['courseDetailsID']; ?>' name='viewCourseDetailsID'/>
                                <input type='submit' value='View' name='viewCourseAdd'/>
                            </form></td>
                        </tr>
                    </table>
    <?php
                }
                echo "</div>";
            }

            // ECO courses:
            if (mysqli_num_rows($courseDetailsQueryECO) > 0) {
    ?>
                <button onclick="toggleCourseGroup('ECO')">ECO</button>
                <div id='ECO' style='visibility: hidden; position: absolute;'>
    <?php
            while ($courseDetailsRowECO = mysqli_fetch_assoc($courseDetailsQueryECO)) {  
    ?>
                <table class='course-dropdown'>
                    <tr>
                        <td><form action='<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>' method='POST'>
                            <input type='hidden' value='<?php echo $courseDetailsRowECO['courseDetailsID']; ?>' name='courseAdd'/>
                            <input type='submit' value='Add <?php echo $courseDetailsRowECO['subject'] . " " . $courseDetailsRowECO['courseNumber'] . " (" . $courseDetailsRowECO['credits'] . " credits)"; ?>' name='courseSubmit'/>
                        </form></td>
                        <td><form action='view_course.php' method='POST'>
                            <input type='hidden' value='<?php echo $courseDetailsRowECO['courseDetailsID']; ?>' name='viewCourseDetailsID'/>
                            <input type='submit' value='View' name='viewCourseAdd'/>
                        </form></td>
                    </tr>
                </table>
    <?php
                }
                echo "</div>";
            }

            // EET courses:
            if (mysqli_num_rows($courseDetailsQueryEET) > 0) {
    ?> 
                <button onclick="toggleCourseGroup('EET')">EET</button>
                <div id='EET' style='visibility: hidden; position: absolute;'>
    <?php
                while ($courseDetailsRowEET = mysqli_fetch_assoc($courseDetailsQueryEET)) {  
    ?>
                    <table class='course-dropdown'>
                        <tr>
                            <td><form action='<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>' method='POST'>
                                <input type='hidden' value='<?php echo $courseDetailsRowEET['courseDetailsID']; ?>' name='courseAdd'/>
                                <input type='submit' value='Add <?php echo $courseDetailsRowEET['subject'] . " " . $courseDetailsRowEET['courseNumber'] . " (" . $courseDetailsRowEET['credits'] . " credits)"; ?>' name='courseSubmit'/>
                            </form></td>
                            <td><form action='view_course.php' method='POST'>
                                <input type='hidden' value='<?php echo $courseDetailsRowEET['courseDetailsID']; ?>' name='viewCourseDetailsID'/>
                                <input type='submit' value='View' name='viewCourseAdd'/>
                            </form></td>
                        </tr>
                    </table>
    <?php
                }
                echo "</div>";
            }
            
            // ENG courses:
            if (mysqli_num_rows($courseDetailsQueryENG) > 0) {
    ?>
                <button onclick="toggleCourseGroup('ENG')">ENG</button>
                <div id='ENG' style='visibility: hidden; position: absolute;'>
    <?php
                while ($courseDetailsRowENG = mysqli_fetch_assoc($courseDetailsQueryENG)) {  
    ?>
                    <table class='course-dropdown'>
                        <tr>
                            <td><form action='<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>' method='POST'>
                                <input type='hidden' value='<?php echo $courseDetailsRowENG['courseDetailsID']; ?>' name='courseAdd'/>
                                <input type='submit' value='Add <?php echo $courseDetailsRowENG['subject'] . " " . $courseDetailsRowENG['courseNumber'] . " (" . $courseDetailsRowENG['credits'] . " credits)"; ?>' name='courseSubmit'/>
                            </form></td>
                            <td><form action='view_course.php' method='POST'>
                                <input type='hidden' value='<?php echo $courseDetailsRowENG['courseDetailsID']; ?>' name='viewCourseDetailsID'/>
                                <input type='submit' value='View' name='viewCourseAdd'/>
                            </form></td>
                        </tr>
                    </table>
    <?php
                }
                echo "</div>";
            }

            // ET courses:
            if (mysqli_num_rows($courseDetailsQueryET) > 0) {
    ?>
                <button onclick="toggleCourseGroup('ET')">ET</button>
                <div id='ET' style='visibility: hidden; position: absolute;'>
    <?php
                while ($courseDetailsRowET = mysqli_fetch_assoc($courseDetailsQueryET)) {  
    ?>
                    <table class='course-dropdown'>
                        <tr>
                            <td><form action='<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>' method='POST'>
                                <input type='hidden' value='<?php echo $courseDetailsRowET['courseDetailsID']; ?>' name='courseAdd'/>
                                <input type='submit' value='Add <?php echo $courseDetailsRowET['subject'] . " " . $courseDetailsRowET['courseNumber'] . " (" . $courseDetailsRowET['credits'] . " credits)"; ?>' name='courseSubmit'/>
                            </form></td>
                            <td><form action='view_course.php' method='POST'>
                                <input type='hidden' value='<?php echo $courseDetailsRowET['courseDetailsID']; ?>' name='viewCourseDetailsID'/>
                                <input type='submit' value='View' name='viewCourseAdd'/>
                            </form></td>
                        </tr>
                    </table>
    <?php
                }
                echo "</div>";
            }

            // MAT courses:
            if (mysqli_num_rows($courseDetailsQueryMAT) > 0) {
    ?>
                <button onclick="toggleCourseGroup('MAT')">MAT</button>
                <div id='MAT' style='visibility: hidden; position: absolute;'>
    <?php
                while ($courseDetailsRowMAT = mysqli_fetch_assoc($courseDetailsQueryMAT)) {  
    ?>
                    <table class='course-dropdown'>
                        <tr>
                            <td><form action='<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>' method='POST'>
                                <input type='hidden' value='<?php echo $courseDetailsRowMAT['courseDetailsID']; ?>' name='courseAdd'/>
                                <input type='submit' value='Add <?php echo $courseDetailsRowMAT['subject'] . " " . $courseDetailsRowMAT['courseNumber'] . " (" . $courseDetailsRowMAT['credits'] . " credits)"; ?>' name='courseSubmit'/>
                            </form></td>
                            <td><form action='view_course.php' method='POST'>
                                <input type='hidden' value='<?php echo $courseDetailsRowMAT['courseDetailsID']; ?>' name='viewCourseDetailsID'/>
                                <input type='submit' value='View' name='viewCourseAdd'/>
                            </form></td>
                        </tr>
                    </table>
    <?php
                }
                echo "</div>";
            }

            // MGT course:
            if (mysqli_num_rows($courseDetailsQueryMGT) > 0) { 
    ?>
                <button onclick="toggleCourseGroup('MGT')">MGT</button>
                <div id='MGT' style='visibility: hidden; position: absolute;'>
    <?php
                while ($courseDetailsRowMGT = mysqli_fetch_assoc($courseDetailsQueryMGT)) {  
    ?>
                    <table class='course-dropdown'>
                        <tr>
                            <td><form action='<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>' method='POST'>
                                <input type='hidden' value='<?php echo $courseDetailsRowMGT['courseDetailsID']; ?>' name='courseAdd'/>
                                <input type='submit' value='Add <?php echo $courseDetailsRowMGT['subject'] . " " . $courseDetailsRowMGT['courseNumber'] . " (" . $courseDetailsRowMGT['credits'] . " credits)"; ?>' name='courseSubmit'/>
                            </form></td>
                            <td><form action='view_course.php' method='POST'>
                                <input type='hidden' value='<?php echo $courseDetailsRowMGT['courseDetailsID']; ?>' name='viewCourseDetailsID'/>
                                <input type='submit' value='View' name='viewCourseAdd'/>
                            </form></td>
                        </tr>
                    </table>
    <?php
                }
                echo "</div>";
            }

            // MKT course:
            if (mysqli_num_rows($courseDetailsQueryMKT) > 0) {
    ?>
                <button onclick="toggleCourseGroup('MKT')">MKT</button>
                <div id='MKT' style='visibility: hidden; position: absolute;'>
    <?php
                while ($courseDetailsRowMKT = mysqli_fetch_assoc($courseDetailsQueryMKT)) {  
    ?>
                    <table class='course-dropdown'>
                        <tr>
                            <td><form action='<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>' method='POST'>
                                <input type='hidden' value='<?php echo $courseDetailsRowMKT['courseDetailsID']; ?>' name='courseAdd'/>
                                <input type='submit' value='Add <?php echo $courseDetailsRowMKT['subject'] . " " . $courseDetailsRowMKT['courseNumber'] . " (" . $courseDetailsRowMKT['credits'] . " credits)"; ?>' name='courseSubmit'/>
                            </form></td>
                            <td><form action='view_course.php' method='POST'>
                                <input type='hidden' value='<?php echo $courseDetailsRowMKT['courseDetailsID']; ?>' name='viewCourseDetailsID'/>
                                <input type='submit' value='View' name='viewCourseAdd'/>
                            </form></td>
                        </tr>
                    </table>
    <?php
                }
                echo "</div>";
            }
            
            // PSY courses:
            if (mysqli_num_rows($courseDetailsQueryPSY) > 0) {
    ?>
                <button onclick="toggleCourseGroup('PSY')">PSY</button>
                <div id='PSY' style='visibility: hidden; position: absolute;'>
    <?php
                while ($courseDetailsRowPSY = mysqli_fetch_assoc($courseDetailsQueryPSY)) {  
    ?>
                    <table class='course-dropdown'>
                        <tr>
                            <td><form action='<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>' method='POST'>
                                <input type='hidden' value='<?php echo $courseDetailsRowPSY['courseDetailsID']; ?>' name='courseAdd'/>
                                <input type='submit' value='Add <?php echo $courseDetailsRowPSY['subject'] . " " . $courseDetailsRowPSY['courseNumber'] . " (" . $courseDetailsRowPSY['credits'] . " credits)"; ?>' name='courseSubmit'/>
                            </form></td>
                            <td><form action='view_course.php' method='POST'>
                                <input type='hidden' value='<?php echo $courseDetailsRowPSY['courseDetailsID']; ?>' name='viewCourseDetailsID'/>
                                <input type='submit' value='View' name='viewCourseAdd'/>
                            </form></td>
                        </tr>
                    </table>
    <?php
                }
                echo "</div>";
            }
            
            // TIS courses:
            if (mysqli_num_rows($courseDetailsQueryPSY) > 0) {
    ?>
                <button onclick="toggleCourseGroup('TIS')">TIS</button>
                <div id='TIS' style='visibility: hidden; position: absolute;'>
    <?php
                while ($courseDetailsRowTIS = mysqli_fetch_assoc($courseDetailsQueryTIS)) {  
    ?>
                    <table class='course-dropdown'>
                        <tr>
                            <td><form action='<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>' method='POST'>
                                <input type='hidden' value='<?php echo $courseDetailsRowTIS['courseDetailsID']; ?>' name='courseAdd'/>
                                <input type='submit' value='Add <?php echo $courseDetailsRowTIS['subject'] . " " . $courseDetailsRowTIS['courseNumber'] . " (" . $courseDetailsRowTIS['credits'] . " credits)"; ?>' name='courseSubmit'/>
                            </form></td>
                            <td><form action='view_course.php' method='POST'>
                                <input type='hidden' value='<?php echo $courseDetailsRowTIS['courseDetailsID']; ?>' name='viewCourseDetailsID'/>
                                <input type='submit' value='View' name='viewCourseAdd'/>
                            </form></td>
                        </tr>
                    </table>
    <?php
                }
                echo "</div>";
            }
            echo "</div></div>";
    
        // Cancel button:
        echo "<br><p><a href='view_plan_semester.php' class='button'>Cancel</a></p>";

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

    /*
    References

    W3Schools. (n.d.). How TO - Collapse. https://www.w3schools.com/howto/howto_js_collapsible.asp

    Wayne State University. (n.d.-a). Academic Regulations. Academic Catalog. 
        https://bulletins.wayne.edu/undergraduate/general-information/academic-regulations/

    Wayne State University. (n.d.-b). TIS - Technology, Information Systems and Analytics. 
        Academic Catalog. https://bulletins.wayne.edu/courses/tis/

    */

?>