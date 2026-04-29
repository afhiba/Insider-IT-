<?php
    require('db_config.php');
    session_start();
    $userID = $_SESSION['userID'];
    $checklistSemesterID = $_SESSION['checklistSemesterID'];

    $items = "SELECT * FROM `item_details`";
    $itemsQuery = mysqli_query($conn, $items);


    if (isset($_POST['saveChecklist'])) {
        $checkedItems = array();
        $uncheckedItems = array();
        for ($rows = 1; $rows <= mysqli_num_rows($itemsQuery); $rows++) {
            $nameID = "item" . $rows;
            if (isset($_POST[$nameID])) {
                // Put all checked items in a list
                array_push($checkedItems, $rows);
            } else {
                // Put all unchecked items in a list
                array_push($uncheckedItems, $rows);
            }
        }

        // If an item is unchecked and the item is already in the table, remove it
        if (!empty($uncheckedItems)) {
            foreach ($uncheckedItems as $arrayItem) {
                $missingValue = "SELECT * FROM `items` WHERE itemDetailsID=$arrayItem";
                $missingValueQuery = mysqli_query($conn, $missingValue);
                $missingValueRow = mysqli_fetch_assoc($missingValueQuery);

                if (mysqli_num_rows($missingValueQuery) != 0) {
                    $uncheck = "DELETE FROM `items` WHERE itemDetailsID=$arrayItem";
                    $uncheckQuery = mysqli_query($conn, $uncheck);
                    
                    if ($uncheckQuery) {
                        header('location:view_checklist_semester.php');
                    }
                }
            }
        }

        // For all items in list, add item to "items" table
        foreach ($checkedItems as $arrayItem) {
            $userItems = "SELECT * FROM `items` WHERE (checklistSemesterID=$checklistSemesterID AND itemDetailsID=$arrayItem)";
            $userItemsQuery = mysqli_query($conn, $userItems);

            if (mysqli_num_rows($userItemsQuery) == 0) {
                $addItem = "INSERT INTO `items` (checklistSemesterID, itemDetailsID) VALUES ('$checklistSemesterID', '$arrayItem')";
                $addItemQuery = mysqli_query($conn, $addItem);

                if ($addItemQuery) {
                    header('location:view_checklist_semester.php');
                } else {
                    echo 'Error occurred!';
                }
            } else {
                header('location:view_checklist_semester.php');
            }
        }
    }
?>