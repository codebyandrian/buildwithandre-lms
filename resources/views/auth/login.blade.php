@extends('layouts.app')
@section('title', 'Masuk — BuildWithAndre')

@section('content')
<div class="relative bg-[#F5F7FA] min-h-[calc(100vh-80px)] py-14 sm:py-20 flex items-center justify-center overflow-hidden">
    <!-- Soft Apple Blue Ambient Glow -->
    <div class="absolute top-12 left-1/2 -translate-x-1/2 w-[480px] h-64 bg-[#0071E3]/[0.06] rounded-full blur-3xl pointer-events-none"></div>

    <div class="relative w-full max-w-md mx-auto px-4 sm:px-6">
        
        <!-- Apple ID Style Sign-In Card -->
        <div class="bg-white/95 backdrop-blur-xl p-8 sm:p-10 rounded-[32px] border border-slate-200/70 shadow-[0_8px_32px_rgba(0,113,227,0.06)]">
            
            <!-- Brand Logo & Header -->
            <div class="text-center mb-7">
                <a href="/" class="inline-flex items-center justify-center w-14 h-14 rounded-full overflow-hidden bg-slate-950 ring-2 ring-[#0071E3]/30 shadow-md mb-4">
                    <img src="{{ asset('images/logo.png') }}" alt="BuildWithAndre Logo" class="w-full h-full object-cover scale-110">
                </a>
                <h1 class="text-2xl sm:text-[26px] font-bold text-[#1D1D1F] tracking-tight">
                    Selamat Datang
                </h1>
                <p class="text-sm text-[#6E6E73] mt-1.5">
                    Masuk ke akun <span class="font-semibold text-[#1D1D1F]">BuildWithAndre</span> untuk melanjutkan belajarmu.
                </p>
            </div>

            <!-- iOS Segmented Quick-Fill Demo Switcher -->
            <div class="mb-6 p-2 rounded-2xl bg-[#F5F7FA] border border-slate-200/60 flex items-center justify-between gap-2">
                <span class="text-[11px] font-semibold text-[#86868B] pl-2">Akun Demo:</span>
                <div class="flex items-center gap-1.5">
                    <button type="button" id="demo-student" onclick="fillDemo('student@buildwithandre.test', 'student')"
                        class="px-3 py-1.5 rounded-xl bg-white text-[#0071E3] text-xs font-bold shadow-2xs transition cursor-pointer">
                        Student
                    </button>
                    <button type="button" id="demo-mentor" onclick="fillDemo('mentor@buildwithandre.test', 'mentor')"
                        class="px-3 py-1.5 rounded-xl text-[#6E6E73] hover:text-[#1D1D1F] text-xs font-semibold transition cursor-pointer">
                        Mentor
                    </button>
                </div>
            </div>

            <!-- Login Form -->
            <form id="login-form" class="space-y-4">
                <div>
                    <label class="block text-xs font-semibold text-[#1D1D1F] mb-1.5">Alamat Email</label>
                    <input type="email" id="email" value="student@buildwithandre.test" required
                        class="w-full px-4 py-3.5 rounded-2xl bg-[#F5F7FA] border border-transparent focus:bg-white focus:border-[#0071E3] focus:ring-4 focus:ring-[#0071E3]/10 text-sm font-medium text-[#1D1D1F] placeholder-[#86868B] outline-none transition">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-[#1D1D1F] mb-1.5">Kata Sandi</label>
                    <div class="relative">
                        <input type="password" id="password" value="password123" required
                            class="w-full pl-4 pr-11 py-3.5 rounded-2xl bg-[#F5F7FA] border border-transparent focus:bg-white focus:border-[#0071E3] focus:ring-4 focus:ring-[#0071E3]/10 text-sm font-medium text-[#1D1D1F] placeholder-[#86868B] outline-none transition">
                        <button type="button" onclick="togglePassword()" aria-label="Tampilkan sandi"
                            class="absolute inset-y-0 right-3.5 flex items-center text-[#86868B] hover:text-[#1D1D1F] transition cursor-pointer">
                            <svg id="eye-icon" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="pt-2">
                    <button type="submit" id="btn-submit"
                        class="w-full py-3.5 bg-[#0071E3] hover:bg-[#005BB5] text-white text-sm font-semibold rounded-full shadow-md shadow-[#0071E3]/25 transition cursor-pointer">
                        Masuk Sekarang
                    </button>
                </div>
            </form>

            <!-- Register Link -->
            <p class="mt-7 pt-5 border-t border-slate-100 text-center text-xs text-[#6E6E73]">
                Belum punya akun?
                <a href="/register" class="font-semibold text-[#0071E3] hover:underline ml-0.5">Daftar Gratis &rsaquo;</a>
            </p>
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script>
    window.addEventListener('pageshow', (event) => {
    const token = getToken();
    const user = getUser();
    if (token && user) {
       const target = user.role === 'admin' ? '/admin' : (user.role === 'mentor' ? '/mentor' : '/dashboard');
        window.location.replace(target);
        return;
    }

    // Jika sudah logout tapi tombol sempat nyangkut "Memproses..." dari cache
    if (event.persisted) {
        const btn = document.querySelector('#login-form button[type="submit"]');
        if (btn) {
            btn.disabled = false;
            btn.textContent = 'Masuk';
        }
    }
});

function fillDemo(email, role) {
    document.getElementById('email').value = email;
    document.getElementById('password').value = 'password123';

    const studentBtn = document.getElementById('demo-student');
    const mentorBtn = document.getElementById('demo-mentor');

    if (role === 'student') {
        studentBtn.className = 'px-3 py-1.5 rounded-xl bg-white text-[#0071E3] text-xs font-bold shadow-2xs transition cursor-pointer';
        mentorBtn.className = 'px-3 py-1.5 rounded-xl text-[#6E6E73] hover:text-[#1D1D1F] text-xs font-semibold transition cursor-pointer';
    } else {
        mentorBtn.className = 'px-3 py-1.5 rounded-xl bg-white text-[#0071E3] text-xs font-bold shadow-2xs transition cursor-pointer';
        studentBtn.className = 'px-3 py-1.5 rounded-xl text-[#6E6E73] hover:text-[#1D1D1F] text-xs font-semibold transition cursor-pointer';
    }
}

function togglePassword() {
    const input = document.getElementById('password');
    input.type = input.type === 'password' ? 'text' : 'password';
}

document.getElementById('login-form').addEventListener('submit', async (e) => {
    e.preventDefault();
    const btn = document.getElementById('btn-submit');
    btn.textContent = 'Memproses...';
    btn.disabled = true;

    const res = await apiFetch('/auth/login', {
        method: 'POST',
        body: JSON.stringify({
            email: document.getElementById('email').value,
            password: document.getElementById('password').value
        })
    });
    const json = await res.json();

    if (res.ok) {
        localStorage.setItem('bwa_token', json.data.access_token);
        localStorage.setItem('bwa_user', JSON.stringify(json.data.user));
        const role = json.data?.user?.role || json.user?.role;
       window.location.href = role === 'admin' ? '/admin' : (role === 'mentor' ? '/mentor' : '/dashboard');
    } else {
        showToast(json.message || 'Email atau password salah.', 'error');
        btn.textContent = 'Masuk Sekarang';
        btn.disabled = false;
    }
});
</script>
@endpush