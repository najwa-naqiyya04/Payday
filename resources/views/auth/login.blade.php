{{-- resources/views/auth/auth.blade.php --}}

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PAYDAY AUTH</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>

        *{
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: sans-serif;
        }

        body{
            width: 100%;
            height: 100vh;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;

            background:
                linear-gradient(
                    135deg,
                    #ecfdf5,
                    #fefce8
                );
        }

        .container{
            position: relative;
            width: 1000px;
            height: 600px;
            background: #14532d;
            border-radius: 10px;
            overflow: hidden;

            box-shadow:
                0 0 20px rgba(34,197,94,.4),
                0 0 60px rgba(250,204,21,.25);
        }

        .container::before{
            content: '';
            position: absolute;
            width: 150%;
            height: 100%;

            background:
                linear-gradient(
                    135deg,
                    #15803d,
                    #22c55e,
                    #facc15
                );

            clip-path: polygon(0 0, 55% 0, 40% 100%, 0% 100%);
            transition: 1s ease-in-out;
            z-index: 1;
        }

        .container.active::before{
            clip-path: polygon(60% 0, 100% 0, 100% 100%, 45% 100%);
        }

        .form-box{
            position: absolute;
            top: 0;
            width: 50%;
            height: 100%;
            display: flex;
            justify-content: center;
            flex-direction: column;
            padding: 0 70px;
            z-index: 2;
            transition: .8s ease-in-out;
        }

        .login-box{
            left: 0;
        }

        .container.active .login-box{
            left: -50%;
            opacity: 0;
        }

        .register-box{
            right: -50%;
            opacity: 0;
        }

        .container.active .register-box{
            right: 0;
            opacity: 1;
        }

        .info-box{
            position: absolute;
            top: 0;
            width: 50%;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: center;
            z-index: 2;
            color: white;
            transition: .8s ease-in-out;
        }

        .info-login{
            right: 0;
            align-items: center;
            text-align: center;
            padding: 0 60px 0 150px;
        }

        .container.active .info-login{
            right: -50%;
            opacity: 0;
        }

        .info-register{
            left: -50%;
            align-items: center;
            text-align: center;
            padding: 0 150px 0 60px;
            opacity: 0;
        }

        .container.active .info-register{
            left: 0;
            opacity: 1;
        }

        h1{
            font-size: 55px;
            margin-bottom: 10px;
            font-weight: 800;
        }

        .subtitle{
            font-size: 16px;
            line-height: 1.6;
            color: rgba(255,255,255,.9);
        }

        .input-box{
            position: relative;
            width: 100%;
            margin: 18px 0;
        }

        .input-box input{
            width: 100%;
            padding: 14px 18px;
            background: transparent;
            border: none;
            border-bottom: 2px solid rgba(255,255,255,.5);
            outline: none;
            color: white;
            font-size: 15px;
        }

        .input-box input::placeholder{
            color: rgba(255,255,255,.55);
        }

        .form-title{
            color: #fef08a;
            font-size: 45px;
            margin-bottom: 25px;
            font-weight: 800;
        }

        .btn{
            width: 100%;
            padding: 14px;
            border: none;
            outline: none;
            border-radius: 999px;
            margin-top: 20px;
            cursor: pointer;
            font-weight: 700;
            font-size: 15px;
            color: #14532d;

            background:
                linear-gradient(
                    135deg,
                    #fde047,
                    #facc15
                );

            box-shadow:
                0 0 15px rgba(250,204,21,.45);

            transition: .4s;
        }

        .btn:hover{
            transform: scale(1.03);

            background:
                linear-gradient(
                    135deg,
                    #facc15,
                    #eab308
                );
        }

        .switch-text{
            margin-top: 25px;
            color: rgba(255,255,255,.8);
            text-align: center;
        }

        .switch-text button{
            background: transparent;
            border: none;
            color: #fde047;
            cursor: pointer;
            font-weight: 700;
        }

        .logo{
            position: absolute;
            top: 30px;
            left: 40px;
            z-index: 10;
            color: #fef08a;
            font-size: 24px;
            font-weight: 800;
            letter-spacing: 2px;
        }

        @media(max-width: 900px){

            .container{
                width: 95%;
                height: 700px;
            }

            .container::before{
                width: 100%;
                height: 40%;
                top: 0;
                clip-path: polygon(0 0,100% 0,100% 100%,0 75%);
            }

            .container.active::before{
                clip-path: polygon(0 25%,100% 0,100% 100%,0 100%);
            }

            .form-box{
                width: 100%;
                height: 60%;
                bottom: 0;
                padding: 40px;
            }

            .login-box{
                left: 0;
            }

            .container.active .login-box{
                left: 0;
                bottom: -100%;
            }

            .register-box{
                right: 0;
                bottom: -100%;
            }

            .container.active .register-box{
                bottom: 0;
            }

            .info-box{
                width: 100%;
                height: 40%;
                padding: 30px;
            }

            .info-login{
                top: 0;
                right: 0;
                padding: 40px;
            }

            .container.active .info-login{
                top: -40%;
                right: 0;
            }

            .info-register{
                left: 0;
                top: -40%;
                padding: 40px;
            }

            .container.active .info-register{
                top: 0;
            }

            h1{
                font-size: 40px;
            }

        }

    </style>

