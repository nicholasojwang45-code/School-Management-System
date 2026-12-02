<?php

session_start();

require_once "../config/database.php";

$message = "";
$message_type = "danger";

if (isset($_GET["registered"])) {
    $message = "Account created successfully. You can now sign in.";
    $message_type = "success";
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    if (empty($email) || empty($password)) {

        $message = "Please enter your email and password.";

    } else {

        $stmt = $conn->prepare(
            "SELECT id, full_name, email, password
             FROM users
             WHERE email = ?"
        );

        $stmt->bind_param("s", $email);
        $stmt->execute();

        $result = $stmt->get_result();

        if ($result->num_rows == 1) {

            $user = $result->fetch_assoc();

            if (password_verify($password, $user["password"])) {

                $_SESSION["user_id"] = $user["id"];
                $_SESSION["full_name"] = $user["full_name"];
                $_SESSION["email"] = $user["email"];

                header("Location: dashboard.php");
                exit();

            } else {

                $message = "Invalid email or password.";
            }

        } else {

            $message = "Invalid email or password.";
        }

        $stmt->close();
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Sign In | StudentHub</title>

    <link rel="stylesheet"
          href="../css/style.css">

</head>

<body>

<div class="auth-page">

    <div class="auth-container">

        <div class="auth-brand">

            <div class="logo">
                <div class="logo-icon">🎓</div>
                <span>StudentHub</span>
            </div>

            <h1>Manage students with confidence.</h1>

            <p>
                A modern academic management platform
                designed to make student and course
                administration simple.
            </p>

        </div>


        <div class="auth-form">

            <h2>Welcome back</h2>

            <p class="auth-subtitle">
                Sign in to access your dashboard.
            </p>

            <?php if (!empty($message)): ?>

                <div class="alert alert-<?php echo $message_type; ?>">
                    <?php echo htmlspecialchars($message); ?>
                </div>

            <?php endif; ?>


            <form method="POST">

                <div class="form-group">

                    <label>Email Address</label>

                    <input
                        type="email"
                        name="email"
                        class="form-control"
                        placeholder="you@example.com"
                        required
                    >

                </div>


                <div class="form-group">

                    <label>Password</label>

                    <input
                        type="password"
                        name="password"
                        class="form-control"
                        placeholder="Enter your password"
                        required
                    >

                </div>


                <button
                    type="submit"
                    class="btn btn-primary btn-block">

                    Sign In

                </button>

            </form>


            <div class="auth-footer">

                Don't have an account?

                <a href="signup.php">
                    Create one
                </a>

            </div>

        </div>

    </div>

</div>

</body>

</html>