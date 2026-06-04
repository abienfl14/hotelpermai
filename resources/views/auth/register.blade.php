<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register | Hotel Pamulang Permai</title>

    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700,800&display=fallback">
    <link rel="stylesheet" href="{{ asset('adminlte') }}/plugins/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('adminlte') }}/plugins/icheck-bootstrap/icheck-bootstrap.min.css">
    <link rel="stylesheet" href="{{ asset('adminlte') }}/dist/css/adminlte.min.css">

    <style>
        body.register-page {
            min-height: 100vh;
            background:
                linear-gradient(rgba(7, 20, 40, .72), rgba(7, 20, 40, .72)),
                url('{{ asset("template/image/banner_bg.jpg") }}');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            font-family: 'Poppins', sans-serif;
        }

        .register-box {
            width: 500px;
        }

        .register-card {
            border: none;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 25px 60px rgba(0, 0, 0, .35);
            background: rgba(255, 255, 255, .97);
        }

        .register-header {
            padding: 32px 30px 22px;
            text-align: center;
            background: linear-gradient(135deg, #102a43, #1f4e79);
            color: white;
        }

        .register-icon {
            width: 68px;
            height: 68px;
            margin: 0 auto 14px;
            border-radius: 50%;
            background: rgba(255, 255, 255, .16);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            color: #ffd369;
        }

        .register-header h1 {
            font-size: 28px;
            font-weight: 800;
            margin: 0;
        }

        .register-header h1 span {
            color: #ffd369;
        }

        .register-header p {
            margin: 8px 0 0;
            color: #e5e7eb;
            font-size: 13px;
        }

        .register-body {
            padding: 30px 34px;
        }

        .register-title {
            text-align: center;
            font-weight: 700;
            color: #102a43;
            margin-bottom: 22px;
        }

        .form-control {
            height: 46px;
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

        .btn-register {
            height: 46px;
            border-radius: 14px;
            border: none;
            background: linear-gradient(135deg, #1f4e79, #3b82c4);
            font-weight: 700;
            box-shadow: 0 10px 25px rgba(31, 78, 121, .30);
        }

        .btn-register:hover {
            background: linear-gradient(135deg, #163b5c, #1f4e79);
        }

        .login-text {
            text-align: center;
            margin-top: 18px;
            font-size: 14px;
        }

        .login-text a {
            color: #1f4e79;
            font-weight: 800;
        }

        .terms-row {
            margin-bottom: 18px;
            color: #4b5563;
            font-size: 14px;
        }

        .terms-row a {
            color: #1f4e79;
            font-weight: 700;
        }

        @media (max-width: 576px) {
            .register-box {
                width: 92%;
            }

            .register-body {
                padding: 24px;
            }

            .register-header h1 {
                font-size: 24px;
            }
        }
    </style>
</head>

<body class="hold-transition register-page">

<div class="register-box">

    <div class="card register-card">

        <div class="register-header">
            <div class="register-icon">
                <i class="fas fa-user-plus"></i>
            </div>

            <h1>
                Hotel <span>Pamulang Permai</span>
            </h1>

            <p>
                Create your account and start your reservation
            </p>
        </div>

        <div class="register-body">

            <h5 class="register-title">
                Register New Account
            </h5>

            <form action="{{ route('register') }}" method="post">
                @csrf

                <div class="input-group mb-3">
                    <input
                        type="text"
                        placeholder="Full Name"
                        class="form-control @error('name') is-invalid @enderror"
                        name="name"
                        value="{{ old('name') }}"
                        required
                        autocomplete="name"
                        autofocus
                    >

                    <div class="input-group-append">
                        <div class="input-group-text">
                            <span class="fas fa-user"></span>
                        </div>
                    </div>

                    @error('name')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="input-group mb-3">
                    <input
                        type="email"
                        placeholder="Email Address"
                        class="form-control @error('email') is-invalid @enderror"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autocomplete="email"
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
                        type="text"
                        placeholder="Phone Number"
                        class="form-control @error('phone') is-invalid @enderror"
                        name="phone"
                        value="{{ old('phone') }}"
                        required
                        autocomplete="phone"
                    >

                    <div class="input-group-append">
                        <div class="input-group-text">
                            <span class="fas fa-phone"></span>
                        </div>
                    </div>

                    @error('phone')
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
                        autocomplete="new-password"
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

                <div class="input-group mb-3">
                    <input
                        type="password"
                        placeholder="Confirm Password"
                        class="form-control"
                        name="password_confirmation"
                        required
                        autocomplete="new-password"
                    >

                    <div class="input-group-append">
                        <div class="input-group-text">
                            <span class="fas fa-lock"></span>
                        </div>
                    </div>
                </div>

                <div class="terms-row">
                    <div class="icheck-primary">
                        <input
                            type="checkbox"
                            id="agreeTerms"
                            name="terms"
                            required
                            value="agree"
                        >

                        <label for="agreeTerms">
                            I agree to the <a href="#">terms</a>
                        </label>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary btn-block btn-register">
                    <i class="fas fa-user-plus mr-1"></i>
                    Register
                </button>

                <p class="login-text mb-0">
                    Already have an account?
                    <a href="{{ route('login') }}">
                        Login Now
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