<?php
    session_start();
    require('db_config.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
    <link rel="icon" type="image/x-icon" href="/images/insiderit.ico">
    <?php include('style.php'); ?>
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

    <!-- Hero Section -->
    <div class="hero">
        <img src="images/wsulogo.png" alt="WSU Logo" class="hero-image">
        <h2>Guiding Warriors Towards Success</h2>
        <p>Your Undergraduate Journey Starts Here</p>
        <a href="#mission" class="button">Learn More Below</a>
    </div>

    <!-- Features Section -->
    <section id="mission">
        <h3>Our Mission</h3>
        <p>
            As dedicated Wayne State University alumni, our mission is to pave the way for success by providing guidance and support
            to current and future Information Technology students here at Wayne State. Insider IT will guide you through every step of your undergraduate journey,
            ensuring you're ready to take on each semester with confidence. 
        </p>
    </section>

    <section class="features">
        <div class="feature-box">
            <h4>Learn</h4>
            <p>Access details and resources to deepen your understanding of the required coursework.</p>
        </div>
        <div class="feature-box">
            <h4>Navigate</h4>
            <p>Find important tools and discover frequent obstacles to successfully overcome unexpected challenges.</p>
        </div>
        <div class="feature-box">
            <h4>Explore</h4>
            <p>Figure out what options work best for you and the different paths you can take.</p>
        </div>
    </section>

    <!-- Call to Action Section -->
    <section>
        <h3>Ready to Get Started?</h3>
        <p>Join a Community of Information Technology Students and Start Shaping Your Future Today.</p>
        <a href="signup.php" class="button">Sign Up Now</a>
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