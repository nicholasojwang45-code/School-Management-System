```php
<?php
session_start();
require_once "../config/database.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

/*
|--------------------------------------------------------------------------
| Get Student ID
|--------------------------------------------------------------------------
*/
$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    die("Invalid student ID.");
}

/*
|--------------------------------------------------------------------------
| Get Student Details
|--------------------------------------------------------------------------
*/
$sql = "SELECT * FROM students WHERE id = ?";
$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    die("Database error.");
}

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$student = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

if (!$student) {
    die("Student not found.");
}

/*
|--------------------------------------------------------------------------
| Get Student Enrollments
|--------------------------------------------------------------------------
*/
$sql = "SELECT 
            c.course_code,
            c.course_name,
            e.enrollment_date,
            e.status
        FROM enrollments e
        INNER JOIN courses c ON e.course_id = c.id
        WHERE e.student_id = ?
        ORDER BY e.enrollment_date DESC";

$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    die("Database error.");
}

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$enrollments = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        <?= htmlspecialchars($student["full_name"]) ?> - Student Profile
    </title>

    <!-- Main stylesheet -->
    <link rel="stylesheet" href="../css/style.css">

    <!-- Theme JavaScript -->
    <script src="../js/theme.js" defer></script>
</head>

<body>

<div class="app">

    <!-- =========================================================
         SIDEBAR
    ========================================================== -->
    <aside class="sidebar">

        <!-- Logo -->
        <div class="logo">
            <div class="logo-icon">🎓</div>

            <div>
                <div class="logo-text">StudentHub</div>
                <div class="logo-subtitle">Student Management</div>
            </div>
        </div>


        <!-- Navigation -->
        <nav class="nav">

            <div class="nav-title">MAIN</div>

            <a href="dashboard.php" class="nav-link">
                <span>📊</span>
                <span>Dashboard</span>
            </a>

            <a href="students.php" class="nav-link active">
                <span>👨‍🎓</span>
                <span>Students</span>
            </a>

            <a href="courses.php" class="nav-link">
                <span>📚</span>
                <span>Courses</span>
            </a>

            <a href="enrollments.php" class="nav-link">
                <span>📝</span>
                <span>Enrollments</span>
            </a>


            <div class="nav-title">REPORTS</div>

            <a href="reports.php" class="nav-link">
                <span>📈</span>
                <span>Reports</span>
            </a>

        </nav>


        <!-- Logout -->
        <div class="sidebar-bottom">

            <a href="logout.php" class="nav-link logout-link">
                <span>🚪</span>
                <span>Logout</span>
            </a>

        </div>

    </aside>


    <!-- =========================================================
         MAIN CONTENT
    ========================================================== -->
    <main class="main">

        <!-- Top Bar -->
        <header class="topbar">

            <div class="topbar-left">

                <div>
                    <h1>Student Profile</h1>

                    <p>
                        View student information and enrolled courses.
                    </p>
                </div>

            </div>


            <div class="topbar-right">

                <!-- Theme Toggle -->
                <button
                    type="button"
                    class="theme-toggle"
                    id="themeToggle"
                    aria-label="Toggle theme"
                >
                    🌙
                </button>


                <!-- User Profile -->
                <div class="user-profile">

                    <div class="avatar">
                        <?= strtoupper(substr($_SESSION["full_name"] ?? "U", 0, 1)) ?>
                    </div>

                    <div class="user-info">

                        <strong>
                            <?= htmlspecialchars($_SESSION["full_name"] ?? "User") ?>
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
        <div class="page-content">

            <!-- Page Header -->
            <div class="page-header">

                <div>

                    <h2>
                        <?= htmlspecialchars($student["full_name"]) ?>
                    </h2>

                    <p>
                        Student admission number:
                        <strong>
                            <?= htmlspecialchars($student["admission_no"]) ?>
                        </strong>
                    </p>

                </div>


                <!-- Action Buttons -->
                <div class="page-header-actions">

                    <a href="students.php" class="btn btn-secondary">
                        ← Back to Students
                    </a>

                    <a
                        href="edit_student.php?id=<?= (int)$student["id"] ?>"
                        class="btn btn-primary"
                    >
                        ✏️ Edit Student
                    </a>

                </div>

            </div>


            <!-- =================================================
                 PERSONAL INFORMATION CARD
            ================================================== -->
            <div class="card">

                <div class="card-header">

                    <div>
                        <h3>Personal Information</h3>

                        <p class="card-subtitle">
                            Student registration details
                        </p>
                    </div>

                </div>


                <div class="card-body">

                    <div class="form-grid">

                        <!-- Admission Number -->
                        <div class="form-group">

                            <label>
                                Admission Number
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                value="<?= htmlspecialchars($student["admission_no"]) ?>"
                                readonly
                            >

                        </div>


                        <!-- Full Name -->
                        <div class="form-group">

                            <label>
                                Full Name
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                value="<?= htmlspecialchars($student["full_name"]) ?>"
                                readonly
                            >

                        </div>


                        <!-- Email -->
                        <div class="form-group">

                            <label>
                                Email Address
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                value="<?= htmlspecialchars($student["email"]) ?>"
                                readonly
                            >

                        </div>


                        <!-- Phone -->
                        <div class="form-group">

                            <label>
                                Phone Number
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                value="<?= htmlspecialchars($student["phone"]) ?>"
                                readonly
                            >

                        </div>


                        <!-- Date Registered -->
                        <div class="form-group">

                            <label>
                                Date Registered
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                value="<?= htmlspecialchars($student["created_at"]) ?>"
                                readonly
                            >

                        </div>

                    </div>

                </div>

            </div>


            <!-- =================================================
                 ENROLLED COURSES CARD
            ================================================== -->
            <div class="card">

                <div class="card-header">

                    <div>

                        <h3>Enrolled Courses</h3>

                        <p class="card-subtitle">
                            Courses currently associated with this student.
                        </p>

                    </div>


                    <div class="page-header-actions">

                        <a href="add_enrollment.php" class="btn btn-primary">
                            + Add Enrollment
                        </a>

                    </div>

                </div>


                <div class="card-body">

                    <div class="table-wrapper">

                        <table class="table">

                            <thead>

                                <tr>
                                    <th>Course Code</th>
                                    <th>Course Name</th>
                                    <th>Enrollment Date</th>
                                    <th>Status</th>
                                </tr>

                            </thead>


                            <tbody>

                                <?php if (mysqli_num_rows($enrollments) > 0): ?>

                                    <?php while ($row = mysqli_fetch_assoc($enrollments)): ?>

                                        <tr>

                                            <td>
                                                <strong>
                                                    <?= htmlspecialchars($row["course_code"]) ?>
                                                </strong>
                                            </td>

                                            <td>
                                                <?= htmlspecialchars($row["course_name"]) ?>
                                            </td>

                                            <td>
                                                <?= htmlspecialchars($row["enrollment_date"]) ?>
                                            </td>

                                            <td>

                                                <?php
                                                $status = strtolower($row["status"]);

                                                $badgeClass = "badge";

                                                if ($status === "active") {
                                                    $badgeClass .= " badge-success";
                                                } elseif ($status === "completed") {
                                                    $badgeClass .= " badge-info";
                                                } elseif ($status === "dropped") {
                                                    $badgeClass .= " badge-danger";
                                                } else {
                                                    $badgeClass .= " badge-warning";
                                                }
                                                ?>

                                                <span class="<?= $badgeClass ?>">
                                                    <?= htmlspecialchars(ucfirst($row["status"])) ?>
                                                </span>

                                            </td>

                                        </tr>

                                    <?php endwhile; ?>

                                <?php else: ?>

                                    <tr>

                                        <td colspan="4">

                                            <div class="empty-state">

                                                <div class="empty-state-icon">
                                                    📚
                                                </div>

                                                <h3>
                                                    No Enrollments Found
                                                </h3>

                                                <p>
                                                    This student has not been enrolled
                                                    in any course yet.
                                                </p>

                                                <a
                                                    href="add_enrollment.php"
                                                    class="btn btn-primary"
                                                >
                                                    + Add Enrollment
                                                </a>

                                            </div>

                                        </td>

                                    </tr>

                                <?php endif; ?>

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>


            <!-- =================================================
                 BOTTOM ACTIONS
            ================================================== -->
            <div class="form-actions">

                <a href="students.php" class="btn btn-secondary">
                    ← Back to Students
                </a>

                <a
                    href="edit_student.php?id=<?= (int)$student["id"] ?>"
                    class="btn btn-primary"
                >
                    ✏️ Edit Student
                </a>

                <a href="dashboard.php" class="btn btn-light">
                    📊 Dashboard
                </a>

            </div>

        </div>

    </main>

</div>

</body>
</html>

<?php
mysqli_stmt_close($stmt);
?>
```