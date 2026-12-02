
<?php
session_start();
require_once "../config/database.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: ../login.php");
    exit();
}

function getCount($conn, $sql) {
    $result = mysqli_query($conn, $sql);

    if (!$result) {
        return 0;
    }

    $row = mysqli_fetch_assoc($result);
    return (int)($row["total"] ?? 0);
}

$totalStudents = getCount($conn, "SELECT COUNT(*) AS total FROM students");
$totalCourses = getCount($conn, "SELECT COUNT(*) AS total FROM courses");
$totalEnrollments = getCount($conn, "SELECT COUNT(*) AS total FROM enrollments");

$activeEnrollments = getCount(
    $conn,
    "SELECT COUNT(*) AS total FROM enrollments WHERE status='Active'"
);

$completedEnrollments = getCount(
    $conn,
    "SELECT COUNT(*) AS total FROM enrollments WHERE status='Completed'"
);

$droppedEnrollments = getCount(
    $conn,
    "SELECT COUNT(*) AS total FROM enrollments WHERE status='Dropped'"
);

$sql = "SELECT c.course_code, c.course_name,
        COUNT(e.id) AS student_count
        FROM courses c
        LEFT JOIN enrollments e ON c.id = e.course_id
        GROUP BY c.id, c.course_code, c.course_name
        ORDER BY student_count DESC";

$courseResults = mysqli_query($conn, $sql);

$userName = $_SESSION["full_name"] ?? "User";
$userInitial = strtoupper(substr($userName, 0, 1));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports and Analytics | StudentHub</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

<div class="app">

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div class="logo">
            <div class="logo-icon">🎓</div>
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
                class="nav-link active">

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
               class="nav-link">

                ➕

                <span>
                    Add Course
                </span>

            


        </nav>

        <div class="sidebar-bottom">
            <a href="logout.php" class="nav-link logout-link">
                🚪 <span>Logout</span>
            </a>
        </div>

    </aside>

    <!-- MAIN CONTENT -->
    <main class="main">

        <!-- TOP BAR -->
        <header class="topbar">

            <div class="topbar-left">
                <h3>Reports and Analytics</h3>
            </div>

            <div class="topbar-right">

                <button id="themeToggle" class="theme-toggle" type="button"
                        title="Toggle dark mode">🌙</button>

                <div class="user-profile">
                    <div class="avatar">
                        <?= htmlspecialchars($userInitial) ?>
                    </div>

                    <div class="user-info">
                        <strong><?= htmlspecialchars($userName) ?></strong>
                        <span>Administrator</span>
                    </div>
                </div>

            </div>

        </header>

        <!-- PAGE CONTENT -->
        <section class="page-content">

            <div class="page-header">
                <div>
                    <h2>Reports and Analytics</h2>
                    <p>View an overview of students, courses and enrollments.</p>
                </div>

                <button type="button" class="btn btn-primary"
                        onclick="window.print()">
                    🖨️ Print Report
                </button>
            </div>

            <!-- SYSTEM OVERVIEW -->
            <div class="stats-grid">

                <div class="stat-card">
                    <div class="stat-icon">👨‍🎓</div>
                    <div class="stat-info">
                        <span>Total Students</span>
                        <h3><?= $totalStudents ?></h3>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">📚</div>
                    <div class="stat-info">
                        <span>Total Courses</span>
                        <h3><?= $totalCourses ?></h3>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">📝</div>
                    <div class="stat-info">
                        <span>Total Enrollments</span>
                        <h3><?= $totalEnrollments ?></h3>
                    </div>
                </div>

            </div>

            <!-- ENROLLMENT STATUS -->
            <div class="page-header">
                <div>
                    <h3>Enrollment Status Summary</h3>
                    <p>Current distribution of enrollment records.</p>
                </div>
            </div>

            <div class="stats-grid">

                <div class="stat-card">
                    <div class="stat-icon">🟢</div>
                    <div class="stat-info">
                        <span>Active Enrollments</span>
                        <h3><?= $activeEnrollments ?></h3>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">✅</div>
                    <div class="stat-info">
                        <span>Completed Enrollments</span>
                        <h3><?= $completedEnrollments ?></h3>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">⚠️</div>
                    <div class="stat-info">
                        <span>Dropped Enrollments</span>
                        <h3><?= $droppedEnrollments ?></h3>
                    </div>
                </div>

            </div>

            <!-- COURSE STATISTICS -->
            <div class="card">

                <div class="card-header">
                    <div>
                        <h3>Course Enrollment Statistics</h3>
                        <p>Number of students enrolled in each course.</p>
                    </div>
                </div>

                <div class="card-body">

                    <div class="table-wrapper">
                        <table class="table">

                            <thead>
                                <tr>
                                    <th>Course Code</th>
                                    <th>Course Name</th>
                                    <th>Number of Enrollments</th>
                                </tr>
                            </thead>

                            <tbody>

                                <?php if ($courseResults && mysqli_num_rows($courseResults) > 0): ?>

                                    <?php while ($course = mysqli_fetch_assoc($courseResults)): ?>
                                        <tr>
                                            <td>
                                                <?= htmlspecialchars($course["course_code"]) ?>
                                            </td>

                                            <td>
                                                <?= htmlspecialchars($course["course_name"]) ?>
                                            </td>

                                            <td>
                                                <strong>
                                                    <?= (int)$course["student_count"] ?>
                                                </strong>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>

                                <?php else: ?>

                                    <tr>
                                        <td colspan="3" class="empty-state">
                                            No course records are available.
                                        </td>
                                    </tr>

                                <?php endif; ?>

                            </tbody>

                        </table>
                    </div>

                </div>
            </div>

        </section>

    </main>

</div>

<script src="../js/theme.js"></script>

</body>
</html>
