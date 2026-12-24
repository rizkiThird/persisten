<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk | PERSISTEN</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('img/logo.svg') }}">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        @keyframes slime-auto-only-left {

            0%,
            15% {
                transform: rotate(0deg) scale(1, 1);
            }

            25%,
            40% {
                transform: rotate(-10deg) scale(1.02, 0.98);
            }

            45% {
                transform: rotate(0deg) scale(1, 1);
            }

            50% {
                transform: scale(1.15, 0.85);
            }

            55% {
                transform: scale(0.95, 1.05);
            }

            60% {
                transform: scale(1, 1);
            }

            65%,
            100% {
                transform: rotate(0deg) scale(1, 1);
            }
        }

        @keyframes slime-breathe-soft {

            0%,
            100% {
                transform: scale(1, 1);
            }

            50% {
                transform: scale(1.01, 0.99);
            }
        }

        .slime-auto-left {
            transform-origin: bottom center;
            animation: slime-breathe-soft 3s ease-in-out infinite, slime-auto-only-left 7s ease-in-out infinite;
        }

        .slime-shadow {
            filter: drop-shadow(0 15px 30px rgba(0, 0, 0, 0.3));
        }

        body {
            overflow-x: hidden;
        }
    </style>
</head>

<body class="bg-white font-['Poppins'] min-h-screen">

    <div class="max-w-[1440px] mx-auto relative min-h-screen flex flex-col overflow-hidden">

        <div
            class="fixed top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 max-w-[1440px] lg:left-auto lg:right-[-15vw] lg:translate-x-0 h-[90vh] md:h-[110vh] lg:h-[130vh] aspect-square bg-[#4A69BD] rounded-full z-0 flex items-center justify-center lg:justify-start opacity-90 lg:opacity-100 transition-all duration-700 ease-in-out">
            <div class="slime-auto-left w-[300px] md:w-[450px] lg:w-[550px] lg:ml-10 mb-10 relative z-10">
                <object data="{{ asset('storage/'Pet(tanpa_animasi).svg') }}" type="image/svg+xml"
                    class="pointer-events-none select-none w-full h-auto slime-shadow"></object>
            </div>
        </div>

        <nav class="flex  justify-between items-center bg-gray-100 rounded-full mx-4 md:mx-10 mt-4 relative z-10">
            <div class="w-20 md:w-28 h-12 bg-blue-400 rounded-full flex-shrink-0"></div>



            <div class="flex items-center gap-2">
                <div class="w-20 md:w-28 h-12 bg-[#FBBA16] rounded-full flex-shrink-0"></div>

                <button @click="open = true"
                    class="lg:hidden p-2 text-gray-600 hover:bg-gray-200 rounded-full transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16m-7 6h7" />
                    </svg>
                </button>
            </div>
        </nav>

        <main class="relative z-20 flex-grow flex items-center py-10">
            <div class="max-w-[1440px] mx-auto w-full px-4 md:px-10">
                <div class="grid lg:grid-cols-12 gap-4 items-center">

                    <div class="lg:col-span-6 xl:col-span-5 flex justify-center lg:justify-start">
                        <div
                            class="bg-white/10 lg:bg-[#E8F1FF]/90 backdrop-blur-[4px] lg:backdrop-blur-xl w-full max-w-[450px] md:max-w-[480px] rounded-[40px] md:rounded-[50px] p-8 md:p-12 shadow-2xl border-4 border-white/40 lg:border-white/60 transition-all">

                            <div class="flex justify-between items-center mb-8 gap-4">
                                <h1
                                    class="text-3xl md:text-4xl font-black text-white lg:text-[#2E3B66] drop-shadow-md lg:drop-shadow-none">
                                    Masuk</h1>

                                <a href="{{ route('login.google') }}"
                                    class="flex items-center gap-2 bg-white px-3 py-2 rounded-xl shadow-sm hover:scale-105 transition-transform">
                                    <span class="hidden md:block text-[10px] font-bold text-gray-400 uppercase">Masuk
                                        dengan</span>
                                    <img src="https://www.gstatic.com/images/branding/product/1x/googleg_48dp.png"
                                        alt="Google" class="w-5 h-5 md:w-6 md:h-6">
                                </a>
                            </div>

                            <form action="{{ route('login') }}" method="POST" class="space-y-5">
                                @csrf

                                <div class="space-y-2">
                                    <label
                                        class="block text-white font-['Poppins'] lg:text-gray-500 font-bold text-sm ml-1">Email</label>
                                    <input type="email" name="email" value="{{ old('email') }}"
                                        placeholder="contoh@gmail.com" required
                                        class="w-full px-5 py-3.5 font-['Poppins'] rounded-2xl border-2 border-white lg:border-[#4A9FFF] focus:outline-none focus:ring-4 focus:ring-blue-100 transition-all text-gray-800 bg-white/90 placeholder:text-gray-400">
                                    @error('email')
                                        <p class="text-red-500 text-xs mt-1 font-bold">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div x-data="{ showPassword: false }" class="space-y-2">
                                    <div class="flex justify-between px-1">
                                        <label class="text-white lg:text-gray-500 font-bold text-sm">Kata sandi</label>
                                        <a href="{{ route('password.request') }}"
                                            class="text-white font-['Poppins'] lg:text-[#4A9FFF] font-bold text-xs hover:underline">Lupa
                                            sandi?</a>
                                    </div>

                                    <div class="relative">
                                        <input :type="showPassword ? 'text' : 'password'" name="password"
                                            placeholder="xxxxxxxx" required
                                            class="w-full px-5 py-3.5 rounded-2xl border-2 border-white lg:border-[#4A9FFF] focus:outline-none focus:ring-4 focus:ring-blue-100 transition-all text-gray-800 bg-white/90 tracking-widest pr-12">

                                        <button type="button" @click="showPassword = !showPassword"
                                            class="absolute right-4 top-0 h-full flex items-center text-gray-400 hover:text-blue-500 transition-colors">
                                            <i class="fa-solid text-lg"
                                                :class="showPassword ? 'fa-eye' : 'fa-eye-slash'"></i>
                                        </button>
                                    </div>
                                </div>

                                <div class="flex flex-col sm:flex-row justify-center gap-4 pt-6">
                                    <a href="{{ route('register') }}"
                                        class="w-full bg-[#FFB81C] text-white font-black py-4 rounded-3xl text-lg md:text-xl shadow-[0_6px_0_0_#d99c16] active:translate-y-1 active:shadow-none transition-all flex items-center justify-center">
                                        Daftar
                                    </a>

                                    <button type="submit"
                                        class="w-full bg-[#4A9FFF] text-white font-black py-4 rounded-3xl text-lg md:text-xl shadow-[0_6px_0_0_#3a86db] active:translate-y-1 active:shadow-none transition-all flex items-center justify-center">
                                        Masuk
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="lg:col-span-6 xl:col-span-7 hidden lg:block"></div>
                </div>
            </div>
        </main>
        @if (session('success'))
            <div x-data x-init="Swal.fire({
                icon: 'success',
                title: '{{ session('success') }}',
            
                width: '340px',
                padding: '1.8rem',
            
                background: '#ffffff',
                color: '#334155',
            
                confirmButtonText: 'Oke',
                confirmButtonColor: '#4A72D4',
            
                customClass: {
                    popup: 'rounded-3xl shadow-xl',
                    title: 'text-md font-bold',
                    confirmButton: 'rounded-xl px-6 py-2'
                },
            
                showClass: {
                    popup: 'animate__animated animate__fadeInDown'
                },
                hideClass: {
                    popup: 'animate__animated animate__fadeOutUp'
                }
            })"></div>
        @endif

        @if (session('error'))
            <div x-data x-init="Swal.fire({
                icon: 'error',
                title: '{{ session('error') }}',
            
                width: '340px',
                padding: '1.8rem',
            
                background: '#ffffff',
                color: '#334155',
            
                confirmButtonText: 'Coba Lagi',
                confirmButtonColor: '#ef4444',
            
                customClass: {
                    popup: 'rounded-3xl shadow-xl',
                    title: 'text-lg font-bold',
                    confirmButton: 'rounded-xl px-6 py-2'
                },
            
                showClass: {
                    popup: 'animate__animated animate__fadeInDown'
                },
                hideClass: {
                    popup: 'animate__animated animate__fadeOutUp'
                }
            })"></div>
        @endif
    </div>
</body>

</html>
