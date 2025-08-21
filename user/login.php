<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center h-screen">

  <div class="bg-white p-8 rounded-lg shadow-md w-full max-w-md">
    <h2 class="text-2xl font-bold text-center text-orange-500 mb-6">Login</h2>
    
    <form id="loginForm" class="space-y-4">
      <input type="email" name="email" placeholder="Email" required 
             class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-orange-400">

      <input type="password" name="password" placeholder="Password" required 
             class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-orange-400">

      <button type="submit" 
              class="w-full bg-orange-500 hover:bg-orange-600 text-white font-semibold py-2 rounded-md transition-colors duration-200">
        Login
      </button>
    </form>

    <p id="message" class="text-center text-red-500 mt-4"></p>
  </div>

  <script>
    const loginForm = document.getElementById('loginForm');
    const message = document.getElementById('message');

    loginForm.addEventListener('submit', async (e) => {
      e.preventDefault();
      message.textContent = '';

      const formData = new FormData(loginForm);
      const data = Object.fromEntries(formData.entries());

      try {
        const response = await fetch('../api/login_api.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify(data)
        });

        const result = await response.json();

        if (result.status === 'success') {
          // Store token in localStorage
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
