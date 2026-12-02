<?php

session_start();

require_once "../config/database.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

/* Create CSRF token if it does not exist */
if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

$enrollmentId = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$enrollmentId || $enrollmentId <= 0) {
    header("Location: enrollments.php?error=invalid_enrollment");
    exit;
}

$errorMessage = "";
$successMessage = "";

/* Fetch the enrollment */
$stmt = $conn->prepare("
    SELECT id, student_id, course_id, enrollment_date, status
    FROM enrollments
    WHERE id = ?
");

$stmt->bind_param("i", $enrollmentId);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    header("Location: enrollments.php?error=enrollment_not_found");
    exit;
}

$enrollment = $result->fetch_assoc();
$stmt->close();

/* Process form submission */
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    /* Check CSRF token */
    $csrfToken = $_POST["csrf_token"] ?? "";

    if (!hash_equals($_SESSION["csrf_token"], $csrfToken)) {
        $errorMessage = "Invalid security request. Please try again.";
    } else {

        $studentId = filter_var(
            $_POST["student_id"] ?? "",
            FILTER_VALIDATE_INT
        );

        $courseId = filter_var(
            $_POST["course_id"] ?? "",
            FILTER_VALIDATE_INT
        );

        $enrollmentDate = trim($_POST["enrollment_date"] ?? "");
        $status = trim($_POST["status"] ?? "");

        $allowedStatuses = [
            "Active",
            "Completed",
            "Dropped"
        ];

        /* Validate student */
        if (!$studentId || $studentId <= 0) {

            $errorMessage = "Please select a valid student.";

        /* Validate course */
        } elseif (!$courseId || $courseId <= 0) {

            $errorMessage = "Please select a valid course.";

        /* Validate date */
        } elseif (empty($enrollmentDate)) {

            $errorMessage = "Please select the enrollment date.";

        /* Validate status */
        } elseif (!in_array($status, $allowedStatuses, true)) {

            $errorMessage = "Please select a valid enrollment status.";

        } else {

            /* Validate date format */
            $dateObject = DateTime::createFromFormat(
                "Y-m-d",
                $enrollmentDate
            );

            if (
                !$dateObject ||
                $dateObject->format("Y-m-d") !== $enrollmentDate
            ) {

                $errorMessage = "Please enter a valid enrollment date.";

            } else {

                /* Check student exists */
                $stmt = $conn->prepare("
                    SELECT id
                    FROM students
                    WHERE id = ?
                ");

                $stmt->bind_param("i", $studentId);
                $stmt->execute();

                $studentResult = $stmt->get_result();

                if ($studentResult->num_rows !== 1) {

                    $errorMessage = "The selected student does not exist.";

                }

                $stmt->close();

                /* Check course exists */
                if (empty($errorMessage)) {

                    $stmt = $conn->prepare("
                        SELECT id
                        FROM courses
                        WHERE id = ?
                    ");

                    $stmt->bind_param("i", $courseId);
                    $stmt->execute();

                    $courseResult = $stmt->get_result();

                    if ($courseResult->num_rows !== 1) {

                        $errorMessage = "The selected course does not exist.";

                    }

                    $stmt->close();
                }

                /*
                 * Prevent duplicate enrollment.
                 *
                 * We exclude the enrollment currently being edited.
                 */
                if (empty($errorMessage)) {

                    $stmt = $conn->prepare("
                        SELECT id
                        FROM enrollments
                        WHERE student_id = ?
                        AND course_id = ?
                        AND status = 'Active'
                        AND id != ?
                    ");

                    $stmt->bind_param(
                        "iii",
                        $studentId,
                        $courseId,
                        $enrollmentId
                    );

                    $stmt->execute();

                    $duplicateResult = $stmt->get_result();

                    if ($duplicateResult->num_rows > 0) {

                        $errorMessage =
                            "This student is already actively enrolled in the selected course.";

                    }

                    $stmt->close();
                }

                /* Update enrollment */
                if (empty($errorMessage)) {

                    $stmt = $conn->prepare("
                        UPDATE enrollments
                        SET student_id = ?,
                            course_id = ?,
                            enrollment_date = ?,
                            status = ?
                        WHERE id = ?
                    ");

                    $stmt->bind_param(
                        "iissi",
                        $studentId,
                        $courseId,
                        $enrollmentDate,
                        $status,
                        $enrollmentId
                    );

                    if ($stmt->execute()) {

                        $stmt->close();

                        header(
                            "Location: enrollments.php?updated=1"
                        );

                        exit;

                    } else {

                        $errorMessage =
                            "The enrollment could not be updated.";

                        $stmt->close();
                    }
                }
            }
        }

        /*
         * Keep submitted values in the form when
         * validation fails.
         */
        if (!empty($errorMessage)) {

            $enrollment["student_id"] = $studentId ?: 0;
            $enrollment["course_id"] = $courseId ?: 0;
            $enrollment["enrollment_date"] = $enrollmentDate;
            $enrollment["status"] = $status;
        }
    }
}

/* Fetch students */
$students = [];

$stmt = $conn->prepare("
    SELECT id, admission_no, full_name
    FROM students
    ORDER BY full_name ASC
");

$stmt->execute();

$studentResult = $stmt->get_result();

while ($row = $studentResult->fetch_assoc()) {
    $students[] = $row;
}

$stmt->close();

/* Fetch courses */
$courses = [];

$stmt = $conn->prepare("
    SELECT id, course_code, course_name
    FROM courses
    ORDER BY course_name ASC
");

$stmt->execute();

$courseResult = $stmt->get_result();

while ($row = $courseResult->fetch_assoc()) {
    $courses[] = $row;
}

$stmt->close();

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Edit Enrollment - Student Management System</title>

    <link
        rel="stylesheet"
        href="../css/style.css"
    >

</head>

<body>

<div class="app-container">

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div class="brand">

            <div class="brand-icon">
                🎓
            </div>

            <div class="brand-text">
                <h2>StudentHub</h2>
                <span>Management System</span>
            </div>

        </div>

        <nav class="sidebar-nav">

            <a href="dashboard.php" class="nav-item">
                <span class="nav-icon">📊</span>
                <span>Dashboard</span>
            </a>

            <a href="students.php" class="nav-item">
                <span class="nav-icon">👨‍🎓</span>
                <span>Students</span>
            </a>

            <a href="courses.php" class="nav-item">
                <span class="nav-icon">📚</span>
                <span>Courses</span>
            </a>

            <a href="enrollments.php" class="nav-item active">
                <span class="nav-icon">📝</span>
                <span>Enrollments</span>
            </a>

        </nav>

        <div class="sidebar-bottom">

            <a href="logout.php" class="nav-item logout-item">
                <span class="nav-icon">🚪</span>
                <span>Logout</span>
            </a>

        </div>

    </aside>


    <!-- MAIN CONTENT -->
    <main class="main-content">

        <!-- TOPBAR -->
        <header class="topbar">

            <div class="topbar-left">

                <div>
                    <h1>Edit Enrollment</h1>

                    <p>
                        Update student course enrollment details.
                    </p>
                </div>

            </div>


            <div class="topbar-right">

                <button
                    type="button"
                    id="themeToggle"
                    class="theme-toggle"
                    title="Switch theme"
                >
                    🌙
                </button>

                <div class="user-profile">

                    <div class="user-avatar">
                        <?php
                        echo strtoupper(
                            substr($_SESSION["full_name"], 0, 1)
                        );
                        ?>
                    </div>

                    <div class="user-info">

                        <strong>
                            <?php
                            echo htmlspecialchars(
                                $_SESSION["full_name"]
                            );
                            ?>
                        </strong>

                        <span>Administrator</span>

                    </div>

                </div>

            </div>

        </header>


        <!-- PAGE CONTENT -->
        <section class="page-content">

            <div class="page-header">

                <div>

                    <h2>
                        Update Enrollment
                    </h2>

                    <p>
                        Modify the details of this enrollment record.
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


            <?php if (!empty($errorMessage)): ?>

                <div class="alert alert-error">

                    <span class="alert-icon">!</span>

                    <div>
                        <?php
                        echo htmlspecialchars($errorMessage);
                        ?>
                    </div>

                </div>

            <?php endif; ?>


            <div class="form-card">

                <form
                    method="POST"
                    action=""
                >

                    <input
                        type="hidden"
                        name="csrf_token"
                        value="<?php
                        echo htmlspecialchars(
                            $_SESSION["csrf_token"]
                        );
                        ?>"
                    >


                    <!-- STUDENT -->
                    <div class="form-group">

                        <label for="student_id">
                            Student
                        </label>

                        <select
                            id="student_id"
                            name="student_id"
                            required
                        >

                            <option value="">
                                Select student
                            </option>

                            <?php foreach ($students as $student): ?>

                                <option
                                    value="<?php
                                    echo $student["id"];
                                    ?>"
                                    <?php
                                    if (
                                        (int)$enrollment["student_id"]
                                        ===
                                        (int)$student["id"]
                                    ) {
                                        echo "selected";
                                    }
                                    ?>
                                >

                                    <?php
                                    echo htmlspecialchars(
                                        $student["admission_no"]
                                    );
                                    ?>

                                    -
                                    
                                    <?php
                                    echo htmlspecialchars(
                                        $student["full_name"]
                                    );
                                    ?>

                                </option>

                            <?php endforeach; ?>

                        </select>

                        <small class="form-help">
                            Select the student who is enrolled in the course.
                        </small>

                    </div>


                    <!-- COURSE -->
                    <div class="form-group">

                        <label for="course_id">
                            Course
                        </label>

                        <select
                            id="course_id"
                            name="course_id"
                            required
                        >

                            <option value="">
                                Select course
                            </option>

                            <?php foreach ($courses as $course): ?>

                                <option
                                    value="<?php
                                    echo $course["id"];
                                    ?>"
                                    <?php
                                    if (
                                        (int)$enrollment["course_id"]
                                        ===
                                        (int)$course["id"]
                                    ) {
                                        echo "selected";
                                    }
                                    ?>
                                >

                                    <?php
                                    echo htmlspecialchars(
                                        $course["course_code"]
                                    );
                                    ?>

                                    -
                                    
                                    <?php
                                    echo htmlspecialchars(
                                        $course["course_name"]
                                    );
                                    ?>

                                </option>

                            <?php endforeach; ?>

                        </select>

                        <small class="form-help">
                            Select the course associated with this enrollment.
                        </small>

                    </div>


                    <!-- DATE -->
                    <div class="form-group">

                        <label for="enrollment_date">
                            Enrollment Date
                        </label>

                        <input
                            type="date"
                            id="enrollment_date"
                            name="enrollment_date"
                            value="<?php
                            echo htmlspecialchars(
                                $enrollment["enrollment_date"]
                            );
                            ?>"
                            required
                        >

                        <small class="form-help">
                            Enter the date when the student enrolled.
                        </small>

                    </div>


                    <!-- STATUS -->
                    <div class="form-group">

                        <label for="status">
                            Status
                        </label>

                        <select
                            id="status"
                            name="status"
                            required
                        >

                            <option
                                value="Active"
                                <?php
                                if (
                                    $enrollment["status"]
                                    === "Active"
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
                                    $enrollment["status"]
                                    === "Completed"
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
                                    $enrollment["status"]
                                    === "Dropped"
                                ) {
                                    echo "selected";
                                }
                                ?>
                            >
                                Dropped
                            </option>

                        </select>

                        <small class="form-help">
                            Active = currently studying,
                            Completed = finished the course,
                            Dropped = no longer enrolled.
                        </small>

                    </div>


                    <!-- BUTTONS -->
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
                            Update Enrollment
                        </button>

                    </div>

                </form>

            </div>

        </section>

    </main>

</div>

<script src="../js/theme.js"></script>

</body>

</html>