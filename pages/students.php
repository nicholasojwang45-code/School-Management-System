```php
<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

require_once "../config/database.php";


/*
|--------------------------------------------------------------------------
| Search functionality
|--------------------------------------------------------------------------
*/

$search = "";

if (isset($_GET["search"])) {
    $search = trim($_GET["search"]);
}


if (!empty($search)) {

    $stmt = $conn->prepare(
        "SELECT id, admission_no, full_name,
                email, phone, created_at
         FROM students
         WHERE admission_no LIKE ?
            OR full_name LIKE ?
            OR email LIKE ?
            OR phone LIKE ?
         ORDER BY id DESC"
    );

    if (!$stmt) {
        die("Database query error.");
    }

    $searchTerm = "%" . $search . "%";

    $stmt->bind_param(
        "ssss",
        $searchTerm,
        $searchTerm,
        $searchTerm,
        $searchTerm
    );

    $stmt->execute();

    $result = $stmt->get_result();

} else {

    $result = $conn->query(
        "SELECT id, admission_no, full_name,
                email, phone, created_at
         FROM students
         ORDER BY id DESC"
    );
}


/*
|--------------------------------------------------------------------------
| User avatar
|--------------------------------------------------------------------------
*/

$initial = strtoupper(
    substr($_SESSION["full_name"] ?? "U", 0, 1)
);


/*
|--------------------------------------------------------------------------
| Notifications
|--------------------------------------------------------------------------
*/

$successMessage = "";
$errorMessage = "";


if (isset($_GET["added"]) && $_GET["added"] == "1") {
    $successMessage = "Student added successfully.";
}


if (isset($_GET["updated"]) && $_GET["updated"] == "1") {
    $successMessage = "Student updated successfully.";
}


if (isset($_GET["deleted"]) && $_GET["deleted"] == "1") {
    $successMessage = "Student deleted successfully.";
}


if (isset($_GET["error"])) {

    switch ($_GET["error"]) {

        case "invalid_request":
            $errorMessage = "Invalid security request. Please try again.";
            break;

        case "invalid_student":
            $errorMessage = "Invalid student record.";
            break;

        case "student_not_found":
            $errorMessage = "The selected student could not be found.";
            break;

        case "delete_failed":
            $errorMessage = "The student could not be deleted.";
            break;

        default:
            $errorMessage = "Something went wrong. Please try again.";
            break;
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

    <title>Students | StudentHub</title>

    <link
        rel="stylesheet"
        href="../css/style.css"
    >

</head>


<body>

<div class="app">


    <!-- =========================================================
         SIDEBAR
    ========================================================== -->

    <aside class="sidebar">

        <!-- Logo -->

        <div class="logo">

            <div class="logo-icon">
                🎓
            </div>

            <span>
                StudentHub
            </span>

        </div>


        <!-- Navigation -->

        <nav class="nav">

            <div class="nav-title">
                MAIN MENU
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
                class="nav-link active"
            >
                👥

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


            <div
                class="nav-title"
                style="margin-top:25px;"
            >
                MANAGEMENT
            </div>


            <a
                href="enrollments.php"
                class="nav-link"
            >
                📝

                <span>
                    Manage Enrollments
                </span>
            </a>


            <a
                href="reports.php"
                class="nav-link"
            >
                📈

                <span>
                    Reports and Analytics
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


        <!-- Logout -->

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



    <!-- =========================================================
         MAIN CONTENT
    ========================================================== -->

    <main class="main">


        <!-- =====================================================
             TOP BAR
        ====================================================== -->

        <header class="topbar">

            <div class="topbar-left">

                <div>

                    <h1>
                        Students
                    </h1>

                    <p>
                        Search and manage student records.
                    </p>

                </div>

            </div>


            <div class="topbar-right">

                <!-- Theme toggle -->

                <button
                    id="themeToggle"
                    class="theme-toggle"
                    type="button"
                >
                    🌙
                </button>


                <!-- User -->

                <div class="user-profile">

                    <div class="avatar">

                        <?= htmlspecialchars($initial) ?>

                    </div>


                    <div class="user-info">

                        <strong>

                            <?= htmlspecialchars(
                                $_SESSION["full_name"] ?? "User"
                            ) ?>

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


            <!-- Page header -->

            <div class="page-header">

                <div>

                    <h2>
                        Students
                    </h2>

                    <p>
                        Search and manage student records.
                    </p>

                </div>


                <div class="page-header-actions">

                    <a
                        href="add_student.php"
                        class="btn btn-primary"
                    >
                        + Add Student
                    </a>

                </div>

            </div>



            <!-- =================================================
                 SUCCESS MESSAGE
            ================================================== -->

            <?php if (!empty($successMessage)): ?>

                <div class="alert alert-success">

                    <span class="alert-icon">
                        ✓
                    </span>

                    <div>
                        <?= htmlspecialchars($successMessage) ?>
                    </div>

                </div>

            <?php endif; ?>



            <!-- =================================================
                 ERROR MESSAGE
            ================================================== -->

            <?php if (!empty($errorMessage)): ?>

                <div class="alert alert-error">

                    <span class="alert-icon">
                        !
                    </span>

                    <div>
                        <?= htmlspecialchars($errorMessage) ?>
                    </div>

                </div>

            <?php endif; ?>



            <!-- =================================================
                 STUDENTS CARD
            ================================================== -->

            <div class="card">

                <div class="card-body">


                    <!-- SEARCH -->

                    <form
                        method="GET"
                        class="search-bar"
                    >

                        <input
                            type="text"
                            name="search"
                            class="form-control"
                            placeholder="Search by name, admission number, email or phone..."
                            value="<?= htmlspecialchars($search) ?>"
                        >


                        <button
                            type="submit"
                            class="btn btn-primary"
                        >
                            🔎 Search
                        </button>


                        <?php if (!empty($search)): ?>

                            <a
                                href="students.php"
                                class="btn btn-light"
                            >
                                Clear
                            </a>

                        <?php endif; ?>

                    </form>



                    <!-- =================================================
                         STUDENT TABLE
                    ================================================== -->

                    <div class="table-wrapper">

                        <table class="table">

                            <thead>

                                <tr>

                                    <th>
                                        Admission No.
                                    </th>

                                    <th>
                                        Student
                                    </th>

                                    <th>
                                        Email
                                    </th>

                                    <th>
                                        Phone
                                    </th>

                                    <th>
                                        Registered
                                    </th>

                                    <th>
                                        Action
                                    </th>

                                </tr>

                            </thead>


                            <tbody>


                            <?php if (
                                $result &&
                                $result->num_rows > 0
                            ): ?>


                                <?php while (
                                    $student = $result->fetch_assoc()
                                ): ?>

                                    <tr>


                                        <!-- ADMISSION NUMBER -->

                                        <td>

                                            <span class="badge badge-blue">

                                                <?= htmlspecialchars(
                                                    $student["admission_no"]
                                                ) ?>

                                            </span>

                                        </td>



                                        <!-- STUDENT NAME -->

                                        <td>

                                            <strong>

                                                <?= htmlspecialchars(
                                                    $student["full_name"]
                                                ) ?>

                                            </strong>

                                        </td>



                                        <!-- EMAIL -->

                                        <td>

                                            <?= htmlspecialchars(
                                                $student["email"]
                                            ) ?>

                                        </td>



                                        <!-- PHONE -->

                                        <td>

                                            <?= htmlspecialchars(
                                                $student["phone"]
                                            ) ?>

                                        </td>



                                        <!-- REGISTRATION DATE -->

                                        <td>

                                            <?= date(
                                                "d M Y",
                                                strtotime(
                                                    $student["created_at"]
                                                )
                                            ) ?>

                                        </td>



                                        <!-- ACTIONS -->

                                        <td>

                                            <div class="table-actions">


                                                <!-- VIEW PROFILE -->

                                                <a
                                                    href="student_profile.php?id=<?= (int)$student['id'] ?>"
                                                    class="btn btn-light"
                                                >
                                                    👁️ View
                                                </a>



                                                <!-- EDIT STUDENT -->

                                                <a
                                                    href="edit_student.php?id=<?= (int)$student['id'] ?>"
                                                    class="btn btn-sm btn-secondary"
                                                >
                                                    ✏️ Edit
                                                </a>



                                                <!-- DELETE STUDENT -->

                                                <form
                                                    method="POST"
                                                    action="delete_student.php"
                                                    style="display:inline;"
                                                    onsubmit="return confirm('Are you sure you want to delete this student?');"
                                                >

                                                    <input
                                                        type="hidden"
                                                        name="id"
                                                        value="<?= (int)$student["id"] ?>"
                                                    >


                                                    <button
                                                        type="submit"
                                                        class="btn btn-sm btn-danger"
                                                    >
                                                        🗑️ Delete
                                                    </button>

                                                </form>


                                            </div>

                                        </td>

                                    </tr>

                                <?php endwhile; ?>


                            <?php else: ?>


                                <!-- EMPTY STATE -->

                                <tr>

                                    <td colspan="6">

                                        <div class="empty-state">

                                            <div class="empty-state-icon">
                                                👥
                                            </div>

                                            <strong>
                                                No students found
                                            </strong>

                                            <p>
                                                Try another search
                                                or add a new student.
                                            </p>

                                        </div>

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


<!-- THEME SCRIPT -->

<script src="../js/theme.js"></script>

</body>

</html>


<?php

if (isset($stmt)) {
    $stmt->close();
}

?>
```