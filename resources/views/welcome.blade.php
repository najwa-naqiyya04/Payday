<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PAYDAY</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- REMIX ICON --}}
    <link href="https://cdn.jsdelivr.net/npm/remixicon/fonts/remixicon.css" rel="stylesheet">

    <style>

        body{
            overflow: hidden;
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

        /* ANIMATION */
        @keyframes fadeLeft {
            from{
                opacity: 0;
                transform: translateX(-70px);
            }
            to{
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes fadeRight {
            from{
                opacity: 0;
                transform: translateX(70px);
            }
            to{
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes float {
            0%{
                transform: translateY(0px);
            }
            50%{
                transform: translateY(-12px);
            }
            100%{
                transform: translateY(0px);
            }
        }

        .left-content{
            animation: fadeLeft 1s ease;
        }

        .right-content{
            animation: fadeRight 1s ease;
        }

        .floating{
            animation: float 4s ease-in-out infinite;
        }

    </style>

</head>

<body class="min-h-screen bg-white">

    {{-- MAIN --}}
    <section class="w-full min-h-screen flex items-center justify-center px-8 lg:px-20">

        <div class="max-w-7xl w-full grid lg:grid-cols-2 items-center gap-10">

            {{-- LEFT --}}
            <div class="left-content">

                {{-- LOGO --}}
                <div class="flex items-center gap-3 mb-8">

                    <h2 class="text-2xl font-black text-gray-900 tracking-wide">
                        PAYDAY
                    </h2>

                </div>

                {{-- TITLE --}}
                <h1 class="text-5xl lg:text-7xl font-black leading-tight text-gray-900">

                    Payroll <br>
                    Management <br>

                    <span class="text-yellow-400">
                        Made Simple
                    </span>

                </h1>

                {{-- DESC --}}
                <p class="mt-7 text-lg text-gray-500 leading-relaxed max-w-xl">

                    PAYDAY membantu perusahaan mengelola data
                    karyawan, penggajian, dan laporan payroll
                    dengan tampilan modern, cepat, dan efisien.

                </p>

                {{-- BUTTON --}}
                <div class="mt-10">

                    <a href="{{ route('login') }}"
                        class="inline-flex items-center gap-3
                        px-8 py-4
                        bg-yellow-400 hover:bg-yellow-300
                        text-gray-900 font-bold
                        rounded-2xl
                        transition duration-300
                        shadow-[0_0_30px_rgba(250,204,21,0.55)]
                        hover:shadow-[0_0_45px_rgba(250,204,21,0.8)]
                        hover:-translate-y-1">

                        Masuk

                        <i class="ri-arrow-right-line text-xl"></i>

                    </a>

                </div>

            </div>

            {{-- RIGHT --}}
            <div class="right-content relative flex justify-center">

                {{-- BG SHAPE --}}
                <div class="absolute w-[420px] h-[420px] bg-green-100 rounded-full blur-3xl opacity-70"></div>

                {{-- IMAGE --}}
                <img
                    src="asset/welcome.jpeg"
                    alt="Payroll Illustration"
                    class="relative z-10 w-full max-w-[550px] floating"
                >

            </div>

        </div>

    </section>

</body>
</html>