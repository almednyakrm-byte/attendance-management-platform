<?php
// login.php
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://cdn.tailwindcss.com" rel="stylesheet">
    <style>
        body {
            background-image: linear-gradient(to bottom, #2f4f7f, #2f4f7f);
            background-size: 100% 300px;
            background-position: 0% 100%;
            transition: background-position 1s linear;
        }
        .glassmorphic {
            background-color: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-radius: 10px;
            padding: 20px;
        }
        .glassmorphic::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: linear-gradient(to bottom, #2f4f7f, #2f4f7f);
            background-size: 100% 300px;
            background-position: 0% 100%;
            transition: background-position 1s linear;
        }
        .glassmorphic::after {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: linear-gradient(to bottom, #2f4f7f, #2f4f7f);
            background-size: 100% 300px;
            background-position: 0% 100%;
            transition: background-position 1s linear;
            mix-blend-mode: multiply;
        }
    </style>
</head>
<body>
    <div class="h-screen flex justify-center items-center">
        <div class="glassmorphic w-96 p-10 bg-white rounded-lg shadow-lg">
            <h1 class="text-3xl font-bold text-emerald-600 mb-4">Login</h1>
            <form id="login-form">
                <div class="mb-4">
                    <label for="username" class="block text-sm font-medium text-gray-700">Username</label>
                    <input type="text" id="username" name="username" class="block w-full p-2 mt-1 text-sm text-gray-700 bg-gray-100 rounded-lg border border-gray-300 focus:ring-emerald-600 focus:border-emerald-600" pattern="[A-Za-z\u0600-\u06FF0-9\s]+" required>
                </div>
                <div class="mb-4">
                    <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                    <input type="password" id="password" name="password" class="block w-full p-2 mt-1 text-sm text-gray-700 bg-gray-100 rounded-lg border border-gray-300 focus:ring-emerald-600 focus:border-emerald-600" required>
                </div>
                <button type="submit" class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded">Login</button>
                <p class="text-sm text-gray-700 mt-2">Don't have an account? <a href="register.php" class="text-emerald-600 hover:text-teal-500">Register</a></p>
            </form>
            <div id="error-alert" class="hidden mb-4">
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded" role="alert">
                    <strong class="font-bold">Error!</strong> <span id="error-message"></span>
                </div>
            </div>
        </div>
    </div>

    <script>
        const form = document.getElementById('login-form');
        const errorAlert = document.getElementById('error-alert');
        const errorMessage = document.getElementById('error-message');

        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            const username = document.getElementById('username').value;
            const password = document.getElementById('password').value;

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
                    errorAlert.classList.remove('hidden');
                    errorMessage.textContent = data.message;
                }
            } catch (error) {
                errorAlert.classList.remove('hidden');
                errorMessage.textContent = 'Error: ' + error.message;
            }
        });
    </script>
</body>
</html>


This code creates a premium-looking login page using Tailwind CSS and a glassmorphic layout. It includes a form for username and password input, with validation rules and a submit button. The form is submitted using AJAX with the Fetch API, and the response is handled dynamically. The page also includes a link to the registration page and displays error messages if the login fails.