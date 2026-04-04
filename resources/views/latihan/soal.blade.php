<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Latihan Soal {{ $latihan->subtes }} - Set {{ $latihan->set_ke }} | PERSISTEN</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('img/logo.svg') }}">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @vite('resources/css/app.css')
    <style>
        [x-cloak] {
            display: none !important;
        }

        body {
            font-family: 'Poppins', sans-serif;
        }

        .custom-scroll::-webkit-scrollbar {
            width: 6px;
        }

        .custom-scroll::-webkit-scrollbar-track {
            background: transparent;
        }

        .custom-scroll::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 10px;
        }

        @media (min-width: 1024px) {
            .desktop-fixed {
                height: 100vh;
                overflow: hidden;
            }
        }
    </style>
</head>

<body class="p-4 md:p-6 pt-0 desktop-fixed font-po">

    <div x-data="latihanApp()" @keydown.window.enter="nextSoal()" x-init="startTimer();
    lockHistory()" x-cloak
        class="h-full flex flex-col max-w-[1440px] mx-auto">

        <div class="flex flex-row items-center justify-between mb-4 shrink-0">
            <h1 class="text-lg md:text-xl font-bold text-[#2E3B66]">LATIHAN SOAL</span>
            </h1>
            <div class="flex items-center gap-2 md:gap-4">
                <div
                    class="flex items-center gap-2 bg-blue-50 border-2 border-[#4FAAFD] px-2 h-8  rounded-full transition-all">
                    <svg class="w-5 h-5 text-[#4FAAFD]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <p class="text-base md:text-lg font-medium text-[#4FAAFD] leading-none"
                        x-text="formatTime(timeLeft)">
                    </p>
                </div>

                <button @click="confirmExit()"
                    class="bg-red-500 uppercase hover:bg-red-600 text-white  border-2 border-red-600 px-3 h-8 rounded-full font-medium text-xs md:text-sm shadow-xl transition-all active:scale-95 flex items-center justify-center">
                    Keluar
                </button>
            </div>
        </div>

        <div
            class="bg-white rounded-xl shadow-sm border border-gray-100 flex-1 flex flex-col lg:flex-row overflow-hidden min-h-0">

            <div class="flex-1 flex flex-col min-h-0 border-b lg:border-b-0 lg:border-r-2 border-gray-100 bg-white">

                <div class="pt-4 px-4 md:px-7">
                    <div class="flex justify-between items-center mb-4">
                        <p class="text-sm font-bold text-blue-500 uppercase tracking-widest">
                            Set {{ $latihan->set_ke }} -
                            <span class="text-blue-500">{{ $latihan->subtes }}</span>
                        <p class="text-sm font-medium uppercase text-gray-400">Soal <span
                                x-text="soalAktifIdx + 1"></span> dari
                            <span x-text="questions.length"></span>
                        </p>
                    </div>
                    <div class="w-full h-2.5 bg-gray-100 rounded-full mb-6">
                        <div class="h-full bg-blue-400 rounded-full transition-all duration-500"
                            :style="'width:' + (Object.keys(jawabanTerpilih).length / questions.length * 100) + '%'">
                        </div>
                    </div>
                </div>

                <div class="flex-grow overflow-y-auto custom-scroll px-4 md:px-6">
                    <div class="bg-blue-50/50 p-4 rounded-xl border border-blue-100 mb-6">
                        <template x-if="questions[soalAktifIdx].gambar">
                            <div class="flex justify-center mb-6">
                                <div class="bg-white p-3 rounded-xl shadow border border-gray-100">
                                    <img :src="questions[soalAktifIdx].gambar.startsWith('http') ?
                                        questions[soalAktifIdx].gambar :
                                        '/storage/' + questions[soalAktifIdx].gambar"
                                        class="max-w-full max-h-[320px] md:max-h-[380px] object-contain rounded-lg"
                                        loading="lazy">
                                </div>
                            </div>
                        </template>
                        <div class="text-[#2E3B66] text-lg leading-relaxed whitespace-pre-line"
                            x-text="questions[soalAktifIdx].materi || 'Baca teks berikut untuk menjawab pertanyaan.'">
                        </div>
                    </div>

                    <div class="px-4 mb-10">
                        <div class="text-[#2E3B66] text-lg font-medium leading-relaxed"
                            x-text="questions[soalAktifIdx].pertanyaan">
                        </div>
                    </div>

                    <div class="hidden lg:block mb-10 pt-6 border-t border-gray-100">
                        <h4 class="text-xs font-semibold text-gray-400 uppercase mb-4">Navigasi Soal:</h4>
                        <div class="grid grid-cols-10 gap-2">
                            <template x-for="(q, index) in questions" :key="q.id">
                                <button @click="soalAktifIdx = index"
                                    class="relative aspect-square flex items-center justify-center rounded-lg font-bold text-xs transition-all border-2"
                                    :class="soalAktifIdx === index ? 'bg-[#4FAAFD] border-[#4FAAFD] text-white shadow-md' :
                                        (jawabanTerpilih[q.id] ? 'border-[#4FAAFD] text-[#4FAAFD] bg-blue-50' :
                                            'border-gray-100 text-gray-300 bg-white hover:bg-gray-50')">

                                    <span x-text="index + 1"></span>

                                    <template x-if="jawabanTerpilih[q.id]">
                                        <div class="absolute -top-2 -right-2 w-5 h-5 bg-white text-blue-400 text-[10px] flex items-center justify-center rounded-full border-2 border-blue-400 shadow-sm uppercase"
                                            x-text="jawabanTerpilih[q.id]">
                                        </div>
                                    </template>
                                </button>
                            </template>
                        </div>
                    </div>
                </div>

                <div class="p-4 bg-white border-t border-gray-50 shrink-0">
                    <div class="flex items-center gap-4">
                        <button @click="prevSoal()" :disabled="soalAktifIdx === 0"
                            class="flex-1 py-2 md:py-3 border-2 border-gray-200 rounded-xl text-sm font-semibold text-gray-400 hover:bg-gray-50 disabled:opacity-30 transition-all">
                            Kembali
                        </button>
                        <button @click="nextSoal()"
                            class="flex-1 py-2 md:py-3 bg-[#4FAAFD] text-white rounded-xl text-sm font-semibold shadow-lg shadow-blue-100 hover:bg-blue-600 transition-all active:scale-95">
                            <span x-text="soalAktifIdx === questions.length - 1 ? 'Selesai' : 'Selanjutnya'"></span>
                        </button>
                    </div>
                </div>
            </div>

            <div class="w-full lg:w-[40%] bg-white p-4 flex flex-col ">
                <h3 class="text-sm font-bold text-blue-500 uppercase tracking-widest mb-3">Pilih Jawaban</h3>
                <p class="text-xs font-medium text-gray-400">Pilih satu jawaban yang paling tepat.</p>
                <div class="space-y-4 overflow-y-auto custom-scroll">
                    <template x-for="opt in ['a', 'b', 'c', 'd', 'e']" :key="opt">
                        <div @click="pilihJawaban(questions[soalAktifIdx].id, opt)"
                            class="group flex items-center p-5 rounded-xl border-2 cursor-pointer transition-all duration-200"
                            :class="jawabanTerpilih[questions[soalAktifIdx].id] === opt ?
                                'bg-[#D6E9FF] border-blue-400 shadow-sm' :
                                'bg-[#F8FBFF] border-transparent hover:border-blue-100'">

                            <div class="w-10 h-10  rounded-full flex items-center justify-center font-black mr-4 shrink-0 shadow-sm transition-all"
                                :class="jawabanTerpilih[questions[soalAktifIdx].id] === opt ? 'bg-blue-500 text-white' :
                                    'bg-white text-blue-500'">
                                <span class="uppercase" x-text="opt"></span>
                            </div>

                            <span class="text-lg md:text-base text-[#2E3B66] leading-snug"
                                x-text="questions[soalAktifIdx]['opsi_' + opt]"></span>
                        </div>
                    </template>
                </div>

                <div class="lg:hidden mt-10 pt-6 border-t border-gray-100">
                    <h4 class="text-xs font-semibold text-gray-400 uppercase mb-4">Navigasi Soal:</h4>
                    <div class="grid grid-cols-5 sm:grid-cols-8 gap-2">
                        <template x-for="(q, index) in questions" :key="q.id">
                            <button @click="soalAktifIdx = index"
                                class="relative aspect-square flex items-center justify-center rounded-lg font-bold text-xs border-2"
                                :class="soalAktifIdx === index ? 'bg-[#4FAAFD] border-[#4FAAFD] text-white' :
                                    (jawabanTerpilih[q.id] ? 'border-[#4FAAFD] text-[#4FAAFD] bg-blue-50' :
                                        'border-gray-100 text-gray-300 bg-white')">

                                <span x-text="index + 1"></span>

                                <template x-if="jawabanTerpilih[q.id]">
                                    <div class="absolute -top-2 -right-2 w-5 h-5 bg-white text-blue-400 text-[10px] flex items-center justify-center rounded-full border-2 border-blue-400 shadow-sm uppercase"
                                        x-text="jawabanTerpilih[q.id]">
                                    </div>
                                </template>
                            </button>
                        </template>
                    </div>
                </div>
            </div>
        </div>

        <div x-show="showExitModal" class="fixed inset-0 z-[99] flex items-center justify-center p-4" x-transition
            x-cloak>
            <div class="fixed inset-0 bg-black/50" @click="showExitModal = false"></div>
            <div class="bg-white rounded-[2rem] p-8 max-w-sm w-full relative z-10 text-center shadow-2xl">
                <div
                    class="w-20 h-20 bg-red-100 text-red-500 rounded-full flex items-center justify-center mx-auto mb-6 text-3xl">
                    <i class="fa-solid fa-circle-exclamation"></i>
                </div>
                <h3 class="text-xl font-black text-[#2E3B66] mb-2">Keluar Ujian?</h3>
                <p class="text-gray-500 text-sm mb-8">Data pengerjaan subtes ini akan terhapus. Yakin ingin keluar?
                </p>
                <div class="flex gap-4">
                    <button @click="showExitModal = false"
                        class="flex-1 py-3 rounded-xl font-bold bg-gray-100 text-gray-500">Batal</button>
                    <a href="{{ route('kuis.index') }}" @click="clearStorage()"
                        class="flex-1 py-3 rounded-xl font-bold bg-red-500 text-white text-center">Ya, Keluar</a>
                </div>
            </div>
        </div>
        <div x-show="showConfirmModal" class="fixed inset-0 z-[99] flex items-center justify-center p-4" x-transition
            x-cloak>
            <div class="fixed inset-0 bg-black/50" @click="showConfirmModal = false"></div>
            <div class="bg-white rounded-[2rem] p-8 max-w-sm w-full relative z-10 text-center shadow-2xl">
                <div
                    class="w-20 h-20 bg-orange-100 text-orange-500 rounded-full flex items-center justify-center mx-auto mb-6 text-3xl">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                </div>
                <h3 class="text-xl font-black text-[#2E3B66] mb-2">Soal Belum Lengkap</h3>
                <p class="text-gray-500 text-sm mb-8">Masih ada soal yang belum dijawab. Yakin ingin selesai?</p>
                <div class="flex flex-col gap-3">
                    <button @click="submitlatihan()"
                        class="w-full py-3 rounded-xl font-bold bg-[#3B82F6] text-white">Ya,
                        Lanjutkan</button>
                    <button @click="showConfirmModal = false"
                        class="w-full py-3 rounded-xl font-bold bg-gray-100 text-gray-500">Batal, Cek Lagi</button>
                </div>
            </div>
        </div>
    </div>

    <form id="formlatihan" action="{{ route('latihan.submit', $latihan->id) }}" method="POST" class="hidden">
        @csrf
        <input type="hidden" id="jawabanInput" name="jawaban">
    </form>
    </div>

    <script>
        function latihanApp() {
            const storageTimerKey = 'timer_latihan_{{ $latihan->id }}';
            const storageJawabanKey = 'jawaban_latihan_{{ $latihan->id }}';

            return {
                soalAktifIdx: 0,
                showExitModal: false,
                showConfirmModal: false,
                questions: @json($latihan->questions),
                jawabanTerpilih: JSON.parse(localStorage.getItem(storageJawabanKey)) || {},
                timeLeft: localStorage.getItem(storageTimerKey) ?
                    parseInt(localStorage.getItem(storageTimerKey)) : {{ $latihan->durasi * 60 }},

                startTimer() {
                    let timer = setInterval(() => {
                        if (this.timeLeft > 0) {
                            this.timeLeft--;
                            localStorage.setItem(storageTimerKey, this.timeLeft);
                        } else {
                            clearInterval(timer);
                            this.submitlatihan();
                        }
                    }, 1000);
                },

                formatTime(seconds) {
                    let min = Math.floor(seconds / 60);
                    let sec = seconds % 60;
                    return `${min}:${sec < 10 ? '0' : ''}${sec}`;
                },

                lockHistory() {
                    history.pushState(null, null, window.location.href);

                    window.onpopstate = () => {
                        this.showExitModal = true;
                        history.pushState(null, null, window.location.href);
                    };
                },

                pilihJawaban(soalId, opsi) {
                    this.jawabanTerpilih[soalId] = opsi;
                    localStorage.setItem(storageJawabanKey, JSON.stringify(this.jawabanTerpilih));
                },

                nextSoal() {
                    if (this.soalAktifIdx < this.questions.length - 1) {
                        this.soalAktifIdx++;
                        if (window.innerWidth < 1024) {
                            window.scrollTo({
                                top: 0,
                                behavior: 'smooth'
                            });
                        }
                    } else {
                        this.showConfirmModal = true;
                    }
                },

                exitLatihan() {
                    localStorage.removeItem(storageTimerKey);
                    localStorage.removeItem(storageJawabanKey);

                    window.location.href = "{{ route('latihan.index') }}";
                },

                submitFromModal() {
                    this.submitlatihan();
                },

                prevSoal() {
                    if (this.soalAktifIdx > 0) this.soalAktifIdx--;
                },

                submitlatihan() {
                    document.getElementById('jawabanInput').value = JSON.stringify(this.jawabanTerpilih);

                    localStorage.removeItem(storageTimerKey);
                    localStorage.removeItem(storageJawabanKey);

                    document.getElementById('formlatihan').submit();
                },
                confirmExit() {
                    this.showExitModal = true;
                }
            }
        }
    </script>
</body>

</html>
