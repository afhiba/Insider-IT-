<?php
    require('db_config.php');
    session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Course Breakdowns</title>
    <link rel="icon" type="image/x-icon" href="/images/insiderit.ico">
    <?php include('style.php'); ?>
    <script defer src="dropdown.js"></script>
    <style>
        .course-section {
            padding: 60px 20px;
            background-color: #f4f4f4;
            text-align: center;
        }

        section h1 {
            font-size: 2.2rem;
            margin-bottom: 40px;
        }

        .course-container {
            justify-items: center;
            padding: 0 20px;
            display: flex;
            flex-wrap: wrap;
            justify-content: space-around;
        }

        .course-card {
            background-color: white;
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
            text-align: center;
            width: 300px;
            height: 450px;
            margin-top: 40px;
        }

        .course-card:hover {
            transform: translateY(-10px);
            box-shadow: 0px 8px 15px rgba(0, 0, 0, 0.2);
        }

        .course-card h2 {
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
        <h1>Course Breakdowns</h1>
        <p>Below, you will find details about each required course's content and estimated difficulty level.</p>
    </section>
    <section class="course-section">
        <div class="course-container">
            <div class="course-card">
                <h2>MAT 2010 - Calculus I</h2>
                <p>Difficulty: Moderate</p>
                <p>
                    This course focuses on topic such as derivatives, definite and indefinite integrals, differentiation, and integration.
                </p>
            </div>

            <!-- (Wayne State University, n.d.-c, p. 625) -->

            <div class="course-card">
                <h2>
                    ET 3850 - Reliability<br>
                    and Engineering Statistics
                </h2>
                <p>Difficulty: Easy-Moderate</p>
                <p>
                    This course covers probability theory, including hypergeometric, binomial, and normal
                    distributions. Other topics include confidence intervals, statistical inference, and linear
                    regression.
                </p>
            </div>

            <!-- (Wayne State University, n.d.-c, p. 543) -->

            <div class="course-card">
                <h2>ENG 3050 - Technical Communication I</h2>
                <p>Difficulty: Easy</p>
                <p>
                    This course focuses on developing fundamental technical writing skills. It covers writing summaries,
                    memos, and reports. Students will pay attention to their audience and their documents' design and format.
                </p>
            </div>
        </div>

        <div class="course-container">
            <div class="course-card">
                <h2>ENG 3060 - Technical Communication II</h2>
                <p><em>Note: Can substitute for ENG 3010</em><br>Difficulty: Easy</p>
                <p>
                    This course focuses on developing essential technical presentation skills. It includes creating
                    presentations as well as imporant documents like needs assessments, progress reports, and proposals. 
                    Other skills covered include collaboration and the ability to identify a work's intended audience.
                </p>
            </div>

            <!-- (Wayne State University, n.d.-a; Wayne State University, n.d.-c, p. 530) -->

            <div class="course-card">
                <h2>CSC 1002 - Personal Digital Security</h2>
                <p>Difficulty: Easy</p>
                <p>
                    In this course, students will learn strategies to minimize security vulnerabilities, along with techniques for
                    handling compromised devices.
                </p>
            </div>

            <div class="course-card">
                <h2>CSC 1050 - Introduction to C and Unix</h2>
                <p>Difficulty: Moderate</p>
                <p>
                    This course provides an introduction to Unix, its editor, and C. It covers essential
                    Unix development tools and the central concepts of C.
                </p>
            </div>
            <!-- (Wayne State University, n.d.-c, p. 487) -->
        </div>

        <div class="course-container">
            <div class="course-card">
                <h2>BE 1600 - Introduction to Programming and Computation: Python</h2>
                <p>Difficulty: Moderate-Hard</p>
                <p>
                    This is an introductory course in Python programming for beginners, covering basic control structures and data types. 
                    Students will create and test programs focused on solving real-world
                    problems.
                </p>
            </div>
            <!-- (Wayne State University, n.d.-c, p. 434) -->

            <div class="course-card">
                <h2>CSC 1100 - Problem Solving and Programming</h2>
                <p>Difficulty: Easy-Moderate</p>
                <p>
                    This course uses algorithms within a programming language. Additionally, it covers
                    general data types, control structures, functions, and structured data types such as arrays and
                    pointers.
                </p>
            </div>

            <div class="course-card">
                <h2>CSC 2110 - Computer Science I</h2>
                <p>Difficulty: Moderate</p>
                <p>
                    This course provides an introduction to object-oriented programming concepts. Key topics
                    include data abstraction, recursion, inheritance, polymorphism, and exception handling.
                </p>
            </div>
        </div>

        <div class="course-container">
            <div class="course-card">
                <h2>CSC 3010 - Ethics in Computer Science</h2>
                <p>Difficulty: Easy</p>
                <p>
                    This course explores the ethical and legal challenges in this area of study. Students the responsibilities essential for them to learn as professionals
                    and how to navigate legal and ethical decisions in the field.
                </p>
            </div>

            <div class="course-card">
                <h2>CSC 3020 - Java Programming</h2>
                <p>Difficulty: Hard</p>
                <p>
                    This course introduces the Java programming language, covering classes, inheritance,
                    methods, exceptions, file input and output, and GUIs. Students will also learn about flow control, data types, and packages.
                </p>
            </div>

            <div class="course-card">
                <h2>CSC 3400 - Human-Computer Interaction</h2>
                <p>Difficulty: Moderate</p>
                <p>
                    This course covers designing an interface with the user in mind. Students will learn
                    to design and prototype interfaces, conduct usability tests, and evaluate users' experiences.
                </p>
            </div>
        </div>

        <div class="course-container">
            <div class="course-card">
                <h2>CSC 3750 - Introduction to Web Technology</h2>
                <p>Difficulty: Easy</p>
                <p>
                    This course provides an overview of the Internet and various concepts such as email, FTP, Telnet, and the World Wide
                    Web. Students will learn web technologies such as HTML, CGI, and PHP scripting to create interactive websites.
                </p>
            </div>

            <div class="course-card">
                <h2>CSC 4190 - Computer Network Systems and Applications</h2>
                <p>Difficulty: Moderate-Hard</p>
                <p>
                    This course offers a comprehensive overview of computer networks using a top-down approach, starting from application-layer
                    protocols like HTTP down to lower-level concepts such as TCP/IP, routing, LANs, and wireless communication.
                </p>
            </div>

            <div class="course-card">
                <h2>CSC 4310 - IT Software Management</h2>
                <p>Difficulty: Moderate</p>
                <p>
                    This course explores twelve core disciplines of systems management, emphasizing their evolution and role in IT infrastructure.
                    It addresses the people, processes, and technologies involved in effective systems operations.
                </p>
            </div>
        </div>

        <div class="course-container">
            <div class="course-card">
                <h2>CSC 4320 - Systems Administration</h2>
                <p>Difficulty: Moderate-Hard</p>
                <p>
                    This course covers maintaining computer systems in real-world environments. Students can gain
                    hands-on experience with system architectures, authentication, network and storage services, performance
                    tuning, and management across multiple platforms.
                </p>
            </div>

            <div class="course-card">
                <h2>CSC 4330 - Mobile Application Development</h2>
                <p>Difficulty: Easy-Moderate</p>
                <p>
                    This course introduces key concepts and practices in developing mobile applications for Android devices, including user interface
                    design, activity lifecycle, and app functionality.
                </p>
            </div>

            <div class="course-card">
                <h2>CSC 5272 - Principles of Cyber Security</h2>
                <p>Difficulty: Moderate</p>
                <p>
                    This course covers essential cybersecurity principles, focusing on best practices, risk management, and compliance. Students learn
                    both theoretical and practical aspects of implementing and monitoring security controls. Emphasis is placed on aligning security measures
                    with real-world needs and standards.
                </p>
            </div>
        </div>

        <div class="course-container">
            <div class="course-card">
                <h2>CSC 5290 - Cyber Security Practice</h2>
                <p>Difficulty: Moderate</p>
                <p>
                    This course provides hands-on experience with cybersecurity tools to handle real-world threats. It involves offensive and
                    defensive techniques in network and operating system security, where students will complete lab-based assignments.
                </p>
            </div>

            <div class="course-card">
                <h2>CSC 5750 - Principles of Web Technology</h2>
                <p>Difficulty: Easy-Moderate</p>
                <p>
                    This course explores the history and evolution of the World Wide Web, covering techniques for creating static and dynamic websites,
                    security, and e-commerce. Students may also be required to participate in a semester-long team project.
                </p>
            </div>

            <!-- (Wayne State University, n.d.-c, pp. 487–490) -->

            <div class="course-card">
                <h2>EET 2720 - Microprocessor Fundamentals</h2>
                <p>Difficulty: Moderate</p>
                <p>
                    This course studies microprocessors, focusing on software, memory, registers, and system architecture.
                    Students will also engage in programming labs.
                </p>
            </div>
            <!-- (Wayne State University, n.d.-c, p. 520) -->
        </div>

        <div class="course-container">
            <div class="course-card">
                <h2>ET 4999 - Senior Design Project</h2>
                <p>Difficulty: Moderate</p>
                <p>
                    This course focuses on the design, construction, and testing
                    of a product. Students must submit a
                    project proposal by the second week of class, where the final product must be completed
                    by week thirteen, including reports and a presentation.
                </p>
            </div>

            <!-- (Wayne State University, n.d.-c, p. 543) -->

            <div class="course-card">
                <h2>TIS 2300 - Quantitative Methods I</h2>
                <p>Difficulty: Easy</p>
                <p>
                    This course covers central tendency and dispersion along with an introduction
                    to probability. Students will also learn
                    statistical inference, sampling, and perform data analysis.
                </p>
            </div>

            <!-- (Wayne State University, n.d.-b) -->

            <div class="course-card">
                <h2>ECO 2010 - Principles of Microeconomics</h2>
                <p>Difficulty: Easy-Moderate</p>
                <p>
                    This course examines supply, demand, and pricing at the firm and industry levels. Topics include
                    business performance, wage and salary, interest rates, profits, income, and
                    public policies.
                </p>
            </div>
        </div>

        <div class="course-container">
            <div class="course-card">
                <h2>ECO 2020 - Principles of Macroeconomics</h2>
                <p>Difficulty: Moderate</p>
                <p>
                    This course covers national income, saving, investing, and
                    the Federal Reserve. Further topics include inflation, monetary policy versus fiscal policy, and economic growth.
                </p>
            </div>

            <!-- (Wayne State University, n.d.-c, p. 506) -->

            <div class="course-card">
                <h2>ACC 3010 - Introduction to Financial Accounting</h2>
                <p>Difficulty: Moderate</p>
                <p>
                    This course introduces funamental accounting concepts, focusing on the preparation and analysis of financial
                    statements, and it emphasizes the use of business language.
                </p>
            </div>

            <!-- (Wayne State University, n.d.-c, p. 388) -->

            <div class="course-card">
                <h2>MGT 2530 - Management of Organizational Behavior</h2>
                <p>Difficulty: Easy</p>
                <p>
                    This course explores applied management issues, covering organizational structure, external environment, group functions,
                    and employees' roles. It emphasizes practical management challenges and their impact on business operations.
                </p>
            </div>

            <!-- (Wayne State University, n.d.-c, p. 657) -->
        </div>

        <div class="course-container">
            <div class="course-card">
                <h2>MKT 2300 - Marketing Management</h2>
                <p>Difficulty: Easy</p>
                <p>
                    This course covers the development of marketing programs within multiple contexts, such as socially and legally. Topics include market
                    segmentation, consumer behavior, marketing strategies, and marketing internationally.
                </p>
            </div>

            <!-- (Wayne State University, n.d.-c, p. 660) -->

            <div class="course-card">
                <h2>TIS 3630 - Business Information Systems</h2>
                <p>Difficulty: Easy-Moderate</p>
                <p>
                    This introductory course explores the value of information systems in business environments. It provides a management-focused study of
                    computer systems and how they support business processes, decision-making, and strategy.
                </p>
            </div>

            <!-- (Wayne State University, n.d.-b) -->
        </div>
    </section>

    <section>
        <h3>Keep In Mind</h3>
        <p>
            The course breakdowns do <strong>NOT</strong> include electives or prerequisites.<br>
            Additionally, the difficulty levels serve as approximate indicators from the perspective of a student with no prior experience.
        </p>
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