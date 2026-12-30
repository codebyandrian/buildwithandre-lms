<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ujian Akhir — BuildWithAndre</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#F5F7FA] text-[#1D1D1F] min-h-screen font-sans antialiased py-8 px-4">

<div class="max-w-5xl mx-auto space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between gap-4">
        <div>
            <p class="text-[11px] font-bold uppercase tracking-widest text-[#0071E3]">Ujian Akhir & Evaluasi</p>
            <h1 id="quiz-title" class="text-xl sm:text-2xl font-bold tracking-tight mt-1">Memuat Ujian...</h1>
            <p id="quiz-meta" class="text-xs text-[#6E6E73] mt-1">Nilai minimum kelulusan: -</p>
        </div>
        <a href="javascript:history.back()" class="shrink-0 px-4 py-2 rounded-full bg-white border border-slate-200 text-xs font-semibold text-[#1D1D1F] hover:bg-slate-50 transition">
            ← Kembali
        </a>
    </div>

    <!-- Hasil Evaluasi -->
    @include('student.partials.quiz-result')

    <!-- Form Soal + Panel Navigasi CAT -->
    <form id="quiz-form" onsubmit="submitQuiz(event)">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <!-- Kolom Kiri: Daftar Soal -->
            <div class="lg:col-span-8 space-y-4">
                <div id="questions-container" class="space-y-4">
                    <div class="bg-white rounded-[24px] p-6 border border-slate-200/70 text-center text-sm text-[#86868B]">
                        Memuat daftar soal...
                    </div>
                </div>

                <!-- Tombol Submit di Mobile (disembunyikan di desktop karena sudah ada di panel kanan) -->
                <div id="submit-wrapper" class="hidden flex justify-end pt-2 lg:hidden">
                    <button type="submit" id="btn-submit-quiz"
                        class="w-full px-7 py-3 rounded-full bg-[#0071E3] hover:bg-[#005BB5] text-white text-sm font-semibold shadow-sm shadow-[#0071E3]/25 transition cursor-pointer">
                        Kirim Jawaban & Lihat Nilai
                    </button>
                </div>
            </div>

            <!-- Kolom Kanan: Kotak Navigasi Nomor Soal (Sticky) -->
            <aside id="nav-sidebar" class="hidden lg:col-span-4 lg:sticky lg:top-6 bg-white rounded-[24px] p-5 border border-slate-200/70 shadow-sm space-y-4">
                <div class="flex items-center justify-between">
                    <h2 class="text-sm font-bold text-[#1D1D1F]">Navigasi Soal</h2>
                    <span id="nav-answered-count" class="text-[11px] font-semibold text-[#0071E3] bg-[#0071E3]/10 px-2.5 py-0.5 rounded-full">0/0 terjawab</span>
                </div>

                <!-- Grid Tombol Angka 1, 2, 3... -->
                <div id="question-nav-grid" class="grid grid-cols-5 gap-2"></div>

                <!-- Keterangan Warna -->
                <div class="flex items-center gap-4 pt-3 border-t border-slate-100 text-[11px] text-[#6E6E73]">
                    <div class="flex items-center gap-1.5">
                        <span class="w-3 h-3 rounded-md bg-[#0071E3] inline-block"></span>
                        <span>Terjawab</span>
                    </div>
                    <div class="flex items-center gap-1.5">
                        <span class="w-3 h-3 rounded-md bg-slate-100 border border-slate-200 inline-block"></span>
                        <span>Belum</span>
                    </div>
                </div>

                <!-- Tombol Kirim Jawaban di Panel Kanan -->
                <button type="submit" id="btn-submit-quiz-sidebar"
                    class="w-full py-3 rounded-full bg-[#0071E3] hover:bg-[#005BB5] text-white text-xs sm:text-sm font-semibold shadow-sm shadow-[#0071E3]/25 transition cursor-pointer">
                    Kirim Jawaban & Lihat Nilai
                </button>
            </aside>
        </div>
    </form>

    <!-- Riwayat Percobaan -->
    @include('student.partials.quiz-attempts')
</div>

@include('student.partials.quiz-scripts')
</body>
</html>