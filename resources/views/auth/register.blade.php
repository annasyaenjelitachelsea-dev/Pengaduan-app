<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Register Siswa</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

    <style>
        body {
            min-height: 100vh;
            background: #cfd8c3;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: sans-serif;
        }

        .card {
            background: #fff;
            border-radius: 24px;
            padding: 40px;
            max-width: 900px;
            width: 100%;
            display: flex;
            gap: 40px;
            box-shadow: 0 20px 40px rgba(0,0,0,.15);
        }

        .illustration {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .form-area {
            flex: 1;
        }

        h2 {
            margin-bottom: 20px;
        }

        input {
            width: 100%;
            padding: 12px;
            margin-bottom: 16px;
            border-radius: 8px;
            border: 1px solid #ccc;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #4e6f5a;
            color: #fff;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }

        button:hover {
            background: #3d5a48;
        }

        .link {
            margin-top: 16px;
            text-align: center;
        }
    </style>
</head>
<body>

<div class="card">
    <div class="illustration">
         <img src="https://cdn-icons-png.flaticon.com/512/3062/3062634.png" alt="login">
    </div>

    <div class="form-area">
        <h2>Register Siswa</h2>

        <form method="POST" action="/register">
    @csrf

    <input type="text" name="name" placeholder="Nama" required>
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Password" required>

    <button type="submit">Register</button>

    <div class="link">
        <a href="/login">Login</a>
    </div>
</form>

    </div>
</div>

</body>
</html>
