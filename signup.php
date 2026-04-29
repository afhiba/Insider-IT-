<?php
    require('db_config.php');

    $firstNameErr = false;
    $lastNameErr = false;
    $usernameErr = false;
    $passwordErr = false;

    function sanitize($data) {
        $data = stripslashes($data); //Remove slashes
        $data = htmlspecialchars($data); //Prevent HTML code from being inserted
        $data = trim($data); //Trim whitespace

        return $data;
    }

    $firstName = "";
    $lastName = "";
    $username = "";
    $password = "";
    $hash = "";

    if (($_SERVER['REQUEST_METHOD'] == 'POST') && (isset($_POST['signupSubmit']))) {


        if (!empty($_POST['firstName'])) {
            $firstName = sanitize($_POST['firstName']);
        }

        if (!empty($_POST['lastName'])) {
            $lastName = sanitize($_POST['lastName']);
        }

        if (!empty($_POST['username'])) {
            $username = sanitize($_POST['username']);
        }
        
        if (!empty($_POST['password'])) {
            $password = sanitize($_POST['password']);
            $hash = password_hash($password, PASSWORD_BCRYPT); // Creating hash for password user chose
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up</title>
    <link rel="icon" type="image/x-icon" href="/images/insiderit.ico">
    <?php include('style.php'); ?>
    <script defer src="dropdown.js"></script>
    <style>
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
    </style>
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

    <section class='login-signup-forms'>
        <h1>Sign Up</h1>
        <form action='<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>' method='POST'>
            <!-- First name form entry -->
            <label for='firstName'>First name: <br><input type='text' name='firstName' id='firstName' value='<?php if (!empty($firstName)) {echo $firstName;} ?>' required/></label> <br><br>

            <!-- Last name form entry -->
            <label for='lastName'>Last name: <br><input type='text' name='lastName' id='lastName' value='<?php if (!empty($lastName)) {echo $lastName;} ?>' required/></label> <br><br>

            <!-- Username form entry -->
            <label for='username'>Username: <br><input type='text' name='username' id='username' value='<?php if (!empty($username)) {echo $username;} ?>' required/></label> <br><br>
            
            <!-- Password form entry -->
            <label for='password'>Password: <br><input type='password' name='password' id='password' value='<?php if (!empty($password)) {echo $password;} ?>' required/></label> <br><br>

            <input type="submit" value="Sign Up" name="signupSubmit" id="signupSubmit" class="button"/>
        </form>
        
        <?php
            if (($_SERVER['REQUEST_METHOD'] == 'POST') && (isset($_POST['signupSubmit']))) {
                if (!empty($firstName)) {
                    if (strlen($firstName) > 100) {
                        $firstNameErr = true;
                        echo "<br><p style='color:red;'> * First name cannot exceed 100 characters.";
                    } else {
                        $firstNameErr = false;
                    }
                }

                if (!empty($lastName)) {
                    if (strlen($lastName) > 100) {
                        $lastNameErr = true;
                        echo "<br><p style='color:red;'> * Last name cannot exceed 100 characters.";
                    } else {
                        $lastNameErr = false;
                    }
                }

                if (!empty($username)) {
                    $user = "SELECT * FROM `users` WHERE username='$username'";
                    $userQuery = mysqli_query($conn, $user);
                    
                    if (mysqli_num_rows($userQuery) > 0) {
                        echo "<br><p style='color:red;'> * The username, " . $username . ", is being used. Please enter a unique username.</p>";
                        $usernameErr = true;
                    } else {
                        $usernameErr = false;

                        if (!preg_match("/[a-zA-Z0-9]{5,20}/", $username)) {
                            echo "<br><p style='color:red;'> * Username must be 5 to 20 characters in length and can only contain letters and numbers</p>";
                            $usernameErr = true;
                        } else {
                            $usernameErr = false;
                        }
                    }
                }

                if (!empty($password)) {
                    if (!preg_match("/^[a-zA-Z0-9!@]{8,}$/", $password)) {
                        echo "<br><p style='color:red;'> * Password must be at least 8 characters long and must contain at least 1 of the following special characters: ! @</p>";
                        $passwordErr = true;
                    } else if (!preg_match("/[0-9]{1,}/", $password)) {
                        echo "<br><p style='color:red;'> * Password must contain at least 1 number</p>";
                        $passwordErr = true;
                    } else if (!preg_match("/[A-Z]{1,}/", $password)) {
                        echo "<br><p style='color:red;'> * Password must contain at least 1 capital letter</p>";
                        $passwordErr = true;
                    } else if (!preg_match("/!{1,}/", $password) && !preg_match("/@{1,}/", $password)) {
                        echo "<br><p style='color:red;'> * Password must contain at least 1 of the following special characters: ! @</p>";
                        $passwordErr = true;
                    } else {
                        $passwordErr = false;
                    }
                }
            }
            ?>
        
            
        <?php
        if(!empty($firstName) && !empty($lastName) && !empty($username) && !empty($password) && isset($_POST['signupSubmit']) && ($firstNameErr == false) && ($lastNameErr == false) && ($usernameErr == false) && ($passwordErr == false)) {
            $register = "INSERT INTO `users` (firstName, lastName, username, password) VALUES ('$firstName', '$lastName', '$username', '$hash')";
            $registerQuery = mysqli_query($conn, $register);

            if($registerQuery) {
                echo "<br><p style='color: #085E55;'><strong>Thank you for signing up, " . $firstName . ". Welcome to Insider IT!</strong></p>";
                echo "<p>You can now <a href='login.php'>log in</a> to your new account.</p>";
            }
        } else {
            echo "<br><br><p>Are you already registered with us? <a href='login.php'>Log in.</a></p>";
        }
        ?>

        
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