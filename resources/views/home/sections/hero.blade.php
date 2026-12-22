<style>
    @keyframes floatSlow {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-8px); }
    }
    @keyframes floatDelayed {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(8px); }
    }
    .animate-float-slow { animation: floatSlow 4s ease-in-out infinite; }
    .animate-float-delayed { animation: floatDelayed 4.5s ease-in-out infinite; }
</style>

<section class="relative overflow-hidden bg-white border-b border-slate-200/80">
    <!-- Subtle Background Pattern & Glow -->
    <div class="absolute inset-0 bg-[radial-gradient(#e2e8f0_1px,transparent_1px)] [background-size:24px_24px] opacity-60 pointer-events-none"></div>
    <div class="absolute -top-24 -right-24 w-96 h-96 bg-blue-500/10 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute top-1/2 -left-24 w-80 h-80 bg-indigo-500/10 rounded-full blur-3xl pointer-events-none"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-12 pb-20 lg:pt-20 lg:pb-28">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-10 items-center">
            
            <!-- Left Column: Copywriting & CTA -->
            <div class="lg:col-span-7">
                <div class="inline-flex items-center gap-2.5 px-4 py-1.5 rounded-full bg-slate-900 text-white text-xs font-semibold mb-6 shadow-sm">
                    <span class="flex h-2 w-2 relative">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-blue-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-blue-500"></span>
                    </span>
                    <span>BuildWithAndre Academy • 2026 Edition</span>
                </div>

                <h1 class="text-4xl sm:text-5xl lg:text-[3.5rem] font-extrabold text-slate-900 tracking-tight leading-[1.12]">
                    Kuasai Skill Coding Modern, 
                    <span class="bg-gradient-to-r from-blue-600 to-indigo-600 bg-clip-text text-transparent">
                        Bangun Proyek Nyata.
                    </span>
                </h1>

                <p class="mt-6 text-base sm:text-lg text-slate-600 leading-relaxed max-w-2xl">
                    Belajar pengembangan Web, RESTful API, dan UI/UX Design dengan studi kasus terstruktur. Selesaikan kurikulum, pantau progres belajar secara real-time, dan terbitkan sertifikat kelulusan resmi.
                </p>

                <div class="mt-8 flex flex-wrap items-center gap-4">
                    <a href="/courses" class="px-7 py-4 bg-blue-600 text-white text-sm font-bold rounded-2xl hover:bg-blue-700 shadow-lg shadow-blue-600/25 transition flex items-center gap-2">
                        <span>Mulai Belajar Gratis</span>
                        <span>→</span>
                    </a>
                    <a href="/verify" class="px-7 py-4 bg-white text-slate-800 text-sm font-bold rounded-2xl border border-slate-200 hover:border-slate-300 hover:bg-slate-50 transition flex items-center gap-2">
                        <span class="text-blue-600">✓</span>
                        <span>Verifikasi Sertifikat</span>
                    </a>
                </div>

                <!-- Tech Stack Strip dengan Ikon Resmi -->
                <div class="mt-12 pt-8 border-t border-slate-200/80">
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-3.5">Materi & Teknologi yang Dipelajari</p>
                    <div class="flex flex-wrap items-center gap-2.5">
                        <span class="inline-flex items-center gap-2 px-3.5 py-2 bg-white border border-slate-200/90 shadow-sm text-slate-700 rounded-xl text-xs font-bold hover:border-red-300 transition">
                            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/laravel/laravel-original.svg" alt="Laravel" class="w-4 h-4">
                            Laravel 13
                        </span>
                        <span class="inline-flex items-center gap-2 px-3.5 py-2 bg-white border border-slate-200/90 shadow-sm text-slate-700 rounded-xl text-xs font-bold hover:border-sky-300 transition">
                            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/tailwindcss/tailwindcss-original.svg" alt="Tailwind" class="w-4 h-4">
                            Tailwind CSS
                        </span>
                        <span class="inline-flex items-center gap-2 px-3.5 py-2 bg-white border border-slate-200/90 shadow-sm text-slate-700 rounded-xl text-xs font-bold hover:border-blue-300 transition">
                            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/mysql/mysql-original.svg" alt="MySQL" class="w-4 h-4">
                            REST API & MySQL
                        </span>
                        <span class="inline-flex items-center gap-2 px-3.5 py-2 bg-white border border-slate-200/90 shadow-sm text-slate-700 rounded-xl text-xs font-bold hover:border-purple-300 transition">
                            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/figma/figma-original.svg" alt="Figma" class="w-4 h-4">
                            Figma UI/UX
                        </span>
                        <span class="inline-flex items-center gap-2 px-3.5 py-2 bg-white border border-slate-200/90 shadow-sm text-slate-700 rounded-xl text-xs font-bold hover:border-amber-300 transition">
                            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/postman/postman-original.svg" alt="Postman" class="w-4 h-4">
                            Sanctum Auth
                        </span>
                    </div>
                </div>
            </div>

            <!-- Right Column: Interactive Visual Stack + Floating Framework Icons -->
            <div class="lg:col-span-5">
                <div class="relative">
                    
                    <!-- Floating Icon 1: Laravel (Kiri Atas) -->
                    <div class="hidden sm:flex items-center gap-2.5 px-3.5 py-2.5 bg-white rounded-2xl shadow-xl border border-slate-200/90 absolute -top-5 -left-6 z-10 animate-float-slow">
                        <div class="w-8 h-8 rounded-xl bg-red-50 flex items-center justify-center">
                            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/laravel/laravel-original.svg" alt="Laravel" class="w-5 h-5">
                        </div>
                        <div class="text-left">
                            <p class="text-[11px] font-extrabold text-slate-900 leading-none">Laravel 13</p>
                            <p class="text-[10px] text-slate-400 font-medium mt-0.5">Backend Engine</p>
                        </div>
                    </div>

                    <!-- Floating Icon 2: Tailwind CSS (Kanan Tengah) -->
                    <div class="hidden sm:flex items-center gap-2.5 px-3.5 py-2.5 bg-white rounded-2xl shadow-xl border border-slate-200/90 absolute top-1/2 -right-5 z-10 animate-float-delayed">
                        <div class="w-8 h-8 rounded-xl bg-sky-50 flex items-center justify-center">
                            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/tailwindcss/tailwindcss-original.svg" alt="Tailwind CSS" class="w-5 h-5">
                        </div>
                        <div class="text-left">
                            <p class="text-[11px] font-extrabold text-slate-900 leading-none">Tailwind CSS</p>
                            <p class="text-[10px] text-slate-400 font-medium mt-0.5">Modern UI</p>
                        </div>
                    </div>

                    <!-- Floating Icon 3: Figma (Kiri Bawah Dekat Code) -->
                    <div class="hidden sm:flex items-center justify-center w-11 h-11 bg-white rounded-2xl shadow-xl border border-slate-200/90 absolute bottom-20 -left-5 z-10 animate-float-delayed" title="UI/UX Design">
                        <img src="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/figma/figma-original.svg" alt="Figma" class="w-5 h-5">
                    </div>

                    <!-- Main Dark Code / System Card -->
                    <div class="bg-slate-950 text-white p-6 sm:p-7 rounded-3xl shadow-2xl border border-slate-800">
                        <div class="flex items-center justify-between pb-4 border-b border-slate-800">
                            <div class="flex items-center gap-2">
                                <span class="w-3 h-3 rounded-full bg-red-500"></span>
                                <span class="w-3 h-3 rounded-full bg-amber-400"></span>
                                <span class="w-3 h-3 rounded-full bg-emerald-500"></span>
                            </div>
                            <span class="text-[11px] font-mono text-slate-400">POST /api/lessons/3/complete</span>
                        </div>

                        <div class="mt-5 font-mono text-xs leading-relaxed text-slate-300 space-y-1">
                            <p class="text-slate-500">// Auto-trigger saat progres menyentuh 100%</p>
                            <p>{</p>
                            <p class="pl-4">"status": <span class="text-emerald-400">"success"</span>,</p>
                            <p class="pl-4">"progress": { "percentage": <span class="text-blue-400">100</span> },</p>
                            <p class="pl-4">"certificate": {</p>
                            <p class="pl-8">"code": <span class="text-amber-300">"BWA-2026-7HDOCV"</span>,</p>
                            <p class="pl-8">"format": <span class="text-emerald-400">"A4_LANDSCAPE_PDF"</span></p>
                            <p class="pl-4">}</p>
                            <p>}</p>
                        </div>

                        <div class="mt-6 p-4 rounded-2xl bg-slate-900 border border-slate-800">
                            <div class="flex items-center justify-between text-xs mb-2">
                                <span class="font-semibold text-slate-300">Mastering Laravel REST API</span>
                                <span class="font-bold text-emerald-400">100% Selesai</span>
                            </div>
                            <div class="w-full bg-slate-800 h-2 rounded-full overflow-hidden">
                                <div class="bg-gradient-to-r from-blue-500 to-emerald-400 h-2 rounded-full w-full"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Floating Certificate Badge Card -->
                    <div class="mt-4 sm:-mt-5 sm:mx-4 bg-white p-4 rounded-2xl shadow-xl border border-slate-200/90 flex items-center justify-between relative z-10">
                        <div class="flex items-center gap-3.5">
                            <img src="{{ asset('images/logo.png') }}" alt="Logo" class="w-11 h-11 rounded-xl object-cover bg-slate-950 p-0.5">
                            <div>
                                <p class="text-xs font-extrabold text-slate-900">Sertifikat Kelulusan Resmi</p>
                                <p class="text-[11px] font-mono text-slate-500 mt-0.5">Verified ID • BWA-2026-7HDOCV</p>
                            </div>
                        </div>
                        <a href="/verify" class="px-3.5 py-2 bg-blue-50 text-blue-700 hover:bg-blue-100 text-xs font-bold rounded-xl transition">
                            Cek ID →
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>