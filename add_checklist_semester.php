<?php
    require('db_config.php');
    session_start();
    
    $userID = $_SESSION['userID'];

    function sanitize($data) {
        $data = stripslashes($data); //Remove slashes
        $data = htmlspecialchars($data); //Prevent HTML code from being inserted
        $data = trim($data); //Trim whitespace

        return $data;
    }

    $season = "";
    $year = "";
    $willGraduate = "";

    if (($_SERVER['REQUEST_METHOD'] == 'POST') && (isset($_POST['checklistSemesterSubmit']))) {
        $season = $_POST['season'];

        if (!empty($_POST['year'])) {
            $year = sanitize($_POST['year']);
        }

        $willGraduate = $_POST['willGraduate'];
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add a Semester to Your Checklists</title>
    <link rel="icon" type="image/x-icon" href="/images/insiderit.ico">
    <link rel='stylesheet' href='style.css'>
    <script defer src="dropdown.js"></script>
    <style>
        form, h1, p, table {
            justify-self: center;
        }

        h1 {
            font-size: 2rem;
        }

        form {
            background-color: #f9f9f9;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 5px 10px rgba(0, 0, 0, 0.5); 
            text-align: left;
            margin-top: 40px;
        }

        .add-cancel-button {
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

        .add-cancel-button:hover {
            background-color: #ECE057;
            color: black;
        }

        input[type='radio'] {
            accent-color: #085E55; 
        }

        form input[type='number'] {
            border-radius: 5px; 
            border: 1px solid gray; 
            padding: 5px;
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
    ?>
            <section>
                <h1>Add a Semester to Your Checklists</h1>
                <p>Complete the form below to add a new semester to your checklists.</p>

            <form action='<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>' method='POST'>
                <!-- Season form entry -->
                <p>Choose either Fall, Winter, or Spring/Summer:</p><br>
                <label for='fall'><input type='radio' id='fall' name='season' value='Fall' <?php if (isset($season) && ($season == "Fall")) {echo "checked";} ?> required/>Fall</label><br><br>
                <label for='winter'><input type='radio' id='winter' name='season' value='Winter' <?php if (isset($season) && ($season == "Winter")) {echo "checked";} ?> required/>Winter</label><br><br>
                <label for='spring-summer'><input type='radio' id='spring-summer' name='season' value='Spring/Summer' <?php if (isset($season) && ($season == "Spring/Summer")) {echo "checked";} ?> required/>Spring/Summer</label><br><br><br>
                
                <!-- Year form entry -->
                <p>Enter a year:</p>
                <label for='year'><input type='number' id='year' name='year' min='<?php echo date("Y"); ?>' value='<?php if (!empty($year)) {echo $year;} ?>' required/></label><br><br>

                <!-- Graduation form entry -->
                <p>Do you plan on graduating during this semester?</p><br>
                <label for='yes-graduation'><input type='radio' id='yes-graduation' name='willGraduate' value='1' <?php if (isset($willGraduate) && ($willGraduate == 1)) {echo "checked";} ?> required/>Yes</label><br><br>
                <label for='no-graduation'><input type='radio' id='no-graduation' name='willGraduate' value='0' <?php if (isset($willGraduate) && ($willGraduate == 0)) {echo "checked";} ?> required/>No</label><br><br>
            
                <table>
                    <tr>
                        <td><a href='my_checklists.php' class='add-cancel-button'>Cancel</a></td>
                        <td><input type="submit" value="Add Semester" name="checklistSemesterSubmit" id="checklistSemesterSubmit" class="add-cancel-button"/>
                    </tr>
                </table>
            </form>
        </section>
    <?php
            if (isset($_POST['checklistSemesterSubmit'])) {
                $duplicateSemester = "SELECT * FROM `checklist_semesters` WHERE userID=$userID AND season='$season' AND year='$year'";
                $duplicateSemesterQuery = mysqli_query($conn, $duplicateSemester);

                if (mysqli_num_rows($duplicateSemesterQuery) == 0) {
                    $createSemester = "INSERT INTO `checklist_semesters` (userID, season, year, willGraduate) VALUES ('$userID', '$season', '$year', '$willGraduate')";
                    $createSemesterQuery = mysqli_query($conn, $createSemester);

                    if ($createSemesterQuery) {
                        echo "<script>location.href='my_checklists.php'</script>";
                        // Solution to redirection issue shared by Kumar (2016) on Stack Overflow forum post
                    }
                } else {
                    echo "<p style='color: red;>You have already have a checklist for this semester!</p>";
                } 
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

    /*
    Reference

    Kumar, S. (2016, April 9). need to redirect url without using the function header [Online forum post].
        Stack Overflow. https://stackoverflow.com/questions/18206797/need-to-redirect-url-without-using-the-function-header

    */

?>