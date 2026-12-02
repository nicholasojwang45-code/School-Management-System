<?php

session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

require_once "../config/database.php";

$message = "";
$message_type = "danger";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $course_code = trim($_POST["course_code"]);
    $course_name = trim($_POST["course_name"]);
    $description = trim($_POST["description"]);

    if (
        empty($course_code) ||
        empty($course_name)
    ) {

        $message =
            "Course code and course name are required.";

    } else {

        $check = $conn->prepare(
            "SELECT id FROM courses
             WHERE course_code = ?"
        );

        $check->bind_param(
            "s",
            $course_code
        );

        $check->execute();

        $result = $check->get_result();

        if ($result->num_rows > 0) {

            $message =
                "That course code already exists.";

        } else {

            $stmt = $conn->prepare(
                "INSERT INTO courses
                (course_code, course_name, description)
                VALUES (?, ?, ?)"
            );

            $stmt->bind_param(
                "sss",
                $course_code,
                $course_name,
                $description
            );

            if ($stmt->execute()) {

                $message =
                    "Course added successfully.";

                $message_type = "success";

            } else {

                $message =
                    "Failed to add course.";
            }

            $stmt->close();
        }

        $check->close();
    }
}

$initial = strtoupper(
    substr($_SESSION["full_name"], 0, 1)
);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Add Course | StudentHub</title>

    <link rel="stylesheet"
          href="../css/style.css">

</head>

<body>

<div class="app">

    <aside class="sidebar">

        <div class="logo">

            <div class="logo-icon">
                🎓
            </div>

            <span>StudentHub</span>

        </div>

        <!-- NAVIGATION -->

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

            </a>

            
            <a href="enrollments.php"
                class="nav-link">

                📝

                <span>
                    Manage Enrollments
                </span>

            </a>


            <a href="reports.php"
                class="nav-link">

                📈

                <span>
                    Reports and Analytics
                </span>

            </a>


            <a href="add_student.php"
               class="nav-link">

                ➕

                <span>
                    Add Student
                </span>

            </a>


            <a href="add_course.php"
               class="nav-link active">

                ➕

                <span>
                    Add Course
                </span>

            


        </nav>


        <div class="sidebar-bottom">

            <a href="logout.php" class="nav-link logout-link">

                🚪

                <span>
                    Logout
                </span>

            </a>

        </div>

    </aside>


    <main class="main">

        <header class="topbar">

            <div class="topbar-title">
                Add Course
            </div>

            <div class="topbar-actions">

                <button
                    id="themeToggle"
                    class="theme-toggle"
                    type="button">

                    🌙

                </button>

                <div class="user-profile">

                    <div class="avatar">
                        <?php echo $initial; ?>
                    </div>

                    <div class="user-info">

                        <strong>
                            <?php
                            echo htmlspecialchars(
                                $_SESSION["full_name"]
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


        <section class="page-content">

            <div class="page-header">

                <div>

                    <h1>
                        Add Course
                    </h1>

                    <p>
                        Create a new course for your institution.
                    </p>

                </div>

                <a href="courses.php"
                   class="btn btn-light">

                    View Courses

                </a>

            </div>


            <?php if (!empty($message)): ?>

                <div class="alert alert-<?php echo $message_type; ?>">

                    <?php
                    echo htmlspecialchars($message);
                    ?>

                </div>

            <?php endif; ?>


            <div class="form-card">

                <form method="POST">

                    <div class="form-grid">

                        <div class="form-group">

                            <label>
                                Course Code
                            </label>

                            <input
                                type="text"
                                name="course_code"
                                class="form-control"
                                placeholder="e.g. CS101"
                                required
                            >

                        </div>


                        <div class="form-group">

                            <label>
                                Course Name
                            </label>

                            <input
                                type="text"
                                name="course_name"
                                class="form-control"
                                placeholder="Introduction to Programming"
                                required
                            >

                        </div>

                    </div>


                    <div class="form-group">

                        <label>
                            Course Description
                        </label>

                        <textarea
                            name="description"
                            class="form-control"
                            placeholder="Describe this course..."
                        ></textarea>

                    </div>


                    <div class="form-actions">

                        <button
                            type="submit"
                            class="btn btn-primary">

                            ✓ Add Course

                        </button>

                        <a href="dashboard.php"
                           class="btn btn-light">

                            Cancel

                        </a>

                    </div>

                </form>

            </div>

        </section>

    </main>

</div>

<script src="../js/theme.js"></script>

</body>

</html>