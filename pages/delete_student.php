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
    header("Location: students.php");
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
    header("Location: students.php?error=invalid_request");
    exit();
}

/*
|--------------------------------------------------------------------------
| Get student ID
|--------------------------------------------------------------------------
*/
$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    header("Location: students.php?error=invalid_student");
    exit();
}

/*
|--------------------------------------------------------------------------
| Check that student exists
|--------------------------------------------------------------------------
*/
$checkStmt = $conn->prepare(
    "SELECT id FROM students WHERE id = ?"
);

$checkStmt->bind_param("i", $id);
$checkStmt->execute();

$result = $checkStmt->get_result();

if ($result->num_rows === 0) {
    $checkStmt->close();

    header("Location: students.php?error=student_not_found");
    exit();
}

$checkStmt->close();

/*
|--------------------------------------------------------------------------
| Delete student
|--------------------------------------------------------------------------
*/
$deleteStmt = $conn->prepare(
    "DELETE FROM students WHERE id = ?"
);

$deleteStmt->bind_param("i", $id);

if ($deleteStmt->execute()) {

    $deleteStmt->close();

    header("Location: students.php?deleted=1");
    exit();

}

$deleteStmt->close();

header("Location: students.php?error=delete_failed");
exit();