
<?php

session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: ../login.php");
    exit();
}

require_once "../config/database.php";

/*
|--------------------------------------------------------------------------
| DASHBOARD STATISTICS
|--------------------------------------------------------------------------
*/

$student_count = 0;
$course_count = 0;
$user_count = 0;

/* Total Students */
$result = $conn->query("SELECT COUNT(*) AS total FROM students");

if ($result) {
    $student_count = (int) $result->fetch_assoc()["total"];
}

/* Total Courses */
$result = $conn->query("SELECT COUNT(*) AS total FROM courses");

if ($result) {
    $course_count = (int) $result->fetch_assoc()["total"];
}

/* Total Users */
$result = $conn->query("SELECT COUNT(*) AS total FROM users");

if ($result) {
    $user_count = (int) $result->fetch_assoc()["total"];
}

/*
|--------------------------------------------------------------------------
| USER INITIAL
|--------------------------------------------------------------------------
*/

$full_name = $_SESSION["full_name"] ?? "Administrator";

$initial = strtoupper(substr(trim($full_name), 0, 1));

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Dashboard | StudentHub</title>

    <link rel="stylesheet" href="../css/style.css">

</head>

<body>

<div class="app">

    <!-- =========================================================
         SIDEBAR
    ========================================================== -->

    <aside class="sidebar">

        <!-- LOGO -->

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

            <a href="dashboard.php" class="nav-link active">
                📊
                <span>Dashboard</span>
            </a>

            <a href="students.php" class="nav-link">
                👥
                <span>Students</span>
            </a>

            <a href="courses.php" class="nav-link">
                📚
                <span>Courses</span>
            </a>

            <div class="nav-title" style="margin-top:25px;">
                MANAGEMENT
            </div>

            <a href="enrollments.php" class="nav-link">
                📝
                <span>Manage Enrollments</span>
            </a>

            <a href="reports.php" class="nav-link">
                📈
                <span>Reports and Analytics</span>
            </a>

            <a href="add_student.php" class="nav-link">
                ➕
                <span>Add Student</span>
            </a>

            <a href="add_course.php" class="nav-link">
                ➕
                <span>Add Course</span>
            </a>

        </nav>

        <!-- SIDEBAR BOTTOM / LOGOUT -->

        <div class="sidebar-bottom">

            <a href="logout.php" class="nav-link logout-link">

                🚪

                <span>
                    Logout
                </span>

            </a>

        </div>

    </aside>

    <!-- =========================================================
         MAIN CONTENT
    ========================================================== -->

    <main class="main">

        <!-- TOPBAR -->

        <header class="topbar">

            <div class="topbar-left">

                <div>
                    <strong>Dashboard</strong>
                </div>

            </div>

            <div class="topbar-right">

                <!-- THEME BUTTON -->

                <button type="button"
                        id="themeToggle"
                        class="theme-toggle"
                        title="Switch to dark mode">

                    🌙

                </button>

                <!-- USER PROFILE -->

                <div class="user-profile">

                    <div class="avatar">
                        <?php echo htmlspecialchars($initial); ?>
                    </div>

                    <div class="user-info">

                        <strong>
                            <?php echo htmlspecialchars($full_name); ?>
                        </strong>

                        <span>Administrator</span>

                    </div>

                </div>

            </div>

        </header>

        <!-- =====================================================
             PAGE CONTENT
        ====================================================== -->

        <section class="page-content">

            <!-- WELCOME HEADER -->

            <div class="page-header">

                <div>

                    <h1>
                        Welcome back,
                        <?php echo htmlspecialchars($full_name); ?> 👋
                    </h1>

                    <p>
                        Here's an overview of your student management system.
                    </p>

                </div>

                <div class="page-header-actions">

                    <a href="add_student.php" class="btn btn-primary">
                        Add Student
                    </a>

                    <a href="add_course.php" class="btn btn-secondary">
                        Add Course
                    </a>

                </div>

            </div>

            <!-- STATISTICS -->

            <div class="stats-grid">

                <div class="stat-card">

                    <div>

                        <h3>TOTAL STUDENTS</h3>

                        <div class="stat-number">
                            <?php echo $student_count; ?>
                        </div>

                        <p class="stat-description">
                            Registered students
                        </p>

                    </div>

                    <div class="stat-icon">👥</div>

                </div>

                <div class="stat-card">

                    <div>

                        <h3>TOTAL COURSES</h3>

                        <div class="stat-number">
                            <?php echo $course_count; ?>
                        </div>

                        <p class="stat-description">
                            Available courses
                        </p>

                    </div>

                    <div class="stat-icon">📚</div>

                </div>

                <div class="stat-card">

                    <div>

                        <h3>SYSTEM USERS</h3>

                        <div class="stat-number">
                            <?php echo $user_count; ?>
                        </div>

                        <p class="stat-description">
                            Registered accounts
                        </p>

                    </div>

                    <div class="stat-icon">👤</div>

                </div>

            </div>

            <!-- QUICK ACTIONS -->

            <div class="card">

                <div class="card-header">

                    <div>

                        <h2>Quick Actions</h2>

                        <p class="card-subtitle">
                            Common tasks you can perform
                        </p>

                    </div>

                </div>

                <div class="card-body">

                    <div class="quick-actions">

                        <a href="add_student.php" class="action-card">

                            <div class="action-icon">👤</div>

                            <h3>Add Student</h3>

                            <p>
                                Register a new student in the system.
                            </p>

                            <span>Get started</span>

                        </a>

                        <a href="students.php" class="action-card">

                            <div class="action-icon">👥</div>

                            <h3>View Students</h3>

                            <p>
                                Search and manage student records.
                            </p>

                            <span>Open records</span>

                        </a>

                        <a href="add_course.php" class="action-card">

                            <div class="action-icon">📚</div>

                            <h3>Add Course</h3>

                            <p>
                                Create a new course for your institution.
                            </p>

                            <span>Add course</span>

                        </a>

                        <a href="courses.php" class="action-card">

                            <div class="action-icon">📖</div>

                            <h3>View Courses</h3>

                            <p>
                                Browse and manage available courses.
                            </p>

                            <span>Open courses</span>

                        </a>

                    </div>

                </div>

            </div>

            <!-- TWO COLUMN DASHBOARD -->

            <div class="dashboard-grid">

                <!-- RECENT STUDENTS -->

                <div class="card">

                    <div class="card-header">

                        <div>

                            <h2>Recent Students</h2>

                            <p class="card-subtitle">
                                Latest student registrations
                            </p>

                        </div>

                        <a href="students.php">View all</a>

                    </div>

                    <div class="card-body">

                        <div class="table-wrapper">

                            <table class="table">

                                <thead>

                                    <tr>
                                        <th>Admission No.</th>
                                        <th>Student</th>
                                        <th>Email</th>
                                        <th>Phone</th>
                                    </tr>

                                </thead>

                                <tbody>

                                <?php

                                $recent = $conn->query(
                                    "SELECT admission_no, full_name, email, phone
                                     FROM students
                                     ORDER BY id DESC
                                     LIMIT 5"
                                );

                                if ($recent && $recent->num_rows > 0):

                                    while ($student = $recent->fetch_assoc()):

                                ?>

                                    <tr>

                                        <td>
                                            <span class="badge badge-blue">
                                                <?php echo htmlspecialchars($student["admission_no"]); ?>
                                            </span>
                                        </td>

                                        <td>
                                            <strong>
                                                <?php echo htmlspecialchars($student["full_name"]); ?>
                                            </strong>
                                        </td>

                                        <td>
                                            <?php echo htmlspecialchars($student["email"]); ?>
                                        </td>

                                        <td>
                                            <?php echo htmlspecialchars($student["phone"]); ?>
                                        </td>

                                    </tr>

                                <?php

                                    endwhile;

                                else:

                                ?>

                                    <tr>

                                        <td colspan="4">

                                            <div class="empty-state">

                                                <div class="empty-state-icon">👥</div>

                                                <p>
                                                    No students have been registered yet.
                                                </p>

                                                <a href="add_student.php" class="btn btn-primary">
                                                    Add First Student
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

                <!-- RECENT COURSES -->

                <div class="card">

                    <div class="card-header">

                        <div>

                            <h2>Recent Courses</h2>

                            <p class="card-subtitle">
                                Latest courses added
                            </p>

                        </div>

                        <a href="courses.php">View all</a>

                    </div>

                    <div class="card-body">

                        <div class="course-list">

                        <?php

                        $recent_courses = $conn->query(
                            "SELECT course_code, course_name, description
                             FROM courses
                             ORDER BY id DESC
                             LIMIT 5"
                        );

                        if ($recent_courses && $recent_courses->num_rows > 0):

                            while ($course = $recent_courses->fetch_assoc()):

                        ?>

                            <div class="course-item">

                                <div class="course-icon">📚</div>

                                <div class="course-info">

                                    <strong>
                                        <?php echo htmlspecialchars($course["course_name"]); ?>
                                    </strong>

                                    <span>
                                        <?php echo htmlspecialchars($course["course_code"]); ?>
                                    </span>

                                    <?php if (!empty($course["description"])): ?>

                                        <small>
                                            <?php echo htmlspecialchars($course["description"]); ?>
                                        </small>

                                    <?php endif; ?>

                                </div>

                            </div>

                        <?php

                            endwhile;

                        else:

                        ?>

                            <div class="empty-state">

                                <div class="empty-state-icon">📚</div>

                                <p>
                                    No courses have been added yet.
                                </p>

                                <a href="add_course.php" class="btn btn-primary">
                                    Add First Course
                                </a>

                            </div>

                        <?php endif; ?>

                        </div>

                    </div>

                </div>

            </div>

            <!-- SYSTEM OVERVIEW -->

            <div class="card">

                <div class="card-header">

                    <div>

                        <h2>System Overview</h2>

                        <p class="card-subtitle">
                            Current StudentHub records
                        </p>

                    </div>

                </div>

                <div class="card-body">

                    <div class="overview-grid">

                        <div class="overview-item">

                            <div class="overview-top">

                                <span>👥 Students</span>

                                <strong><?php echo $student_count; ?></strong>

                            </div>

                            <div class="progress">

                                <div class="progress-bar"
                                     style="width: <?php echo ($student_count > 0 ? 100 : 0); ?>%;">
                                </div>

                            </div>

                        </div>

                        <div class="overview-item">

                            <div class="overview-top">

                                <span>📚 Courses</span>

                                <strong><?php echo $course_count; ?></strong>

                            </div>

                            <div class="progress">

                                <div class="progress-bar"
                                     style="width: <?php echo ($course_count > 0 ? 100 : 0); ?>%;">
                                </div>

                            </div>

                        </div>

                        <div class="overview-item">

                            <div class="overview-top">

                                <span>👤 Users</span>

                                <strong><?php echo $user_count; ?></strong>

                            </div>

                            <div class="progress">

                                <div class="progress-bar"
                                     style="width: <?php echo ($user_count > 0 ? 100 : 0); ?>%;">
                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

            <!-- SYSTEM STATUS -->

            <div class="status-grid">

                <div class="status-card">

                    <div class="status-icon">✓</div>

                    <div>

                        <strong>System Online</strong>

                        <p>
                            StudentHub is running normally.
                        </p>

                    </div>

                </div>

                <div class="status-card">

                    <div class="status-icon">🔐</div>

                    <div>

                        <strong>Secure Session</strong>

                        <p>
                            You are securely logged in.
                        </p>

                    </div>

                </div>

                <div class="status-card">

                    <div class="status-icon">⚡</div>

                    <div>

                        <strong>Database Connected</strong>

                        <p>
                            Student records are available.
                        </p>

                    </div>

                </div>

            </div>

        </section>

    </main>

</div>

<!-- THEME JAVASCRIPT -->

<script src="../js/theme.js"></script>

</body>
</html>
