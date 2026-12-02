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
| Create CSRF token
|--------------------------------------------------------------------------
*/
if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

/*
|--------------------------------------------------------------------------
| Only allow POST requests
|--------------------------------------------------------------------------
*/
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: courses.php");
    exit();
}

/*
|--------------------------------------------------------------------------
| Validate CSRF token
|--------------------------------------------------------------------------
*/
$csrfToken = $_POST["csrf_token"] ?? "";

if (
    empty($csrfToken) ||
    !hash_equals($_SESSION["csrf_token"], $csrfToken)
) {
    header("Location: courses.php?error=invalid_request");
    exit();
}

/*
|--------------------------------------------------------------------------
| Get course ID
|--------------------------------------------------------------------------
*/
$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    header("Location: courses.php?error=invalid_course");
    exit();
}

/*
|--------------------------------------------------------------------------
| Check that course exists
|--------------------------------------------------------------------------
*/
$checkStmt = $conn->prepare(
    "SELECT id FROM courses WHERE id = ?"
);

$checkStmt->bind_param("i", $id);
$checkStmt->execute();

$result = $checkStmt->get_result();

if ($result->num_rows === 0) {
    $checkStmt->close();

    header("Location: courses.php?error=course_not_found");
    exit();
}

$checkStmt->close();

/*
|--------------------------------------------------------------------------
| Delete course
|--------------------------------------------------------------------------
*/
$deleteStmt = $conn->prepare(
    "DELETE FROM courses WHERE id = ?"
);

$deleteStmt->bind_param("i", $id);

if ($deleteStmt->execute()) {

    $deleteStmt->close();

    header("Location: courses.php?deleted=1");
    exit();

}

$deleteStmt->close();

header("Location: courses.php?error=delete_failed");
exit();