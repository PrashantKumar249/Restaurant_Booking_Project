<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Book My Table</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center h-screen font-sans">
    <div class="bg-white shadow-lg rounded-lg p-8 w-full max-w-md">
        <h2 class="text-3xl font-bold text-orange-600 mb-6 text-center">Create an Account</h2>

        <form id="registerForm" class="space-y-6">
            <input type="text" name="name" placeholder="Full Name" required class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-orange-400 focus:outline-none">
            <input type="email" name="email" placeholder="Email" required class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-orange-400 focus:outline-none">
            <input type="tel" name="phone" placeholder="Phone" required class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-orange-400 focus:outline-none">
            <input type="password" name="password" placeholder="Password" required class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-orange-400 focus:outline-none">
            <input type="password" name="confirm_password" placeholder="Confirm Password" required class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-orange-400 focus:outline-none">
            <button type="submit" class="w-full bg-orange-600 text-white font-semibold py-3 rounded-lg hover:bg-orange-700 transition duration-200">Register & Login</button>
        </form>

        <p class="mt-6 text-gray-600 text-center">
            Already have an account? 
            <a href="login.php" class="text-orange-600 hover:underline font-medium">Login</a>
        </p>

        <p id="message" class="mt-4 text-center text-red-500"></p>
    </div>

    <script>
        const form = document.getElementById('registerForm');
        const message = document.getElementById('message');

        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            message.textContent = '';

            const formData = new FormData(form);
            const data = Object.fromEntries(formData.entries());

            try {
                const response = await fetch('../api/register_api.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(data)
                });

                const result = await response.json();

                if (result.status === 'success') {
                    localStorage.setItem('token', result.token);
                    window.location.href = 'index.php';
                } else {
                    message.textContent = result.message;
                }
            } catch (error) {
                message.textContent = 'An error occurred. Please try again.';
            }
        });
    </script>
</body>
</html>