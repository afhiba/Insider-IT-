<?php
    require('db_config.php');
    session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prerequisites & Overrides</title>
    <link rel="icon" type="image/x-icon" href="/images/insiderit.ico">
    <?php include('style.php'); ?>
    <script defer src="dropdown.js"></script>
    <style>
        .course-section {
            padding: 60px 20px;
            background-color: #f4f4f4;
            text-align: center;
        }

        .course-section h2 {
            margin-bottom: 40px;
        }

        .course-container {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            justify-items: center;
            padding: 0 20px;
        }

        .course-card {
            background-color: white;
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
            text-align: center;
            width: 300px; 
            height: 300px; 
            box-sizing: border-box; 
            display: flex;
            flex-direction: column;
            justify-content: space-between; 
        }

        .course-card:hover {
            transform: translateY(-10px);
            box-shadow: 0px 8px 15px rgba(0, 0, 0, 0.2);
        }

        .course-card h3 {
            font-size: 1.5rem;
            margin-bottom: 10px;
        }

        .course-card p {
            font-size: 1rem;
            line-height: 1.5;
            margin-bottom: 10px;
        }

        .course-container + .course-container {
            margin-top: 40px;
        }

        p a {
            color: black;
            transition: color 0.3s;
        }

        p a:hover {
            color: #ffcc00;
        }

        .course-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-around;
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
    
    <section>
    <h1 style='justify-self: center;'>Prerequisites and Course Overrides</h1>
    <p style='justify-self: center;'>Below, you can find all information about the <a href='#prerequisites'>prerequisites</a>
     and <a href='#overrides'>overrides</a> needed for each course required for your degree.</p>
    </section>

    <section class="course-section" id='prerequisites'>
        <h2>Understanding Required Prerequisite Courses</h2>
        <br>
        <div class="course-container">
            <div class="course-card">
                <h3>MAT 2010 - Calculus I</h3>
                <p>Prerequisite(s):</p>
                <p>MAT 1800</p>
            </div>
            <!-- (Wayne State University, n.d.-c, p. 625) -->

            <div class="course-card">
                <h3>
                    ET 3850 - Reliability<br>
                    and Engineering Statistics
                </h3>
                <p><em>Can substitute for TIS 2300 in Business Administration minor</em><br>Prerequisite(s):</p>
                <p>MAT 1800 or MAT 2010 or<br>ET 3430</p>
            </div>
            <!-- (Wayne State University, (n.d.-a); Wayne State University, n.d.-c, p. 543) -->

            <div class="course-card">
                <h3>ENG 3050 - Technical Communication I</h3>
                <p><em>Note: Can substitute for ENG 3010</em><br>Prerequisite(s):</p>
                <p>ENG 1020 or ENG 1050</p>
            </div>
            <!-- (Wayne State University, (n.d.-a); Wayne State University, n.d.-c, p. 530) -->

            <div class="course-card">
                <h3>ENG 3060 - Technical Communication II</h3>
                <p>Prerequisite(s):</p>
                <p>
                    AFS 2390 or ENG 2390 or<br>ENG 3010
                    or ENG 3020 or<br>ENG 3050
                </p>
            </div>
            <!-- (Wayne State University, n.d.-c, p. 530) -->

            <div class="course-card">
                <h3>CSC 1002 - Personal Digital Security</h3>
                <p>Prerequisite(s):</p>
                <p>None</p>
            </div>

            <div class="course-card">
                <h3>CSC 1050 - Introduction to C and Unix</h3>
                <p>Prerequisite(s):</p>
                <p>MAT 1800 or MAT 2010</p>
            </div>
            <!-- (Wayne State University, n.d.-c, p. 487) -->

            <div class="course-card">
                <h3>BE 1600 - Introduction to Programming and Computation: Python</h3>
                <p>Prerequisite(s):</p>
                <p>None</p>
            </div>
            <!-- (Wayne State University, n.d.-c, p. 434) -->

            <div class="course-card">
                <h3>CSC 1100 - Problem Solving and Programming</h3>
                <p>Prerequisite(s):</p>
                <p>BE 1600 and (MAT 1800 or<br>MAT 2010)</p>
            </div>

            <div class="course-card">
                <h3>CSC 2110 - Computer Science I</h3>
                <p>Prerequisite(s):</p>
                <p>CSC 1100 and MAT 2010</p>
            </div>

            <div class="course-card">
                <h3>CSC 3010 - Ethics in Computer Science</h3>
                <p>Prerequisite(s):</p>
                <p>CSC 2110</p>
            </div>

            <div class="course-card">
                <h3>CSC 3020 - Java Programming</h3>
                <p>Prerequisite(s):</p>
                <p>(MAT 1800 or MAT 2010 or<br>MAT 2020) and CSC 2110</p>
            </div>

            <div class="course-card">
                <h3>CSC 3400 - Human-Computer Interaction</h3>
                <p>Prerequisite(s):</p>
                <p>CSC 2110</p>
            </div>

            <div class="course-card">
                <h3>CSC 3750 - Introduction to Web Technology</h3>
                <p>Prerequisite(s):</p>
                <p>CSC 1100</p>
            </div>

            <div class="course-card">
                <h3>CSC 4190 - Computer Network Systems and Applications</h3>
                <p>Prerequisite(s):</p>
                <p>CSC 2110 and EET 2720</p>
            </div>

            <div class="course-card">
                <h3>CSC 4310 - IT Software Management</h3>
                <p>Prerequisite(s):</p>
                <p>CSC 2110</p>
            </div>

            <div class="course-card">
                <h3>CSC 4320 - Systems Administration</h3>
                <p>Prerequisite(s):</p>
                <p>CSC 2110</p>
            </div>

            <div class="course-card">
                <h3>CSC 4330 - Mobile Application Development</h3>
                <p>Prerequisite(s):</p>
                <p>CSC 2110 and CSC 3020</p>
            </div>

            <div class="course-card">
                <h3>CSC 5272 - Principles of Cyber Security</h3>
                <p>Prerequisite(s):</p>
                <p>CSC 2200 or CSC 3020</p>
            </div>

            <div class="course-card">
                <h3>CSC 5290 - Cyber Security Practice</h3>
                <p>Prerequisite(s):</p>
                <p>CSC 4190 or CSC 4420</p>
            </div>

            <div class="course-card">
                <h3>CSC 5750 - Principles of Web Technology</h3>
                <p>Prerequisite(s):</p>
                <p>CSC 3750 and MAT 2010</p>
            </div>
            <!-- (Wayne State University, n.d.-c, pp. 487–490) -->

            <div class="course-card">
                <h3>EET 2720 - Microprocessor Fundamentals</h3>
                <p>Prerequisite(s):</p>
                <p>CSC 1050 or ET 2160</p>
            </div>
            <!-- (Wayne State University, n.d.-c, p. 520) -->

            <div class="course-card">
                <h3>ET 4999 - Senior Design Project</h3>
                <p>Prerequisite(s):</p>
                <p>ENG 3050</p>
            </div>
            <!-- (Wayne State University, n.d.-c, p. 543) -->

            <div class="course-card">
                <h3>TIS 2300 - Quantitative Methods I</h3>
                <p><em>Can substitute for ET 3850 in Business Administration minor</em><br>Prerequisite(s):</p>
                <p>None</p>
            </div>
            <!-- (Wayne State University, n.d.-b) -->

            <div class="course-card">
                <h3>ECO 2010 - Principles of Microeconomics</h3>
                <p>Prerequisite(s):</p>
                <p>None</p>
            </div>

            <div class="course-card">
                <h3>ECO 2020 - Principles of Macroeconomics</h3>
                <p>Prerequisite(s):</p>
                <p>None</p>
            </div>
            <!-- (Wayne State University, n.d.-c, p. 506) -->

            <div class="course-card">
                <h3>ACC 3010 - Introduction to Financial Accounting</h3>
                <p>Prerequisite(s):</p>
                <p>TIS 2300</p>
            </div>
            <!-- (Wayne State University, n.d.-c, p. 388) -->

            <div class="course-card">
                <h3>MGT 2530 - Management of Organizational Behavior</h3>
                <p>Prerequisite(s):</p>
                <p>PSY 1010 or PSY 1020</p>
            </div>
            <!-- (Wayne State University, n.d.-c, p. 657) -->

            <div class="course-card">
                <h3>MKT 2300 - Marketing Management</h3>
                <p>Prerequisite(s):</p>
                <p>ECO 2010</p>
            </div>
            <!-- (Wayne State University, n.d.-c, p. 660) -->

            <div class="course-card">
                <h3>TIS 3630 - Business Information Systems</h3>
                <p>Prerequisite(s):</p>
                <p>None</p>
            </div>
            <!-- (Wayne State University, n.d.-b) -->
        </div>
        <br><br><br><p style="color: red;">The above listings do <strong>NOT</strong> include electives.</p>
    </section>

    <section id='overrides'>
        <h2>Understanding Course Overrides</h2>
        <p>
            Please keep in mind that you should request course overrides from your advisor prior to registration. 
            Many of the classes in your Business Administration (BA) minor are reserved for business majors and will
            likely require an override. To avoid delays or issues during registration, it is essential to plan ahead.
            
            If you are unsure which courses in your academic plan require an override, consult your advisor, either via
            email or in a one-on-one meeting. They can assist you in securing the necessary overrides and help ensure a 
            smooth registration process. It is also a good idea to have your advisor review your entire course plan to 
            confirm whether any additional overrides are needed. Taking these steps early can save you both time and 
            frustration. 
        </p>
        <p>
            <br><strong>Required overrides may include (but are not limited to):</strong><br>
            ACC 3010 - Introduction to Financial Accounting<br>
            CSC 5290 - Cyber Security Practice<br>
            ET 4999 - Senior Design Project<br>
            MGT 2530 - Management of Organizational Behavior<br>
            MKT 2300 - Marketing Management<br>
            Any course within the TIS subject, such as TIS 3630 - Business Information Systems<br>
        </p>
    </section>
    <!-- (Wayne State University, n.d.-a; Wayne State University, n.d.-b) -->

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

    Wayne State University. (n.d.-a). Information Technology (B.S.). Academic Catalog.
        https://bulletins.wayne.edu/undergraduate/college-engineering/computer-science/information-technology-bs/

    Wayne State University. (n.d.-b). TIS - Technology, Information Systems and Analytics.
        Academic Catalog. https://bulletins.wayne.edu/courses/tis/

    Wayne State University. (n.d.-c). Undergraduate Bulletin 2024-2025.
        https://bulletins.wayne.edu/pdf/2024-25Undergrad.pdf


    */

?>