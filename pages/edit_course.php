<?php

session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

require_once "../config/database.php";


/*
|--------------------------------------------------------------------------
| CHECK COURSE ID
|--------------------------------------------------------------------------
*/

if (!isset($_GET["id"]) || !is_numeric($_GET["id"])) {
    header("Location: courses.php");
    exit();
}

$course_id = (int) $_GET["id"];


/*
|--------------------------------------------------------------------------
| FETCH COURSE
|--------------------------------------------------------------------------
*/

$stmt = $conn->prepare(
    "SELECT id, course_code, course_name, description
     FROM courses
     WHERE id = ?"
);

$stmt->bind_param("i", $course_id);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows === 0) {
    $stmt->close();
    header("Location: courses.php");
    exit();
}

$course = $result->fetch_assoc();

$stmt->close();


/*
|--------------------------------------------------------------------------
| FORM VALUES
|--------------------------------------------------------------------------
*/

$course_code = $course["course_code"];
$course_name = $course["course_name"];
$description = $course["description"];

$error = "";


/*
|--------------------------------------------------------------------------
| UPDATE COURSE
|--------------------------------------------------------------------------
*/

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $course_code = trim($_POST["course_code"] ?? "");
    $course_name = trim($_POST["course_name"] ?? "");
    $description = trim($_POST["description"] ?? "");


    /*
    |--------------------------------------------
    | VALIDATION
    |--------------------------------------------
    */

    if ($course_code === "" || $course_name === "") {

        $error = "Course code and course name are required.";

    } else {

        /*
        |--------------------------------------------
        | CHECK DUPLICATE COURSE CODE
        |--------------------------------------------
        */

        $check = $conn->prepare(
            "SELECT id
             FROM courses
             WHERE course_code = ?
             AND id != ?"
        );

        $check->bind_param(
            "si",
            $course_code,
            $course_id
        );

        $check->execute();

        $duplicate = $check->get_result();

        if ($duplicate->num_rows > 0) {

            $error = "That course code already exists.";

        }

        $check->close();


        /*
        |--------------------------------------------
        | UPDATE DATABASE
        |--------------------------------------------
        */

        if ($error === "") {

            $update = $conn->prepare(
                "UPDATE courses
                 SET course_code = ?,
                     course_name = ?,
                     description = ?
                 WHERE id = ?"
            );

            $update->bind_param(
                "sssi",
                $course_code,
                $course_name,
                $description,
                $course_id
            );


            if ($update->execute()) {

                $update->close();

                header(
                    "Location: courses.php?updated=1"
                );

                exit();

            } else {

                $error =
                    "Unable to update the course. Please try again.";

            }

            $update->close();
        }
    }
}


/*
|--------------------------------------------------------------------------
| USER INFORMATION
|--------------------------------------------------------------------------
*/

$session_name =
    $_SESSION["full_name"] ?? "Administrator";

$initial = strtoupper(
    substr(trim($session_name), 0, 1)
);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Edit Course | StudentHub</title>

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
               class="nav-link">

                👥

                <span>
                    Students
                </span>

            </a>


            <a href="courses.php"
               class="nav-link active">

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
                    Edit Course
                </strong>

            </div>


            <div class="topbar-right">


                <!-- THEME -->

                <button type="button"
                        id="themeToggle"
                        class="theme-toggle"
                        title="Switch to dark mode">

                    🌙

                </button>


                <!-- USER -->

                <div class="user-profile">

                    <div class="avatar">

                        <?php
                        echo htmlspecialchars($initial);
                        ?>

                    </div>


                    <div class="user-info">

                        <strong>

                            <?php
                            echo htmlspecialchars($session_name);
                            ?>

                        </strong>


                        <span>
                            Administrator
                        </span>

                    </div>

                </div>

            </div>

        </header>



        <!-- =====================================================
             PAGE CONTENT
        ====================================================== -->

        <section class="page-content">


            <!-- PAGE HEADER -->

            <div class="page-header">

                <div>

                    <h1>
                        Edit Course
                    </h1>

                    <p>
                        Update the course information below.
                    </p>

                </div>


                <a href="courses.php"
                   class="btn btn-secondary">

                    ← Back to Courses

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



            <!-- FORM CARD -->

            <div class="form-card">

                <div class="form-card-header">

                    <div>

                        <h2>
                            Course Information
                        </h2>

                        <p>
                            Modify the course details.
                        </p>

                    </div>

                </div>


                <div class="form-card-body">

                    <form method="POST"
                          action="">


                        <!-- COURSE CODE -->

                        <div class="form-group">

                            <label for="course_code">
                                Course Code
                            </label>

                            <input
                                type="text"
                                id="course_code"
                                name="course_code"
                                value="<?php echo htmlspecialchars($course_code); ?>"
                                required
                                maxlength="50"
                            >

                            <small class="form-help">
                                Example: CSC101
                            </small>

                        </div>



                        <!-- COURSE NAME -->

                        <div class="form-group">

                            <label for="course_name">
                                Course Name
                            </label>

                            <input
                                type="text"
                                id="course_name"
                                name="course_name"
                                value="<?php echo htmlspecialchars($course_name); ?>"
                                required
                                maxlength="150"
                            >

                        </div>



                        <!-- DESCRIPTION -->

                        <div class="form-group">

                            <label for="description">
                                Description
                            </label>

                            <textarea
                                id="description"
                                name="description"
                                rows="5"
                                maxlength="1000"
                            ><?php echo htmlspecialchars($description); ?></textarea>

                            <small class="form-help">
                                Briefly describe what this course covers.
                            </small>

                        </div>



                        <!-- ACTIONS -->

                        <div class="form-actions">

                            <a href="courses.php"
                               class="btn btn-secondary">

                                Cancel

                            </a>


                            <button type="submit"
                                    class="btn btn-primary">

                                ✓ Update Course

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