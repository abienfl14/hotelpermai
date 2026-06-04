<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | Hotel Pamulang Permai</title>

    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700,800&display=fallback">
    <link rel="stylesheet" href="{{ asset('adminlte') }}/plugins/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('adminlte') }}/plugins/icheck-bootstrap/icheck-bootstrap.min.css">
    <link rel="stylesheet" href="{{ asset('adminlte') }}/dist/css/adminlte.min.css">

    <style>
        body.login-page {
            min-height: 100vh;
            background:
                linear-gradient(rgba(7, 20, 40, .70), rgba(7, 20, 40, .70)),
                url('{{ asset("template/image/banner_bg.jpg") }}');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            font-family: 'Poppins', sans-serif;
        }

        .login-box {
            width: 430px;
        }

        .login-card {
            border: none;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 25px 60px rgba(0, 0, 0, .35);
            background: rgba(255, 255, 255, .96);
        }

        .login-header {
            padding: 35px 30px 25px;
            text-align: center;
            background: linear-gradient(135deg, #102a43, #1f4e79);
            color: white;
        }

        .login-header .hotel-icon {
            width: 70px;
            height: 70px;
            margin: 0 auto 15px;
            border-radius: 50%;
            background: rgba(255, 255, 255, .16);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            color: #ffd369;
        }

        .login-header h1 {
            font-size: 28px;
            font-weight: 800;
            margin: 0;
        }

        .login-header h1 span {
            color: #ffd369;
        }

        .login-header p {
            margin: 8px 0 0;
            font-size: 13px;
            color: #e5e7eb;
        }

        .login-body {
            padding: 32px;
        }

        .login-title {
            text-align: center;
            font-weight: 700;
            color: #102a43;
            margin-bottom: 25px;
        }

        .form-control {
            height: 48px;
            border-radius: 14px 0 0 14px;
            border: 1px solid #d8e2ef;
            font-size: 14px;
        }

        .input-group-text {
            border-radius: 0 14px 14px 0;
            border: 1px solid #d8e2ef;
            background: #f4f8fb;
            color: #1f4e79;
        }

        .btn-login {
            height: 46px;
            border-radius: 14px;
            border: none;
            background: linear-gradient(135deg, #1f4e79, #3b82c4);
            font-weight: 700;
            box-shadow: 0 10px 25px rgba(31, 78, 121, .30);
        }

        .btn-login:hover {
            background: linear-gradient(135deg, #163b5c, #1f4e79);
        }

        .register-text {
            text-align: center;
            margin-top: 22px;
            font-size: 14px;
        }

        .register-text a {
            color: #1f4e79;
            font-weight: 800;
        }

        .remember-row {
            margin-top: 5px;
            margin-bottom: 20px;
            color: #4b5563;
            font-size: 14px;
        }

        @media (max-width: 576px) {
            .login-box {
                width: 92%;
            }

            .login-body {
                padding: 24px;
            }

            .login-header h1 {
                font-size: 24px;
            }
        }
    </style>
</head>

<body class="hold-transition login-page">

<div class="login-box">

    <div class="card login-card">

        <div class="login-header">
            <div class="hotel-icon">
                <i class="fas fa-hotel"></i>
            </div>

            <h1>
                Hotel <span>Pamulang Permai</span>
            </h1>

            <p>
                Welcome back, please login to continue
            </p>
        </div>

        <div class="login-body">

            <h5 class="login-title">
                Sign In Account
            </h5>

            <form action="{{ route('login') }}" method="post">
                @csrf

                <div class="input-group mb-3">
                    <input
                        type="email"
                        placeholder="Email Address"
                        class="form-control @error('email') is-invalid @enderror"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autocomplete="email"
                        autofocus
                    >

                    <div class="input-group-append">
                        <div class="input-group-text">
                            <span class="fas fa-envelope"></span>
                        </div>
                    </div>

                    @error('email')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="input-group mb-3">
                    <input
                        type="password"
                        placeholder="Password"
                        class="form-control @error('password') is-invalid @enderror"
                        name="password"
                        required
                        autocomplete="current-password"
                    >

                    <div class="input-group-append">
                        <div class="input-group-text">
                            <span class="fas fa-lock"></span>
                        </div>
                    </div>

                    @error('password')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="remember-row">
                    <div class="icheck-primary">
                        <input
                            class="form-check-input"
                            type="checkbox"
                            name="remember"
                            id="remember"
                            {{ old('remember') ? 'checked' : '' }}
                        >

                        <label class="form-check-label" for="remember">
                            Remember Me
                        </label>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary btn-block btn-login">
                    <i class="fas fa-sign-in-alt mr-1"></i>
                    Sign In
                </button>

                <p class="register-text mb-0">
                    Don't have an account?
                    <a href="{{ route('register') }}">
                        Register Now
                    </a>
                </p>
            </form>

        </div>

    </div>

</div>

<script src="{{ asset('adminlte') }}/plugins/jquery/jquery.min.js"></script>
<script src="{{ asset('adminlte') }}/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('adminlte') }}/dist/js/adminlte.min.js"></script>

</body>
</html>