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

    $admission_no = trim($_POST["admission_no"]);
    $full_name = trim($_POST["full_name"]);
    $email = trim($_POST["email"]);
    $phone = trim($_POST["phone"]);

    if (
        empty($admission_no) ||
        empty($full_name) ||
        empty($email) ||
        empty($phone)
    ) {

        $message = "Please fill in all fields.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $message = "Please enter a valid email address.";

    } else {

        $check = $conn->prepare(
            "SELECT id FROM students WHERE admission_no = ?"
        );

        $check->bind_param("s", $admission_no);

        $check->execute();

        $result = $check->get_result();

        if ($result->num_rows > 0) {

            $message = "That admission number already exists.";

        } else {

            $stmt = $conn->prepare(
                "INSERT INTO students
                (admission_no, full_name, email, phone)
                VALUES (?, ?, ?, ?)"
            );

            $stmt->bind_param(
                "ssss",
                $admission_no,
                $full_name,
                $email,
                $phone
            );

            if ($stmt->execute()) {

                $message = "Student added successfully.";

                $message_type = "success";

            } else {

                $message = "Failed to add student.";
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

    <title>Add Student | StudentHub</title>

    <link rel="stylesheet"
          href="../css/style.css">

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
                class="nav-link">

                📈

                <span>
                    Reports and Analytics
                </span>

            </a>


            <a href="add_student.php"
               class="nav-link active">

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


    <!-- MAIN -->

    <main class="main">

        <header class="topbar">

            <div class="topbar-title">
                Add Student
            </div>

            <div class="topbar-actions">

                <button
                    type="button"
                    id="themeToggle"
                    class="theme-toggle">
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
                        Add Student
                    </h1>

                    <p>
                        Register a new student in the system.
                    </p>

                </div>

                <a href="students.php"
                   class="btn btn-light">

                    View Students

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
                                Admission Number
                            </label>

                            <input
                                type="text"
                                name="admission_no"
                                class="form-control"
                                placeholder="e.g. ADM001"
                                required
                            >

                        </div>


                        <div class="form-group">

                            <label>
                                Full Name
                            </label>

                            <input
                                type="text"
                                name="full_name"
                                class="form-control"
                                placeholder="Student full name"
                                required
                            >

                        </div>


                        <div class="form-group">

                            <label>
                                Email Address
                            </label>

                            <input
                                type="email"
                                name="email"
                                class="form-control"
                                placeholder="student@example.com"
                                required
                            >

                        </div>


                        <div class="form-group">

                            <label>
                                Phone Number
                            </label>

                            <input
                                type="text"
                                name="phone"
                                class="form-control"
                                placeholder="0712345678"
                                required
                            >

                        </div>

                    </div>


                    <div class="form-actions">

                        <button
                            type="submit"
                            class="btn btn-primary">

                            ✓ Register Student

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