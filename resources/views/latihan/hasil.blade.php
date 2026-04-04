<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Latihan Soal {{ $latihan->subtes }} - Set {{ $latihan->set_ke }} | PERSISTEN</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('img/logo.svg') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap"
        rel="stylesheet">
    @vite('resources/css/app.css')
    <style>
        .glass-effect {
            background: rgba(255, 255, 255, 0.96);
        }

        .blob {
            position: absolute;
            width: 300px;
            height: 300px;
            background: linear-gradient(180deg, rgba(79, 170, 253, 0.2) 0%, rgba(79, 170, 253, 0) 100%);
            filter: blur(50px);
            border-radius: 50%;
            z-index: -1;
            animation: float 10s infinite alternate;
        }

        @keyframes float {
            from {
                transform: translate(0, 0);
            }

            to {
                transform: translate(20px, 40px);
            }
        }
    </style>
</head>

<body class="min-h-screen font-po relative overflow-x-hidden">



    <div class="w-full min-h-screen flex flex-col p-4 md:p-6 relative shadow-inner">

        <div class="relative w-full max-w-[1440px] mx-auto flex flex-col items-center">



            <div class="relative z-10 bg-white glass-effect w-full rounded-3xl border border-white overflow-hidden">
                <div class="p-5 md:p-8 flex flex-col">

                    <div class="flex flex-col items-center justify-center gap-2 mb-4 text-[#2d4a85]">
                        <div class="bg-blue-50 p-2 rounded-xl animate-bounce">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-blue-500" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                    d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                            </svg>
                        </div>
                        <h2 class="text-xl md:text-2xl font-extrabold tracking-tight text-center ">
                            HASIL LATIHAN SOAL
                            <span class="block text-blue-500 text-base md:text-lg font-bold">
                                {{ $latihan->subtes }} - Set {{ $latihan->set_ke }}</span>
                        </h2>
                    </div>

                    <div
                        class="mb-6 text-center bg-slate-50/50 rounded-2xl py-6 border-2 border-dashed border-blue-100">
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Total Skor Kamu
                        </p>
                        <div class="text-6xl md:text-7xl font-black text-blue-500 ">
                            <span id="counter-score">0</span>
                        </div>
                        <p class="text-[10px] font-bold text-blue-400 mt-1">* 1 Soal = 5 Poin</p>
                    </div>

                    <div class="grid grid-cols-3 gap-4 sm:gap-6">
                        <div
                            class="bg-emerald-500 rounded-2xl p-6 min-h-[150px] sm:min-h-[150px] md:min-h-[220px] flex flex-col items-center justify-between shadow-lg transition-all duration-300 ease-[cubic-bezier(0.34,1.56,0.64,1)] hover:scale-105 hover:shadow-2xl active:scale-95">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 sm:h-10 sm:w-10 text-white/90"
                                fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <div class="text-center">
                                <span
                                    class="text-4xl sm:text-3xl font-bold text-white block leading-none">{{ $hasil['benar'] }}</span>
                                <span
                                    class="text-[12px] sm:text-[10px] font-semibold text-white uppercase tracking-widest mt-1 block">Benar</span>
                            </div>
                        </div>

                        <div
                            class="bg-[#7a869a] rounded-2xl p-6 min-h-[150px] sm:min-h-[150px] md:min-h-[220px] flex flex-col items-center justify-between shadow-lg  transition-all duration-300 ease-[cubic-bezier(0.34,1.56,0.64,1)] hover:scale-105 hover:shadow-2xl active:scale-95">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 sm:h-10 sm:w-10 text-white/90"
                                fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 12H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <div class="text-center">
                                <span
                                    class="text-4xl sm:text-3xl font-bold text-white block leading-none">{{ $hasil['kosong'] }}</span>
                                <span
                                    class="text-[12px] sm:text-[10px] font-semibold text-white uppercase tracking-widest mt-1 block">Kosong</span>
                            </div>
                        </div>

                        <div
                            class="bg-rose-400 rounded-2xl p-6 min-h-[150px] sm:min-h-[150px] md:min-h-[220px] flex flex-col items-center justify-between shadow-lg  transition-all duration-300 ease-[cubic-bezier(0.34,1.56,0.64,1)] hover:scale-105 hover:shadow-2xl active:scale-95">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 sm:h-10 sm:w-10 text-white/90"
                                fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <div class="text-center">
                                <span
                                    class="text-4xl sm:text-3xl font-bold text-white block leading-none">{{ $hasil['salah'] }}</span>
                                <span
                                    class="text-[12px] sm:text-[10px] font-semibold text-white uppercase tracking-widest mt-1 block">Salah</span>
                            </div>
                        </div>
                    </div>

                    <div class="mt-10 space-y-6 w-full mx-auto">

                        @foreach ($latihan->questions as $index => $soal)
                            @php
                                $userJawaban = $jawabanUser[$soal->id] ?? null;

                                $isCorrect =
                                    strtolower(trim($userJawaban ?? '')) ===
                                    strtolower(trim($soal->jawaban_benar ?? ''));
                            @endphp

                            <div
                                class="group bg-white rounded-[2rem] p-1 border border-pink-100 shadow-sm hover:shadow-md transition-all duration-300">
                                <div
                                    class="bg-white rounded-[1.8rem] p-6 border border-transparent group-hover:border-pink-50">

                                    <div class="flex items-start justify-between cursor-pointer gap-4"
                                        onclick="togglePembahasan({{ $index }})">

                                        <div class="flex items-start gap-4 text-left">
                                            <div class="flex-shrink-0 z-10">
                                                <div
                                                    class="w-12 h-12 flex items-center justify-center rounded-full border-4 border-white shadow-md transition-all duration-300 group-hover:scale-110 {{ $isCorrect ? 'bg-emerald-500' : 'bg-rose-400' }}">
                                                    <span class="text-white font-black text-lg">
                                                        {{ $index + 1 }}
                                                    </span>
                                                </div>
                                            </div>

                                            <div class="space-y-2">
                                                <span
                                                    class="inline-block px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-slate-100 text-slate-500">
                                                    Pertanyaan
                                                </span>
                                                <h3 class="text-lg font-medium text-slate-800 leading-relaxed">
                                                    "{{ $soal->pertanyaan }}"
                                                </h3>

                                                <div class="flex flex-wrap gap-2 mt-4">
                                                    @if ($isCorrect)
                                                        <div
                                                            class="flex items-center gap-2 bg-emerald-50 text-emerald-700 px-4 py-2 rounded-full border border-emerald-100 animate-pulse">
                                                            <div class="w-2 h-2 rounded-full bg-emerald-500"></div>
                                                            <span class="text-xs font-bold">
                                                                Yeay! Kamu benar: {{ strtoupper($userJawaban) }} ✨
                                                            </span>
                                                        </div>
                                                    @else
                                                        <div
                                                            class="flex items-center gap-2 bg-rose-50 text-rose-700 px-4 py-2 rounded-full border border-rose-100">
                                                            <div class="w-2 h-2 rounded-full bg-rose-500"></div>
                                                            <span class="text-xs font-bold">
                                                                Ups! Jawabanmu: {{ strtoupper($userJawaban ?? '-') }}
                                                            </span>
                                                        </div>
                                                        <div
                                                            class="flex items-center gap-2 bg-indigo-50 text-indigo-700 px-4 py-2 rounded-full border border-indigo-100">
                                                            <span class="text-xs font-bold">
                                                                Kunci: {{ strtoupper($soal->jawaban_benar) }}
                                                            </span>
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>

                                        <div
                                            class="bg-slate-50 p-2 rounded-xl text-slate-400 group-hover:text-pink-400 transition-colors shrink-0">
                                            <svg id="chevron-{{ $index }}"
                                                class="w-5 h-5 transition-transform duration-500" fill="none"
                                                stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M19 9l-7 7-7-7" />
                                            </svg>
                                        </div>
                                    </div>

                                    <div id="pembahasan-{{ $index }}"
                                        class="max-h-0 overflow-hidden transition-all duration-500 ease-in-out opacity-0">
                                        <div class="mt-6 pt-6 text-left">
                                            <div class="flex items-center gap-2 mb-3">
                                                <span class="text-lg">💡</span>
                                                <span class="font-bold text-slate-700 ">Yuk
                                                    Simak Pembahasannya:</span>
                                            </div>
                                            <div
                                                class="bg-gradient-to-r from-pink-50 to-transparent p-5 rounded-xl shadow-inner">
                                                <p class="text-slate-600 leading-loose">
                                                    {{ $soal->pembahasan }}
                                                </p>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        @endforeach

                    </div>

                    <div class="flex justify-center mt-6">
                        <a href="{{ route('latihan.index') }}"
                            class="w-full py-4 bg-blue-500 text-white rounded-xl font-black text-xs hover:bg-blue-600 active:translate-y-1 transition-all text-center uppercase tracking-widest shadow-md">
                            Selesai & Keluar
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="exitModal" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-[99] p-4">

        <div class="absolute inset-0" onclick="closeModal()"></div>

        <div class="bg-white rounded-[2rem] p-8 max-w-sm w-full relative z-10 text-center shadow-2xl">

            <div
                class="w-20 h-20 bg-red-100 text-red-500 rounded-full flex items-center justify-center mx-auto mb-6 text-3xl">
                ⚠️
            </div>

            <h3 class="text-xl font-black text-[#2E3B66] mb-2">
                Keluar Halaman?
            </h3>

            <p class="text-gray-500 text-sm mb-8">
                Kamu akan kembali ke halaman utama latihan.
            </p>

            <div class="flex gap-4">
                <button onclick="closeModal()" class="flex-1 py-3 rounded-xl font-bold bg-gray-100 text-gray-500">
                    Batal
                </button>

                <a href="{{ route('latihan.index') }}"
                    class="flex-1 py-3 rounded-xl font-bold bg-red-500 text-white text-center">
                    Ya, Keluar
                </a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>
    <script>
        const tickSound = new Audio('https://assets.mixkit.co/active_storage/sfx/2568/2568-preview.mp3');
        const successSound = new Audio('https://assets.mixkit.co/active_storage/sfx/1435/1435-preview.mp3');
        tickSound.volume = 0.5;

        function animateValue(obj, start, end, duration) {
            let startTimestamp = null;
            const step = (timestamp) => {
                if (!startTimestamp) startTimestamp = timestamp;
                const progress = Math.min((timestamp - startTimestamp) / duration, 1);
                const currentCount = Math.floor(progress * (end - start) + start);

                if (obj.innerHTML != currentCount && currentCount % 2 === 0) {
                    tickSound.cloneNode(true).play().catch(() => {});
                }

                obj.innerHTML = currentCount;
                if (progress < 1) {
                    window.requestAnimationFrame(step);
                } else {
                    successSound.play().catch(() => {});
                }
            };
            window.requestAnimationFrame(step);
        }

        function showModal() {
            const modal = document.getElementById('exitModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');

            document.body.style.overflow = 'hidden';
        }

        function closeModal() {
            const modal = document.getElementById('exitModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');

            document.body.style.overflow = 'auto';
        }

        function lockBack() {
            for (let i = 0; i < 5; i++) {
                history.pushState(null, null, location.href);
            }

            window.onpopstate = function() {
                showModal();
                history.pushState(null, null, location.href);
            };
        }

        window.onload = function() {

            lockBack();
            setTimeout(() => {
                const scoreDisplay = document.getElementById('counter-score');
                const finalScore = {{ round($hasil['skor']) }};

                const scoreContainer = scoreDisplay.parentElement.parentElement;
                scoreContainer.classList.add('animate-pulse');

                animateValue(scoreDisplay, 0, finalScore, 2000);

                const duration = 3 * 1000;
                const end = Date.now() + duration;

                (function frame() {
                    confetti({
                        particleCount: 5,
                        angle: 60,
                        spread: 55,
                        origin: {
                            x: 0
                        },
                        colors: ['#4FAAFD', '#FFD700', '#66cc66']
                    });
                    confetti({
                        particleCount: 5,
                        angle: 120,
                        spread: 55,
                        origin: {
                            x: 1
                        },
                        colors: ['#4FAAFD', '#FFD700', '#66cc66']
                    });
                    if (Date.now() < end) requestAnimationFrame(frame);
                    else scoreContainer.classList.remove('animate-pulse');
                }());
            }, 500);
        };

        function togglePembahasan(index) {
            const content = document.getElementById(`pembahasan-${index}`);
            const chevron = document.getElementById(`chevron-${index}`);

            if (content.style.maxHeight && content.style.maxHeight !== "0px") {
                content.style.maxHeight = "0px";
                content.style.opacity = "0";
                chevron.style.transform = "rotate(0deg)";
            } else {
                content.style.maxHeight = content.scrollHeight + "px";
                content.style.opacity = "1";
                chevron.style.transform = "rotate(180deg)";
            }
        }
    </script>
</body>

</html>
