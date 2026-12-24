<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customize Christmas Gift &amp; QR Code</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            body * { visibility: hidden; }
            #qr-print-card, #qr-print-card * { visibility: visible; }
            #qr-print-card {
                position: fixed;
                left: 50%;
                top: 50%;
                transform: translate(-50%, -50%);
                box-shadow: none !important;
            }
        }
    </style>
</head>
<body class="min-h-screen bg-[#fdf8f5] text-[#2b1a1a] antialiased">
    @php
        $isVideo = fn (?string $path): bool => $path && in_array(strtolower(pathinfo($path, PATHINFO_EXTENSION)), ['mp4', 'webm', 'mov', 'm4v'], true);
    @endphp
    <div class="max-w-5xl mx-auto px-4 py-8">
        <!-- Header -->
        <div class="flex flex-wrap items-center justify-between gap-4 pb-6 border-b border-[#f0d8d8]">
            <div>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-[#991b1b]">Customize Your Christmas Gift</h1>
                <p class="text-sm text-[#6b4f4f] mt-1">Change your photos, 4-digit PIN, letter, and download your scannable QR code.</p>
            </div>
            <a href="{{ route('gift.show') }}" target="_blank" class="px-5 py-2.5 rounded-full bg-[#c81d25] hover:bg-[#a6141b] text-white text-sm font-semibold shadow-sm transition">
                Preview Gift &rarr;
            </a>
        </div>

        @if (session('status'))
            <div class="mt-5 rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800 font-medium">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mt-5 rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-800">
                <ul class="list-disc pl-5 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mt-8">
            <!-- Left Column: QR Code Card -->
            <div class="lg:col-span-1 space-y-5">
                <div id="qr-print-card" class="bg-white rounded-3xl border-2 border-[#f3d1d5] p-6 shadow-md text-center">
                    <p class="text-lg font-extrabold tracking-wide text-[#b91c1c]">SCAN HERE!</p>
                    <p class="text-xs text-[#7a5c5c] mt-0.5 mb-4">Open with your phone camera</p>

                    <div class="inline-block p-3 bg-white rounded-2xl border-2 border-dashed border-[#e5b8be]">
                        <div class="w-48 h-48 mx-auto [&>svg]:w-full [&>svg]:h-full">
                            {!! $qrSvg !!}
                        </div>
                    </div>

                    <p class="text-[11px] font-mono text-[#6b4f4f] break-all mt-4 bg-[#fdf8f5] px-3 py-1.5 rounded-lg border border-[#f0d8d8]">
                        {{ $targetUrl }}
                    </p>
                </div>

                <div class="flex gap-3">
                    <a href="{{ route('gift.qr-download') }}" class="flex-1 text-center px-4 py-2.5 rounded-xl bg-[#991b1b] hover:bg-[#7f1d1d] text-white text-sm font-semibold transition">
                        Download QR (SVG)
                    </a>
                    <button type="button" onclick="window.print()" class="px-4 py-2.5 rounded-xl bg-white border border-[#e5b8be] hover:bg-[#fce7ea] text-[#881337] text-sm font-semibold transition cursor-pointer">
                        Print Card
                    </button>
                </div>

                <div class="bg-white rounded-2xl border border-[#f0d8d8] p-4 text-xs text-[#6b4f4f] space-y-2">
                    <p class="font-bold text-[#2b1a1a]">How to open on mobile:</p>
                    <p>1. Connect your phone and PC to the <strong>same Wi-Fi</strong>.</p>
                    <p>2. Run in terminal:</p>
                    <code class="block bg-[#fdf8f5] border border-[#f0d8d8] rounded-lg px-2.5 py-2 font-mono text-[11px] text-[#991b1b] select-all">
                        php artisan serve --host=0.0.0.0 --port=8000
                    </code>
                    <p>3. Scan the QR code above with your phone camera and enter PIN <strong class="text-[#991b1b]">{{ $gift->pin_code }}</strong>.</p>
                </div>
            </div>

            <!-- Right Column: Customization Form -->
            <form action="{{ route('gift.update') }}" method="POST" enctype="multipart/form-data" class="lg:col-span-2 space-y-6">
                @csrf

                <!-- QR URL & Passcode -->
                <div class="bg-white rounded-2xl border border-[#f0d8d8] p-6 shadow-xs space-y-4">
                    <h2 class="text-lg font-bold text-[#991b1b]">Passcode &amp; Mobile QR Link</h2>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-[#6b4f4f] mb-1">4-Digit PIN</label>
                            <input type="text" name="pin_code" maxlength="4" pattern="\d{4}" value="{{ old('pin_code', $gift->pin_code) }}" required class="w-full rounded-xl border border-[#e5c7c7] px-3.5 py-2 text-sm font-mono tracking-widest focus:outline-none focus:border-[#b91c1c]">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-[#6b4f4f] mb-1">PIN Hint</label>
                            <input type="text" name="pin_hint" value="{{ old('pin_hint', $gift->pin_hint) }}" required class="w-full rounded-xl border border-[#e5c7c7] px-3.5 py-2 text-sm focus:outline-none focus:border-[#b91c1c]">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-[#6b4f4f] mb-1">QR Code Target URL</label>
                        <input type="url" name="qr_url" value="{{ old('qr_url', $gift->qr_url ?? $targetUrl) }}" placeholder="http://192.168.100.69:8000" class="w-full rounded-xl border border-[#e5c7c7] px-3.5 py-2 text-sm font-mono focus:outline-none focus:border-[#b91c1c]">
                        <p class="text-[11px] text-[#8b6b6b] mt-1">Default is your local Wi-Fi URL. Replace with a public URL if you deploy online.</p>
                    </div>
                </div>

                <!-- Cover & Unlock Text -->
                <div class="bg-white rounded-2xl border border-[#f0d8d8] p-6 shadow-xs space-y-4">
                    <h2 class="text-lg font-bold text-[#991b1b]">Cover &amp; Unlock Screen</h2>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-[#6b4f4f] mb-1">Greeting</label>
                            <input type="text" name="greeting" value="{{ old('greeting', $gift->greeting) }}" required class="w-full rounded-xl border border-[#e5c7c7] px-3.5 py-2 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-[#6b4f4f] mb-1">Cover Prompt</label>
                            <input type="text" name="cover_prompt" value="{{ old('cover_prompt', $gift->cover_prompt) }}" required class="w-full rounded-xl border border-[#e5c7c7] px-3.5 py-2 text-sm">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-[#6b4f4f] mb-1">Custom Cover Image or Video (appears immediately when opened)</label>
                        <div class="flex flex-wrap items-center gap-4">
                            @if ($gift->cover_image && $isVideo($gift->cover_image))
                                <video src="{{ asset($gift->cover_image) }}" autoplay loop muted playsinline class="w-16 h-16 object-cover rounded-xl border border-[#e5c7c7]"></video>
                                <label class="text-xs text-red-700 flex items-center gap-1">
                                    <input type="checkbox" name="remove_cover_image" value="1"> Remove
                                </label>
                            @elseif ($gift->cover_image)
                                <img src="{{ asset($gift->cover_image) }}" alt="Cover preview" class="w-16 h-16 object-cover rounded-xl border border-[#e5c7c7]">
                                <label class="text-xs text-red-700 flex items-center gap-1">
                                    <input type="checkbox" name="remove_cover_image" value="1"> Remove
                                </label>
                            @endif
                            <input type="file" name="cover_image" accept="image/*,video/mp4,video/webm,video/quicktime" class="text-xs text-[#6b4f4f] file:mr-3 file:py-1.5 file:px-3 file:rounded-full file:border-0 file:bg-[#fce7ea] file:text-[#881337] file:font-semibold">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-2">
                        <div>
                            <label class="block text-xs font-semibold text-[#6b4f4f] mb-1">Unlock Title</label>
                            <input type="text" name="success_title" value="{{ old('success_title', $gift->success_title) }}" required class="w-full rounded-xl border border-[#e5c7c7] px-3.5 py-2 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-[#6b4f4f] mb-1">Unlock Subtitle</label>
                            <input type="text" name="success_subtitle" value="{{ old('success_subtitle', $gift->success_subtitle) }}" required class="w-full rounded-xl border border-[#e5c7c7] px-3.5 py-2 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-[#6b4f4f] mb-1">Button Text</label>
                            <input type="text" name="success_button" value="{{ old('success_button', $gift->success_button) }}" required class="w-full rounded-xl border border-[#e5c7c7] px-3.5 py-2 text-sm">
                        </div>
                    </div>
                </div>

                <!-- Christmas Letter -->
                <div class="bg-white rounded-2xl border border-[#f0d8d8] p-6 shadow-xs space-y-4">
                    <h2 class="text-lg font-bold text-[#991b1b]">Christmas Letter</h2>
                    <div>
                        <label class="block text-xs font-semibold text-[#6b4f4f] mb-1">Letter Header</label>
                        <input type="text" name="letter_title" value="{{ old('letter_title', $gift->letter_title) }}" required class="w-full rounded-xl border border-[#e5c7c7] px-3.5 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-[#6b4f4f] mb-1">Letter Message</label>
                        <textarea name="letter_body" rows="7" required class="w-full rounded-xl border border-[#e5c7c7] px-3.5 py-2 text-sm leading-relaxed">{{ old('letter_body', $gift->letter_body) }}</textarea>
                    </div>
                </div>

                <!-- Polaroid Pictures -->
                <div class="bg-white rounded-2xl border border-[#f0d8d8] p-6 shadow-xs space-y-5">
                    <h2 class="text-lg font-bold text-[#991b1b]">Polaroid Pictures</h2>

                    <!-- Corner Photo (Fixed) -->
                    <div class="p-4 rounded-xl bg-[#fdf8f5] border border-[#f0d8d8] flex flex-wrap items-center justify-between gap-4">
                        <div class="flex items-center gap-3">
                            <img src="{{ asset('images/corner-polaroid.jpg') }}" alt="Fixed corner polaroid" class="w-14 h-14 object-cover rounded-lg border border-[#e5c7c7]">
                            <div>
                                <p class="text-xs font-bold">Hanging Corner Polaroid</p>
                                <p class="text-[11px] text-[#8b6b6b] mt-0.5">Fixed photo (cannot be changed)</p>
                            </div>
                        </div>
                    </div>

                    <!-- 3 Bottom Polaroids -->
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        @foreach ([1, 2, 3] as $num)
                            @php
                                $imgField = "polaroid_{$num}_image";
                                $capField = "polaroid_{$num}_caption";
                            @endphp
                            <div class="p-4 rounded-xl bg-[#fdf8f5] border border-[#f0d8d8] space-y-3">
                                <p class="text-xs font-bold text-[#991b1b]">Polaroid {{ $num }} (Photo/Video)</p>
                                @if ($gift->{$imgField} && $isVideo($gift->{$imgField}))
                                    <video src="{{ asset($gift->{$imgField}) }}" autoplay loop muted playsinline class="w-full h-28 object-cover rounded-lg border border-[#e5c7c7]"></video>
                                    <label class="text-[11px] text-red-700 flex items-center gap-1">
                                        <input type="checkbox" name="remove_{{ $imgField }}" value="1"> Remove
                                    </label>
                                @elseif ($gift->{$imgField})
                                    <img src="{{ asset($gift->{$imgField}) }}" alt="Polaroid {{ $num }}" class="w-full h-28 object-cover rounded-lg border border-[#e5c7c7]">
                                    <label class="text-[11px] text-red-700 flex items-center gap-1">
                                        <input type="checkbox" name="remove_{{ $imgField }}" value="1"> Remove
                                    </label>
                                @else
                                    <div class="w-full h-28 rounded-lg bg-[#fce7ea] flex items-center justify-center text-xs text-[#881337]">No media yet</div>
                                @endif
                                <input type="file" name="{{ $imgField }}" accept="image/*,video/mp4,video/webm,video/quicktime" class="w-full text-[11px] text-[#6b4f4f] file:mr-2 file:py-1 file:px-2.5 file:rounded-full file:border-0 file:bg-[#fce7ea] file:text-[#881337] file:font-semibold">
                                <input type="text" name="{{ $capField }}" value="{{ old($capField, $gift->{$capField}) }}" placeholder="Caption" class="w-full rounded-lg border border-[#e5c7c7] px-2.5 py-1.5 text-xs">
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="flex justify-end">
                    <button type="submit" class="px-8 py-3 rounded-full bg-[#c81d25] hover:bg-[#a6141b] text-white font-bold text-sm shadow-md transition cursor-pointer">
                        Save Changes &amp; Update QR
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
