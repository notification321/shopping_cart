<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Login</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body{
            background: linear-gradient(135deg,#0d6efd,#6f42c1);
            height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
        }

        .login-card{
            width:420px;
            background:#fff;
            border-radius:18px;
            padding:35px;
            box-shadow:0 15px 35px rgba(0,0,0,.2);
        }

        .login-icon{
            width:90px;
            height:90px;
            margin:auto;
            background:#0d6efd;
            color:#fff;
            border-radius:50%;
            display:flex;
            justify-content:center;
            align-items:center;
            font-size:40px;
            margin-bottom:20px;
        }

        h3{
            text-align:center;
            font-weight:bold;
            margin-bottom:5px;
        }

        .sub-title{
            text-align:center;
            color:gray;
            margin-bottom:30px;
        }

        .form-control{
            height:50px;
            border-radius:10px;
        }

        .input-group-text{
            border-radius:10px 0 0 10px;
            background:#f8f9fa;
        }

        .btn-login{
            height:50px;
            border-radius:10px;
            font-size:17px;
            font-weight:bold;
        }

        .forgot{
            text-decoration:none;
            font-size:14px;
        }
    </style>

</head>
<body>

<div class="login-card">

    <div class="login-icon">
        <i class="bi bi-person-workspace"></i>
    </div>

    <h3>Employee Login</h3>

    <p class="sub-title">
        Login to access your employee dashboard
    </p>

    <form method="post" action="Employee">
        @csrf

        <div class="mb-3">
            <label class="form-label">Email Address</label>

            <div class="input-group">
                <span class="input-group-text">
                    <i class="bi bi-envelope"></i>
                </span>

                <input
                    type="email"
                    name="email"
                    class="form-control"
                    placeholder="Enter Email">
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Password</label>

            <div class="input-group">
                <span class="input-group-text">
                    <i class="bi bi-lock"></i>
                </span>

                <input
                    type="password"
                    name="password"
                    class="form-control"
                    placeholder="Enter Password">
            </div>
        </div>

        <div class="d-flex justify-content-between mb-4">
            <div>
                <input type="checkbox">
                Remember Me
            </div>

            <a href="#" class="forgot">
                Forgot Password?
            </a>
        </div>

        <button class="btn btn-primary w-100 btn-login" type="submit" name="submit">
            <i class="bi bi-box-arrow-in-right"></i>
            Login
        </button>

    </form>

</div>

</body>
</html>
