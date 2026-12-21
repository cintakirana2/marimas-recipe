<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kuis Karakter Rasa — Marimas Recipe</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        @keyframes fadeSlideUp {
            from {
                opacity: 0;
                transform: translateY(12px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .animate-card {
            animation: fadeSlideUp 0.35s ease-out forwards;
        }
    </style>
</head>

<body class="bg-orange-50/40 text-slate-800 antialiased min-h-screen flex flex-col">

    {{-- NAVBAR --}}
    <nav class="sticky top-0 z-50 bg-white/90 backdrop-blur-md border-b border-orange-100">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <a href="{{ route('recipes.index') }}" class="flex items-center gap-2.5 group">
                <span class="w-9 h-9 rounded-xl bg-gradient-to-br from-orange-500 via-amber-500 to-yellow-400 flex items-center justify-center text-white font-extrabold text-lg shadow-md shadow-orange-500/20 group-hover:scale-105 transition">
                    M
                </span>
                <span class="text-xl font-extrabold tracking-tight text-slate-900">
                    Marimas <span class="text-orange-600">Recipe</span>
                </span>
            </a>
            <a href="{{ route('recipes.index') }}"
                class="page-nav-link inline-flex items-center gap-2 text-sm font-bold text-slate-700 hover:text-orange-600 transition-colors shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" />
                </svg>
                <span>Kembali</span>
            </a>
        </div>
    </nav>

    {{-- KONTEN UTAMA KUIS --}}
    <main class="flex-1 flex items-center justify-center px-4 sm:px-6 py-10">
        <div class="w-full max-w-2xl">

            {{-- LAYAR 1: INTRO KUIS --}}
            <section id="screen-intro" class="animate-card bg-white rounded-3xl border border-orange-200/80 shadow-xl shadow-orange-900/5 p-7 sm:p-10 text-center">
                <div class="w-16 h-16 mx-auto rounded-2xl bg-linear-to-br from-orange-100 to-amber-100 flex items-center justify-center text-3xl mb-5 shadow-inner">
                    🍹
                </div>
                <span class="inline-block text-xs font-bold uppercase tracking-wider text-orange-600 bg-orange-100 px-3.5 py-1 rounded-full mb-3">
                    Tes Kepribadian Rasa • 30 Detik
                </span>
                <h1 class="text-2xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">
                    Varian Marimas Apa yang Mewakili Karaktermu?
                </h1>
                <p class="mt-3 text-sm sm:text-base text-slate-600 max-w-lg mx-auto">
                    Jawab 5 pertanyaan santai seputar gaya nongkrong dan *mood* kamu, lalu dapatkan rekomendasi resep kreasi yang paling pas!
                </p>

                <div class="mt-8 flex flex-col sm:flex-row items-center justify-center gap-3">
                    <button type="button" id="btn-start-quiz"
                        class="w-full sm:w-auto px-8 py-3.5 rounded-2xl bg-orange-600 hover:bg-orange-700 active:scale-[0.98] text-white font-extrabold text-base shadow-lg shadow-orange-600/20 transition cursor-pointer">
                        Mulai Kuis Sekarang 🚀
                    </button>
                </div>
            </section>

            {{-- LAYAR 2: PERTANYAAN --}}
            <section id="screen-question" class="hidden bg-white rounded-3xl border border-orange-200/80 shadow-xl shadow-orange-900/5 p-6 sm:p-9">
                {{-- Header & Progress Bar --}}
                <div class="flex items-center justify-between text-xs font-bold text-slate-500 mb-2">
                    <span id="q-counter" class="text-orange-600 uppercase tracking-wider">Pertanyaan 1 / 5</span>
                    <span id="q-percent">20%</span>
                </div>
                <div class="w-full h-2.5 bg-orange-100 rounded-full overflow-hidden mb-7">
                    <div id="q-progress-bar" class="h-full bg-linear-to-r from-orange-500 to-amber-500 rounded-full transition-all duration-300" style="width: 20%"></div>
                </div>

                {{-- Isi Pertanyaan --}}
                <div id="q-container" class="animate-card">
                    <h2 id="q-title" class="text-xl sm:text-2xl font-extrabold text-slate-900 leading-snug mb-6"></h2>
                    <div id="q-options" class="grid grid-cols-1 gap-3"></div>
                </div>

                {{-- Tombol Kembali ke Pertanyaan Sebelumnya --}}
                <div class="mt-6 pt-4 border-t border-slate-100 flex items-center justify-between">
                    <button type="button" id="btn-prev-q" class="text-xs font-bold text-slate-400 hover:text-slate-700 transition cursor-pointer">
                        ← Sebelumnya
                    </button>
                    <span class="text-xs text-slate-400">Pilih jawaban yang paling kamu banget</span>
                </div>
            </section>

            {{-- LAYAR 3: HASIL KARAKTER RASA --}}
            <section id="screen-result" class="hidden animate-card bg-white rounded-3xl border border-orange-200/80 shadow-xl shadow-orange-900/5 overflow-hidden">
                {{-- Banner Atas Warna Dinamis Sesuai Rasa --}}
                <div id="res-banner" class="bg-linear-to-r from-orange-500 to-amber-500 p-7 sm:p-9 text-white text-center">
                    <div id="res-emoji" class="w-20 h-20 mx-auto rounded-3xl bg-white/20 backdrop-blur-sm flex items-center justify-center text-4xl mb-4 shadow-sm">
                        🥭
                    </div>
                    <span id="res-variant" class="inline-block text-xs font-extrabold uppercase tracking-wider px-3.5 py-1 rounded-full bg-white/20 text-white mb-2">
                        Varian Mangga
                    </span>
                    <h2 id="res-character" class="text-2xl sm:text-4xl font-extrabold tracking-tight">
                        Si Ceria Penuh Energi
                    </h2>
                </div>

                {{-- Deskripsi & Rekomendasi Resep --}}
                <div class="p-6 sm:p-9">
                    <p id="res-desc" class="text-sm sm:text-base text-slate-600 text-center leading-relaxed max-w-lg mx-auto"></p>

                    {{-- Sifat Utama (Tags) --}}
                    <div id="res-traits" class="mt-5 flex flex-wrap items-center justify-center gap-2"></div>

                    {{-- Kotak Rekomendasi Resep --}}
                    <div class="mt-7 bg-orange-50/80 border border-orange-200/80 rounded-2xl p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div>
                            <span class="text-xs font-bold uppercase tracking-wider text-orange-600">
                                Rekomendasi Resep Untukmu
                            </span>
                            <h3 id="res-recipe-title" class="text-lg font-extrabold text-slate-900 mt-0.5"></h3>
                            <p class="text-xs text-slate-500 mt-0.5">Klik untuk langsung melihat resep & cara buatnya</p>
                        </div>
                        <a id="res-recipe-link" href="{{ url('/') }}"
                            class="inline-flex items-center justify-center bg-orange-600 hover:bg-orange-700 active:scale-[0.98] text-white font-bold px-5 py-3 rounded-xl transition shadow-sm text-sm shrink-0">
                            Lihat Resepnya →
                        </a>
                    </div>

                    {{-- Tombol Aksi Bawah --}}
                    <div class="mt-6 flex flex-wrap items-center justify-center gap-3">
                        <button type="button" id="btn-share-result"
                            class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-amber-100 hover:bg-amber-200/80 text-amber-900 font-bold text-xs sm:text-sm transition cursor-pointer">
                            📋 Salin Hasil Kuis
                        </button>
                        <button type="button" id="btn-retake-quiz"
                            class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200/80 text-slate-700 font-bold text-xs sm:text-sm transition cursor-pointer">
                            🔄 Main Lagi
                        </button>
                    </div>
                </div>
            </section>

        </div>
    </main>

    {{-- FOOTER --}}
    <footer class="bg-white border-t border-slate-100 py-6 text-center text-xs sm:text-sm text-slate-500">
        <p>© {{ date('Y') }} <span class="font-semibold text-slate-700">Marimas Recipe</span>. Dibuat dengan penuh kesegaran.</p>
    </footer>

    <script>
        (function () {
            const questions = [
                {
                    q: "Cuaca siang lagi terik banget, gaya santai kamu gimana?",
                    options: [
                        { icon: "🏃", text: "Ngajak teman cari es dingin di luar", rasa: "jeruk" },
                        { icon: "🍨", text: "Bikin camilan manis dingin sendiri di rumah", rasa: "mangga" },
                        { icon: "🧊", text: "Duduk adem sambil santai menikmati waktu", rasa: "cincau" },
                        { icon: "🌿", text: "Cari tempat teduh yang tenang buat mikir", rasa: "melon" },
                        { icon: "✨", text: "Nongkrong di tempat estetik yang beda", rasa: "anggur" }
                    ]
                },
                {
                    q: "Di tongkrongan atau kantor, peran kamu biasanya apa?",
                    options: [
                        { icon: "🎉", text: "Pencair suasana yang paling heboh & ramah", rasa: "mangga" },
                        { icon: "⚡", text: "Yang gercep ngajak jalan atau cari ide makan", rasa: "jeruk" },
                        { icon: "🤝", text: "Yang selalu siap sedia dan menenangkan", rasa: "cincau" },
                        { icon: "💡", text: "Pengamat kalem yang penuh ide kreatif", rasa: "melon" },
                        { icon: "😎", text: "Punya selera unik dan celetukannya khas", rasa: "anggur" }
                    ]
                },
                {
                    q: "Pilih suasana tempat favorit buat recharge energi:",
                    options: [
                        { icon: "☀️", text: "Kedai segar outdoor yang cerah", rasa: "jeruk" },
                        { icon: "🥳", text: "Kumpul rame-rame penuh tawa", rasa: "mangga" },
                        { icon: "🛋️", text: "Ruang santai yang nyaman bikin betah", rasa: "cincau" },
                        { icon: "🍃", text: "Taman hijau yang sejuk dan tenang", rasa: "melon" },
                        { icon: "🌙", text: "Spot sore/malam dengan nuansa estetik", rasa: "anggur" }
                    ]
                },
                {
                    q: "Kalau bikin kreasi minuman, kamu paling suka yang...",
                    options: [
                        { icon: "🍊", text: "Segar asam-manis yang langsung bikin melek", rasa: "jeruk" },
                        { icon: "🥭", text: "Manis creamy yang gampang disuka semua orang", rasa: "mangga" },
                        { icon: "🧋", text: "Ada isian kenyal dan memanjakan lidah", rasa: "cincau" },
                        { icon: "🍈", text: "Ringan, wangi lembut, dan menyegarkan", rasa: "melon" },
                        { icon: "🍇", text: "Punya warna & rasa yang berani beda", rasa: "anggur" }
                    ]
                },
                {
                    q: "Satu kata yang paling menggambarkan vibe kamu hari ini:",
                    options: [
                        { icon: "🔥", text: "Semangat", rasa: "mangga" },
                        { icon: "💦", text: "Segar", rasa: "jeruk" },
                        { icon: "☁️", text: "Adem", rasa: "cincau" },
                        { icon: "🌊", text: "Santuy", rasa: "melon" },
                        { icon: "🔮", text: "Unik", rasa: "anggur" }
                    ]
                }
            ];

            const profiles = {
                mangga: {
                    emoji: "🥭",
                    variant: "Marimas Mangga",
                    character: "Si Ceria Penuh Energi",
                    desc: "Kamu adalah tipe pembawa suasana positif! Kehadiranmu selalu bikin obrolan jadi hangat, manis, dan gampang cair di mana pun berada.",
                    traits: ["Ramah", "Penuh Semangat", "Pencair Suasana"],
                    gradient: "from-amber-500 to-orange-500",
                    recipeTitle: "Kreasi Segar Rasa Mangga",
                    url: "{{ url('/?search=mangga') }}"
                },
                jeruk: {
                    emoji: "🍊",
                    variant: "Marimas Jeruk Peras",
                    character: "Si Segar Anti-Mager",
                    desc: "Cepat tanggap, energik, dan selalu punya cara buat balikin mood orang-orang di sekitar. Kamu paling anti sama suasana yang membosankan!",
                    traits: ["Gercep", "Optimis", "Bikin Melek"],
                    gradient: "from-orange-500 to-yellow-500",
                    recipeTitle: "Kreasi Segar Rasa Jeruk",
                    url: "{{ url('/?search=jeruk') }}"
                },
                cincau: {
                    emoji: "🧋",
                    variant: "Marimas Cincau",
                    character: "Si Adem & Terpercaya",
                    desc: "Pembawaanmu tenang, dewasa, dan gampang nyambung sama siapa saja. Teman-teman selalu mengandalkanmu saat butuh suasana yang adem.",
                    traits: ["Tenang", "Dapat Diandalkan", "Humane"],
                    gradient: "from-stone-700 to-amber-800",
                    recipeTitle: "Kreasi Segar Rasa Cincau",
                    url: "{{ url('/?search=cincau') }}"
                },
                melon: {
                    emoji: "🍈",
                    variant: "Marimas Melon",
                    character: "Si Kalem Penuh Ide",
                    desc: "Dari luar terlihat santai dan kalem, tapi kepalamu penuh dengan ide-ide segar dan kreatif yang sering bikin orang lain kagum.",
                    traits: ["Kreatif", "Santuy", "Inovatif"],
                    gradient: "from-emerald-500 to-teal-500",
                    recipeTitle: "Kreasi Segar Rasa Melon",
                    url: "{{ url('/?search=melon') }}"
                },
                anggur: {
                    emoji: "🍇",
                    variant: "Marimas Anggur",
                    character: "Si Estetik Berkarakter",
                    desc: "Kamu punya gaya, selera, dan ciri khas sendiri yang tidak ikut-ikutan arus. Selalu tampil beda dan meninggalkan kesan mendalam.",
                    traits: ["Estetik", "Autentik", "Berkarakter"],
                    gradient: "from-purple-600 to-indigo-600",
                    recipeTitle: "Kreasi Segar Rasa Anggur",
                    url: "{{ url('/?search=anggur') }}"
                }
            };

            let currentStep = 0;
            let historyAnswers = [];

            const screenIntro = document.getElementById("screen-intro");
            const screenQuestion = document.getElementById("screen-question");
            const screenResult = document.getElementById("screen-result");

            const qCounter = document.getElementById("q-counter");
            const qPercent = document.getElementById("q-percent");
            const qProgressBar = document.getElementById("q-progress-bar");
            const qContainer = document.getElementById("q-container");
            const qTitle = document.getElementById("q-title");
            const qOptions = document.getElementById("q-options");
            const btnPrev = document.getElementById("btn-prev-q");

            let lastResultText = "";

            function showScreen(screen) {
                screenIntro.classList.add("hidden");
                screenQuestion.classList.add("hidden");
                screenResult.classList.add("hidden");
                screen.classList.remove("hidden");
            }

            function renderStep() {
                const total = questions.length;
                const item = questions[currentStep];
                const pct = Math.round(((currentStep + 1) / total) * 100);

                qCounter.textContent = `Pertanyaan ${currentStep + 1} / ${total}`;
                qPercent.textContent = `${pct}%`;
                qProgressBar.style.width = `${pct}%`;
                btnPrev.style.visibility = currentStep === 0 ? "hidden" : "visible";

                // Trigger ulang animasi halus
                qContainer.classList.remove("animate-card");
                void qContainer.offsetWidth;
                qContainer.classList.add("animate-card");

                qTitle.textContent = item.q;
                qOptions.innerHTML = "";

                item.options.forEach((opt) => {
                    const btn = document.createElement("button");
                    btn.type = "button";
                    btn.className =
                        "group w-full text-left p-4 rounded-2xl border-2 border-slate-100 hover:border-orange-400 hover:bg-orange-50/60 active:scale-[0.99] transition flex items-center gap-3.5 cursor-pointer";
                    btn.innerHTML = `
                        <span class="w-10 h-10 rounded-xl bg-orange-100/80 group-hover:bg-orange-200/80 flex items-center justify-center text-xl shrink-0 transition">
                            ${opt.icon}
                        </span>
                        <span class="text-sm sm:text-base font-bold text-slate-800 group-hover:text-orange-700 transition">
                            ${opt.text}
                        </span>
                    `;
                    btn.addEventListener("click", () => {
                        historyAnswers[currentStep] = opt.rasa;
                        currentStep += 1;

                        if (currentStep < total) {
                            renderStep();
                        } else {
                            renderResult();
                        }
                    });
                    qOptions.appendChild(btn);
                });
            }

            function renderResult() {
                const tally = { mangga: 0, jeruk: 0, cincau: 0, melon: 0, anggur: 0 };
                historyAnswers.forEach((rasa) => {
                    if (tally[rasa] !== undefined) tally[rasa] += 1;
                });

                const winner = Object.keys(tally).reduce((a, b) =>
                    tally[a] >= tally[b] ? a : b
                );
                const data = profiles[winner];

                const banner = document.getElementById("res-banner");
                banner.className = `bg-gradient-to-r ${data.gradient} p-7 sm:p-9 text-white text-center`;

                document.getElementById("res-emoji").textContent = data.emoji;
                document.getElementById("res-variant").textContent = data.variant;
                document.getElementById("res-character").textContent = data.character;
                document.getElementById("res-desc").textContent = data.desc;
                document.getElementById("res-recipe-title").textContent = data.recipeTitle;
                document.getElementById("res-recipe-link").href = data.url;

                const traitsContainer = document.getElementById("res-traits");
                traitsContainer.innerHTML = "";
                data.traits.forEach((trait) => {
                    const tag = document.createElement("span");
                    tag.className = "text-xs font-bold px-3.5 py-1.5 rounded-full bg-slate-100 text-slate-700";
                    tag.textContent = `#${trait}`;
                    traitsContainer.appendChild(tag);
                });

                lastResultText = `Hasil Kuis Karakter Rasa Marimas aku: ${data.variant} — "${data.character}"! ${data.emoji}`;
                showScreen(screenResult);
            }

            document.getElementById("btn-start-quiz").addEventListener("click", () => {
                currentStep = 0;
                historyAnswers = [];
                showScreen(screenQuestion);
                renderStep();
            });

            btnPrev.addEventListener("click", () => {
                if (currentStep > 0) {
                    currentStep -= 1;
                    renderStep();
                }
            });

            document.getElementById("btn-retake-quiz").addEventListener("click", () => {
                currentStep = 0;
                historyAnswers = [];
                showScreen(screenQuestion);
                renderStep();
            });

            document.getElementById("btn-share-result").addEventListener("click", async function () {
                try {
                    await navigator.clipboard.writeText(lastResultText);
                    const original = this.textContent;
                    this.textContent = "✅ Tersalin! Siap dipaste";
                    setTimeout(() => {
                        this.textContent = original;
                    }, 2000);
                } catch (err) {
                    alert(lastResultText);
                }
            });
        })();
    </script>
</body>

</html>