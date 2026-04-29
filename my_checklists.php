<?php
    require('db_config.php');
    session_start();
    $percentComplete = 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Checklists</title>
    <link rel="icon" type="image/x-icon" href="/images/insiderit.ico">
    <link rel='stylesheet' href='style.css'>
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

        .checklist-button {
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

        .checklist-button:hover {
            background-color: #ECE057;
            color: black;
        }

        h1, p {
            justify-self: center;
        }

        #checklists-heading {
            justify-self: center;
            margin-bottom: 30px;
            text-align: center;
            background-color: #f1f1f1;
            width: 100%;
        }

        #checklists-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-evenly;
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
            echo "<div id='main-content'>";
            echo "<section id='checklists-heading'>";
                echo "<h1>My Checklists</h1>";
                echo "<p>Welcome to your <strong>Checklists</strong> page! Below, you can find each of
                the checklists you have created. Click <strong>View</strong> to open one of your checklists,
                or click <strong>Delete</strong> to remove one. To add a new semester to your set of checklists, select 
                <strong>Add a Semester</strong>.</p>";
            echo "</section>";
            $userID = $_SESSION['userID'];
            $checklist = "SELECT * FROM `checklist_semesters` WHERE userID=$userID";
            $checklistQuery = mysqli_query($conn, $checklist);

            if (mysqli_num_rows($checklistQuery) > 0) {
                echo "<div id='checklists-container'>";
                while ($checklistRow = mysqli_fetch_assoc($checklistQuery)) {
                    $checklistSemesterID = $checklistRow['checklistSemesterID'];
                    $userItems = "SELECT * FROM `items` WHERE checklistSemesterID=$checklistSemesterID";
                    $userItemsQuery = mysqli_query($conn, $userItems);

                    if ($checklistRow['willGraduate'] == 0) {
                        $percentComplete = round((mysqli_num_rows($userItemsQuery) / 11) * 100);
                    } else if ($checklistRow['willGraduate'] == 1) {
                        $percentComplete = round((mysqli_num_rows($userItemsQuery) / 6) * 100);
                    }
    ?>
                <table>
                    <tr><td><h3><?php echo $checklistRow['season'] . " " . $checklistRow['year'] . " (" . $percentComplete . "% complete)"; ?></h3></td></tr>
                    <tr>
                        <td><form action='view_checklist_semester.php' method='POST'>
                            <!-- Hidden input that sends ID of semester -->
                            <input type='hidden' value='<?php echo $checklistRow['checklistSemesterID']; ?>' name='viewChecklistSemesterID'/>
                            <input type='submit' value='View' name='viewChecklist' id='viewChecklist' class='checklist-button'/>
                        </form></td>
                        <td><form action='del_checklist_semester.php' method='POST'>
                            <!-- Hidden input that sends ID of semester -->
                            <input type='hidden' value='<?php echo $checklistRow['checklistSemesterID']; ?>' name='delChecklistSemesterID'/>
                            <input type='submit' value='Delete' name='delChecklist' id='delChecklist' class='checklist-button'/>
                        </form></td>
                    <tr>
                </table>
    <?php
                    // Display 'add semester' button if user has not already added a semester where they're graduating
                    if ($checklistRow['willGraduate'] == 0) {
                        $displayAddButton = true;
                    } else {
                        $displayAddButton = false;
                    }
                }
                echo "</div>";

                if ($displayAddButton == true) {
                    echo "<p>
                    <a href='plans.php' class='button'>Back</a>
                    <a href='add_checklist_semester.php' class='button' id='add-button'>Add a Semester</a></p>";
                }
            } else {
                echo "<section id='empty-notif'>";
                echo "<p>You have not added a checklist yet! Please add one using 
                the <strong>Add a Checklist</strong> button below.</p>";
                echo "<p>
                <a href='plans.php' class='button'>Back</a>
                <a href='add_checklist_semester.php' class='button' id='add-button'>Add a Semester</a></p>";
                echo "</section>";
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