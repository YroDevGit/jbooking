<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modern Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background-color: #f0f2f5;
        }

        .container {
            display: flex;
            width: 80%;
            max-width: 1200px;
            height: 700px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            border-radius: 20px;
            overflow: hidden;
        }

        .login-left {
            flex: 1;
            background-color: #fff;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 40px;
            text-align: center;
        }

        .login-header {
            margin-bottom: 40px;
        }

        .logo {
            margin-bottom: 20px;
            max-width: 100px;
            /* Adjust size as needed */
        }

        h1 {
            font-weight: 600;
            color: #333;
            margin-bottom: 10px;
        }

        p {
            color: #666;
        }

        .login-form {
            width: 100%;
            max-width: 400px;
        }

        .form-group {
            margin-bottom: 20px;
            text-align: left;
        }

        label {
            display: block;
            font-weight: 600;
            margin-bottom: 8px;
            color: #555;
        }

        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            box-sizing: border-box;
            transition: border-color 0.3s;
        }

        input:focus {
            outline: none;
            border-color: #007bff;
        }

        .login-button {
            width: 100%;
            padding: 15px;
            background-color: #007bff;
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .login-button:hover {
            background-color: #0056b3;
        }

        .forgot-password {
            margin-top: 15px;
        }

        .forgot-password a {
            color: #007bff;
            text-decoration: none;
            font-size: 14px;
        }

        .or-separator {
            display: flex;
            align-items: center;
            text-align: center;
            margin: 20px 0;
            color: #aaa;
        }

        .or-separator hr {
            flex-grow: 1;
            border: none;
            border-top: 1px solid #ddd;
        }

        .or-separator span {
            padding: 0 15px;
        }

        .social-button {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            background-color: #fff;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background-color 0.3s;
        }

        .social-button:hover {
            background-color: #f5f5f5;
        }

        .social-button img {
            margin-right: 10px;
        }

        .login-right {
            flex: 1;
            background: url('<?=assets('party.webp')?>') no-repeat center center/cover;
            /* Placeholder background image from Unsplash */
        }
        .right-content{
            color:white;
            display: flex;
            height: 100%;
            width: 100%;
            align-items: center;
            justify-content: center;
        }
        .right-content b{
            font-size: 30px;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="login-left">
            <div class="login-header">
                <img src="<?= assets('sources/logo.png') ?>" alt="Logo" class="logo">
                <h1>Welcome Back</h1>
                <p>Log in to your account to continue.</p>
            </div>
            <div class="login-form">
                <form id="loginForm">
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="text" id="email" placeholder="Enter your email">
                    </div>
                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" id="password" placeholder="Enter your password">
                    </div>
                    <button type="submit" class="login-button">Log In</button>
                </form>
                <p class="forgot-password">
                    <a href="#">Forgot Password?</a>
                </p>
                <div class="or-separator">
                    <hr><span>or</span>
                    <hr>
                </div>

            </div>
        </div>
        <div class="login-right">
            <div class="right-content">
                <b>EVENT BOOKING SYSTEM</b>
            </div>
        </div>
    </div>

    <script src="<?= assets('code/loading.js') ?>"></script>
    <script src="<?= assets('code/secure.js') ?>"></script>
    <?= import_twal() ?>
    <?= import_tyrux() ?>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const loginForm = document.getElementById('loginForm');
            loginForm.addEventListener('submit', (event) => {
                event.preventDefault();

                const email = document.querySelector("#email").value;
                const password = document.querySelector("#password").value;

                tyrax.post({
                    url: "user/login",
                    data: {
                        email: email,
                        password: password
                    },
                    before: () => LOADING.load(true),
                    done: () => LOADING.load(false),
                    response: (response) => {
                        if (response.code == 10) {
                            twal.err({
                                title: "Error",
                                text: response.message
                            });
                        } else if (response.code == 200) {
                            localStorage.setItem("uu", SECURE.encrypt(response.id));
                            const type = response.type;
                            if(type == "C"){
                            twal.ok({
                                title: "Success",
                                text: "Login success"
                            }).then(() => location.href = "?page=user/dashboard");
                        }
                        if(type == "A"){
                            twal.ok({
                                title: "Success",
                                text: "Login success"
                            }).then(() => location.href = "?page=admin/order");
                        }
                        }
                    }
                })
            });
        });
    </script>
</body>

</html>