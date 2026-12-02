
<?php
session_start();
require_once "../config/database.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: ../login.php");
    exit();
}

if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

$sql = "SELECT e.id, s.full_name AS student_name,
        s.admission_no, c.course_name,
        e.enrollment_date, e.status
        FROM enrollments e
        INNER JOIN students s ON e.student_id = s.id
        INNER JOIN courses c ON e.course_id = c.id
        ORDER BY e.id DESC";

$result = mysqli_query($conn, $sql);

$userName = $_SESSION["full_name"] ?? "User";
$userInitial = strtoupper(substr($userName, 0, 1));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Enrollments | StudentHub</title>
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
                class="nav-link active">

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
               class="nav-link">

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

    <!-- MAIN CONTENT -->
    <main class="main">

        <!-- TOP BAR -->
        <header class="topbar">

            <div class="topbar-left">
                <h3>Manage Enrollments</h3>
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
                    <h2>Student Enrollments</h2>
                    <p>View and manage students registered for courses.</p>
                </div>

                <a href="add_enrollment.php" class="btn btn-primary">
                    + Add Enrollment
                </a>
            </div>

            <?php if (isset($_GET["message"]) && $_GET["message"] === "deleted"): ?>
                <div class="alert alert-success">
                    Enrollment deleted successfully.
                </div>
            <?php endif; ?>

            <div class="card">

                <div class="card-header">
                    <div>
                        <h3>All Enrollments</h3>
                        <p>Enrollment records in the system.</p>
                    </div>
                </div>

                <div class="card-body">

                    <div class="table-wrapper">

                        <table class="table">

                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Admission Number</th>
                                    <th>Student</th>
                                    <th>Course</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>

                            <tbody>

                                <?php if ($result && mysqli_num_rows($result) > 0): ?>

                                    <?php while ($row = mysqli_fetch_assoc($result)): ?>

                                        <tr>
                                            <td>
                                                <?= (int)$row["id"] ?>
                                            </td>

                                            <td>
                                                <?= htmlspecialchars($row["admission_no"]) ?>
                                            </td>

                                            <td>
                                                <strong>
                                                    <?= htmlspecialchars($row["student_name"]) ?>
                                                </strong>
                                            </td>

                                            <td>
                                                <?= htmlspecialchars($row["course_name"]) ?>
                                            </td>

                                            <td>
                                                <?= htmlspecialchars($row["enrollment_date"]) ?>
                                            </td>

                                            <td>
                                                <span class="badge">
                                                    <?= htmlspecialchars($row["status"]) ?>
                                                </span>
                                            </td>

                                            <td>
                                                <div class="table-actions">

                                                    <a href="edit_enrollment.php?id=<?= (int)$row["id"] ?>"
                                                       class="btn btn-sm btn-secondary">
                                                        Edit
                                                    </a>

                                                    <form action="delete_enrollment.php"
                                                          method="POST"
                                                          style="display:inline;"
                                                          onsubmit="return confirm('Are you sure you want to delete this enrollment?');">

                                                        <input type="hidden"
                                                               name="id"
                                                               value="<?= (int)$row["id"] ?>">

                                                        <input type="hidden"
                                                               name="csrf_token"
                                                               value="<?= htmlspecialchars($_SESSION["csrf_token"]) ?>">

                                                        <button type="submit"
                                                                class="btn btn-sm btn-danger">
                                                            Delete
                                                        </button>

                                                    </form>

                                                </div>
                                            </td>
                                        </tr>

                                    <?php endwhile; ?>

                                <?php else: ?>

                                    <tr>
                                        <td colspan="7" class="empty-state">
                                            No enrollments found. Add an enrollment to get started.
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
