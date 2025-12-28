<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-gray-100">
    <?php
    $loginImagePath = storage_path('Images' . DIRECTORY_SEPARATOR . 'login pic.png');
    $logoImagePath = storage_path('Images' . DIRECTORY_SEPARATOR . 'login logo.png');
    
    $loginImageData = null;
    if (file_exists($loginImagePath)) {
        $loginImageData = 'data:image/png;base64,' . base64_encode(file_get_contents($loginImagePath));
    }
    
    $logoImageData = null;
    if (file_exists($logoImagePath)) {
        $logoImageData = 'data:image/png;base64,' . base64_encode(file_get_contents($logoImagePath));
    }
    ?>

    <div class="flex min-h-screen flex-col md:flex-row">
        <div class="md:w-5/12 w-full h-60 md:h-auto bg-gray-300"
            style="<?php echo $loginImageData ? 'background-image:url(\'' . $loginImageData . '\');' : ''; ?> background-size:cover; background-position:top%;"></div>

        <div class="md:w-7/12 w-full flex items-center justify-center p-6 md:p-10 bg-[#d9b88f]">
            <div class="w-full max-w-md bg-white rounded-xl shadow-md p-6 md:p-8">
                <div class="w-full flex justify-center mb-4">
                    <?php if ($logoImageData): ?>
                    <img src="<?php echo $logoImageData; ?>" alt="Logo" class="h-14 w-auto" />
                    <?php else: ?>
                    <div class="text-xl font-semibold">Logo</div>
                    <?php endif; ?>
                </div>
                <h1 class="text-center text-2xl font-bold text-gray-800 mb-6">Log in</h1>

                <!-- Error Message Display -->
                <div id="errorMessage" class="hidden mb-4 p-3 bg-red-100 border border-red-400 text-red-700 rounded-lg"></div>

                <!-- Success Message Display -->
                <div id="successMessage" class="hidden mb-4 p-3 bg-green-100 border border-green-400 text-green-700 rounded-lg"></div>

                <form id="loginForm" class="space-y-4">
                    <?php echo csrf_field(); ?>

                    <div>
                        <label for="email" class="sr-only">Email</label>
                        <input id="email" name="email" type="email" required autocomplete="email"
                            placeholder="Your email"
                            class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2 text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-400" />
                    </div>

                    <div class="relative">
                        <label for="password" class="sr-only">Password</label>
                        <input id="password" name="password" type="password" required autocomplete="current-password"
                            placeholder="Your password"
                            class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2 pr-11 text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-400" />
                        <button type="button" id="togglePassword" aria-label="Toggle password visibility"
                            class="absolute inset-y-0 right-0 flex items-center px-3 text-gray-500">
                            <svg id="eyeIcon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" class="h-5 w-5">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M2.036 12.322a1.012 1.012 0 010-.644C3.423 7.51 7.36 4.5 12 4.5c4.64 0 8.577 3.01 9.964 7.178.07.207.07.437 0 .644C20.577 16.49 16.64 19.5 12 19.5c-4.64 0-8.577-3.01-9.964-7.178z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </button>
                    </div>

                    <div>
                        <label for="role" class="sr-only">Role</label>
                        <select id="role" name="role" required
                            class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2 text-gray-900 focus:outline-none focus:ring-2 focus:ring-gray-400">
                            <option value="">Select your role</option>
                            <option value="Resident">Resident</option>
                            <option value="Guard">Guard</option>
                            <option value="Admin">Admin</option>
                        </select>
                    </div>

                    <div class="flex justify-end">
                        <a href="<?php echo e(route('password.request')); ?>" class="text-sm text-gray-600 hover:text-gray-800">Forgot
                            Password?</a>
                    </div>

                    <button type="submit" id="loginButton"
                        class="w-full rounded-lg bg-[#d9b88f] py-2 text-white font-medium hover:opacity-90 focus:outline-none focus:ring-2 focus:ring-[#d9b88f]/60">
                        LOG IN
                    </button>
                </form>
                <div class="flex justify-center mt-4">
                    <a href="<?php echo e(route('visitor.dashboard')); ?>" class="text-sm text-gray-600 hover:text-gray-800 underline">
                        Browse as a Guest
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script>
        (function() {
            const passwordInput = document.getElementById('password');
            const toggleButton = document.getElementById('togglePassword');
            const eyeIcon = document.getElementById('eyeIcon');
            const loginForm = document.getElementById('loginForm');
            const roleSelect = document.getElementById('role');
            const errorMessage = document.getElementById('errorMessage');
            const successMessage = document.getElementById('successMessage');
            const loginButton = document.getElementById('loginButton');

            // Password toggle functionality
            if (toggleButton && passwordInput && eyeIcon) {
                toggleButton.addEventListener('click', function() {
                    const isPassword = passwordInput.getAttribute('type') === 'password';
                    passwordInput.setAttribute('type', isPassword ? 'text' : 'password');
                    if (isPassword) {
                        eyeIcon.setAttribute('d', '');
                        eyeIcon.innerHTML =
                            '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3.98 8.223C5.674 6.19 8.133 4.875 12 4.875c4.64 0 8.577 3.01 9.964 7.178.07.207.07.437 0 .644-.52 1.546-1.36 2.91-2.44 4.034M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 3l18 18" />';
                    } else {
                        eyeIcon.innerHTML =
                            '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2.036 12.322a1.012 1.012 0 010-.644C3.423 7.51 7.36 4.5 12 4.5c4.64 0 8.577 3.01 9.964 7.178.07.207.07.437 0 .644C20.577 16.49 16.64 19.5 12 19.5c-4.64 0-8.577-3.01-9.964-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>';
                    }
                });
            }

            // Show/Hide message functions
            function showMessage(element, message) {
                element.textContent = message;
                element.classList.remove('hidden');
                setTimeout(() => {
                    element.classList.add('hidden');
                }, 5000);
            }

            function hideMessages() {
                errorMessage.classList.add('hidden');
                successMessage.classList.add('hidden');
            }

            // Role-based authentication
            if (loginForm && roleSelect) {
                loginForm.addEventListener('submit', async function(e) {
                    e.preventDefault();
                    
                    const email = document.getElementById('email').value;
                    const password = document.getElementById('password').value;
                    const role = roleSelect.value;

                    if (!email || !password || !role) {
                        showMessage(errorMessage, 'Please fill in all fields');
                        return;
                    }

                    // Hide any existing messages
                    hideMessages();

                    // Disable login button and show loading state
                    loginButton.disabled = true;
                    loginButton.textContent = 'Logging in...';

                    try {
                        const response = await fetch('<?php echo e(route("custom.login")); ?>', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                            },
                            body: JSON.stringify({
                                email: email,
                                password: password,
                                role: role
                            })
                        });

                        const data = await response.json();

                        if (data.success) {
                            showMessage(successMessage, data.message);
                            // Redirect after a short delay
                            setTimeout(() => {
                                window.location.href = data.redirect_url;
                            }, 1000);
                        } else {
                            showMessage(errorMessage, data.message);
                        }
                    } catch (error) {
                        showMessage(errorMessage, 'An error occurred. Please try again.');
                    } finally {
                        // Re-enable login button
                        loginButton.disabled = false;
                        loginButton.textContent = 'LOG IN';
                    }
                });
            }
        })();
    </script>
</body>

</html>
