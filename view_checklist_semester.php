<?php
    require('db_config.php');
    session_start();
    $userID = $_SESSION['userID'];
    $checklistSemesterID = "";
    
    if (($_SERVER['REQUEST_METHOD'] == 'POST') && (isset($_POST['viewChecklist']))) {
        $_SESSION['checklistSemesterID'] = $_POST['viewChecklistSemesterID'];
        $checklistSemesterID = $_SESSION['checklistSemesterID'];
    }

    $checklistSemesterID = $_SESSION['checklistSemesterID'];
    $percentComplete = 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Semester From Your Checklists</title>
    <link rel="icon" type="image/x-icon" href="/images/insiderit.ico">
    <link rel='stylesheet' href='style.css'>
    <style>
        #progress-bar-background {
            background-color: gray;
            width: 100%;
            margin-bottom: 20px;
            border-radius: 20px;
        }

        #progress-bar {
            background-color: #085E55;
            color: white;
            text-align: center;
            border-radius: 20px;
        }

        #checklist-container {
            justify-self: center;
            text-align: left;
            line-height: 2;
            background-color: #f9f9f9;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 5px 10px rgba(0, 0, 0, 0.5); 
        }

        h1 {
            font-size: 2rem;
        }

        h2 {
            justify-self: center;
        }

        .checklist-button {
            padding: 10px 20px;
            background-color: #085E55;
            color: white;
            text-decoration: none;
            border-radius: 20px;
            font-size: 1.1rem;
            transition: background-color 0.3s ease;
            cursor: pointer;
            border: none;
        }

        .checklist-button:hover {
            background-color: #ECE057;
            color: black;
        }

        .form-buttons {
            width: 100%;
            justify-self: center;
        }

        #back-button {
            text-align: left;
            position: absolute;
            margin-top: 10px;
        }

        #saveChecklist {
            text-align: right;
        }

        #checklist-heading {
            justify-self: center;
            margin-bottom: 30px;
            text-align: center;
            background-color: #f1f1f1;
            width: 100%;
        }
    </style>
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

    <?php
        if (isset($userID)) {
            $items = "SELECT * FROM `item_details`";
            $itemsQuery = mysqli_query($conn, $items);

            $userItems = "SELECT * FROM `items` WHERE checklistSemesterID=$checklistSemesterID";
            $userItemsQuery = mysqli_query($conn, $userItems);

            $graduate = "SELECT * FROM `checklist_semesters` WHERE checklistSemesterID=$checklistSemesterID";
            $graduateQuery = mysqli_query($conn, $graduate);
            $graduateRow = mysqli_fetch_assoc($graduateQuery);

            echo "<section id='checklist-heading'>";
            echo "<h1 style='justify-self: center;'>Checklist for " . $graduateRow['season'] . " " . $graduateRow['year'] . "</h1>";
            echo "<p style='justify-self: center;'>To use your checklist, select each item that you have completed. 
            Then, select <strong>Save</strong> to keep your changes.</p></section>";

            if ($graduateRow['willGraduate'] == 0) {
                $percentComplete = round((mysqli_num_rows($userItemsQuery) / 11) * 100);
            } else if ($graduateRow['willGraduate'] == 1) {
                $percentComplete = round((mysqli_num_rows($userItemsQuery) / 6) * 100);
            }
    ?>
        <section id='checklist-container'>
            <h2>My Progress:</h2>
            <div id='progress-bar-background'>
                <div id='progress-bar' style="width: <?php echo $percentComplete . "%"; ?>; <?php if ($percentComplete == 0) {echo "margin-left: 10px;";} ?>">
                    <p><strong><?php echo $percentComplete . "%"; ?></strong></p>
                </div>
            </div>

            <form action='add_item.php' method='POST'>
            <!-- If user already had a form that they checked items off of, pull this from database and have them as "checked" automatically when the user views this checklist -->
            <?php
                while ($itemsRow = mysqli_fetch_assoc($itemsQuery)) {
                    $nameID = "item" . $itemsRow['itemDetailsID'];
                    $itemDetailsID = $itemsRow['itemDetailsID'];
                    $title = $itemsRow['title'];
                    $description = $itemsRow['description'];

                    //if not graduating this semester:
                    if (($graduateRow['willGraduate'] == 0) && ($itemDetailsID != 1)) {
                        echo "<input type='checkbox' name='$nameID' id='$nameID' value='$itemDetailsID'";

                        $userItemsRow = mysqli_fetch_assoc($userItemsQuery);
                        $exists = "SELECT * FROM `items` WHERE (checklistSemesterID=$checklistSemesterID AND itemDetailsID=$itemDetailsID)";
                        $existsQuery = mysqli_query($conn, $exists);
                    
                        if (mysqli_num_rows($existsQuery) == 1) {
                            echo "checked";
                        }

                        echo "/>";
                        echo "<label for='$nameID'>  <strong>$title:</strong> $description</label><br>";
                    } else if (($graduateRow['willGraduate'] == 1) && ($itemDetailsID != 7) && ($itemDetailsID != 8) && ($itemDetailsID != 9) && ($itemDetailsID != 10) && ($itemDetailsID != 11) && ($itemDetailsID != 12)) {
                        echo "<input type='checkbox' name='$nameID' id='$nameID' value='$itemDetailsID'";

                        $userItemsRow = mysqli_fetch_assoc($userItemsQuery);
                        $exists = "SELECT * FROM `items` WHERE (checklistSemesterID=$checklistSemesterID AND itemDetailsID=$itemDetailsID)";
                        $existsQuery = mysqli_query($conn, $exists);
                    
                        if (mysqli_num_rows($existsQuery) == 1) {
                            echo "checked";
                            echo "style='text-decoration: line-through;'";
                        }

                        echo "/>";
                        echo "<label for='$nameID'>  <strong>$title:</strong> $description</label><br>";
                    }                    
                }
            ?>
                <br>
                <div class='form-buttons'>
                    <p id='back-button'><a href='my_checklists.php' class='checklist-button'>Back</a></p>
                    <p id='saveChecklist'><input type='submit' value='Save' name='saveChecklist' class='checklist-button'/></p>
                </div>
            </form>
            </section>
    <?php
        } else {
            header("location:signup.php");
        }
    ?>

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