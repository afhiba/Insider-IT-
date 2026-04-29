<?php
    require('db_config.php');
    session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Planner & Checklists</title>
    <link rel="icon" type="image/x-icon" href="/images/insiderit.ico">
    <?php include('style.php'); ?>
    <script defer src="dropdown.js"></script>
    <style>
        .button-para {
            text-align: center;
        }

        .feature-box {
            transition: transform 0.3s ease;
        }

        .feature-box:hover {
            transform: translateY(-10px);
        }

        h1 {
            font-size: 2rem;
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

    <!-- Section describing the course planner and checklist features. A link is provided to each. -->
    <section class='planner-checklist'>
        <h1>Planner & Checklists</h1>
        <p>Need help planning your schedule or keeping track of everything needed for each semester? Use our <strong>Course Planner</strong> or <strong>Checklists</strong> tools below!</p>
    </section>
    <!-- Course planner -->
    <section class='features'>
        <section class='feature-box'>
        <h2>Course Planner</h2>
        <p>Using our course planner, you can build your schedule for your entire undergraduate degree program. Start by creating a plan.
        Then, you can outline each semester you plan to take at WSU until you graduate. You can create multiple plans and change them at any time.
        <br><br>Any courses that are required for IT students will automatically display for you, including these courses' prerequisite options. 
        Our course planner will notify you about important course requirements, such as prerequisites, overrides, and linked courses.  
        </p>
        <p class='button-para'>'<a href='my_plans.php' class='button'>My Course Planner</a></p>
        </section>

        <section class='feature-box'>
        <!-- Checklist -->
        <h2>Checklists</h2>
        <p>Keep track of your responsibilities each semester using the checklists we provide.
        When you add a semester to your checklists, you will see all the tasks an IT student would need to complete in order to succeed at WSU.
        <br><br>Fill out your checklists by clicking the checkmarks and selecting <strong>Save</strong>.
        The progress bar at the top of each checklist's page will show your progress and how many tasks are left.</p>
        <p class='button-para'><a href='my_checklists.php' class='button'>My Checklists</a></p>
        </section>
    </section>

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