</head>

<body>

    <div class="container">

        {{-- LOGO --}}
        <div class="logo">
            PAYDAY
        </div>

        {{-- LOGIN FORM --}}
        <div class="form-box login-box">

            <form method="POST" action="{{ route('login') }}">

                @csrf

                <h2 class="form-title">
                    Login
                </h2>

                <div class="input-box">
                    <input
                        type="email"
                        name="email"
                        placeholder="Email"
                        required
                    >
                </div>

                <div class="input-box">
                    <input
                        type="password"
                        name="password"
                        placeholder="Password"
                        required
                    >
                </div>

                <button type="submit" class="btn">
                    Login
                </button>

                <div class="switch-text">
                    Belum punya akun ?
                    <button type="button" id="show-register">
                        Sign Up
                    </button>
                </div>

            </form>

        </div>

        {{-- REGISTER FORM --}}
        <div class="form-box register-box">

            <form method="POST" action="{{ route('register') }}">

                @csrf

                <h2 class="form-title">
                    Register
                </h2>

                <div class="input-box">
                    <input
                        type="text"
                        name="name"
                        placeholder="Username"
                        required
                    >
                </div>

                <div class="input-box">
                    <input
                        type="email"
                        name="email"
                        placeholder="Email"
                        required
                    >
                </div>

                <div class="input-box">
                    <input
                        type="password"
                        name="password"
                        placeholder="Password"
                        required
                    >
                </div>

                <button type="submit" class="btn">
                    Register
                </button>

                <div class="switch-text">
                    Sudah punya akun ?
                    <button type="button" id="show-login">
                        Sign In
                    </button>
                </div>

            </form>

        </div>

        {{-- LOGIN INFO --}}
        <div class="info-box info-login">

            <h1>
                WELCOME <br>
                BACK!
            </h1>

            <p class="subtitle">
                Kelola penggajian dengan lebih mudah dan cepat menggunakan sistem dashboard PAYDAY.
            </p>

        </div>

        {{-- REGISTER INFO --}}
        <div class="info-box info-register">

            <h1>
                HELLO <br>
                FRIEND!
            </h1>

            <p class="subtitle">
                Buat akun PAYDAY Anda dan mulai kelola gaji secara profesional.
            </p>

        </div>

    </div>

    <script>

        const container = document.querySelector('.container');

        const showRegister = document.getElementById('show-register');

        const showLogin = document.getElementById('show-login');

        showRegister.addEventListener('click', () => {
            container.classList.add('active');
        });

        showLogin.addEventListener('click', () => {
            container.classList.remove('active');
        });

    </script>

</body>
</html>