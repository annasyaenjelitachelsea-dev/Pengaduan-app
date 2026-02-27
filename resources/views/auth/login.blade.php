<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <style>
        * {
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

       body {
    margin: 0;
    min-height: 100vh;
    background: #c9d4c4; /* sage green */
    display: flex;
    justify-content: center;
    align-items: center;
    font-family: 'Inter', 'Poppins', sans-serif;
}


        .login-wrapper {
    width: 900px;
    height: 520px;
    background: #f9fbf8;
    border-radius: 28px;
    display: flex;
    overflow: hidden;
    box-shadow: 0 30px 70px rgba(0,0,0,0.15);
    position: relative;
}


        .login-right {
    width: 45%;
    padding: 60px 50px;
    background: #f9fbf8;
    display: flex;
    flex-direction: column;
    justify-content: center;
}

        .login-right input {
    width: 100%;
    padding: 12px 14px;
    margin-bottom: 18px;
    border-radius: 8px;
    border: 1px solid #d1d9d4;
    font-size: 14px;
}

.login-right input:focus {
    outline: none;
    border-color: #4f6f5a;
}



        .login-right button {
    width: 100%;
    background: #4f6f5a;
    color: white;
    border: none;
    padding: 12px;
    border-radius: 8px;
    font-size: 14px;
    cursor: pointer;
    margin-top: 10px;
    transition: 0.3s;
}

.login-right button:hover {
    background: #415c4b;
}


        .error {
            color: #e53935;
            margin-bottom: 15px;
        }

        .success {
            color: #2e7d32;
            margin-bottom: 15px;
        }

        .register {
    margin-top: 20px;
    text-align: center;
}

.register a {
    color: #4f6f5a;
    font-size: 14px;
    text-decoration: none;
}

.register a:hover {
    text-decoration: underline;
}


        @media (max-width: 768px) {
            .login-wrapper {
                flex-direction: column;
            }

            .login-left {
                display: none;
            }
        }
    </style>
</head>
<body>

<div class="login-wrapper">
    <div class="login-left">
        <!-- Ganti gambar kalau mau -->
        <img src="https://cdn-icons-png.flaticon.com/512/3209/3209265.png" alt="login">
    </div>

    <div class="login-right">
        <h2>Login</h2>

        @if(session('error'))
            <div class="error">{{ session('error') }}</div>
        @endif

        @if(session('success'))
            <div class="success">{{ session('success') }}</div>
        @endif

        <form method="POST" action="/login">
            @csrf

            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>

            <button type="submit">Sign In</button>
        </form>

        <div class="register">
            <a href="/register">Register Siswa</a>
        </div>
    </div>
</div>

</body>
</html>
