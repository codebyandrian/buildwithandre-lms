@extends('layouts.app')
@section('title', 'Verifikasi Sertifikat — BuildWithAndre')

@section('content')
<div class="relative bg-[#F5F7FA] min-h-[calc(100vh-80px)] py-14 sm:py-20 overflow-hidden">
    <!-- Soft Apple Blue Ambient Glow -->
    <div class="absolute top-10 left-1/2 -translate-x-1/2 w-[520px] h-64 bg-[#0071E3]/[0.06] rounded-full blur-3xl pointer-events-none"></div>

    <div class="relative max-w-xl mx-auto px-4 sm:px-6">
        
        <!-- Main iOS Card -->
        <div class="bg-white/95 backdrop-blur-xl p-7 sm:p-10 rounded-[32px] border border-slate-200/70 shadow-[0_8px_32px_rgba(0,113,227,0.06)]">
            
            <!-- Top Badge & Brand Icon -->
            <div class="flex items-center justify-between mb-6">
                <div class="w-12 h-12 rounded-2xl bg-[#0071E3]/10 text-[#0071E3] flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                    </svg>
                </div>
            </div>

            <!-- Title & Subtitle -->
            <h1 class="text-2xl sm:text-3xl font-bold text-[#1D1D1F] tracking-tight">
                Verifikasi Sertifikat Resmi
            </h1>
            <p class="text-sm text-[#6E6E73] mt-2 leading-relaxed">
                Masukkan ID Sertifikat yang tertera pada dokumen PDF kelulusan untuk memvalidasi keasliannya secara langsung.
            </p>

            <!-- Quick Sample Pill -->
            <div class="mt-4 mb-6 flex items-center gap-2 text-xs text-[#86868B]">
                <span>Contoh ID:</span>
                <button type="button" onclick="fillSampleCode('BWA-2026-7HDOCV')"
                    class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-[#F5F7FA] hover:bg-[#0071E3]/10 text-[#1D1D1F] hover:text-[#0071E3] font-mono font-semibold border border-slate-200/80 transition cursor-pointer">
                    <span>BWA-2026-7HDOCV</span>
                    <span class="text-[10px] font-sans text-[#0071E3]">Isi &uarr;</span>
                </button>
            </div>

            <!-- iOS Spotlight Input Form -->
            <form id="verify-form" class="flex flex-col sm:flex-row gap-2.5 mb-2">
                <input type="text" id="cert-code" placeholder="BWA-2026-XXXXXX" required
                    class="flex-1 px-4 py-3.5 rounded-2xl bg-[#F5F7FA] border border-transparent focus:bg-white focus:border-[#0071E3] focus:ring-4 focus:ring-[#0071E3]/10 uppercase font-mono text-sm font-semibold text-[#1D1D1F] placeholder-[#86868B] outline-none transition">
                
                <button type="submit" id="verify-btn"
                    class="px-7 py-3.5 bg-[#0071E3] hover:bg-[#005BB5] text-white font-semibold rounded-full text-sm shadow-sm shadow-[#0071E3]/25 transition cursor-pointer">
                    Verifikasi
                </button>
            </form>

            <!-- Dynamic Result Container -->
            <div id="verify-result" class="hidden mt-7 pt-6 border-t border-slate-100"></div>
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script>
function fillSampleCode(code) {
    const input = document.getElementById('cert-code');
    input.value = code;
    input.focus();
}

document.getElementById('verify-form').addEventListener('submit', async (e) => {
    e.preventDefault();
    const code = document.getElementById('cert-code').value.trim();
    const btn = document.getElementById('verify-btn');
    const box = document.getElementById('verify-result');

    btn.disabled = true;
    btn.textContent = 'Memeriksa...';

    try {
        const res = await apiFetch(`/certificates/verify/${code}`);
        const json = await res.json();
        box.classList.remove('hidden');

        if (res.ok && json.valid) {
            box.innerHTML = `
                <!-- Apple Wallet Style Verified Pass -->
                <div class="rounded-[24px] bg-gradient-to-br from-[#0071E3] via-[#005BB5] to-[#1E40AF] text-white p-6 shadow-[0_14px_34px_rgba(0,113,227,0.22)] relative overflow-hidden">
                    <div class="absolute -top-16 -right-16 w-44 h-44 bg-white/15 rounded-full blur-2xl pointer-events-none"></div>

                    <!-- Pass Header -->
                    <div class="relative flex items-center justify-between pb-4 border-b border-white/15">
                        <div class="flex items-center gap-2.5">
                            <div class="w-8 h-8 rounded-full overflow-hidden bg-slate-950 ring-1 ring-white/40">
                                <img src="{{ asset('images/logo.png') }}" alt="BuildWithAndre" class="w-full h-full object-cover scale-110">
                            </div>
                            <div>
                                <p class="text-xs font-bold text-white leading-none">BuildWithAndre</p>
                                <p class="text-[10px] text-blue-100 mt-0.5">Verified Academic Pass</p>
                            </div>
                        </div>
                        <span class="px-3 py-1 rounded-full bg-white text-[#0071E3] text-xs font-bold shadow-xs">
                            Terverifikasi ✓
                        </span>
                    </div>

                    <!-- Pass Details -->
                    <div class="relative mt-5 space-y-3.5 text-sm">
                        <div>
                            <p class="text-[11px] text-blue-100/80">Nama Peserta</p>
                            <p class="text-lg font-bold text-white tracking-tight">${json.data.student_name}</p>
                        </div>

                        <div>
                            <p class="text-[11px] text-blue-100/80">Kelas Kelulusan</p>
                            <p class="text-sm font-semibold text-white leading-snug">${json.data.course_title}</p>
                        </div>

                        <div class="pt-3 border-t border-white/15 grid grid-cols-2 gap-3 text-xs">
                            <div>
                                <p class="text-[10px] text-blue-100/80">ID Sertifikat</p>
                                <p class="font-mono font-bold text-white mt-0.5">${json.data.certificate_code}</p>
                            </div>
                            <div>
                                <p class="text-[10px] text-blue-100/80">Tanggal Terbit</p>
                                <p class="font-semibold text-white mt-0.5">${json.data.issued_at}</p>
                            </div>
                        </div>
                    </div>
                </div>`;
        } else {
            box.innerHTML = `
                <div class="p-4 rounded-2xl bg-[#FF3B30]/10 border border-[#FF3B30]/20 flex items-start gap-3">
                    <span class="w-6 h-6 rounded-full bg-[#FF3B30] text-white flex items-center justify-center text-xs font-bold shrink-0 mt-0.5">!</span>
                    <div>
                        <p class="text-sm font-bold text-[#D70015]">Sertifikat Tidak Ditemukan</p>
                        <p class="text-xs text-[#6E6E73] mt-0.5">${json.message ?? 'Pastikan ID sertifikat yang kamu masukkan sudah benar.'}</p>
                    </div>
                </div>`;
        }
    } finally {
        btn.disabled = false;
        btn.textContent = 'Verifikasi';
    }
});
</script>
@endpush