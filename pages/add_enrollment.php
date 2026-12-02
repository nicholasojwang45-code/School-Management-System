```php
<?php

session_start();

require_once "../config/database.php";

/*
|--------------------------------------------------------------------------
| Check login
|--------------------------------------------------------------------------
*/

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

/*
|--------------------------------------------------------------------------
| Generate CSRF token
|--------------------------------------------------------------------------
*/

if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

$successMessage = "";
$errorMessage = "";

/*
|--------------------------------------------------------------------------
| Process enrollment form
|--------------------------------------------------------------------------
*/

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $csrfToken = $_POST["csrf_token"] ?? "";

    if (
        empty($csrfToken) ||
        !hash_equals($_SESSION["csrf_token"], $csrfToken)
    ) {

        $errorMessage = "Invalid security request. Please try again.";

    } else {

        $studentId = filter_input(
            INPUT_POST,
            "student_id",
            FILTER_VALIDATE_INT
        );

        $courseId = filter_input(
            INPUT_POST,
            "course_id",
            FILTER_VALIDATE_INT
        );

        $enrollmentDate = trim(
            $_POST["enrollment_date"] ?? ""
        );

        $status = trim(
            $_POST["status"] ?? "Active"
        );

        /*
        |--------------------------------------------------------------------------
        | Validate required fields
        |--------------------------------------------------------------------------
        */

        if (
            !$studentId ||
            !$courseId ||
            empty($enrollmentDate)
        ) {

            $errorMessage = "Please complete all required fields.";

        } elseif (
            !in_array(
                $status,
                ["Active", "Completed", "Dropped"],
                true
            )
        ) {

            $errorMessage = "Invalid enrollment status.";

        } else {

            /*
            |--------------------------------------------------------------------------
            | Check student exists
            |--------------------------------------------------------------------------
            */

            $studentStmt = $conn->prepare(
                "SELECT id FROM students WHERE id = ?"
            );

            $studentStmt->bind_param(
                "i",
                $studentId
            );

            $studentStmt->execute();

            $studentResult = $studentStmt->get_result();

            if ($studentResult->num_rows === 0) {

                $errorMessage =
                    "Selected student does not exist.";

                $studentStmt->close();

            } else {

                $studentStmt->close();

                /*
                |--------------------------------------------------------------------------
                | Check course exists
                |--------------------------------------------------------------------------
                */

                $courseStmt = $conn->prepare(
                    "SELECT id FROM courses WHERE id = ?"
                );

                $courseStmt->bind_param(
                    "i",
                    $courseId
                );

                $courseStmt->execute();

                $courseResult =
                    $courseStmt->get_result();

                if ($courseResult->num_rows === 0) {

                    $errorMessage =
                        "Selected course does not exist.";

                    $courseStmt->close();

                } else {

                    $courseStmt->close();

                    /*
                    |--------------------------------------------------------------------------
                    | Check duplicate active enrollment
                    |--------------------------------------------------------------------------
                    */

                    $duplicateStmt = $conn->prepare(
                        "SELECT id
                         FROM enrollments
                         WHERE student_id = ?
                         AND course_id = ?
                         AND status = 'Active'"
                    );

                    $duplicateStmt->bind_param(
                        "ii",
                        $studentId,
                        $courseId
                    );

                    $duplicateStmt->execute();

                    $duplicateResult =
                        $duplicateStmt->get_result();

                    if ($duplicateResult->num_rows > 0) {

                        $errorMessage =
                            "This student is already actively enrolled in this course.";

                        $duplicateStmt->close();

                    } else {

                        $duplicateStmt->close();

                        /*
                        |--------------------------------------------------------------------------
                        | Insert enrollment
                        |--------------------------------------------------------------------------
                        */

                        $insertStmt = $conn->prepare(
                            "INSERT INTO enrollments
                            (
                                student_id,
                                course_id,
                                enrollment_date,
                                status
                            )
                            VALUES (?, ?, ?, ?)"
                        );

                        $insertStmt->bind_param(
                            "iiss",
                            $studentId,
                            $courseId,
                            $enrollmentDate,
                            $status
                        );

                        if ($insertStmt->execute()) {

                            $insertStmt->close();

                            header(
                                "Location: enrollments.php?added=1"
                            );

                            exit();

                        } else {

                            $errorMessage =
                                "Enrollment could not be saved.";

                            $insertStmt->close();
                        }
                    }
                }
            }
        }
    }
}

/*
|--------------------------------------------------------------------------
| Get students
|--------------------------------------------------------------------------
*/

$students = [];

$studentQuery = "
    SELECT
        id,
        admission_no,
        full_name
    FROM students
    ORDER BY full_name ASC
";

$studentResult = $conn->query($studentQuery);

if ($studentResult) {

    while ($student = $studentResult->fetch_assoc()) {
        $students[] = $student;
    }
}

/*
|--------------------------------------------------------------------------
| Get courses
|--------------------------------------------------------------------------
*/

$courses = [];

$courseQuery = "
    SELECT
        id,
        course_code,
        course_name
    FROM courses
    ORDER BY course_name ASC
";

$courseResult = $conn->query($courseQuery);

if ($courseResult) {

    while ($course = $courseResult->fetch_assoc()) {
        $courses[] = $course;
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Add Enrollment - StudentHub</title>

    <!-- StudentHub CSS -->
    <link
        rel="stylesheet"
        href="../css/style.css"
    >

</head>

<body>

<div class="app">

    <!-- =====================================================
         SIDEBAR
    ====================================================== -->

    <aside class="sidebar">

        <!-- LOGO -->

        <div class="logo">

            <div class="logo-icon">
                S
            </div>

            <span>
                StudentHub
            </span>

        </div>


        <!-- NAVIGATION -->

        <nav class="nav">

            <div class="nav-title">
                MAIN
            </div>

            <a
                href="dashboard.php"
                class="nav-link"
            >
                📊
                <span>
                    Dashboard
                </span>
            </a>


            <a
                href="students.php"
                class="nav-link"
            >
                👨‍🎓
                <span>
                    Students
                </span>
            </a>


            <a
                href="courses.php"
                class="nav-link"
            >
                📚
                <span>
                    Courses
                </span>
            </a>


            <a
                href="enrollments.php"
                class="nav-link active"
            >
                📝
                <span>
                    Enrollments
                </span>
            </a>


            <div class="nav-title">
                MANAGEMENT
            </div>


            <a
                href="reports.php"
                class="nav-link"
            >
                📈
                <span>
                    Reports & Analytics
                </span>
            </a>


            <a
                href="add_student.php"
                class="nav-link"
            >
                ➕
                <span>
                    Add Student
                </span>
            </a>


            <a
                href="add_course.php"
                class="nav-link"
            >
                ➕
                <span>
                    Add Course
                </span>
            </a>

        </nav>


        <!-- LOGOUT -->

        <div class="sidebar-bottom">

            <a
                href="logout.php"
                class="nav-link logout-link"
            >
                🚪
                <span>
                    Logout
                </span>
            </a>

        </div>

    </aside>


    <!-- =====================================================
         MAIN AREA
    ====================================================== -->

    <main class="main">

        <!-- =================================================
             TOPBAR
        ================================================== -->

        <header class="topbar">

            <div class="topbar-left">

                <div>

                    <div class="topbar-title">
                        Student Enrollment
                    </div>

                    <p class="card-subtitle">
                        Enroll a student into a course
                    </p>

                </div>

            </div>


            <div class="topbar-right">

                <!-- THEME TOGGLE -->

                <button
                    id="themeToggle"
                    class="theme-toggle"
                    type="button"
                    title="Switch theme"
                >
                    🌙
                </button>


                <!-- USER PROFILE -->

                <div class="user-profile">

                    <div class="avatar">

                        <?php

                        echo strtoupper(
                            substr(
                                $_SESSION["full_name"] ?? "U",
                                0,
                                1
                            )
                        );

                        ?>

                    </div>


                    <div class="user-info">

                        <strong>

                            <?php

                            echo htmlspecialchars(
                                $_SESSION["full_name"]
                                ?? "User"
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


        <!-- =================================================
             PAGE CONTENT
        ================================================== -->

        <section class="page-content">


            <!-- PAGE HEADER -->

            <div class="page-header">

                <div>

                    <h1>
                        Enroll Student
                    </h1>

                    <p>
                        Assign a student to a course
                    </p>

                </div>


                <div class="page-header-actions">

                    <a
                        href="enrollments.php"
                        class="btn btn-secondary"
                    >
                        ← Back to Enrollments
                    </a>

                </div>

            </div>


            <!-- =================================================
                 ERROR MESSAGE
            ================================================== -->

            <?php if (!empty($errorMessage)): ?>

                <div class="alert alert-error">

                    <span class="alert-icon">
                        !
                    </span>

                    <div>

                        <?php

                        echo htmlspecialchars(
                            $errorMessage
                        );

                        ?>

                    </div>

                </div>

            <?php endif; ?>


            <!-- =================================================
                 FORM CARD
            ================================================== -->

            <div class="form-card">

                <div class="card-header">

                    <div>

                        <h2>
                            Enrollment Details
                        </h2>

                        <p class="card-subtitle">
                            Select the student and course
                            for this enrollment.
                        </p>

                    </div>

                </div>


                <div class="card-body">

                    <form
                        method="POST"
                        action="add_enrollment.php"
                    >

                        <!-- CSRF -->

                        <input
                            type="hidden"
                            name="csrf_token"
                            value="<?php
                            echo htmlspecialchars(
                                $_SESSION["csrf_token"]
                            );
                            ?>"
                        >


                        <!-- =================================================
                             FORM GRID
                        ================================================== -->

                        <div class="form-grid">


                            <!-- STUDENT -->

                            <div class="form-group">

                                <label
                                    for="student_id"
                                >
                                    Student
                                </label>


                                <select
                                    name="student_id"
                                    id="student_id"
                                    class="form-control"
                                    required
                                >

                                    <option value="">
                                        -- Select Student --
                                    </option>


                                    <?php
                                    foreach (
                                        $students
                                        as $student
                                    ):
                                    ?>

                                        <option
                                            value="<?php
                                            echo (int)
                                                $student["id"];
                                            ?>"
                                            <?php

                                            if (
                                                isset(
                                                    $_POST[
                                                        "student_id"
                                                    ]
                                                )
                                                &&
                                                $_POST[
                                                    "student_id"
                                                ]
                                                ==
                                                $student["id"]
                                            ) {
                                                echo "selected";
                                            }

                                            ?>
                                        >

                                            <?php

                                            echo htmlspecialchars(
                                                $student[
                                                    "full_name"
                                                ]
                                            );

                                            ?>

                                            -

                                            <?php

                                            echo htmlspecialchars(
                                                $student[
                                                    "admission_no"
                                                ]
                                            );

                                            ?>

                                        </option>

                                    <?php endforeach; ?>

                                </select>


                                <small class="form-help">
                                    Select the student who will
                                    be enrolled.
                                </small>

                            </div>


                            <!-- COURSE -->

                            <div class="form-group">

                                <label
                                    for="course_id"
                                >
                                    Course
                                </label>


                                <select
                                    name="course_id"
                                    id="course_id"
                                    class="form-control"
                                    required
                                >

                                    <option value="">
                                        -- Select Course --
                                    </option>


                                    <?php
                                    foreach (
                                        $courses
                                        as $course
                                    ):
                                    ?>

                                        <option
                                            value="<?php
                                            echo (int)
                                                $course["id"];
                                            ?>"
                                            <?php

                                            if (
                                                isset(
                                                    $_POST[
                                                        "course_id"
                                                    ]
                                                )
                                                &&
                                                $_POST[
                                                    "course_id"
                                                ]
                                                ==
                                                $course["id"]
                                            ) {
                                                echo "selected";
                                            }

                                            ?>
                                        >

                                            <?php

                                            echo htmlspecialchars(
                                                $course[
                                                    "course_code"
                                                ]
                                            );

                                            ?>

                                            -

                                            <?php

                                            echo htmlspecialchars(
                                                $course[
                                                    "course_name"
                                                ]
                                            );

                                            ?>

                                        </option>

                                    <?php endforeach; ?>

                                </select>


                                <small class="form-help">
                                    Select the course for this
                                    enrollment.
                                </small>

                            </div>


                            <!-- ENROLLMENT DATE -->

                            <div class="form-group">

                                <label
                                    for="enrollment_date"
                                >
                                    Enrollment Date
                                </label>


                                <input
                                    type="date"
                                    name="enrollment_date"
                                    id="enrollment_date"
                                    class="form-control"
                                    value="<?php

                                    echo htmlspecialchars(
                                        $_POST[
                                            "enrollment_date"
                                        ]
                                        ??
                                        date("Y-m-d")
                                    );

                                    ?>"
                                    required
                                >


                                <small class="form-help">
                                    Select the date the student
                                    enrolled.
                                </small>

                            </div>


                            <!-- STATUS -->

                            <div class="form-group">

                                <label
                                    for="status"
                                >
                                    Status
                                </label>


                                <select
                                    name="status"
                                    id="status"
                                    class="form-control"
                                    required
                                >

                                    <option
                                        value="Active"
                                        <?php

                                        if (
                                            (
                                                $_POST[
                                                    "status"
                                                ]
                                                ??
                                                "Active"
                                            )
                                            ===
                                            "Active"
                                        ) {
                                            echo "selected";
                                        }

                                        ?>
                                    >
                                        Active
                                    </option>


                                    <option
                                        value="Completed"
                                        <?php

                                        if (
                                            (
                                                $_POST[
                                                    "status"
                                                ]
                                                ??
                                                ""
                                            )
                                            ===
                                            "Completed"
                                        ) {
                                            echo "selected";
                                        }

                                        ?>
                                    >
                                        Completed
                                    </option>


                                    <option
                                        value="Dropped"
                                        <?php

                                        if (
                                            (
                                                $_POST[
                                                    "status"
                                                ]
                                                ??
                                                ""
                                            )
                                            ===
                                            "Dropped"
                                        ) {
                                            echo "selected";
                                        }

                                        ?>
                                    >
                                        Dropped
                                    </option>

                                </select>


                                <small class="form-help">
                                    Active means the student is
                                    currently taking the course.
                                </small>

                            </div>

                        </div>


                        <!-- =================================================
                             BUTTONS
                        ================================================== -->

                        <div class="form-actions">

                            <a
                                href="enrollments.php"
                                class="btn btn-secondary"
                            >
                                Cancel
                            </a>


                            <button
                                type="submit"
                                class="btn btn-primary"
                            >
                                ✓ Enroll Student
                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </section>

    </main>

</div>


<!-- =====================================================
     THEME JAVASCRIPT
====================================================== -->

<script src="../js/theme.js"></script>

</body>

</html>
```