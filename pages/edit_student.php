<?php

session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

require_once "../config/database.php";


/*
|--------------------------------------------------------------------------
| CHECK STUDENT ID
|--------------------------------------------------------------------------
*/

if (!isset($_GET["id"]) || !is_numeric($_GET["id"])) {
    header("Location: students.php");
    exit();
}

$student_id = (int) $_GET["id"];


/*
|--------------------------------------------------------------------------
| FETCH STUDENT
|--------------------------------------------------------------------------
*/

$stmt = $conn->prepare(
    "SELECT id, admission_no, full_name, email, phone
     FROM students
     WHERE id = ?"
);

$stmt->bind_param("i", $student_id);

$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header("Location: students.php");
    exit();
}

$student = $result->fetch_assoc();

$stmt->close();


/*
|--------------------------------------------------------------------------
| FORM VALUES
|--------------------------------------------------------------------------
*/

$admission_no = $student["admission_no"];
$full_name    = $student["full_name"];
$email        = $student["email"];
$phone        = $student["phone"];

$error = "";


/*
|--------------------------------------------------------------------------
| UPDATE STUDENT
|--------------------------------------------------------------------------
*/

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $admission_no = trim($_POST["admission_no"] ?? "");
    $full_name    = trim($_POST["full_name"] ?? "");
    $email        = trim($_POST["email"] ?? "");
    $phone        = trim($_POST["phone"] ?? "");


    /*
    |--------------------------------------------
    | VALIDATION
    |--------------------------------------------
    */

    if (
        $admission_no === "" ||
        $full_name === "" ||
        $email === "" ||
        $phone === ""
    ) {

        $error = "Please fill in all fields.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = "Please enter a valid email address.";

    } else {

        /*
        |--------------------------------------------
        | CHECK DUPLICATE ADMISSION NUMBER
        |--------------------------------------------
        */

        $check = $conn->prepare(
            "SELECT id
             FROM students
             WHERE admission_no = ?
             AND id != ?"
        );

        $check->bind_param(
            "si",
            $admission_no,
            $student_id
        );

        $check->execute();

        $duplicate = $check->get_result();

        if ($duplicate->num_rows > 0) {

            $error = "That admission number already belongs to another student.";

        }

        $check->close();


        /*
        |--------------------------------------------
        | UPDATE DATABASE
        |--------------------------------------------
        */

        if ($error === "") {

            $update = $conn->prepare(
                "UPDATE students
                 SET admission_no = ?,
                     full_name = ?,
                     email = ?,
                     phone = ?
                 WHERE id = ?"
            );

            $update->bind_param(
                "ssssi",
                $admission_no,
                $full_name,
                $email,
                $phone,
                $student_id
            );

            if ($update->execute()) {

                $update->close();

                header(
                    "Location: students.php?updated=1"
                );

                exit();

            } else {

                $error = "Unable to update the student. Please try again.";

            }

            $update->close();
        }
    }
}


/*
|--------------------------------------------------------------------------
| USER INITIAL
|--------------------------------------------------------------------------
*/

$full_name_session =
    $_SESSION["full_name"] ?? "Administrator";

$initial = strtoupper(
    substr(trim($full_name_session), 0, 1)
);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Edit Student | StudentHub</title>

    <link rel="stylesheet"
          href="../css/style.css">

</head>


<body>

