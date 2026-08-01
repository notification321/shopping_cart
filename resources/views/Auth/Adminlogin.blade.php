<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background: linear-gradient(135deg,#0d6efd,#6610f2);
            min-height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
        }

        .login-card{
            width:420px;
            border:none;
            border-radius:20px;
            box-shadow:0 15px 35px rgba(0,0,0,.25);
            overflow:hidden;
        }

        .login-header{
            background:#0d6efd;
            color:white;
            padding:30px;
            text-align:center;
        }

        .login-header h2{
            font-weight:bold;
            margin-bottom:5px;
        }

        .login-body{
            padding:35px;
            background:white;
        }

        .form-control{
            height:50px;
            border-radius:10px;
        }

        .btn-login{
            height:50px;
            border-radius:10px;
            font-size:18px;
            font-weight:600;
        }

        .logo{
            width:70px;
            height:70px;
            background:white;
            color:#0d6efd;
            border-radius:50%;
            display:flex;
            align-items:center;
            justify-content:center;
            font-size:30px;
            margin:auto;
            margin-bottom:15px;
        }
    </style>
</head>
<body>

<div class="card login-card">

    <div class="login-header">

        <div class="logo">
            🛒
        </div>

        <h2>Admin Panel</h2>
        <p class="mb-0">Shopping Cart Management</p>

    </div>

    <div class="login-body">

        <form method="post" action="addlogin">
     @csrf

            <div class="mb-3">
                <label class="form-label">Email Address</label>
                <input type="email" class="form-control" name="email" placeholder="Enter email">
            </div>

            <div class="mb-4">
                <label class="form-label">Password</label>
                <input type="password" class="form-control" name="password" placeholder="Enter password">
            </div>

            <div class="d-flex justify-content-between mb-4">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox">
                    <label class="form-check-label">
                        Remember Me
                    </label>
                </div>

                <a href="#" class="text-decoration-none">
                    Forgot Password?
                </a>
            </div>

            <!-- <button class="btn btn-primary w-100 btn-login" name="submit">
                Login
            </button> -->
            <button type="submit"  name="submit" class="btn btn-primary w-100 btn-login">
    Login
</button>

        </form>

    </div>

</div>

</body>
</html>
