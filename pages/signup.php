<?php

require_once "../config/database.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $full_name = trim($_POST["full_name"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    if (
        empty($full_name) ||
        empty($email) ||
        empty($password)
    ) {

        $message = "Please fill in all fields.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $message = "Please enter a valid email address.";

    } elseif (strlen($password) < 6) {

        $message = "Password must contain at least 6 characters.";

    } else {

        $check = $conn->prepare(
            "SELECT id FROM users WHERE email = ?"
        );

        $check->bind_param("s", $email);
        $check->execute();

        $result = $check->get_result();

        if ($result->num_rows > 0) {

            $message = "An account with that email already exists.";

        } else {

            $hashed_password =
                password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );

            $stmt = $conn->prepare(
                "INSERT INTO users
                (full_name, email, password)
                VALUES (?, ?, ?)"
            );

            $stmt->bind_param(
                "sss",
                $full_name,
                $email,
                $hashed_password
            );

            if ($stmt->execute()) {

                header("Location: login.php?registered=1");
                exit();

            } else {

                $message = "Registration failed. Please try again.";
            }

            $stmt->close();
        }

        $check->close();
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Create Account | StudentHub</title>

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

            <h1>Build a smarter student experience.</h1>

            <p>
                Create your account and manage student
                records and courses from one clean,
                centralized dashboard.
            </p>

        </div>


        <div class="auth-form">

            <h2>Create your account</h2>

            <p class="auth-subtitle">
                Get started in less than a minute.
            </p>


            <?php if (!empty($message)): ?>

                <div class="alert alert-danger">

                    <?php echo htmlspecialchars($message); ?>

                </div>

            <?php endif; ?>


            <form method="POST">

                <div class="form-group">

                    <label>Full Name</label>

                    <input
                        type="text"
                        name="full_name"
                        class="form-control"
                        placeholder="Your full name"
                        required
                    >

                </div>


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
                        placeholder="At least 6 characters"
                        required
                    >

                </div>


                <button
                    type="submit"
                    class="btn btn-primary btn-block">

                    Create Account

                </button>

            </form>


            <div class="auth-footer">

                Already have an account?

                <a href="login.php">
                    Sign in
                </a>

            </div>

        </div>

    </div>

</div>

</body>

</html>