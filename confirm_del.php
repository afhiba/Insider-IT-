<?php
    require('db_config.php');

    // Confirming Course Deletion
    if (($_SERVER['REQUEST_METHOD'] == 'POST') && (isset($_POST['confirmDelCourse']))) {
        $courseDetailsID = $_POST['courseDetailsID'];
        $planSemesterID = $_POST['planSemesterID'];

        if (($courseDetailsID == 30) || ($courseDetailsID == 31)) {
            $delCourse1 = "DELETE FROM `courses` WHERE planSemesterID=$planSemesterID AND courseDetailsID=30";
            $delCourse1Query = mysqli_query($conn, $delCourse1);

            $delCourse2 = "DELETE FROM `courses` WHERE planSemesterID=$planSemesterID AND courseDetailsID=31";
            $delCourse2Query = mysqli_query($conn, $delCourse2);

            if ($delCourse1Query && $delCourse2Query) {
                header("location:view_plan_semester.php");
            }
        } else {
            $course = "SELECT * FROM `courses` WHERE (planSemesterID=$planSemesterID AND courseDetailsID=$courseDetailsID)";
            $courseQuery = mysqli_query($conn, $course);
            $courseRow = mysqli_fetch_assoc($courseQuery);
            $courseID = $courseRow['courseID'];
            
            $delCourse = "DELETE FROM `courses` WHERE courseID=$courseID";
            $delCourseQuery = mysqli_query($conn, $delCourse);

            if ($delCourseQuery) {
                if ($_POST['undo'] == 1) {
                    header("location:add_course.php");
                } else {
                    header("location:view_plan_semester.php");
                }
            }
        }
    }

    // Confirming Course Planner Semester Deletion
    if (($_SERVER['REQUEST_METHOD'] == 'POST') && (isset($_POST['confirmDelPlanSemester']))) {

        $planSemesterID = $_POST['planSemesterID'];
        
        $delCourses = "DELETE FROM `courses` WHERE planSemesterID=$planSemesterID";
        $delCoursesQuery = mysqli_query($conn, $delCourses);

        $delPlanSemester = "DELETE FROM `plan_semesters` WHERE planSemesterID=$planSemesterID";
        $delPlanSemesterQuery = mysqli_query($conn, $delPlanSemester);

        if ($delCoursesQuery && $delPlanSemesterQuery) {
            header("location:view_plan.php");
        }
    }

    // Confirming Plan Deletion
    if (($_SERVER['REQUEST_METHOD'] == 'POST') && (isset($_POST['confirmDelPlan']))) {

        $planID = $_POST['planID'];
        $planSemesters = "SELECT * FROM `plan_semesters` WHERE planID=$planID";
        $planSemestersQuery = mysqli_query($conn, $planSemesters);

        $semesters = array();
        while ($planSemestersRow = mysqli_fetch_assoc($planSemestersQuery)) {
            array_push($semesters, $planSemestersRow['planSemesterID']);
        }
        
        foreach ($semesters as $i) {
            $delCourses = "DELETE FROM `courses` WHERE planSemesterID=$i";
            $delCoursesQuery = mysqli_query($conn, $delCourses);

            if ($delCoursesQuery) {
                echo "All courses in " . $i . " deleted!";
            } else {
                echo "Error occurred!";
            }

            $delSemesters = "DELETE FROM `plan_semesters` WHERE planSemesterID=$i";
            $delSemestersQuery = mysqli_query($conn, $delSemesters);

            if ($delSemestersQuery) {
                echo $i . " Semester deleted!";
            } else {
                echo "Error occurred!";
            }
        }

        $delPlan = "DELETE FROM `plans` WHERE planID=$planID";
        $delPlanQuery = mysqli_query($conn, $delPlan);

        if ($delPlanQuery) {
            header("location:my_plans.php");
        }
    }

    // Confirming Checklist Semester Deletion
    if (($_SERVER['REQUEST_METHOD'] == 'POST') && (isset($_POST['confirmDelChecklist']))) {
        $checklistSemesterID = $_POST['checklistSemesterID'];

        $delItems = "DELETE FROM `items` WHERE checklistSemesterID=$checklistSemesterID";
        $delItemsQuery = mysqli_query($conn, $delItems);
        
        $delChecklist = "DELETE FROM `checklist_semesters` WHERE checklistSemesterID=$checklistSemesterID";
        $delChecklistQuery = mysqli_query($conn, $delChecklist);

        if ($delItemsQuery && $delChecklistQuery) {
            header("location:my_checklists.php");
        }
    }
?>