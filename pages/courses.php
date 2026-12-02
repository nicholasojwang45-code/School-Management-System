<?php

session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

require_once "../config/database.php";


/*
|--------------------------------------------------------------------------
| SEARCH
|--------------------------------------------------------------------------
*/

$search = "";

if (isset($_GET["search"])) {
    $search = trim($_GET["search"]);
}


/*
|--------------------------------------------------------------------------
| GET COURSES
|--------------------------------------------------------------------------
*/

if (!empty($search)) {

    $stmt = $conn->prepare(
        "SELECT id,
                course_code,
                course_name,
                description
         FROM courses
         WHERE course_code LIKE ?
            OR course_name LIKE ?
            OR description LIKE ?
         ORDER BY id DESC"
    );

    $searchTerm = "%" . $search . "%";

    $stmt->bind_param(
        "sss",
        $searchTerm,
        $searchTerm,
        $searchTerm
    );

    $stmt->execute();

    $result = $stmt->get_result();

} else {

    $result = $conn->query(
        "SELECT id,
                course_code,
                course_name,
                description
         FROM courses
         ORDER BY id DESC"
    );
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

<?php

$successMessage = "";
$errorMessage = "";

if (isset($_GET["added"]) && $_GET["added"] == "1") {
    $successMessage = "Course added successfully.";
}

if (isset($_GET["updated"]) && $_GET["updated"] == "1") {
    $successMessage = "Course updated successfully.";
}

if (isset($_GET["deleted"]) && $_GET["deleted"] == "1") {
    $successMessage = "Course deleted successfully.";
}

if (isset($_GET["error"])) {

    switch ($_GET["error"]) {

        case "invalid_request":
            $errorMessage = "Invalid security request. Please try again.";
            break;

        case "invalid_course":
            $errorMessage = "Invalid course record.";
            break;

        case "course_not_found":
            $errorMessage = "The selected course could not be found.";
            break;

        case "delete_failed":
            $errorMessage = "The course could not be deleted.";
            break;

        default:
            $errorMessage = "Something went wrong. Please try again.";
            break;
    }
}

?>

<?php if (!empty($successMessage)): ?>

    <div class="alert alert-success">
        <span class="alert-icon">✓</span>

        <div>
            <?php echo htmlspecialchars($successMessage); ?>
        </div>
    </div>

<?php endif; ?>


<?php if (!empty($errorMessage)): ?>

    <div class="alert alert-error">
        <span class="alert-icon">!</span>

        <div>
            <?php echo htmlspecialchars($errorMessage); ?>
        </div>
    </div>

<?php endif; ?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Courses | StudentHub</title>

    <link rel="stylesheet"
          href="../css/style.css">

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
                🎓
            </div>

            <span>
                StudentHub
            </span>

        </div>


        <!-- NAVIGATION -->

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
               class="nav-link">

                ➕

                <span>
                    Add Course
                </span>

            


        </nav>


        <!-- SIDEBAR BOTTOM -->

        <div class="sidebar-bottom">

            <a href="logout.php" class="nav-link logout-link">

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


        <!-- =================================================
             TOPBAR
        ================================================== -->

        <header class="topbar">

            <div class="topbar-title">

                <strong>
                    Courses
                </strong>

            </div>


            <div class="topbar-actions">


                <!-- THEME BUTTON -->

                <button
                    id="themeToggle"
                    class="theme-toggle"
                    type="button"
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
                            echo htmlspecialchars(
                                $session_name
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


            <!-- =================================================
                 PAGE HEADER
            ================================================== -->

            <div class="page-header">

                <div>

                    <h1>
                        Courses
                    </h1>

                    <p>
                        Manage courses offered by your institution.
                    </p>

                </div>


                <a href="add_course.php"
                   class="btn btn-primary">

                    Add Course

                </a>

            </div>



            <!-- =================================================
                 SUCCESS MESSAGE
            ================================================== -->

            <?php if (isset($_GET["updated"])): ?>

                <div class="alert alert-success">

                    ✓ Course updated successfully.

                </div>

            <?php endif; ?>


            <?php if (isset($_GET["deleted"])): ?>

                <div class="alert alert-success">

                    ✓ Course deleted successfully.

                </div>

            <?php endif; ?>



            <!-- =================================================
                 SEARCH CARD
            ================================================== -->

            <div class="card">

                <div class="card-body">


                    <form method="GET"
                          class="search-bar">


                        <input
                            type="text"
                            name="search"
                            class="form-control"
                            placeholder="Search by course code, name or description..."
                            value="<?php
                                echo htmlspecialchars($search);
                            ?>"
                        >


                        <button
                            type="submit"
                            class="btn btn-primary">

                            🔎 Search

                        </button>


                        <?php if (!empty($search)): ?>

                            <a href="courses.php"
                               class="btn btn-light">

                                Clear

                            </a>

                        <?php endif; ?>


                    </form>

                </div>

            </div>



            <!-- =================================================
                 COURSE TABLE
            ================================================== -->

            <div class="card">

                <div class="card-header">

                    <div>

                        <h2>
                            Course Records
                        </h2>

                        <p class="card-subtitle">

                            <?php
                            if (!empty($search)) {

                                echo "Search results for \"" .
                                    htmlspecialchars($search) .
                                    "\"";

                            } else {

                                echo "All courses registered in the system.";

                            }
                            ?>

                        </p>

                    </div>


                    <a href="add_course.php"
                       class="btn btn-primary">

                        New Course

                    </a>

                </div>


                <div class="card-body">


                    <div class="table-wrapper">

                        <table class="table">


                            <thead>

                            <tr>

                                <th>
                                    Course Code
                                </th>

                                <th>
                                    Course Name
                                </th>

                                <th>
                                    Description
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
                                    $course =
                                    $result->fetch_assoc()
                                ): ?>


                                    <tr>


                                        <!-- COURSE CODE -->

                                        <td>

                                            <span class="badge badge-blue">

                                                <?php
                                                echo htmlspecialchars(
                                                    $course["course_code"]
                                                );
                                                ?>

                                            </span>

                                        </td>



                                        <!-- COURSE NAME -->

                                        <td>

                                            <strong>

                                                <?php
                                                echo htmlspecialchars(
                                                    $course["course_name"]
                                                );
                                                ?>

                                            </strong>

                                        </td>



                                        <!-- DESCRIPTION -->

                                        <td>

                                            <?php

                                            $description =
                                                $course["description"];

                                            if (
                                                strlen($description) > 80
                                            ) {

                                                echo htmlspecialchars(
                                                    substr(
                                                        $description,
                                                        0,
                                                        80
                                                    )
                                                ) . "...";

                                            } else {

                                                echo htmlspecialchars(
                                                    $description
                                                );

                                            }

                                            ?>

                                        </td>



                                        <!-- ACTIONS -->

                                        <td>

                                            <div class="table-actions">


                                                <!-- EDIT -->

                                                <a
                                                    href="edit_course.php?id=<?php echo (int) $course["id"]; ?>"
                                                    class="btn btn-sm btn-secondary">

                                                    ✏️ Edit

                                                </a>



                                                <!-- DELETE -->

                                                <a
                                                    href="delete_course.php?id=<?php echo (int) $course["id"]; ?>"
                                                    class="btn btn-sm btn-danger"
                                                    onclick="return confirm('Are you sure you want to delete this course?');">

                                                    🗑️ Delete

                                                </a>


                                            </div>

                                        </td>


                                    </tr>


                                <?php endwhile; ?>


                            <?php else: ?>


                                <!-- EMPTY STATE -->

                                <tr>

                                    <td colspan="4">

                                        <div class="empty-state">

                                            <div class="empty-state-icon">
                                                📚
                                            </div>


                                            <strong>
                                                No courses found
                                            </strong>


                                            <p>

                                                <?php if (!empty($search)): ?>

                                                    No courses matched your search.
                                                    Try another search term.

                                                <?php else: ?>

                                                    No courses have been added yet.

                                                <?php endif; ?>

                                            </p>


                                            <?php if (!empty($search)): ?>

                                                <a href="courses.php"
                                                   class="btn btn-secondary">

                                                    Clear Search

                                                </a>

                                            <?php else: ?>

                                                <a href="add_course.php"
                                                   class="btn btn-primary">

                                                    Add First Course

                                                </a>

                                            <?php endif; ?>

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


<!-- THEME JAVASCRIPT -->

<script src="../js/theme.js"></script>

</body>

</html>