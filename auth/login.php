<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Login</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
          rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:'Poppins', sans-serif;
        }

        body{

            height:100vh;

            background:
            linear-gradient(rgba(0,0,0,0.6),
            rgba(0,0,0,0.6)),
            url('../assets/images/banner.jpg');

            background-size:cover;
            background-position:center;

            display:flex;
            justify-content:center;
            align-items:center;
        }

        .login-box{

            width:400px;
            padding:40px;

            background:rgba(255,255,255,0.1);

            backdrop-filter:blur(10px);

            border-radius:20px;

            box-shadow:0 8px 32px rgba(0,0,0,0.3);

            color:white;
        }

        .login-box h2{

            text-align:center;
            margin-bottom:30px;

            font-weight:700;
        }

        .input-group-custom{

            position:relative;
            margin-bottom:25px;
        }

        .input-group-custom input{

            width:100%;
            padding:14px 45px 14px 15px;

            border:none;
            outline:none;

            border-radius:10px;

            background:rgba(255,255,255,0.2);

            color:white;
        }

        .input-group-custom input::placeholder{
            color:#ddd;
        }

        .input-group-custom i{

            position:absolute;

            right:15px;
            top:15px;

            color:#ddd;
        }

        .btn-login{

            width:100%;

            padding:14px;

            border:none;

            border-radius:10px;

            background:#ff6b35;

            color:white;

            font-weight:600;

            transition:0.3s;
        }

        .btn-login:hover{

            background:#e85a2a;
        }

        .extra{

            text-align:center;
            margin-top:20px;
        }

        .extra a{

            color:#ffb199;
            text-decoration:none;
        }

    </style>

</head>
<body>

<div class="login-box">

    <h2>LOGIN</h2>

    <form method="POST"
          action="proses_login.php">

        <!-- EMAIL -->
        <div class="input-group-custom">

            <input type="email"
                   name="email"
                   placeholder="Enter Email"
                   required>

            <i class="fa fa-envelope"></i>

        </div>

        <!-- PASSWORD -->
        <div class="input-group-custom">

            <input type="password"
                   name="password"
                   placeholder="Enter Password"
                   required>

            <i class="fa fa-lock"></i>

        </div>

        <!-- BUTTON -->
        <button type="submit"
                class="btn-login">

            LOGIN

        </button>

    </form>

    <div class="extra">

        <a href="../index.php">
            Back to Landing Page
        </a>

    </div>

</div>

</body>
</html>