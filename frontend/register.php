<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 h-screen">
    <div class="container mx-auto p-4 pt-6 md:p-12 lg:p-24 h-full">
        <div class="max-w-lg mx-auto p-8 bg-white rounded-lg shadow-lg">
            <h2 class="text-lg font-bold text-gray-700 mb-4">Register</h2>
            <form id="register-form">
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="username">Username</label>
                    <input class="appearance-none block w-full bg-gray-200 text-gray-700 border border-gray-200 rounded py-3 px-4 leading-tight focus:outline-none focus:bg-white focus:border-gray-500" id="username" type="text" name="username" placeholder="Username" pattern="[A-Za-z\u0600-\u06FF0-9\s]+" required>
                    <p class="text-red-500 text-xs italic" id="username-error"></p>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="email">Email</label>
                    <input class="appearance-none block w-full bg-gray-200 text-gray-700 border border-gray-200 rounded py-3 px-4 leading-tight focus:outline-none focus:bg-white focus:border-gray-500" id="email" type="email" name="email" placeholder="Email" required>
                    <p class="text-red-500 text-xs italic" id="email-error"></p>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="password">Password</label>
                    <input class="appearance-none block w-full bg-gray-200 text-gray-700 border border-gray-200 rounded py-3 px-4 leading-tight focus:outline-none focus:bg-white focus:border-gray-500" id="password" type="password" name="password" placeholder="Password" pattern="[A-Za-z0-9!@#$%^&*()_+=-{};:'<>,./?]" required>
                    <p class="text-red-500 text-xs italic" id="password-error"></p>
                </div>
                <button class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded" type="submit">Register</button>
            </form>
        </div>
    </div>

    <script>
        const form = document.getElementById('register-form');
        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            const username = document.getElementById('username').value;
            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;

            const response = await fetch('../backend/auth.php?action=register', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    username,
                    email,
                    password
                })
            });

            const data = await response.json();
            if (data.success) {
                alert('Registration successful!');
                window.location.href = 'login.php';
            } else {
                document.getElementById('username-error').innerText = data.username_error ? data.username_error : '';
                document.getElementById('email-error').innerText = data.email_error ? data.email_error : '';
                document.getElementById('password-error').innerText = data.password_error ? data.password_error : '';
            }
        });
    </script>
</body>
</html>


This code uses Tailwind CSS to create a premium-looking frontend page for user registration. The form fields are validated using JavaScript and pattern attribute on the input fields. The form data is submitted to the backend using AJAX. The backend should return a JSON response with success or error messages. The frontend then displays the error messages to the user.