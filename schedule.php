<?php
    require('db_config.php');
    session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Scheduling</title>
    <link rel="icon" type="image/x-icon" href="/images/insiderit.ico">
    <?php include('style.php'); ?>
    <script defer src="dropdown.js"></script>
    <style>
        .menu-icon {
            font-size: 24px;
            cursor: pointer;
        }

        .container {
            max-width: 800px;
            margin: 50px auto;
            background: rgba(255, 255, 255, 0.1);
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.5);
        }

        .faq {
            margin-bottom: 20px;
            padding: 10px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.3);
        }

        .faq h3 {
            font-size: 18px;
            transition: color 0.3s;
        }

        .faq h3:hover {
            color: #ffcc00;
        }

        .faq p {
            font-size: 16px;
            padding-top: 10px;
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

    <div class="container">
        <h1>Scheduling</h1>
        <p>Read below for helpful tips about planning and scheduling your courses!</p>

        <div class="faq">
            <h3>1. What should I do to prepare for registration?</h3>
            <p>
                Log in to your <strong>Academica</strong> account and access the <strong>Registration Portal</strong>, where you'll
                find several options to explore. Begin by browsing available courses to see what's
                being offered before making any decisions. Once you've chosen your classes, you can
                create a plan and add your selected courses. This way, when registration opens, all 
                you have to do is select your plan and click <strong>Register All</strong>.
                <!-- (Wayne State University, n.d.-e) -->
            </p>
        </div>

        <div class="faq">
            <h3>2. What is the deadline to add/drop a course?</h3>
            <p>
                Deadlines vary, but they are usually listed on the academic calendar. Typically,
                you can drop a course within the first two weeks of the semester and still get a complete tuition
                refund. The same goes for adding a course; you can still add a course within the first
                two weeks of the semester, but you will be charged a late fee, and registering within the 
                second week will require an override.
            </p>
        </div>
        <!-- (Wayne State University, n.d.-a) -->

        <div class="faq">
            <h3>3. How do I figure out what courses to take?</h3>
            <p>
                It is always beneficial to create a general plan for your undergraduate degree to stay on track.
                Be sure to complete any necessary prerequisites early on. Additionally, aim to maintain a balanced
                schedule by distributing challenging courses across semesters to ensure a manageable and productive workload.
            </p>
        </div>

        <div class="faq">
            <h3>4. What do I do if a course is full?</h3>
            <p>
                If a course is full, you can usually join the waitlist. Sometimes the waitlist fills up as well,
                so you might have to select a different course to take. If you are required to take the course during
                the upcoming semester, you can speak to your advisor and/or the professor teaching the course and see if
                they can add you in.
            </p>
        </div>
        <!-- (Wayne State University, n.d.-d) -->

        <div class="faq">
            <h3>5. When should I start planning my semesters?</h3>
            <p>
                You should begin planning your upcoming semester as soon as course availabilities are released on the <strong>Registration
                Portal</strong>. Advisors will typically send an email notification once the schedule is open for viewing. At that point, you
                can review your degree requirements and begin selecting the courses you need to build your schedule.
            </p>
        </div>

        <div class="faq">
            <h3>6. How many credits should I plan to take?</h3>
            <p>
                If you are a need-based student, you will most likely need to take at least 12 credits
                to retain your complete financial aid package. Moreover, if your goal is to complete your
                undergraduate degree within four years, you should aim to take anywhere between 12-18 credits
                per semester.
            </p>
        </div>
        <!-- (Wayne State University, n.d.-b; Wayne State University, n.d.-f) -->

        <div class="faq">
            <h3>7. How can I stay more organized when it comes to scheduling?</h3>
            <p>
                You can stay organized by creating a tracking document using Excel, Microsoft Word, or any other
                preferred web application. Include tables, academic goals, potential semester plans, and backup 
                options. Taking these extra steps will help you stay on track and maintain a clear overview of your progress.
            </p>
        </div>

        <div class="faq">
            <h3>8. Where can I check my course status to better prepare for scheduling?</h3>
            <p>
                You can always navigate to <strong>Degree Works</strong> and check your status or progress there.
                Another way you can check your status is by going to your <strong>Registration Portal</strong> and clicking on 
                <strong>View Your Class Schedule</strong>. 
                <!-- (Wayne State University, n.d.-c; Wayne State University, n.d.-e) -->
            </p>
        </div>

        <div class="faq">
            <h3>9. Can I add multiple sections of the same class to my plan?</h3>
            <p>
                No, you cannot add multiple sections of the same class, as this will cause an 
                error during the registration process. You should only select ONE section from
                a given course.
            </p>
        </div>

        <div class="faq">
            <h3>10. How do I plan out classes based on times and days?</h3>
            <p>
                Pay close attention to the times and days of each class you're planning to take.
                Overlapping courses in your plan will result in registration errors. If possible,
                space out your classes throughout the week to avoid a packed schedule in a single
                day.
            </p>
        </div>
        <!-- (Wayne State University, n.d.-e) -->
    </div>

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
    References:

    Wayne State University. (n.d.-a). Academic and Registration Calendar 2024-2025.
        https://wayne.edu/registrar/registration/calendar24-25

    Wayne State University. (n.d.-b). Academic Regulations. Academic Catalog.
        https://bulletins.wayne.edu/undergraduate/general-information/academic-regulations/

    Wayne State University. (n.d.-c). Degree Works. https://wayne.edu/degreeworks

    Wayne State University. (n.d.-d). How to add to a waitlist.
        https://wayne.edu/registrar/howtowaitlist

    Wayne State University. (n.d.-e). Registration.
        https://registration.wayne.edu/StudentRegistrationSsb/ssb/registration

    Wayne State University. (n.d.-f). Retaining your financial aid.
        https://wayne.edu/financial-aid/receiving/retain

    */

?>