<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>StudentHub | Student Management System</title>

    <link rel="stylesheet"
          href="css/style.css">

</head>

<body>

<div class="auth-page">

    <div
        style="
        max-width: 900px;
        width: 100%;
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 24px;
        padding: 60px;
        box-shadow: var(--shadow);
        text-align: center;
        ">

        <div class="logo"
             style="
             color: var(--text);
             justify-content: center;
             margin-bottom: 25px;
             ">

            <div
                class="logo-icon"
                style="
                background: rgba(37,99,235,0.1);
                color: var(--primary);
                ">

                🎓

            </div>

            <span>
                StudentHub
            </span>

        </div>


        <h1
            style="
            font-size: 44px;
            line-height: 1.1;
            margin-bottom: 18px;
            ">

            Modern Student
            <br>
            Management Made Simple

        </h1>


        <p
            style="
            color: var(--muted);
            max-width: 650px;
            margin: 0 auto 30px;
            ">

            Manage students, courses and academic records
            from one centralized platform designed for
            simplicity, efficiency and reliability.

        </p>


        <div
            style="
            display: flex;
            justify-content: center;
            gap: 12px;
            flex-wrap: wrap;
            ">

            <a href="pages/login.php"
               class="btn btn-primary">

                Sign In

            </a>

            <a href="pages/signup.php"
               class="btn btn-light">

                Create Account

            </a>

        </div>


        <div
            style="
            margin-top: 45px;
            display: grid;
            grid-template-columns:
                repeat(3, 1fr);
            gap: 15px;
            text-align: left;
            ">

            <div class="action-card">

                <h3>
                    👥 Students
                </h3>

                <p>
                    Register and manage
                    student records.
                </p>

            </div>


            <div class="action-card">

                <h3>
                    📚 Courses
                </h3>

                <p>
                    Organize and manage
                    available courses.
                </p>

            </div>


            <div class="action-card">

                <h3>
                    🔐 Secure
                </h3>

                <p>
                    Protected authentication
                    and user sessions.
                </p>

            </div>

        </div>

    </div>

</div>

</body>

</html>