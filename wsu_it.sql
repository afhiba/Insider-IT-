-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 14, 2025 at 12:33 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `wsu_it`
--

-- --------------------------------------------------------

--
-- Table structure for table `checklist_semesters`
--

CREATE TABLE `checklist_semesters` (
  `checklistSemesterID` int(11) NOT NULL,
  `userID` int(11) NOT NULL,
  `season` text NOT NULL,
  `year` int(11) NOT NULL,
  `willGraduate` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `checklist_semesters`
--

INSERT INTO `checklist_semesters` (`checklistSemesterID`, `userID`, `season`, `year`, `willGraduate`) VALUES
(50, 1, 'Fall', 2025, 0),
(51, 1, 'Winter', 2025, 0),
(52, 1, 'Spring/Summer', 2026, 0),
(53, 1, 'Winter', 2027, 0);

-- --------------------------------------------------------

--
-- Table structure for table `courses`
--

CREATE TABLE `courses` (
  `courseID` int(11) NOT NULL,
  `planSemesterID` int(11) NOT NULL,
  `courseDetailsID` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `course_details`
--

CREATE TABLE `course_details` (
  `courseDetailsID` int(11) NOT NULL,
  `subject` text NOT NULL,
  `courseNumber` varchar(4) NOT NULL,
  `courseName` varchar(1000) NOT NULL,
  `requirements` varchar(1000) NOT NULL,
  `credits` varchar(11) NOT NULL,
  `offeredIn` varchar(1000) NOT NULL,
  `attributes` varchar(1000) NOT NULL,
  `restrictions` varchar(1000) NOT NULL,
  `fees` varchar(1000) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `course_details`
--

INSERT INTO `course_details` (`courseDetailsID`, `subject`, `courseNumber`, `courseName`, `requirements`, `credits`, `offeredIn`, `attributes`, `restrictions`, `fees`) VALUES
(1, 'CSC', '1002', 'Personal Digital Security', '0', '3', 'Every term', 'None', '0', '0'),
(2, 'CSC', '3020', 'Java Programming', 'Prerequisites: (MAT 1800 or MAT 2010 or MAT 2020) and CSC 2110', '3', 'Every term', 'None', '0', '0'),
(3, 'MAT', '2010', 'Calculus I', 'Prerequisite: MAT 1800', '4', 'Every term', 'QE', '0', '0'),
(4, 'ET', '3850', 'Reliability and Engineering Statistics', 'Prerequisite: MAT 1800 or MAT 2010 or ET 3430', '3', 'Fall, Winter', 'None', '0', '0'),
(5, 'ENG', '3060', 'Technical Communication II: Presentations', 'Prerequisite: AFS 2390 or ENG 2390 or ENG 3010 or ENG 3020 or ENG 3050', '3', 'Every term', 'OC', '0', '0'),
(6, 'CSC', '1050', 'Introduction to C and Unix', 'Prerequisite: MAT 1800 or any course from MAT 2020 to MAT 6999', '2', 'Every term', 'None', '0', '$35.00 (Computer Science CMF)'),
(7, 'BE', '1600', 'Introduction to Programming and Computation: Python', 'Linked Section: BE 1600 Laboratory', '3', 'Fall, Winter', 'None', '0', '0'),
(8, 'CSC', '1100', 'Problem Solving and Programming', 'Prerequisites: BE 1600 and (MAT 1800 or any course from MAT 2010 to MAT 6999)\r\n<br>Linked Section: CSC 1100 Laboratory', '4', 'Every term', 'None', '0', '$35.00 (Computer Science CMF)'),
(9, 'CSC', '2110', 'Computer Science I', 'Prerequisites: CSC 1100 and MAT 2010\r\n<br>Linked Section: CSC 2110 Laboratory', '4', 'Every term', 'None', 'Must be a student in one of the following programs: Computer Technology, Computer Technology Honors, Computer Science, Computer Science Honors, Information Systems Technology, Information Technology, or Information Technology Honors', '$35.00 (Computer Science CMF)'),
(10, 'CSC', '3010', 'Ethics in Computer Science', 'Prerequisite: CSC 2110', '3', 'Every term', 'None', 'Must be a student in one of the following programs: Computer Science, Computer Science Honors, Information Technology, or Information Technology Honors', '0'),
(11, 'CSC', '3400', 'Human-Computer Interaction', 'Prerequisite: CSC 2110', '3', 'Intermittently', 'None', '0', '$10.00 (Computer Science CMF)'),
(12, 'CSC', '3750', 'Introduction to Web Technology', 'Prerequisite: CSC 1100', '3', 'Fall, Winter', 'None', '0', '0'),
(13, 'CSC', '4190', 'Computer Network Systems and Applications', 'Prerequisites: CSC 2110 and EET 2720', '3', 'Fall, Winter', 'None', 'Must be a student in one of the following programs: Information Technology or Information Technology Honors', '0'),
(14, 'CSC', '4310', 'IT Software Management', 'Prerequisite: CSC 2110', '3', 'Every term', 'None', '0', '0'),
(15, 'CSC', '4320', 'Systems Administration', 'Prerequisite: CSC 2110', '3', 'Every term', 'None', '0', '0'),
(16, 'CSC', '4330', 'Mobile Application Development', 'Prerequisites: CSC 2110 and CSC 3020', '3', 'Every term', 'None', '0', '0'),
(17, 'CSC', '5272', 'Principles of Cyber Security', 'Prerequisite: CSC 2200 or CSC 3020', '3', 'Every term', 'None', 'Class: Cannot be a freshman or sophomore student', '0'),
(18, 'CSC', '5290', 'Cyber Security Practice', 'Prerequisite: CSC 4190 or CSC 4420', '3', 'Every term', 'None', 'Override: Needs department approval', '0'),
(19, 'CSC', '5750', 'Principles of Web Technology', 'Prequisites: CSC 3750 and MAT 2010', '3', 'Fall, Winter', 'None', 'Class: Cannot be a freshman or sophomore student', '0'),
(20, 'EET', '2720', 'Microprocessor Fundamentals', 'Prerequisite: CSC 1050 or ET 2160', '3', 'Yearly', 'None', '0', '$25.00 (Electrical Engineering CMF)'),
(21, 'ET', '4999', 'Senior Design Project', 'Prerequisite: ENG 3050 (Note: ENG 3060 can also fulfill this requirement. However, the student must contact their advisor for an override.)', '3', 'Fall, Winter', 'WI', 'Class: Must be a senior student\r\n<br>Override: Department approval needed', '0'),
(22, 'ECO', '2010', 'Principles of Microeconomics', '0', '4', 'Every term', 'SI, SS', '0', '0'),
(23, 'ECO', '2020', 'Principles of Macroeconomics', '0', '4', 'Every term', 'SI, SS', '0', '0'),
(24, 'ACC', '3010', 'Introduction to Financial Accounting', 'Prerequisite: TIS 2300 (Note: ET 3850 can also fullfill this requirement. However, the student must contact their advisor for an override.)', '3', 'Every term', 'None', '0', '0'),
(25, 'MGT', '2530', 'Management of Organizational Behavior', 'Prerequisite: PSY 1010 or PSY 1020', '3', 'Every term', 'None', 'Override: Needs department approval', '0'),
(26, 'MKT', '2300', 'Marketing Management', 'Prerequisite: ECO 2010', '3', 'Every term', 'None', 'College: Must be a student in the School of Business (Note: The student can request an override to bypass this requirement.)', '0'),
(27, 'TIS', '3630', 'Business Information Systems', '0', '3', 'Every term', 'None', 'College: Must be a student in the School of Business (Note: The student can request an override to bypass this requirement.)', '0'),
(28, 'ENG', '3010', 'Intermediate Writing', 'Prerequisite: ENG 1020 or ENG 1050 (Unavailable) or any course that satisfies the BC competency', '3', 'Every term', 'IC (Before 2018), ICN (After 2018)', '0', '0'),
(29, 'ENG', '3050', 'Technical Communication I: Reports', 'Prerequisite: ENG 1020 or ENG 1050 (Unavailable) or any course that satisfies the BC competency', '3', 'Every term', 'IC (Before 2018), ICN (After 2018)', '0', '0'),
(30, 'TIS', '2300', 'Quantitative Methods I: Probability and Statistical Inference', 'Corequisite: TIS 1500', '3', 'Every term', 'QE', 'Override: Needs department approval', '0'),
(31, 'TIS', '1500', 'Business Tools and Applications', 'Corequisite: TIS 2300', '3', 'Every term', 'None', 'Override: Needs department approval', '0'),
(32, 'TIS', '4575', 'IT Security', 'Prerequisite: ISM 3630 (Unavailable) or TIS 3630', '3', 'Yearly', 'None', 'Level: Must be an undergraduate student\r\n<br>College: Must be a student in the School of Business (Note: The student can request an override to bypass this requirement.)\r\n<br>Class: Cannot be a freshman and sophomore student', '0'),
(33, 'TIS', '5530', 'Ethics in Information Technology', 'Prerequisite: ISM 3630 (Unavailable) or TIS 3630', '3', 'Yearly', 'None', 'Level: Must be an undergraduate student\r\n<br>College: Must be a student in the School of Business (Note: The student can request an override to bypass this requirement.)\r\n<br>Class: Cannot be a freshman and sophomore student', '0'),
(34, 'TIS', '5560', 'Survey of e-Commerce', 'Prerequisite: ISM 3630 (Unavailable) or TIS 3630', '3', 'Yearly', 'None', '<br>Level: Must be an undergraduate student\r\n<br>College: Must be a student in the School of Business (Note: The student can request an override to bypass this requirement.)\r\n<br>Class: Cannot be a freshman and sophomore student', '0'),
(35, 'TIS', '5570', 'Introduction to Business Analytics', 'Prerequisite: ISM 3630 (Unavailable) or TIS 3630', '3', 'Yearly', 'None', 'Level: Must be an undergraduate student\r\n<br>College: Must be a student in the School of Business (Note: The student can request an override to bypass this requirement.)\r\n<br>Class: Cannot be a freshman and sophomore student', '0'),
(36, 'TIS', '5580', 'Introduction to Data Visualization for Business', 'Prerequisite: ISM 3630 (Unavailable) or TIS 3630', '3', 'Intermittently', 'None', 'Level: Must be an undergraduate student\r\n<br>College: Must be a student in the School of Business (Note: The student can request an override to bypass this requirement.)', '0'),
(37, 'TIS', '5670', 'Special Topics in Information Systems', 'Prerequisite: ISM 3630 (Unavailable) or TIS 3630', '3', 'Intermittently', 'None', 'Level: Must be an undergraduate student\r\n<br>College: Must be a student in the School of Business (Note: The student can request an override to bypass this requirement.)\r\n<br>Class: Cannot be a freshman and sophomore student', '0'),
(38, 'TIS', '5705', 'Inbound Information Technology', 'Prerequisite: ISM 3630 (Unavailable) or TIS 3630', '3', 'Yearly', 'None', 'Level: Must be an undergraduate student\r\n<br>College: Must be a student in the School of Business (Note: The student can request an override to bypass this requirement.)', '$50.00'),
(39, 'TIS', '5820', 'Systems Analysis and Design', 'Prerequisite: ISM 3630 (Unavailable) or TIS 3630', '3', 'Every term', 'None', 'Level: Must be an undergraduate student\r\n<br>College: Must be a student in the School of Business (Note: The student can request an override to bypass this requirement.)\r\n<br>Class: Cannot be a freshman and sophomore student', '0'),
(40, 'TIS', '5860', 'Data Communications and Networks', 'Prerequisite: ISM 3630 (Unavailable) or TIS 3630', '3', 'Yearly', 'None', 'Level: Must be an undergraduate student\r\n<br>College: Must be a student in the School of Business (Note: The student can request an override to bypass this requirement.)\r\n<br>Class: Cannot be a freshman and sophomore student', '$13.00 (Information Systems Management CMF)'),
(41, 'TIS', '5890', 'Internship in Information Systems', 'GPA: 3.0\r\n<br>Prerequisite: ISM 3630 (Unavailable) or TIS 3630', '3', 'Every term', 'None', 'Level: Must be an undergraduate student\r\n<br>College: Must be a student in the School of Business (Note: The student can request an override to bypass this requirement.)\r\n<br>Class: Cannot be a freshman and sophomore student\r\n<br>Override: Needs department approval', '0'),
(42, 'TIS', '5900', 'Project Management', 'GPA: 2.5\r\n<br>Prerequisite: ISM 3630 (Unavailable) or TIS 3630', '3', 'Yearly', 'None', 'Level: Must be an undergraduate student\r\n<br>College: Must be a student in the School of Business (Note: The student can request an override to bypass this requirement.)\r\n<br>Class: Cannot be a freshman and sophomore student', '0'),
(43, 'TIS', '5992', 'Database Systems', 'Prerequisite: ISM 3630 (Unavailable) or TIS 3630', '3', 'Yearly', 'None', 'Level: Must be an undergraduate student\r\n<br>College: Must be a student in the School of Business (Note: The student can request an override to bypass this requirement.)\r\n<br>Class: Cannot be a freshman and sophomore student', '0'),
(44, 'TIS', '5994', 'Software Tools for Business Applications', 'Prerequisite: ISM 3630 (Unavailable) or TIS 3630', '3', 'Yearly', 'None', 'Level: Must be an undergraduate student\r\n<br>College: Must be a student in the School of Business (Note: The student can request an override to bypass this requirement.)', '0'),
(45, 'TIS', '6997', 'Information Systems Policy and Management', 'Prerequisite: ISM 3630 (Unavailable) or TIS 3630', '3', 'Yearly', 'None', 'Level: Must be an undergraduate student\r\n<br>College: Must be a student in the School of Business (Note: The student can request an override to bypass this requirement.)\r\n<br>Class: Cannot be a freshman and sophomore student\r\n<br>Override: Needs department approval', '0'),
(47, 'MAT', '1800', 'Elementary Functions', 'Prerequisite: MAT 1070', '4', 'Every term', 'QE', '0', '0'),
(48, 'ET', '3430', 'Applied Differential and Integral Calculus', 'Prerequisite: MAT 1800', '4', 'Every term', 'None', '0', '0'),
(49, 'AFS', '2390', 'Introduction to African-American Literature: Writing about Texts', 'Prerequisite: ENG 1010 or ENG 1020 or ENG 1050 (Unavailable) or any course that satisfies the BC competency', '3', 'Every term', 'DEI, IC (Before 2018), ICN (After 2018)', '0', '0'),
(50, 'ENG', '1010', 'Basic Writing', '0', '3', 'Every term', 'None', '0', '0'),
(51, 'ENG', '1020', 'Introductory College Writing', '0', '3', 'Every term', 'BC', '0', '0'),
(52, 'ENG', '2390', 'Introduction to African-American Literature: Writing about Texts', 'Prerequisite: ENG 1020 or ENG 1050 (Unavailable) or any course that satisfies the BC competency', '3', 'Every term', 'DEI, IC (Before 2018), ICN (After 2018)', '0', '0'),
(53, 'ENG', '3020', 'Writing and Community', 'Prerequisite: ENG 1020 or ENG 1050 (Unavailable) or any course that satisfies the BC competency', '3', 'Fall, Winter', 'IC (Before 2018), ICN (After 2018)', 'Level: Must be an undergraduate student', '0'),
(54, 'ET', '2160', 'Computer Applications for Engineering Technology', 'Prerequisite: EET 2000', '2', 'Fall', 'None', 'Level: Must be an undergraduate student', '0'),
(55, 'EET', '2000', 'Electrical Principles', 'Prerequisite: MAT 1800', '3', 'Yearly', 'None', '0', '0'),
(56, 'PSY', '1010', 'Introductory Psychology', 'Linked Section: PSY 1010 Laboratory', '4', 'Every term', 'LS, NSI', '0', '0'),
(57, 'PSY', '1020', 'Elements of Psychology', '0', '3', 'Every term', 'LS, NSI', '0', '0'),
(59, 'MAT', '1070', 'College Algebra', 'Prerequisite: MAT 0993', '5', 'Every term', 'QE', '0', '0'),
(60, 'MAT', '0993', 'Beginning Algebra', '0', '3 or 5', 'Every term', 'None', '0', '0'),
(61, 'MAT', '2020', 'Calculus II', 'Prerequisite: MAT 2010', '4', 'Every term', 'QE', '0', '0'),
(62, 'CSC', '2200', 'Computer Science II', 'Prerequisites: CSC 1500 and CSC 2110 and MAT 2010 and BE 1200\r\n<br>Linked Section: CSC 2200 Laboratory', '4', 'Every term', 'None', '0', '$35.00 (Computer Science CMF)'),
(63, 'CSC', '1500', 'Fundamental Structures in Computer Science', 'Prerequisites: CSC 1100 and MAT 2010\r\n<br>Linked Section: CSC 1500 Laboratory', '4', 'Every term', 'None', 'Must be a student within one of the following programs: Computer Technology, Computer Technology Honors, Computer Science, Computer Science Honors, Information Systems Technology, or Information Technology', '$35.00 (Computer Science CMF)'),
(64, 'BE', '1200', 'Basic Engineering I: Design in Engineering', 'Prerequisite: MAT 1050 (Unavailable), MAT 1070, MAT 1800, MAT 2010, MAT 2020, or MAT 2030', '3', 'Fall, Winter', 'None', '0', '$50.00 (Basic Engineering CMF)'),
(65, 'MAT', '2030', 'Calculus III', 'Prerequisite: MAT 2020', '4', 'Every term', 'None', '0', '0'),
(66, 'CSC', '4420', 'Computer Operating Systems', 'Prerequisites: CSC 2200 and CSC 3100\r\n<br>Linked Section: CSC 4420 Laboratory', '4', 'Every term', 'None', '0', '$35.00 (Computer Science CMF)'),
(67, 'CSC', '3100', 'Computer Architecture and Organization', 'Prerequisites: CSC 2200 and MAT 2010\r\n<br>Linked Section: CSC 3100 Laboratory', '4', 'Every term', 'None', '0', '$35.00 (Computer Science CMF)');

-- (Wayne State University, n.d.-c, pp. 388–824)

-- --------------------------------------------------------

--
-- Table structure for table `items`
--

CREATE TABLE `items` (
  `itemID` int(11) NOT NULL,
  `checklistSemesterID` int(11) NOT NULL,
  `itemDetailsID` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `item_details`
--

CREATE TABLE `item_details` (
  `itemDetailsID` int(11) NOT NULL,
  `title` varchar(2000) NOT NULL,
  `description` varchar(2000) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `item_details`
--

INSERT INTO `item_details` (`itemDetailsID`, `title`, `description`) VALUES
(1, 'Graduation', 'Apply for graduation before the end of your fifth week of classes.'), -- (Wayne State University, n.d.-a)
(2, 'Advising', 'Meet with your assigned advisor at least once.'),
(3, 'Course Participation', 'Ensure course participation is confirmed for all courses.'),
(4, 'Course Materials', 'Obtain any necessary course materials after consulting with your instructors.'),
(5, 'Federal Student Loans', 'If needed, accept federal student loans before the university’s deadline.'),
(6, 'Financial Aid Requirements', 'Review Financial Aid Portal for any unfulfilled student requirements.'),
(7, 'Next Semester’s Schedule', 'Plan your courses for next semester.'),
(8, 'Override Forms', 'If applicable, complete override forms for next semester’s courses.'),
(9, 'Registration', 'Register for next semester’s classes before the deadline.'),
(10, 'FAFSA Form', 'Submit the FAFSA form for the next academic year before the university’s deadline.'),
(11, 'Internal Scholarships', 'Apply for internal scholarships before the university’s deadline.'),
(12, 'Additional Scholarships', 'Review ScholarshipUniverse for additional scholarships.');

-- (Wayne State University, n.d.-b)

-- --------------------------------------------------------

--
-- Table structure for table `plans`
--

CREATE TABLE `plans` (
  `planID` int(11) NOT NULL,
  `userID` int(11) NOT NULL,
  `planName` varchar(100) NOT NULL,
  `description` varchar(2000) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `plans`
--

INSERT INTO `plans` (`planID`, `userID`, `planName`, `description`) VALUES
(18, 2, 'Testing', 'Hello'),
(30, 1, '1', ''),
(31, 1, '2', ''),
(32, 1, '3', ''),
(34, 1, '4', '');

-- --------------------------------------------------------

--
-- Table structure for table `plan_semesters`
--

CREATE TABLE `plan_semesters` (
  `planSemesterID` int(11) NOT NULL,
  `planID` int(11) NOT NULL,
  `season` text NOT NULL,
  `year` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `plan_semesters`
--

INSERT INTO `plan_semesters` (`planSemesterID`, `planID`, `season`, `year`) VALUES
(65, 18, 'Spring/Summer', 2025),
(81, 30, 'Winter', 2025);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `userID` int(11) NOT NULL,
  `firstName` varchar(100) NOT NULL,
  `lastName` varchar(100) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`userID`, `firstName`, `lastName`, `username`, `password`) VALUES
(1, 'first', 'last', 'user1', '$2y$10$jvzaPMrCAtnxiZSrB6C.YeR5WiLZ7sPOX2Xph.zRvbp5WJpkFK7zu'),
(2, 'test2', 'test2', 'user2', '$2y$10$QLKlI1FVi9FPTjCU/fhBHe/M9QbvYKP3JkJGeGPH4Ht/ftmGVoDVK'),
(3, 'test', 'test', 'testing', '$2y$10$vEyvHdJ2yvYfW6AYoviwPOTj9vOd708ZQOXe5.dCnZqfeTLlG7en6');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `checklist_semesters`
--
ALTER TABLE `checklist_semesters`
  ADD PRIMARY KEY (`checklistSemesterID`),
  ADD KEY `userID` (`userID`);

--
-- Indexes for table `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`courseID`),
  ADD KEY `courseDetailsID` (`courseDetailsID`),
  ADD KEY `planSemesterID` (`planSemesterID`) USING BTREE;

--
-- Indexes for table `course_details`
--
ALTER TABLE `course_details`
  ADD PRIMARY KEY (`courseDetailsID`);

--
-- Indexes for table `items`
--
ALTER TABLE `items`
  ADD PRIMARY KEY (`itemID`),
  ADD KEY `checklistSemesterID` (`checklistSemesterID`),
  ADD KEY `itemDetailsID` (`itemDetailsID`);

--
-- Indexes for table `item_details`
--
ALTER TABLE `item_details`
  ADD PRIMARY KEY (`itemDetailsID`);

--
-- Indexes for table `plans`
--
ALTER TABLE `plans`
  ADD PRIMARY KEY (`planID`),
  ADD KEY `userID` (`userID`);

--
-- Indexes for table `plan_semesters`
--
ALTER TABLE `plan_semesters`
  ADD PRIMARY KEY (`planSemesterID`) USING BTREE,
  ADD KEY `planID` (`planID`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`userID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `checklist_semesters`
--
ALTER TABLE `checklist_semesters`
  MODIFY `checklistSemesterID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=54;

--
-- AUTO_INCREMENT for table `courses`
--
ALTER TABLE `courses`
  MODIFY `courseID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=459;

--
-- AUTO_INCREMENT for table `course_details`
--
ALTER TABLE `course_details`
  MODIFY `courseDetailsID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=68;

--
-- AUTO_INCREMENT for table `items`
--
ALTER TABLE `items`
  MODIFY `itemID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=132;

--
-- AUTO_INCREMENT for table `item_details`
--
ALTER TABLE `item_details`
  MODIFY `itemDetailsID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `plans`
--
ALTER TABLE `plans`
  MODIFY `planID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT for table `plan_semesters`
--
ALTER TABLE `plan_semesters`
  MODIFY `planSemesterID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=89;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `userID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `checklist_semesters`
--
ALTER TABLE `checklist_semesters`
  ADD CONSTRAINT `checklist_semesters_ibfk_1` FOREIGN KEY (`userID`) REFERENCES `users` (`userID`);

--
-- Constraints for table `courses`
--
ALTER TABLE `courses`
  ADD CONSTRAINT `courses_ibfk_1` FOREIGN KEY (`planSemesterID`) REFERENCES `plan_semesters` (`planSemesterID`),
  ADD CONSTRAINT `courses_ibfk_2` FOREIGN KEY (`courseDetailsID`) REFERENCES `course_details` (`courseDetailsID`);

--
-- Constraints for table `items`
--
ALTER TABLE `items`
  ADD CONSTRAINT `items_ibfk_1` FOREIGN KEY (`checklistSemesterID`) REFERENCES `checklist_semesters` (`checklistSemesterID`),
  ADD CONSTRAINT `items_ibfk_2` FOREIGN KEY (`itemDetailsID`) REFERENCES `item_details` (`itemDetailsID`);

--
-- Constraints for table `plans`
--
ALTER TABLE `plans`
  ADD CONSTRAINT `plans_ibfk_1` FOREIGN KEY (`userID`) REFERENCES `users` (`userID`);

--
-- Constraints for table `plan_semesters`
--
ALTER TABLE `plan_semesters`
  ADD CONSTRAINT `plan_semesters_ibfk_1` FOREIGN KEY (`planID`) REFERENCES `plans` (`planID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;


/*
  References:

  Wayne State University. (n.d.-a). Apply for Degree. https://wayne.edu/registrar/graduation

  Wayne State University. (n.d.-b). Semester timelines. https://wayne.edu/onestop/when-do-i

  Wayne State University. (n.d.-c). Undergraduate Bulletin 2024-2025. https://bulletins.wayne.edu/pdf/2024-25Undergrad.pdf


*/