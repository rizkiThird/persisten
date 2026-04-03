<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Nama Aplikasi Anda</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Poppins', 'sans-serif'],
                    },
                    colors: {
                        'brand-blue': '#4A72D4',
                        'brand-yellow': '#FFB72B',
                        'error-bg': '#FFF1F0',
                    }
                }
            }
        }
    </script>
</head>

<body class="bg-error-bg h-screen flex items-center justify-center p-6 antialiased font-sans">

    <div class="max-w-xl w-full text-center space-y-2">

        <div class="flex justify-center">
            @yield('slime-visual')
        </div>

        <div class="space-y-4">
            <h1 class="text-xs font-bold text-red-400 uppercase tracking-[0.2em]">
                Error @yield('code')
            </h1>

            <h2 class="text-4xl lg:text-5xl font-extrabold leading-tight text-gray-900 tracking-tight">
                @yield('headline')
            </h2>

            <p class="text-base font-medium text-gray-600 max-w-md mx-auto leading-relaxed">
                @yield('message')
            </p>
        </div>
    </div>

</body>

</html>
