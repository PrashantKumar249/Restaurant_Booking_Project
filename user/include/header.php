<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body>
    <header class="bg-white shadow-lg sticky top-0 z-50 transition-all duration-300">
        <nav class="container mx-auto flex items-center justify-between py-4 px-4 sm:px-6 lg:px-8">
            <div class="text-2xl sm:text-3xl font-bold text-orange-500 tracking-tight">Book My Table</div>
            <div id="navLinks" class="flex items-center space-x-2 sm:space-x-4 lg:space-x-6">
                <a href="index.php" class="text-gray-600 hover:text-orange-500">Home</a>
                <a href="#menu" class="text-gray-600 hover:text-orange-500">Menu</a>
                <a href="about.php" class="text-gray-600 hover:text-orange-500">About</a>
                <a href="#contact" class="text-gray-600 hover:text-orange-500">Contact</a>

                <!-- this is where we’ll inject the user -->
                <div id="userArea"></div>
            </div>

        </nav>
    </header>


    <script>
        document.addEventListener("DOMContentLoaded", async () => {
            const token = localStorage.getItem("token");
            const userArea = document.getElementById("userArea");

            if (token) {
                try {
                    const response = await fetch("../api/verify_token.php", {
                        method: "GET",
                        headers: {
                            "Authorization": "Bearer " + token
                        }
                    });
                    const result = await response.json();

                    if (result.status === "success") {
                        userArea.innerHTML = `👋 Hello, <b>${result.user.name}</b>`;
                    } else {
                        userArea.innerHTML = `<a href="login.php" class="text-blue-600">Login</a>`;
                    }
                } catch (err) {
                    userArea.innerHTML = `<a href="login.php" class="text-blue-600">Login</a>`;
                }
            } else {
                userArea.innerHTML = `<a href="login.php" class="text-blue-600">Login</a>`;
            }
            document.addEventListener("DOMContentLoaded", async () => {
                const token = localStorage.getItem("token");
                const userArea = document.getElementById("userArea");

                if (!userArea) return; // safety check

                if (token) {
                    try {
                        const response = await fetch("../api/verify_token.php", {
                            method: "GET",
                            headers: {
                                "Authorization": "Bearer " + token
                            }
                        });
                        const result = await response.json();

                        if (result.status === "success") {
                            userArea.innerHTML = `
                  <span class="text-gray-800 font-semibold">Hello, ${result.user.name}</span>
                  <button onclick="logout()" class="ml-3 bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded-full">Logout</button>
                `;
                        } else {
                            userArea.innerHTML = `<a href="login.php" class="text-white bg-orange-500 px-3 py-1 rounded-full">Login</a>`;
                        }
                    } catch (err) {
                        userArea.innerHTML = `<a href="login.php" class="text-white bg-orange-500 px-3 py-1 rounded-full">Login</a>`;
                    }
                } else {
                    userArea.innerHTML = `<a href="login.php" class="text-white bg-orange-500 px-3 py-1 rounded-full">Login</a>`;
                }
            });

            function logout() {
                localStorage.removeItem("token");
                window.location.href = "login.php";
            }

        });
    </script>

</body>

</html>