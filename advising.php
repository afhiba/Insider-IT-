<?php
    require('db_config.php');
    session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Advising</title>
    <link rel="icon" type="image/x-icon" href="/images/insiderit.ico">
    <?php //include('style.php'); ?>
    <link rel="stylesheet" href="style.css">
    <script defer src="dropdown.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const headers = document.querySelectorAll(".accordion-header");

            headers.forEach(header => {
                header.addEventListener("click", () => {
                    const content = header.nextElementSibling;
                    const isOpen = content.classList.contains("open");

                    document.querySelectorAll(".accordion-content.open").forEach(c => {
                        c.classList.remove("open");
                        c.previousElementSibling.classList.remove("active");
                    });

                    if (!isOpen) {
                        content.classList.add("open");
                        header.classList.add("active");
                    }
                });
            });
        });
    </script>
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

        .accordion {
            max-width: 800px;
            margin: auto;
        }

        .advising-section {
            padding: 40px 20px;
            max-width: 900px;
            margin: auto;
        }

        .accordion-item {
            background-color: white;
            border: 1px solid #ddd;
            border-radius: 5px;
            margin-bottom: 10px;
            overflow: hidden;
        }

        .accordion-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 20px;
            cursor: pointer;
            font-weight: bold;
            font-size: 1.2em;
            background-color: #fff;
            transition: background-color 0.3s ease;
        }

        .accordion-header:hover {
            background-color: #f0f0f0;
        }

        .arrow {
            transition: transform 0.3s ease;
        }

        .accordion-header.active .arrow {
            transform: rotate(90deg);
        }

        .accordion-content {
            max-height: 0;
            overflow: hidden;
            padding: 0 20px;
            background-color: #fefefe;
            transition: max-height 0.3s ease, padding 0.3s ease;
        }

        .accordion-content.open {
            max-height: 300px;
            padding: 15px 20px;
        }

        button {
            background-color: #085E55;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            margin-top: 15px; 
            transition: background-color 0.3s ease;
        }

        button:hover {
            background-color: #ECE057;
            color: black;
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

    <div class="container">
        <h1>Advising</h1>
        <p>Read below for useful information about advising! A list of <a href='#advisors'>WSU's current IT advisors</a> is also provided.</p>

        <div class="faq">
            <h3>1. Where can I make an appoinment for a meeting with my advisor?</h3>
            <p>
                You can schedule a meeting with your advisor by going to your <strong>Academica</strong> account and navigating to <strong>Student
                Resources</strong>, where you will see an option called <strong>Advising Appointments - STARS</strong>. This will take
                you to a link where you will fill out a form and submit your meeting details.
                <!-- (Wayne State University, n.d.-a; Wayne State University, n.d.-c) -->
            </p>
        </div>

        <div class="faq">
            <h3>2. What role will my advisor play?</h3>
            <p>
                It is important to keep in mind that your advisor is there to guide you. They are going to help you if you
                run into any issues, need approval for courses, or have specific questions related to your semester.
            </p>
        </div>

        <div class="faq">
            <h3>3. Should I have my advisor make my semester plan for me?</h3>
            <p>
                No, you should not rely solely on your advisor to create your semester plans. Advisors work with many students
                and may not always remember the specifics of your academic standing. It's best to take initiative and come prepared
                with your own plan when meeting with them.
            </p>
        </div>

        <div class="faq">
            <h3>4. How often should I meet with my advisor?</h3>
            <p>
                It's a good habit to meet with your advisor at least once each semester because
                whether you're checking your progress or planning ahead, staying connected ensures you remain on track. 
                If you're meeting about scheduling or registration, try to schedule your appointment at least a week before registration
                 opens so that your advisor can assist you effectively.
            </p>
        </div>
    </div>

    <section class="advising-section" id='advisors'>
        <h1>Advisors</h1>

        <div class="accordion">
            <div class="accordion-item">
                <div class="accordion-header">
                    <span>Student Last Names: A - C</span>
                    <span class="arrow">&#9654;</span>
                </div>
                <div class="accordion-content">
                    <p><strong>Advisor:</strong> Damon Lee</p>
                    <p><strong>Email:</strong> dv5688@wayne.edu</p>
                    <p><strong>Office:</strong> Suite 3010 Maccabees (next to Welcome Center)</p>

                    <button onclick="window.open('https://stars.wayne.edu/login/?path=%2Fstudent%2Fadvisor%2Fdv5688%2F', '_blank');">Schedule an Appointment</button>
                </div>
            </div>

            <div class="accordion">
                <div class="accordion-item">
                    <div class="accordion-header">
                        <span>Student Last Names: D - J</span>
                        <span class="arrow">&#9654;</span>
                    </div>
                    <div class="accordion-content">
                        <p><strong>Advisor:</strong> Kimberly Swisher</p>
                        <p><strong>Email:</strong> kimberly.swisher@wayne.edu</p>
                        <p><strong>Office:</strong> Suite 3010 Maccabees (next to Welcome Center)</p>

                        <button onclick="window.open('https://stars.wayne.edu/login/?path=%2Fstudent%2Fadvisor%2Fdv5688%2F', '_blank');">Schedule an Appointment</button>
                    </div>
                </div>

                <div class="accordion">
                    <div class="accordion-item">
                        <div class="accordion-header">
                            <span>Student Last Names: K - P</span>
                            <span class="arrow">&#9654;</span>
                        </div>
                        <div class="accordion-content">
                            <p><strong>Advisor:</strong> Colleen McKenney</p>
                            <p><strong>Email:</strong> cmckenney@wayne.edu</p>
                            <p><strong>Office:</strong> ATEC and University Center in Macomb (Extension Centers)</p>

                            <button onclick="window.open('https://stars.wayne.edu/login/?path=%2Fstudent%2Fadvisor%2Fdv5688%2F', '_blank');">Schedule an Appointment</button>
                        </div>
                    </div>

                    <div class="accordion">
                        <div class="accordion-item">
                            <div class="accordion-header">
                                <span>Student Last Names: Q - Z</span>
                                <span class="arrow">&#9654;</span>
                            </div>
                            <div class="accordion-content">
                                <p><strong>Advisor:</strong> Michael Williams</p>
                                <p><strong>Email:</strong> michael.williams33@wayne.edu</p>
                                <p><strong>Office:</strong> Suite 3010 Maccabees (next to Welcome Center)</p>

                                <button onclick="window.open('https://stars.wayne.edu/login/?path=%2Fstudent%2Fadvisor%2Fdv5688%2F', '_blank');">Schedule an Appointment</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- (Wayne State University, n.d.-b) --->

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

    Wayne State University. (n.d.-a). Academica. https://academica.aws.wayne.edu/

    Wayne State University. (n.d.-b). Advising. James and Patricia Anderson College of Engineering.
        https://engineering.wayne.edu/computer-science/resources/advising#undergrad

    Wayne State University. (n.d.-c). New Appointment. STARS Student. https://stars.wayne.edu/student/appointment/


    */

?>