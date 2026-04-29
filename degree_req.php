<?php
    require('db_config.php');
    session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Degree Requirements</title>
    <link rel="icon" type="image/x-icon" href="/images/insiderit.ico">
    <?php include('style.php'); ?>
    <script defer src="dropdown.js"></script>
    <style>
        .title-box {
            background: #085E55;
            color: white;
            padding: 15px;
            margin: 0 auto 20px auto;
            width: 30%;
            text-align: center;
            border-radius: 10px;
            box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
            margin-bottom: 10px;
        }

        .table-container {
            width: 80%;
            margin: 0 auto 20px auto;
            overflow-y: auto;
            max-height: 400px;
            background: #1abc9c;
            border-radius: 10px;
            box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        thead {
            background: #085E55;
            color: white;
            position: sticky;
            top: 0;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
        }

        tbody tr:nth-child(even) {
            background: #f9f9f9;
        }

        tbody tr:nth-child(odd) {
            background: #f1f1f1; 
        }

        h1 {
            font-size: 2rem;
        }

        h2 {
            font-size: 1.5rem;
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
        <h1>Degree Requirements</h1>
        <p>The below tables will help you to understand course requirements for your <a href='#it-major'>Information Technology major</a>
            and <a href='#ba-minor'>Business Administration minor</a>. All <a href='#gen'>General Education requirements</a> are also provided.
        </p>
    </section>

    <div class="title-box" id='it-major'><h2>Information Technology Major</h2></div>
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Courses</th>
                    <th>Credits</th>
                    <th>Prerequisites Required</th>
                    <th>Minimum Grade</th>
                </tr>
            </thead>
            <tbody>
                <tr><td>MAT 2010 - Calculus I</td><td>4</td><td>Yes</td><td>C-</td></tr>
                <tr><td>ET 3850 - Reliability and Engineering Statistics</td><td>3</td><td>Yes</td><td>C-</td></tr>
                <tr><td>ENG 3050 - Technical Communication I: Reports (or ENG 3010 - Intermediate Writing)</td><td>3</td><td>Yes</td><td>C-</td></tr>
                <tr><td>ENG 3060 - Technical Communication II: Presentations</td><td>3</td><td>Yes</td><td>C-</td></tr>
                <tr><td>CSC 1002 - Personal Digital Security</td><td>3</td><td>N/A</td><td>C-</td></tr>
                <tr><td>CSC 1050 - Introduction to C and Unix</td><td>2</td><td>Yes</td><td>C-</td></tr>
                <tr><td>BE 1600 - Introduction to Programming and Computation: Python</td><td>3</td><td>N/A</td><td>C-</td></tr>
                <tr><td>CSC 1100 - Problem Solving and Programming</td><td>4</td><td>Yes</td><td>C</td></tr>
                <tr><td>CSC 2110 - Computer Science I</td><td>4</td><td>Yes</td><td>C</td></tr>
                <tr><td>CSC 3010 - Ethics in Computer Science</td><td>3</td><td>Yes</td><td>C-</td></tr>
                <tr><td>CSC 3020 - Java Programming</td><td>3</td><td>Yes</td><td>C-</td></tr>
                <tr><td>CSC 3400 - Human-Computer Interaction</td><td>3</td><td>Yes</td><td>C-</td></tr>
                <tr><td>CSC 3750 - Introduction to Web Technology</td><td>3</td><td>Yes</td><td>C-</td></tr>
                <tr><td>CSC 4190 - Computer Network Systems and Applications</td><td>3</td><td>Yes</td><td>C-</td></tr>
                <tr><td>CSC 4310 - IT Software Management</td><td>3</td><td>Yes</td><td>C-</td></tr>
                <tr><td>CSC 4320 - Systems Administration</td><td>3</td><td>Yes</td><td>C-</td></tr>
                <tr><td>CSC 4330 - Mobile Application Development</td><td>3</td><td>Yes</td><td>C-</td></tr>
                <tr><td>CSC 5272 - Principles of Cyber Security</td><td>3</td><td>Yes</td><td>C-</td></tr>
                <tr><td>CSC 5290 - Cyber Security Practice</td><td>3</td><td>Yes</td><td>C-</td></tr>
                <tr><td>CSC 5750 - Principles of Web Technology</td><td>3</td><td>Yes</td><td>C-</td></tr>
                <tr><td>EET 2720 - Microprocessor Fundamentals</td><td>3</td><td>Yes</td><td>C-</td></tr>
                <tr><td>ET 4999 - Senior Design Project</td><td>3</td><td>Yes</td><td>C-</td></tr>
            </tbody>
        </table>
    </div>

    <!-- (Wayne State University, n.d.) -->

    <div class="title-box" id='ba-minor'><h2>Business Administration Minor</h2></div>
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Course</th>
                    <th>Credits</th>
                    <th>Prerequisites Required</th>
                    <th>Minimum Grade</th>
                </tr>
            </thead>
            <tbody>
                <tr><td>TIS 2300 - Quantitative Methods I: Probability and Statistical Inference<br>(or ET 3850 - Reliability and Engineering Statistics)</td><td>3</td><td>N/A (for TIS 2300);<br>Yes (for ET 3850)</td><td>C</td></tr>
                <tr><td>ECO 2010 - Principles of Microeconomics</td><td>4</td><td>N/A</td><td>C</td></tr>
                <tr><td>ECO 2020 - Principles of Macroeconomics</td><td>4</td><td>N/A</td><td>C</td></tr>
                <tr><td>ACC 3010 - Introduction to Financial Accounting</td><td>3</td><td>Yes</td><td>C-</td></tr>
                <tr><td>MGT 2530 - Management of Organizational Behavior</td><td>3</td><td>Yes</td><td>C-</td></tr>
                <tr><td>MKT 2300 - Marketing Management</td><td>3</td><td>Yes</td><td>C-</td></tr>
                <tr><td>TIS 3630 - Business Information Systems</td><td>3</td><td>N/A</td><td>C-</td></tr>
                <tr><td>Two Electives from Mike Ilitch School of Business ISM courses</td><td>6</td><td>Yes</td><td>C-</td></tr>
            </tbody>
        </table>
    </div>

    <!-- (Wayne State University, n.d.) -->

    <div class="title-box" id='gen'><h2>General Education Requirements*</h2></div>
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Groups</th>
                </tr>
            </thead>
            <tbody>
                <tr><td>1 class in Basic Composition (BC)</td></tr>
                <tr><td>1 class in Intermediate Composition (IC)</td></tr>
                <tr><td>1 class in Civic Literacy (CIV)</td></tr>
                <tr><td>1 class in Cultural Inquiry (CI)</td></tr>
                <tr><td>1 class in Diversity, Equity, and Inclusion (DEI)</td></tr>
                <tr><td>1 class in Global Learning (GL)</td></tr>
                <tr><td>2 classes in Natural Science Inquiry (NSI), where 1 class must contain a laboratory section</td></tr>
                <tr><td>1 class in Quantitative Experience (QE)</td></tr>
                <tr><td>1 class in Social Inquiry (SI)</td></tr>
            </tbody>
        </table>
    </div>
    <section><p><strong>*Note:</strong> Typically, students must receive at least a C in all general education 
        courses unless the university mentions a different grade.</p></section>

    <!-- (Wayne State University, n.d.) -->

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

    Wayne State University. (n.d.). Information Technology (B.S.). Academic Catalog.
        https://bulletins.wayne.edu/undergraduate/college-engineering/computer-science/information-technology-bs/

    */

?>