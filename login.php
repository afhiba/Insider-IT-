<?php
    require('db_config.php');

    $userLogged = false;

    function sanitize($data) {
        $data = stripslashes($data); //Remove slashes
        $data = htmlspecialchars($data); //Prevent HTML code from being inserted
        $data = trim($data); //Trim whitespace

        return $data;
    }

    $username = "";
    $formPassword = "";

    if (($_SERVER['REQUEST_METHOD'] == 'POST') && (isset($_POST['loginSubmit']))) {

        if (!empty($_POST['username'])) {
            $username = sanitize($_POST['username']);
        }
        
        if (!empty($_POST['password'])) {
            $formPassword = sanitize($_POST['password']);
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log In</title>
    <link rel="icon" type="image/x-icon" href="/images/insiderit.ico">
    <link rel='stylesheet' href='style.css'>
    <style>
        .login-signup-forms form {
            background-color: #f9f9f9;
            border-radius: 10px; 
            justify-self: center;
            padding: 40px 60px;
            box-shadow: 0 5px 10px rgba(0, 0, 0, 0.5); 
            text-align: left;
        }

        form input[type='text'], form input[type='password'] {
            border-radius: 5px; 
            border: 1px solid gray; 
            padding: 5px;
        }

        #loginSubmit {
            width: 100%;
            border: none;
        }

        h1 {
            font-size: 2rem;
        }

        p a {
            color: black;
            transition: color 0.3s;
        }

        p a:hover {
            color: #ffcc00;
        }

        footer {
            height: 30px;
            bottom: 0;
            width: 100%;
        }

        #main-content {
            padding-bottom: 60px;
            position: relative;
        }
    </style>
    <script defer src="dropdown.js"></script>
</head>
<body>

    <!-- Header Section -->
    <header>
        <a href="index.php"><img src="images/websitelogo.png" alt="Website Logo"></a>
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
            <a href="login.php" class="login-signup">Log In</a>
            <a href="signup.php" class="login-signup">Sign Up</a>
        </div>
    </nav>

    <div id='main-content'>
    <section class='login-signup-forms'>
        <h1>Log In</h1>

        <form action='<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>' method='POST'>
            <!-- Username form entry -->
            <label for='username'>Username: <br><input type='text' name='username' id='username' value='<?php if (!empty($username)) {echo $username;} ?>' required/></label> <br><br>
            
            <!-- Password form entry -->
            <label for='password'>Password: <br><input type='password' name='password' id='password' value='<?php if (!empty($password)) {echo $password;} ?>' required/></label> <br><br>

            <input type="submit" value="Log In" name="loginSubmit" id="loginSubmit" class="button"/>
        </form>
        
        <?php
            if ((!empty($username)) && (!empty($formPassword)) && ($userLogged == false)) {
                echo "<br><p style='color:red;'> * Incorrect username and password combination!</p>";
            }
        ?>

        <br><br><p>Are you not registered with us? <a href='signup.php'>Sign up.</a></p>
        
    </section>

    <?php
        if (($_SERVER['REQUEST_METHOD'] == 'POST') && (isset($_POST['loginSubmit']))) {
            if (!empty($_POST['username']) && !empty($_POST['password'])) {
                // Selecting the username the user entered from the users table:
                $user = "SELECT * FROM `users` WHERE username='$username'";
                $userQuery = mysqli_query($conn, $user);
                $userRow = mysqli_fetch_assoc($userQuery);

                // If record exists and the passwords match, log the user in and take them to the home page:
                if (mysqli_num_rows($userQuery) > 0) {
                    if ($userRow && password_verify($formPassword, $userRow['password'])) {
                        $userLogged = true;
                        session_start();
                        $_SESSION['userID'] = $userRow['userID'];

                        header('location:index.php');
                    }
                }
            }
        }
    ?>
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

?>