<div class="app">


    <!-- =====================================================
         SIDEBAR
    ====================================================== -->

    <aside class="sidebar">

        <div class="logo">

            <div class="logo-icon">
                🎓
            </div>

            <span>
                StudentHub
            </span>

        </div>


        <nav class="nav">

            <div class="nav-title">
                MAIN MENU
            </div>


            <a href="dashboard.php"
               class="nav-link">

                📊

                <span>
                    Dashboard
                </span>

            </a>


            <a href="students.php"
               class="nav-link active">

                👥

                <span>
                    Students
                </span>

            </a>


            <a href="courses.php"
               class="nav-link">

                📚

                <span>
                    Courses
                </span>

            </a>


            <div class="nav-title"
                 style="margin-top:25px;">

                MANAGEMENT

            </div>


            <a href="add_student.php"
               class="nav-link">

                ➕

                <span>
                    Add Student
                </span>

            </a>


            <a href="add_course.php"
               class="nav-link">

                ➕

                <span>
                    Add Course
                </span>

            </a>

        </nav>


        <div class="sidebar-bottom">

            <a href="logout.php"
               class="logout-link">

                🚪

                <span>
                    Logout
                </span>

            </a>

        </div>

    </aside>



    <!-- =====================================================
         MAIN
    ====================================================== -->

    <main class="main">


        <!-- TOPBAR -->

        <header class="topbar">

            <div>

                <strong>
                    Edit Student
                </strong>

            </div>


            <div class="topbar-right">


                <button type="button"
                        id="themeToggle"
                        class="theme-toggle"
                        title="Switch to dark mode">

                    🌙

                </button>


                <div class="user-profile">

                    <div class="avatar">

                        <?php
                        echo htmlspecialchars($initial);
                        ?>

                    </div>


                    <div class="user-info">

                        <strong>

                            <?php
                            echo htmlspecialchars(
                                $full_name_session
                            );
                            ?>

                        </strong>


                        <span>
                            Administrator
                        </span>

                    </div>

                </div>

            </div>

        </header>



        <!-- CONTENT -->

        <section class="page-content">


            <div class="page-header">

                <div>

                    <h1>
                        Edit Student
                    </h1>

                    <p>
                        Update the student's information below.
                    </p>

                </div>


                <a href="students.php"
                   class="btn btn-secondary">

                    ← Back to Students

                </a>

            </div>



            <!-- ERROR -->

            <?php if ($error !== ""): ?>

                <div class="alert alert-danger">

                    <?php
                    echo htmlspecialchars($error);
                    ?>

                </div>

            <?php endif; ?>



            <!-- FORM -->

            <div class="form-card">

                <div class="form-card-header">

                    <div>

                        <h2>
                            Student Information
                        </h2>

                        <p>
                            Update the student's details.
                        </p>

                    </div>

                </div>


                <div class="form-card-body">

                    <form method="POST"
                          action="">


                        <!-- ADMISSION NUMBER -->

                        <div class="form-group">

                            <label for="admission_no">
                                Admission Number
                            </label>

                            <input
                                type="text"
                                id="admission_no"
                                name="admission_no"
                                value="<?php echo htmlspecialchars($admission_no); ?>"
                                required
                            >

                        </div>



                        <!-- FULL NAME -->

                        <div class="form-group">

                            <label for="full_name">
                                Full Name
                            </label>

                            <input
                                type="text"
                                id="full_name"
                                name="full_name"
                                value="<?php echo htmlspecialchars($full_name); ?>"
                                required
                            >

                        </div>



                        <!-- EMAIL -->

                        <div class="form-group">

                            <label for="email">
                                Email Address
                            </label>

                            <input
                                type="email"
                                id="email"
                                name="email"
                                value="<?php echo htmlspecialchars($email); ?>"
                                required
                            >

                        </div>



                        <!-- PHONE -->

                        <div class="form-group">

                            <label for="phone">
                                Phone Number
                            </label>

                            <input
                                type="text"
                                id="phone"
                                name="phone"
                                value="<?php echo htmlspecialchars($phone); ?>"
                                required
                            >

                        </div>



                        <!-- BUTTONS -->

                        <div class="form-actions">

                            <a href="students.php"
                               class="btn btn-secondary">

                                Cancel

                            </a>


                            <button type="submit"
                                    class="btn btn-primary">

                                ✓ Update Student

                            </button>

                        </div>


                    </form>

                </div>

            </div>

        </section>

    </main>

</div>


<script src="../js/theme.js"></script>

</body>

</html>