<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Kape Na!</title>
    <link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><text y=%22.9em%22 font-size=%2290%22>☕</text></svg>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Anton&display=swap');
        
        :root {
            --yellow: black;
            --red: #e74c3c;
            --white: #fff;
            --black: #222;
            --light-color: #777;
            --border: .2rem solid var(--black);
            --main-color: #d3ad7f;
            --admin-color: #3498db;
            --bg: #856731bd;
            --box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            outline: none;
            border: none;
            text-decoration: none;
            font-family: 'Anton', sans-serif;
        }

        body {
            background: var(--bg);
            color: #fff;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Header styles */
        .header {
            position: sticky;
            top: 0;
            left: 0;
            right: 0;
            background-color: var(--black);
            z-index: 1000;
            padding: 1.5rem 2rem;
            box-shadow: var(--box-shadow);
        }

        .header .flex {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .header .logo {
            font-size: 2.5rem;
            color: var(--white);
            display: flex;
            align-items: center;
        }

        .header .logo i {
            color: var(--main-color);
            margin-right: .5rem;
        }

        .header .navbar {
            display: flex;
        }

        .header .navbar a {
            margin: 0 1rem;
            font-size: 2rem;
            color: var(--white);
        }

        .header .navbar a:hover {
            color: var(--main-color);
        }

        .login-main {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }

        .login-container {
            background-color: var(--black);
            width: 100%;
            max-width: 50rem;
            padding: 4rem;
            border-radius: 1rem;
            box-shadow: 0 0.5rem 1.5rem rgba(0, 0, 0, 0.3);
            position: relative;
            border-top: 4px solid var(--admin-color);
        }

        .admin-badge {
            position: absolute;
            top: -15px;
            right: 20px;
            background-color: var(--admin-color);
            color: var(--white);
            padding: 0.5rem 1.5rem;
            border-radius: 2rem;
            font-size: 1.4rem;
            font-weight: bold;
            letter-spacing: 0.1rem;
        }

        .login-container h2 {
            text-align: center;
            color: var(--white);
            font-size: 3.5rem;
            margin-bottom: 3rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .login-container h2 i {
            color: var(--admin-color);
            margin-right: 1rem;
        }

        .login-container form {
            display: flex;
            flex-direction: column;
            gap: 2rem;
        }

        .login-container form .input-box {
            position: relative;
        }

        .login-container form .input-box input {
            width: 100%;
            padding: 1.5rem 1rem;
            font-size: 1.8rem;
            color: var(--white);
            background: transparent;
            border-bottom: 2px solid var(--admin-color);
            transition: border-color 0.3s;
        }

        .login-container form .input-box input:focus {
            border-color: var(--white);
        }

        .login-container form .input-box label {
            position: absolute;
            top: 50%;
            left: 1rem;
            transform: translateY(-50%);
            font-size: 1.8rem;
            color: var(--light-color);
            pointer-events: none;
            transition: all 0.3s;
        }

        .login-container form .input-box input:focus ~ label,
        .login-container form .input-box input:valid ~ label {
            top: -5px;
            left: 0;
            font-size: 1.5rem;
            color: var(--admin-color);
        }

        .login-container form .remember-forgot {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 1.6rem;
            margin: 1rem 0;
        }

        .login-container form .remember-forgot label {
            display: flex;
            align-items: center;
            color: var(--light-color);
            cursor: pointer;
        }

        .login-container form .remember-forgot input {
            margin-right: 0.5rem;
            width: 1.6rem;
            height: 1.6rem;
        }

        .login-container form .remember-forgot a {
            color: var(--admin-color);
            text-decoration: none;
        }

        .login-container form .remember-forgot a:hover {
            text-decoration: underline;
        }

        .login-container form .btn {
            width: 100%;
            padding: 1.5rem;
            background-color: var(--admin-color);
            color: var(--white);
            font-size: 2rem;
            font-weight: bold;
            border: none;
            border-radius: 0.5rem;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 1rem;
        }

        .login-container form .btn:hover {
            background-color: #2980b9;
            letter-spacing: .2rem;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(52, 152, 219, 0.3);
        }

        .login-container .back-home {
            text-align: center;
            margin-top: 2rem;
        }

        .login-container .back-home a {
            color: var(--white);
            font-size: 1.6rem;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            transition: color 0.3s;
        }

        .login-container .back-home a:hover {
            color: var(--main-color);
        }

        .login-container .back-home a i {
            margin-right: 0.5rem;
        }

        /* Error message styling */
        .error-message {
            color: var(--red);
            font-size: 1.6rem;
            margin-top: 0.5rem;
            text-align: center;
            padding: 1rem;
            background: rgba(231, 76, 60, 0.1);
            border-radius: 0.5rem;
            margin-bottom: 1rem;
            border: 1px solid var(--red);
        }

        /* Success message styling */
        .success-message {
            color: #2ecc71;
            font-size: 1.6rem;
            margin-top: 0.5rem;
            text-align: center;
            padding: 1rem;
            background: rgba(46, 204, 113, 0.1);
            border-radius: 0.5rem;
            margin-bottom: 1rem;
            border: 1px solid #2ecc71;
        }

        .info-box {
            background: rgba(52, 152, 219, 0.1);
            border-left: 4px solid var(--admin-color);
            padding: 1.5rem;
            margin-bottom: 2rem;
            border-radius: 0.5rem;
            font-size: 1.4rem;
            color: var(--light-color);
            line-height: 1.6;
        }

        .info-box i {
            color: var(--admin-color);
            margin-right: 0.5rem;
        }

        /* Responsive styles */
        @media (max-width: 768px) {
            .login-container {
                padding: 3rem;
            }
            
            .login-container h2 {
                font-size: 3rem;
            }

            .header .navbar {
                display: none;
            }
        }

        @media (max-width: 450px) {
            .login-container {
                padding: 2rem;
            }
            
            .login-container h2 {
                font-size: 2.5rem;
            }
            
            .login-container form .remember-forgot {
                flex-direction: column;
                gap: 1rem;
                align-items: flex-start;
            }
        }
    </style>
</head>
<body>
    <!-- Header section -->
    <header class="header">
        <div class="flex">
            <a href="/" class="logo">Kape Na! <i class="fas fa-coffee"></i></a>
            <nav class="navbar">
                <a href="/">Home</a>
            </nav>
        </div>
    </header>

    <main class="login-main">
        <div class="login-container">
            <span class="admin-badge"><i class="fas fa-shield-alt"></i> ADMIN</span>
            
            <h2><i class="fas fa-user-shield"></i> ADMIN LOGIN</h2>
            
            <div class="info-box">
                <i class="fas fa-info-circle"></i>
                This is the admin login portal. Enter your credentials to access the admin panel.
            </div>
            
            <!-- Display Error Messages -->
            @if ($errors->any())
                @foreach ($errors->all() as $error)
                    <div class="error-message"><i class="fas fa-exclamation-circle"></i> {{ $error }}</div>
                @endforeach
            @endif

            @if (session('success'))
                <div class="success-message"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>
            @endif
            
            <!-- Admin Login Form -->
            <form id="loginForm" action="{{ route('admin.login') }}" method="post">
                @csrf
                <div class="input-box">
                    <input type="email" name="email" id="email" value="{{ old('email') }}" required>
                    <label for="email">Admin Email</label>
                </div>
                <div class="input-box">
                    <input type="password" name="password" id="password" required>
                    <label for="password">Password</label>
                </div>
                <div class="remember-forgot">
                    <label><input type="checkbox" name="remember"> Remember me</label>
                </div>
                <button type="submit" class="btn">
                    <i class="fas fa-sign-in-alt"></i> Login
                </button>
            </form>
            <div class="back-home">
                <a href="/"><i class="fas fa-arrow-left"></i> Back to Home</a>
            </div>
        </div>
    </main>

    <script>
        // Add functionality to form inputs
        document.addEventListener('DOMContentLoaded', function() {
            const inputs = document.querySelectorAll('input');
            
            inputs.forEach(input => {
                // Check if input has value on page load (for old form data)
                if (input.value) {
                    input.parentElement.classList.add('focused');
                }
                
                input.addEventListener('focus', function() {
                    this.parentElement.classList.add('focused');
                });
                
                input.addEventListener('blur', function() {
                    if(!this.value) {
                        this.parentElement.classList.remove('focused');
                    }
                });
            });

            // Form validation
            const loginForm = document.getElementById('loginForm');
            
            loginForm.addEventListener('submit', function(e) {
                const email = document.getElementById('email').value;
                const password = document.getElementById('password').value;
                
                // Simple validation
                if (!email || !password) {
                    e.preventDefault();
                    alert('Please enter both email and password');
                    return;
                }
            });
        });
    </script>
</body>
</html>

