document.addEventListener("DOMContentLoaded", function () {

    const savedTheme = localStorage.getItem("studenthub-theme");

    if (savedTheme === "dark") {
        document.body.classList.add("dark-mode");
    }

    const themeButton = document.getElementById("themeToggle");

    if (themeButton) {

        updateThemeIcon();

        themeButton.addEventListener("click", function () {

            document.body.classList.toggle("dark-mode");

            const isDark =
                document.body.classList.contains("dark-mode");

            localStorage.setItem(
                "studenthub-theme",
                isDark ? "dark" : "light"
            );

            updateThemeIcon();
        });
    }

    function updateThemeIcon() {

        const button =
            document.getElementById("themeToggle");

        if (!button) {
            return;
        }

        if (document.body.classList.contains("dark-mode")) {

            button.innerHTML = "☀️";

            button.title = "Switch to light mode";

        } else {

            button.innerHTML = "🌙";

            button.title = "Switch to dark mode";
        }
    }
});