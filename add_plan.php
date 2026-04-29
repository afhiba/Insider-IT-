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

    $planName = "";
    $description = "";

    if (($_SERVER['REQUEST_METHOD'] == 'POST') && (isset($_POST['planSubmit']))) {
        $planName = sanitize($_POST['planName']);
        $description = sanitize($_POST['description']);
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add a Plan</title>
    <link rel="icon" type="image/x-icon" href="/images/insiderit.ico">
    <link rel='stylesheet' href='style.css'>
    <style>
        form {
            background-color: #f9f9f9;
            border-radius: 10px; 
            justify-self: center;
            padding: 40px 60px;
            box-shadow: 0 5px 10px rgba(0, 0, 0, 0.5); 
            text-align: left;
            margin-top: 40px;
        }

        form input[type='text'], form textarea {
            border-radius: 5px; 
            border: 1px solid gray; 
            padding: 5px;
        }

        table {
            justify-self: center;
        }

        #planEdit {
            border: none;
        }

        textarea {
            font-family: 'Arial', sans-serif;
            font-size: 1rem;
        }

        h1 {
            justify-self: center;
            font-size: 2rem;
        }

        #planSubmit {
            border: none;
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
        if (isset($userID)) {
    ?>
            <section>
            <h1>Add a Plan</h1>
            <p>Complete the form below to create a new plan.</p>
            <form action='<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>' method='POST'>
                <p>Name of Plan:</p>
                <label for='planName'><input type='text' id='planName' name='planName' required/></label><br><br>
                <p>Description of Plan (Optional):</p>
                <label for='description'><textarea name='description' id='description' rows='5' cols='40' maxlength='2000'></textarea></label><br><br>

                <table>
                    <tr>
                        <td><a href='my_plans.php' class='button'>Cancel</a></td>
                        <td><input type='submit' value='Add Plan' name='planSubmit' id='planSubmit' class='button'/></td>
                    </tr>
                </table>
            </form>
        </section>
    <?php
            if (isset($_POST['planSubmit'])) {
                $duplicatePlan = "SELECT * FROM `plans` WHERE userID=$userID AND planName='$planName'";
                $duplicatePlanQuery = mysqli_query($conn, $duplicatePlan);
                
                if (mysqli_num_rows($duplicatePlanQuery) == 0) {
                    $createPlan = "INSERT INTO `plans` (userID, planName, description) VALUES ('$userID', '$planName', '$description')";
                    $createPlanQuery = mysqli_query($conn, $createPlan);

                    if ($createPlanQuery) {
                        header("location:my_plans.php");
                    }
                } else {
                    echo "<p>You have already created a plan with this name! Please enter a new name for your plan.</p>";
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

?>