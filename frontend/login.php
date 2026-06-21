<!-- login.php -->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            background-image: linear-gradient(to bottom, #f7f7f7, #e5e5e5);
        }
        
        .glassmorphic {
            background-color: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        
        .gradient {
            background-image: linear-gradient(to bottom, #4f46e5, #6c5ce7);
            padding: 10px;
            border-radius: 10px;
        }
    </style>
</head>
<body class="bg-gray-100 h-screen">
    <div class="flex justify-center items-center h-screen">
        <div class="glassmorphic w-96 p-10 bg-white rounded-lg shadow-lg">
            <h2 class="text-2xl text-gray-800 font-bold mb-4">Login</h2>
            <form id="login-form">
                <div class="mb-4">
                    <label for="username" class="block text-gray-700 text-sm font-bold mb-2">Username</label>
                    <input type="text" id="username" name="username" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" pattern="[A-Za-z\u0600-\u06FF0-9\s]+" required>
                    <div id="username-error" class="text-red-500 text-xs italic"></div>
                </div>
                <div class="mb-4">
                    <label for="password" class="block text-gray-700 text-sm font-bold mb-2">Password</label>
                    <input type="password" id="password" name="password" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                    <div id="password-error" class="text-red-500 text-xs italic"></div>
                </div>
                <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Login</button>
                <p class="text-gray-600 text-sm mt-2">Don't have an account? <a href="register.php" class="text-blue-500 hover:text-blue-700">Register</a></p>
            </form>
        </div>
    </div>

    <script>
        const form = document.getElementById('login-form');
        const usernameInput = document.getElementById('username');
        const passwordInput = document.getElementById('password');
        const usernameError = document.getElementById('username-error');
        const passwordError = document.getElementById('password-error');

        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            usernameError.textContent = '';
            passwordError.textContent = '';
            const username = usernameInput.value.trim();
            const password = passwordInput.value.trim();
            if (username === '' || password === '') {
                if (username === '') {
                    usernameError.textContent = 'Username is required';
                }
                if (password === '') {
                    passwordError.textContent = 'Password is required';
                }
                return;
            }
            try {
                const response = await fetch('../backend/auth.php?action=login', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ username, password })
                });
                const data = await response.json();
                if (data.success) {
                    window.location.href = 'dashboard.php';
                } else {
                    if (data.error.username) {
                        usernameError.textContent = data.error.username;
                    }
                    if (data.error.password) {
                        passwordError.textContent = data.error.password;
                    }
                }
            } catch (error) {
                console.error(error);
                alert('Error logging in. Please try again later.');
            }
        });
    </script>
</body>
</html>


This code creates a premium-looking login page with a glassmorphic layout, gradients, and form validation using Tailwind CSS. The form is submitted using AJAX with the Fetch API, and the response is handled dynamically. The code also includes a link to the register page and standard HTML input pattern validators for Arabic and Latin characters.