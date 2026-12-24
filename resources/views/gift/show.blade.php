<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $gift->letter_title }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@600;700&family=Playfair+Display:ital,wght@0,500;1,400;1,600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: #fdf8f5;
            -webkit-tap-highlight-color: transparent;
        }
        .font-serif-italic {
            font-family: 'Playfair Display', Georgia, serif;
            font-style: italic;
        }
        .font-script {
            font-family: 'Dancing Script', Georgia, cursive;
        }
        @keyframes floatSlow {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-7px); }
        }
        @keyframes bouquetDance {
            0%, 100% { transform: translateY(0px) rotate(-2.5deg) scale(1); }
            25% { transform: translateY(-10px) rotate(1.5deg) scale(1.03); }
            50% { transform: translateY(-4px) rotate(2.5deg) scale(1.01); }
            75% { transform: translateY(-12px) rotate(-1.5deg) scale(1.03); }
        }
        @keyframes heartFloat {
            0% { transform: translateY(15px) translateX(0px) scale(0.8) rotate(-8deg); opacity: 0; }
            15% { opacity: 0.85; }
            50% { transform: translateY(-45vh) translateX(14px) scale(1.05) rotate(8deg); }
            100% { transform: translateY(-100vh) translateX(-10px) scale(0.9) rotate(-6deg); opacity: 0; }
        }
        @keyframes redSnowFall {
            0% { transform: translateY(-20px) translateX(0px) rotate(0deg); opacity: 0; }
            15% { opacity: 0.9; }
            50% { transform: translateY(50vh) translateX(12px) rotate(180deg); }
            100% { transform: translateY(105vh) translateX(-12px) rotate(360deg); opacity: 0; }
        }
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            20%, 60% { transform: translateX(-8px); }
            40%, 80% { transform: translateX(8px); }
        }
        @keyframes snowFall {
            0% { transform: translateY(-20px) rotate(0deg); opacity: 0; }
            15% { opacity: 0.9; }
            100% { transform: translateY(105vh) rotate(360deg); opacity: 0; }
        }
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(12px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .float-slow { animation: floatSlow 3.4s ease-in-out infinite; }
        .bouquet-move { animation: bouquetDance 4.2s ease-in-out infinite; }
        .floating-heart {
            position: fixed;
            bottom: -30px;
            pointer-events: none;
            user-select: none;
            z-index: 5;
            animation: heartFloat linear infinite;
            text-shadow: 0 2px 8px rgba(0, 0, 0, 0.18);
        }
        .red-snowflake {
            position: fixed;
            top: -24px;
            color: #ffccd5;
            pointer-events: none;
            user-select: none;
            z-index: 5;
            animation: redSnowFall linear infinite;
            text-shadow: 0 0 8px rgba(255, 77, 109, 0.85);
        }
        .shake { animation: shake 0.38s ease-in-out; }
        .fade-up { animation: fadeUp 0.55s ease-out forwards; }
        .snowflake {
            position: fixed;
            top: -24px;
            color: #ffffff;
            pointer-events: none;
            user-select: none;
            z-index: 5;
            animation: snowFall linear infinite;
            text-shadow: 0 1px 4px rgba(185, 28, 28, 0.2);
        }
        .scallop-card {
            background: #fffdfb;
            border: 8px solid #b91c1c;
            border-radius: 30px;
            box-shadow: 0 16px 36px rgba(153, 27, 27, 0.16);
        }
        .screen {
            transition: opacity 0.35s ease, transform 0.35s ease;
        }
    </style>
</head>
<body class="min-h-dvh bg-[#fdf8f5] text-[#2b1a1a] overflow-x-hidden">
    @php
        $isVideo = fn (?string $path): bool => $path && in_array(strtolower(pathinfo($path, PATHINFO_EXTENSION)), ['mp4', 'webm', 'mov', 'm4v'], true);
    @endphp

    <!-- SCREEN 1: COVER -->
    <section id="screen-1" class="screen min-h-dvh flex flex-col items-center justify-center px-6 text-center bg-gradient-to-b from-[#7f1d1d] via-[#b91c1c] to-[#dc2626] relative overflow-hidden">
        <div id="cover-particles" aria-hidden="true"></div>
        <!-- Soft festive glow behind bouquet -->
        <div class="absolute w-72 h-72 rounded-full bg-white/15 blur-3xl pointer-events-none"></div>

        <p class="font-serif-italic text-4xl sm:text-5xl text-[#fff5f5] drop-shadow-md mb-8 tracking-wide relative z-10">
            {{ $gift->greeting }}
        </p>

        <button type="button" onclick="goToScreen(2)" class="group focus:outline-none bouquet-move cursor-pointer relative z-10" aria-label="Open gift">
            @if ($gift->cover_image && $isVideo($gift->cover_image))
                <video src="{{ asset($gift->cover_image) }}" autoplay loop muted playsinline class="w-56 h-56 sm:w-64 sm:h-64 object-cover drop-shadow-2xl rounded-2xl border-2 border-white/40 transition-transform group-hover:scale-105 group-active:scale-95"></video>
            @elseif ($gift->cover_image)
                <img src="{{ asset($gift->cover_image) }}" alt="Cover" class="w-56 h-56 sm:w-64 sm:h-64 object-contain drop-shadow-2xl rounded-2xl transition-transform group-hover:scale-105 group-active:scale-95">
            @else
                <svg viewBox="0 0 200 220" class="w-56 h-60 sm:w-64 sm:h-64 drop-shadow-2xl transition-transform group-hover:scale-105 group-active:scale-95">
                    <polygon points="45,85 155,85 112,188 88,188" fill="#e5c39c" stroke="#c99e70" stroke-width="2"/>
                    <polygon points="45,85 100,115 88,188" fill="#d9b184" opacity="0.7"/>
                    <polygon points="155,85 100,115 112,188" fill="#edd0ad" opacity="0.7"/>
                    <ellipse cx="64" cy="76" rx="16" ry="9" transform="rotate(-30 64 76)" fill="#2d6a4f"/>
                    <ellipse cx="136" cy="76" rx="16" ry="9" transform="rotate(30 136 76)" fill="#2d6a4f"/>
                    <ellipse cx="100" cy="48" rx="12" ry="18" fill="#40916c"/>
                    <circle cx="80" cy="72" r="18" fill="#b91c1c"/>
                    <circle cx="80" cy="72" r="10" fill="#dc2626"/>
                    <circle cx="120" cy="72" r="18" fill="#b91c1c"/>
                    <circle cx="120" cy="72" r="10" fill="#dc2626"/>
                    <circle cx="100" cy="58" r="20" fill="#991b1b"/>
                    <circle cx="100" cy="58" r="11" fill="#ef4444"/>
                    <circle cx="65" cy="92" r="15" fill="#991b1b"/>
                    <circle cx="135" cy="92" r="15" fill="#991b1b"/>
                    <circle cx="100" cy="86" r="19" fill="#c81d25"/>
                    <circle cx="100" cy="86" r="10" fill="#f87171" opacity="0.45"/>
                    <path d="M88,150 Q70,138 74,158 Q84,162 96,154 Z" fill="#b91c1c"/>
                    <path d="M112,150 Q130,138 126,158 Q116,162 104,154 Z" fill="#b91c1c"/>
                    <rect x="88" y="147" width="24" height="7" rx="3" fill="#991b1b"/>
                    <path d="M96,154 L84,185 L93,182 L100,156 Z" fill="#b91c1c"/>
                    <path d="M104,154 L116,185 L107,182 L100,156 Z" fill="#b91c1c"/>
                </svg>
            @endif
        </button>

        <p class="font-serif-italic text-base text-[#ffe4e6] drop-shadow-xs mt-8 relative z-10">
            {{ $gift->cover_prompt }}
        </p>
    </section>

    <!-- SCREEN 2: PASSCODE -->
    <section id="screen-2" class="screen hidden min-h-dvh flex flex-col items-center justify-center px-6 text-center">
        <h2 class="text-3xl font-extrabold tracking-tight text-[#1f1414] mb-1.5">Enter Code</h2>
        <p class="text-xs sm:text-sm text-[#7a5c5c] mb-7 max-w-xs">{{ $gift->pin_hint }}</p>

        <div id="pin-boxes" class="flex gap-3 mb-2">
            <div class="pin-box w-14 h-16 rounded-2xl border-2 border-[#b91c1c] bg-white flex items-center justify-center transition-all shadow-xs"></div>
            <div class="pin-box w-14 h-16 rounded-2xl border-2 border-[#b91c1c] bg-white flex items-center justify-center transition-all shadow-xs"></div>
            <div class="pin-box w-14 h-16 rounded-2xl border-2 border-[#b91c1c] bg-white flex items-center justify-center transition-all shadow-xs"></div>
            <div class="pin-box w-14 h-16 rounded-2xl border-2 border-[#b91c1c] bg-white flex items-center justify-center transition-all shadow-xs"></div>
        </div>
        <p id="pin-error" class="text-xs text-[#b91c1c] h-5 mb-4 font-semibold"></p>

        <div class="grid grid-cols-3 gap-4 max-w-[260px] w-full place-items-center">
            @foreach ([1,2,3,4,5,6,7,8,9] as $digit)
                <button type="button" onclick="pressKey('{{ $digit }}')" class="w-16 h-16 rounded-full bg-[#fce7ea] active:bg-[#f5b7c1] hover:bg-[#fad2d8] text-[#881337] font-bold text-xl transition shadow-xs">
                    {{ $digit }}
                </button>
            @endforeach
            <button type="button" onclick="clearPin()" class="w-16 h-16 rounded-full text-[#881337] font-bold text-lg hover:bg-[#fce7ea] active:bg-[#f5b7c1] transition">C</button>
            <button type="button" onclick="pressKey('0')" class="w-16 h-16 rounded-full bg-[#fce7ea] active:bg-[#f5b7c1] hover:bg-[#fad2d8] text-[#881337] font-bold text-xl transition shadow-xs">0</button>
            <button type="button" onclick="backspacePin()" class="w-16 h-16 rounded-full text-[#881337] font-bold text-lg hover:bg-[#fce7ea] active:bg-[#f5b7c1] transition">&larr;</button>
        </div>
    </section>

    <!-- SCREEN 3: UNLOCKED -->
    <section id="screen-3" class="screen hidden min-h-dvh flex flex-col items-center justify-center px-6 text-center">
        <div class="fade-up">
            <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-[#1f1414]">{{ $gift->success_title }}</h2>
            <p class="text-sm text-[#6b4f4f] mt-2 mb-8">{{ $gift->success_subtitle }}</p>
            <button type="button" onclick="openSurprise()" class="px-8 py-4 rounded-full bg-[#c81d25] hover:bg-[#a6141b] active:scale-95 text-white font-semibold text-base shadow-lg transition cursor-pointer">
                {{ $gift->success_button }}
            </button>
        </div>
    </section>

    <!-- SCREEN 4: CHRISTMAS LETTER & POLAROIDS -->
    <section id="screen-4" class="screen hidden min-h-dvh bg-gradient-to-b from-[#dc6b6b] via-[#f7d8d8] to-[#fdf8f5] px-4 pt-8 pb-12 relative">
        <div id="snow-container" aria-hidden="true"></div>

        <div class="max-w-md mx-auto relative z-10">
            <h1 class="font-script text-center text-4xl sm:text-5xl font-bold text-[#881337] drop-shadow-xs mb-7">
                {{ $gift->letter_title }}
            </h1>

            <!-- Scalloped Letter Card -->
            <div class="scallop-card px-5 sm:px-7 pt-9 pb-7 relative">
                <!-- Ribbon Bow -->
                <div class="absolute -top-6 left-1/2 -translate-x-1/2">
                    <svg viewBox="0 0 90 48" class="w-24 h-12 drop-shadow-md">
                        <path d="M45,24 C24,4 6,12 14,28 C21,36 37,29 45,24 Z" fill="#b91c1c"/>
                        <path d="M45,24 C66,4 84,12 76,28 C69,36 53,29 45,24 Z" fill="#b91c1c"/>
                        <path d="M42,26 L30,45 L39,42 L45,28 Z" fill="#991b1b"/>
                        <path d="M48,26 L60,45 L51,42 L45,28 Z" fill="#991b1b"/>
                        <circle cx="45" cy="24" r="6" fill="#7f1d1d"/>
                    </svg>
                </div>

                <div id="letter-content" class="text-[13px] sm:text-sm leading-relaxed text-[#332222] whitespace-pre-line"></div>

                <!-- Hanging Corner Polaroid Tag (Fixed) -->
                <button type="button" onclick="openLightbox('{{ asset('images/corner-polaroid.jpg') }}', 'For You', false)" class="absolute -bottom-8 right-3 bg-white p-1.5 pb-4 rounded-sm shadow-lg border border-[#f1e5e5] rotate-6 w-20 text-center cursor-pointer hover:scale-105 transition">
                    <img src="{{ asset('images/corner-polaroid.jpg') }}" alt="Corner memory" class="w-full h-16 object-cover rounded-xs">
                </button>
            </div>

            <p class="font-script text-2xl text-[#991b1b] mt-5 ml-2">Yohoo!</p>

            <!-- Bottom Tilted Polaroid Gallery -->
            <div class="grid grid-cols-3 gap-3 mt-7">
                @php
                    $polaroids = [
                        ['img' => $gift->polaroid_1_image, 'cap' => $gift->polaroid_1_caption, 'rot' => '-rotate-3', 'bg' => 'from-[#fee2e2] to-[#fecaca]', 'text' => 'text-[#991b1b]'],
                        ['img' => $gift->polaroid_2_image, 'cap' => $gift->polaroid_2_caption, 'rot' => 'rotate-2', 'bg' => 'from-[#dcfce7] to-[#bbf7d0]', 'text' => 'text-[#166534]'],
                        ['img' => $gift->polaroid_3_image, 'cap' => $gift->polaroid_3_caption, 'rot' => '-rotate-2', 'bg' => 'from-[#fef3c7] to-[#fde68a]', 'text' => 'text-[#92400e]'],
                    ];
                @endphp

                @foreach ($polaroids as $idx => $p)
                    <button type="button" onclick="openLightbox('{{ $p['img'] ? asset($p['img']) : '' }}', '{{ addslashes($p['cap']) }}', {{ $isVideo($p['img']) ? 'true' : 'false' }})" class="bg-white p-1.5 pb-4 rounded-sm shadow-lg {{ $p['rot'] }} hover:rotate-0 hover:scale-105 transition text-center cursor-pointer">
                        @if ($p['img'] && $isVideo($p['img']))
                            <video src="{{ asset($p['img']) }}" autoplay loop muted playsinline class="w-full h-24 sm:h-28 object-cover rounded-xs"></video>
                        @elseif ($p['img'])
                            <img src="{{ asset($p['img']) }}" alt="{{ $p['cap'] }}" class="w-full h-24 sm:h-28 object-cover rounded-xs">
                        @else
                            <div class="w-full h-24 sm:h-28 bg-gradient-to-br {{ $p['bg'] }} rounded-xs flex items-center justify-center text-xs font-semibold {{ $p['text'] }}">
                                Photo {{ $idx + 1 }}
                            </div>
                        @endif
                        <p class="font-script text-sm text-[#6b4f4f] mt-1.5 truncate">{{ $p['cap'] }}</p>
                    </button>
                @endforeach
            </div>

            <div class="mt-10 text-center">
                <a href="{{ route('gift.customize') }}" class="text-[11px] text-[#8b5e5e] underline opacity-70 hover:opacity-100">
                    Customize photos &amp; QR code
                </a>
            </div>
        </div>
    </section>

    <!-- LIGHTBOX MODAL -->
    <div id="lightbox" onclick="closeLightbox()" class="hidden fixed inset-0 z-50 bg-black/80 backdrop-blur-xs flex items-center justify-center p-5">
        <div onclick="event.stopPropagation()" class="bg-white p-3 pb-6 rounded-md max-w-sm w-full shadow-2xl text-center">
            <img id="lightbox-img" src="" alt="" class="hidden w-full max-h-[65vh] object-contain rounded-xs bg-[#fdf8f5]">
            <video id="lightbox-video" src="" controls playsinline class="hidden w-full max-h-[65vh] object-contain rounded-xs bg-black"></video>
            <p id="lightbox-cap" class="font-script text-2xl text-[#881337] mt-3"></p>
            <button type="button" onclick="closeLightbox()" class="mt-2 text-xs text-neutral-500 underline">Close</button>
        </div>
    </div>

    <script>
        const FULL_LETTER = @json($gift->letter_body);
        const VERIFY_URL = @json(route('gift.verify-pin'));
        const CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        let currentPin = '';
        let isVerifying = false;
        let letterTyped = false;

        function goToScreen(num) {
            document.querySelectorAll('.screen').forEach(el => el.classList.add('hidden'));
            const target = document.getElementById('screen-' + num);
            target.classList.remove('hidden');
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        function renderPin() {
            const boxes = document.querySelectorAll('.pin-box');
            boxes.forEach((box, idx) => {
                if (idx < currentPin.length) {
                    box.classList.remove('bg-white');
                    box.classList.add('bg-[#c81d25]');
                    box.innerHTML = '<span class="w-3 h-3 rounded-full bg-white block"></span>';
                } else {
                    box.classList.add('bg-white');
                    box.classList.remove('bg-[#c81d25]');
                    box.innerHTML = '';
                }
            });
        }

        async function pressKey(digit) {
            if (isVerifying || currentPin.length >= 4) return;
            document.getElementById('pin-error').textContent = '';
            currentPin += digit;
            renderPin();

            if (currentPin.length === 4) {
                isVerifying = true;
                try {
                    const res = await fetch(VERIFY_URL, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': CSRF_TOKEN,
                            'Accept': 'application/json',
                        },
                        body: JSON.stringify({ pin: currentPin }),
                    });
                    const data = await res.json();
                    if (data.ok) {
                        setTimeout(() => goToScreen(3), 220);
                    } else {
                        triggerPinError();
                    }
                } catch (e) {
                    triggerPinError();
                } finally {
                    isVerifying = false;
                }
            }
        }

        function triggerPinError() {
            const boxes = document.getElementById('pin-boxes');
            boxes.classList.add('shake');
            document.getElementById('pin-error').textContent = 'Wrong code, try again!';
            setTimeout(() => {
                boxes.classList.remove('shake');
                clearPin();
            }, 520);
        }

        function clearPin() {
            currentPin = '';
            document.getElementById('pin-error').textContent = '';
            renderPin();
        }

        function backspacePin() {
            if (isVerifying) return;
            currentPin = currentPin.slice(0, -1);
            document.getElementById('pin-error').textContent = '';
            renderPin();
        }

        function openSurprise() {
            goToScreen(4);
            spawnSnow();
            if (!letterTyped) {
                letterTyped = true;
                typeLetter();
            }
        }

        function typeLetter() {
            const container = document.getElementById('letter-content');
            const chars = Array.from(FULL_LETTER);
            container.textContent = '';
            let i = 0;
            const speed = 14;
            const timer = setInterval(() => {
                container.textContent += chars.slice(i, i + 3).join('');
                i += 3;
                if (i >= chars.length) {
                    clearInterval(timer);
                }
            }, speed);
        }

        function spawnSnow() {
            const container = document.getElementById('snow-container');
            if (container.childElementCount > 0) return;
            for (let i = 0; i < 20; i++) {
                const flake = document.createElement('span');
                flake.className = 'snowflake';
                flake.innerHTML = '&#10052;';
                flake.style.left = Math.random() * 100 + 'vw';
                flake.style.fontSize = (10 + Math.random() * 14) + 'px';
                flake.style.animationDuration = (5 + Math.random() * 6) + 's';
                flake.style.animationDelay = (Math.random() * 4) + 's';
                container.appendChild(flake);
            }
        }

        function openLightbox(src, caption, isVideo = false) {
            if (!src) return;
            const imgEl = document.getElementById('lightbox-img');
            const vidEl = document.getElementById('lightbox-video');
            if (isVideo) {
                imgEl.classList.add('hidden');
                vidEl.classList.remove('hidden');
                vidEl.src = src;
                vidEl.play().catch(() => {});
            } else {
                vidEl.pause();
                vidEl.classList.add('hidden');
                imgEl.classList.remove('hidden');
                imgEl.src = src;
            }
            document.getElementById('lightbox-cap').textContent = caption || '';
            document.getElementById('lightbox').classList.remove('hidden');
        }

        function closeLightbox() {
            const vidEl = document.getElementById('lightbox-video');
            vidEl.pause();
            vidEl.src = '';
            document.getElementById('lightbox').classList.add('hidden');
        }

        function spawnCoverParticles() {
            const container = document.getElementById('cover-particles');
            if (!container || container.childElementCount > 0) return;

            const heartColors = ['#ffb3c1', '#ff758f', '#ffe5ec', '#ff4d6d'];
            for (let i = 0; i < 16; i++) {
                const heart = document.createElement('span');
                heart.className = 'floating-heart';
                heart.innerHTML = '&#10084;';
                heart.style.left = (Math.random() * 94 + 3) + 'vw';
                heart.style.fontSize = (14 + Math.random() * 14) + 'px';
                heart.style.color = heartColors[i % heartColors.length];
                heart.style.animationDuration = (5 + Math.random() * 5) + 's';
                heart.style.animationDelay = (Math.random() * 4) + 's';
                container.appendChild(heart);
            }

            const snowColors = ['#ff4d6d', '#ff758f', '#ffb3c1', '#ffccd5'];
            for (let i = 0; i < 22; i++) {
                const flake = document.createElement('span');
                flake.className = 'red-snowflake';
                flake.innerHTML = '&#10052;';
                flake.style.left = (Math.random() * 96 + 2) + 'vw';
                flake.style.fontSize = (11 + Math.random() * 13) + 'px';
                flake.style.color = snowColors[i % snowColors.length];
                flake.style.animationDuration = (4.5 + Math.random() * 5.5) + 's';
                flake.style.animationDelay = (Math.random() * 4) + 's';
                container.appendChild(flake);
            }
        }

        spawnCoverParticles();
    </script>
</body>
</html>
