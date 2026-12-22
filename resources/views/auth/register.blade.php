@extends('layouts.app')
@section('title', 'Daftar Akun — BuildWithAndre')

@section('content')
<div class="relative bg-[#F5F7FA] min-h-[calc(100vh-80px)] py-12 sm:py-16 flex items-center justify-center overflow-hidden">
    <!-- Soft Apple Blue Ambient Glow -->
    <div class="absolute top-12 left-1/2 -translate-x-1/2 w-[480px] h-64 bg-[#0071E3]/[0.06] rounded-full blur-3xl pointer-events-none"></div>

    <div class="relative w-full max-w-md mx-auto px-4 sm:px-6">
        
        <!-- Apple ID Style Sign-Up Card -->
        <div class="bg-white/95 backdrop-blur-xl p-8 sm:p-10 rounded-[32px] border border-slate-200/70 shadow-[0_8px_32px_rgba(0,113,227,0.06)]">
            
            <!-- Brand Logo & Header -->
            <div class="text-center mb-7">
                <a href="/" class="inline-flex items-center justify-center w-14 h-14 rounded-full overflow-hidden bg-slate-950 ring-2 ring-[#0071E3]/30 shadow-md mb-4">
                    <img src="{{ asset('images/logo.png') }}" alt="BuildWithAndre Logo" class="w-full h-full object-cover scale-110">
                </a>
                <h1 class="text-2xl sm:text-[26px] font-bold text-[#1D1D1F] tracking-tight">
                    Buat Akun Baru
                </h1>
                <p class="text-sm text-[#6E6E73] mt-1.5 leading-relaxed">
                    Nama lengkapmu akan dicetak otomatis pada sertifikat kelulusan.
                </p>
            </div>

            <!-- Register Form -->
            <form id="register-form" class="space-y-4">
                <div>
                    <label class="block text-xs font-semibold text-[#1D1D1F] mb-1.5">Nama Lengkap</label>
                    <input type="text" id="name" placeholder="Contoh: Ahmad Andrian" required
                        class="w-full px-4 py-3.5 rounded-2xl bg-[#F5F7FA] border border-transparent focus:bg-white focus:border-[#0071E3] focus:ring-4 focus:ring-[#0071E3]/10 text-sm font-medium text-[#1D1D1F] placeholder-[#86868B] outline-none transition">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-[#1D1D1F] mb-1.5">Alamat Email</label>
                    <input type="email" id="email" placeholder="nama@email.com" required
                        class="w-full px-4 py-3.5 rounded-2xl bg-[#F5F7FA] border border-transparent focus:bg-white focus:border-[#0071E3] focus:ring-4 focus:ring-[#0071E3]/10 text-sm font-medium text-[#1D1D1F] placeholder-[#86868B] outline-none transition">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-[#1D1D1F] mb-1.5">Kata Sandi <span class="text-[#86868B] font-normal">(Min. 8 karakter)</span></label>
                    <div class="relative">
                        <input type="password" id="password" minlength="8" placeholder="••••••••" required
                            class="w-full pl-4 pr-11 py-3.5 rounded-2xl bg-[#F5F7FA] border border-transparent focus:bg-white focus:border-[#0071E3] focus:ring-4 focus:ring-[#0071E3]/10 text-sm font-medium text-[#1D1D1F] placeholder-[#86868B] outline-none transition">
                        <button type="button" onclick="togglePass('password')" aria-label="Tampilkan sandi"
                            class="absolute inset-y-0 right-3.5 flex items-center text-[#86868B] hover:text-[#1D1D1F] transition cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                        </button>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-[#1D1D1F] mb-1.5">Konfirmasi Kata Sandi</label>
                    <div class="relative">
                        <input type="password" id="password_confirmation" minlength="8" placeholder="••••••••" required
                            class="w-full pl-4 pr-11 py-3.5 rounded-2xl bg-[#F5F7FA] border border-transparent focus:bg-white focus:border-[#0071E3] focus:ring-4 focus:ring-[#0071E3]/10 text-sm font-medium text-[#1D1D1F] placeholder-[#86868B] outline-none transition">
                        <button type="button" onclick="togglePass('password_confirmation')" aria-label="Tampilkan konfirmasi sandi"
                            class="absolute inset-y-0 right-3.5 flex items-center text-[#86868B] hover:text-[#1D1D1F] transition cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="pt-2">
                    <button type="submit" id="btn-register"
                        class="w-full py-3.5 bg-[#0071E3] hover:bg-[#005BB5] text-white text-sm font-semibold rounded-full shadow-md shadow-[#0071E3]/25 transition cursor-pointer">
                        Daftar & Mulai Belajar
                    </button>
                </div>
            </form>

            <!-- Login Link -->
            <p class="mt-7 pt-5 border-t border-slate-100 text-center text-xs text-[#6E6E73]">
                Sudah punya akun?
                <a href="/login" class="font-semibold text-[#0071E3] hover:underline ml-0.5">Masuk di sini &rsaquo;</a>
            </p>
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script>
function togglePass(id) {
    const input = document.getElementById(id);
    input.type = input.type === 'password' ? 'text' : 'password';
}

document.getElementById('register-form').addEventListener('submit', async (e) => {
    e.preventDefault();
    const btn = document.getElementById('btn-register');
    btn.textContent = 'Mendaftarkan Akun...';
    btn.disabled = true;

    try {
        const res = await apiFetch('/auth/register', {
            method: 'POST',
            body: JSON.stringify({
                name: document.getElementById('name').value,
                email: document.getElementById('email').value,
                password: document.getElementById('password').value,
                password_confirmation: document.getElementById('password_confirmation').value,
            })
        });
        const json = await res.json();

        if (res.ok) {
            localStorage.setItem('bwa_token', json.data.access_token);
            localStorage.setItem('bwa_user', JSON.stringify(json.data.user));
            window.location.href = '/dashboard';
        } else {
            showToast(json.message || 'Registrasi gagal, periksa kembali data Anda.', 'error');
            btn.textContent = 'Daftar & Mulai Belajar';
            btn.disabled = false;
        }
    } catch (err) {
        showToast('Terjadi kesalahan jaringan, coba lagi.', 'error');
        btn.textContent = 'Daftar & Mulai Belajar';
        btn.disabled = false;
    }
});
</script>
@endpush