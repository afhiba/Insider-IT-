<?php
    require('db_config.php');
    session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Insider Insights</title>
    <link rel="icon" type="image/x-icon" href="/images/insiderit.ico">
    <?php include('style.php'); ?>
    <script defer src="dropdown.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const buttons = document.querySelectorAll('.expand-btn');
            buttons.forEach(button => {
                button.addEventListener('click', () => {
                    const extraContent = button.nextElementSibling;
                    extraContent.style.display = extraContent.style.display === 'block' ? 'none' : 'block';
                });
            });
        });
    </script>
    <style>
        .tips-container {
            padding: 20px;
            max-width: 1200px;
            margin: 0 auto;
        }

        h1 {
            text-align: center;
            color: #333;
            font-size: 2.5em;
        }

        .tip-section {
            background-color: #f9f9f9;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 5px 10px rgba(0, 0, 0, 0.5);
            transition: transform 0.3s ease-in-out;
        }

        .tip-section:hover {
            transform: translateY(-5px);
        }

        h2 {
            color: black;
            font-size: 1.8em;
            margin-bottom: 10px;
        }

        button.expand-btn {
            background-color: #085E55;
            color: white;
            padding: 10px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            margin-top: 15px;
            font-size: 1em;
            transition: background-color 0.3s ease;
        }

        button.expand-btn:hover {
            background-color: #ECE057;
            color: black;
        }

        .extra-content {
            display: none;
            margin-top: 10px;
            color: #555;
            font-size: 1em;
            line-height: 1.5;
        }

        .extra-content div {
            background-color: #f1f1f1;
            border: 1px solid #ddd;
            border-radius: 5px;
            padding: 10px;
            margin-bottom: 10px;
        }

        .extra-content a {
            transition: color 0.3s;
            color: black;
        }

        .extra-content a:hover {
            color: #ffcc00;
        }

        @media (max-width: 768px) {
            .tips-container {
                padding: 15px;
            }

            h1 {
                font-size: 2em;
            }

            .tip-section {
                padding: 15px;
            }

            h2 {
                font-size: 1.5em;
            }

            button.expand-btn {
                padding: 8px;
                font-size: 0.9em;
            }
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
        <h1>Insider Insights</h1>
        <p>Welcome to <strong>Insider Insights</strong>! Here, you will find useful tips from alumni to help you succeed at WSU.</p>
    </section>

    <main class="tips-container">
        <section class="tip-section">
            <h2>Time Management</h2>
            <p>
                Mastering time management is essential during your undergraduate studies.
                With multiple classes to navigate, some of which may be challenging and time-consuming,
                it's crucial to prioritize tasks and maintain a balanced schedule.
            </p>
            <button class="expand-btn">Read More</button>
            <div class="extra-content">
                <div>
                    Do <strong>NOT</strong> procrastinate!
                </div>
                <div>
                    Start assignments and projects early on and work on them throughout the week.
                </div>
                <div>
                    Complete tasks before the deadline so you don't fall into the habit of starting at the last second.
                </div>
            </div>
        </section>

        <section class="tip-section">
            <h2>Study Tools</h2>
            <p>
                Studying is one of the most important steps in earning your undergraduate degree. In Information
                Technology, it's essential to study the content and apply it, whether through practice or real-world
                scenarios. Therefore, it's a good idea to utilize all available learning resources to enhance your understanding.
            </p>
            <button class="expand-btn">Read More</button>
            <div class="extra-content">
                <div>
                    Some great study tools include
                    <a href="https://www.chegg.com" target="_blank">Chegg</a>,
                    <a href="https://quizlet.com" target="_blank">Quizlet</a>,
                    <a href="https://www.w3schools.com" target="_blank">W3Schools</a>, and
                    <a href="https://stackoverflow.com" target="_blank">Stack Overflow</a>.
                </div>
                <div>
                    Do <strong>NOT</strong> use AI to complete your work. Rather, use it to ask any questions you might have or expand on certain concepts that you are learning. If you start to depend on AI, you will struggle throughout your undergraduate study.
                </div>
                <div>
                    It is a good idea to allocate a set amount of time each week to study and practice course material.
                </div>
                <div>
                    If you need a quiet place to study or to complete assignments on campus, you can <a href="https://wayne.libcal.com/reserve/ugl" target="_blank">make a reservation</a> for one of the study rooms at the David Adamany Undergraduate Library.
                </div>
                <div>
                    There are numerous study spaces available, such as the Student Center to State Hall, Kresge Library, and STEM Center. Explore these spaces and determine which one best suits your preferred environment.
                </div>
            </div>
        </section>

        <section class="tip-section">
            <h2>Preparing for the Semester</h2>
            <p>It's a good idea to begin preparing for the upcoming semester in advance to avoid last-minute stress and ensure a smooth, manageable start.</p>
            <button class="expand-btn">Read More</button>
            <div class="extra-content">
                <div>
                    Many courses may list textbooks as required, but it's best to wait for confirmation from your professor before making a purchase, as sometimes the textbooks are not actually necessary.
                </div>
                <div>
                    Before classes begin, review your syllabi as soon as they become available to ensure you are clear on the expectations for each course. This also helps prepare you for any pop quizzes or syllabus quizzes professors may assign.
                </div>
                <div>
                    If your instructor provides a schedule of assignments in the syllabus, include these deadlines in your calendar, planner, or a similar tool to help you keep track.
                </div>
                <div>
                    At the beginning of each semester, look at WSU's academic calendar and record any important dates.
                </div>
                <div>
                    At the beginning of each semester, map out your in-person courses and areas you will use for parking to ensure that you are ready to attend classes on time before the first day.
                </div>
            </div>
        </section>

        <section class="tip-section">
            <h2>Good Habits</h2>
            <p>As you progress through your undergraduate studies, there are several habits you can adopt that will help you stay on track, maintain focus, and achieve academic success.</p>
            <button class="expand-btn">Read More</button>
            <div class="extra-content">
                <div>
                    Check your school emails everyday; you never want to miss important information.
                </div>
                <div>
                    Attend lectures, even if they are not mandatory, to stay on top of the course material and avoid falling behind.
                </div>
                <div>
                    If you have questions or concerns regarding a class, do not hesitate to reach out to your professor, teaching assistant, and/or grader.
                </div>
                <div>
                    If you require additional learning assistance, you can navigate to the
                    <a href="https://success.wayne.edu/" target="_blank">Academic Success Center</a>.
                </div>
                <div>
                    If you are struggling in a course, attend your professor's office hours. They are there to help you.
                </div>
            </div>
        </section>

        <section class="tip-section">
            <h2>Parking</h2>
            <p>
                Parking on campus can be stressful, especially if you're navigating it for the first time.
                Wayne State University offers several parking structures and street parking options. To avoid
                any hassle during the first week of the semester, be sure to map out your classes and routes well in advance.
            </p>
            <button class="expand-btn">Read More</button>
            <div class="extra-content">
                <div>
                    If you'll be on campus more than twice a week, it's advisable to purchase a
                     <a href="https://wayne.t2hosted.com/Account/Portal" target="_blank">parking permit</a>.
                </div>
                <div>
                    If you'll be on campus less than twice a week, it's better to use your OneCard instead. You can fill up
                    your OneCard by depositing money into your account. Simply navigate to <strong>Academica</strong>, 
                    click on <strong>University Resources</strong>, and select <strong>OneCard Account</strong>.
                    <!-- (Wayne State University, n.d.-a) -->
                </div>
                <div>
                    The advantage of using your OneCard is that you use it to park in WSU's structures or lots.
                    <!-- (Wayne State University, n.d.-f) -->
                </div>


                <div>
                    WSU provides useful information about <a href="https://parking.wayne.edu/info/lot-structure" target="_blank">
                    parking structures</a> and <a href="https://parking.wayne.edu/info/rates" target="_blank">rates</a>
                     for students to refer to.
                </div>
                <div>
                    If you don't intend on staying on campus for too long, such as less than two to three hours, street parking might be a better
                    option. The only downside to street parking is that it can be difficult to find open parking spaces. Come to campus early
                    if you plan on parking on the street so that you are not running late to class.
                </div>
            </div>
        </section>

        <section class="tip-section">
            <h2>Registration</h2>
            <p>Once you've planned your schedule, the next step is to register for classes. Registration dates are available on Wayne State University's 
            academic calendar or in an email sent out by your advisor. Be sure to register as early as possible to increase your chances of securing a spot in your desired courses.</p>
            <button class="expand-btn">Read More</button>
            <div class="extra-content">
                <div>
                    Registration typically opens at 7:00 AM, so make sure you are prepared before that time and know exactly which classes you are planning to take. 
                    This will save you time and give you a better chance at being able to successfully register for your classes without having to worry about 
                    the classes filling up. 
                </div>
                <div>
                    If you are unsure about certain classes, just register anyway. You can always drop the course later, but be sure to drop it 
                    before the deadline to ensure full tuition cancellation!
                </div>
                <!-- (Wayne State University, n.d.-b) -->
                <div>
                    Be sure to check your planned courses for any restrictions, corequisites, prerequisites, linked sections, or fees. If a course
                    has a linked section, that means you will have to add a lecture section and a lab section for that specific class. 
                </div>
                <!-- (Wayne State University, n.d.-c) -->
                <div>
                    Before registering for classes, make sure you review your planned schedule with your advisor to avoid any errors and/or issues. 
                </div>
                <div>
                    It is a smart idea to create a plan of your upcoming semesters through your <strong>Registration Portal</strong> so that you
                    can simply click on your plan during registration and register for all your desired classes at once. 
                </div>
                <!-- (Wayne State University, n.d.-e) -->
            </div>
        </section>

        <section class="tip-section">
            <h2>General Education Competencies </h2>
            <p>In addition to your core Information Technology and Business Administration minor courses, it's important to consider your general education requirements. These courses are a mandatory part of your degree and essential for graduation.</p>
            <button class="expand-btn">Read More</button>
            <div class="extra-content">
                <div>
                    There are a variety of general education classes to choose from. If you are unsure which classes to take, simply
                    go through the <a href="https://bulletins.wayne.edu/undergraduate/general-information/general-education/courses/" target="_blank">
                    different courses offered</a> and see which ones stick out to you.
                </div>
                <div>
                    When it comes to your Natural Scientific Inquiry (NSI) requirement, you will need at least one class with a laboratory section.
                    A recommended course to fulfill this requirement is Introductory Psychology (PSY 1010), as it also fulfills a prerequisite 
                    requirement for MGT 2530.
                    <!-- (Wayne State University, n.d.-d) -->
                </div>
                <div>
                    Do <strong>NOT</strong> take your general education courses all together. Treat them as filler courses. They are meant to be spread out and keep your semesters balanced.
                </div> 
            </div>
        </section>
    </main>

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
    Wayne State University. (n.d.-a). Academica. https://academica.aws.wayne.edu/

    Wayne State University. (n.d.-b). How to drop a class.
        https://wayne.edu/registrar/drop
    
    Wayne State University. (n.d.-c). How to read the Class Details Panel.
        https://wayne.edu/registrar/classdetails

    Wayne State University. (n.d.-d). MGT - Management. Academic Catalog.
        https://bulletins.wayne.edu/courses/mgt/

    Wayne State University. (n.d.-e). Registration.
        https://registration.wayne.edu/StudentRegistrationSsb/ssb/registration

    Wayne State University. (n.d.-f). WSU OneCard debit. Parking & Transportation.
        https://parking.wayne.edu/students/onecard
    */

?>