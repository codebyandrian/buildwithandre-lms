@extends('layouts.app')
@section('title', 'Dashboard Belajar — BuildWithAndre')

@section('content')
<div class="bg-[#F5F7FA] min-h-screen pb-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-10 sm:pt-12">
        
        <!-- Dark Cyber-Gradient iOS Header Banner -->
        <div class="relative rounded-[32px] bg-gradient-to-br from-slate-950 via-blue-950/90 to-slate-950 border border-blue-500/25 text-white p-7 sm:p-10 mb-10 shadow-2xl shadow-blue-950/15 overflow-hidden">
            <div class="absolute inset-0 bg-[linear-gradient(to_right,#1e293b_1px,transparent_1px),linear-gradient(to_bottom,#1e293b_1px,transparent_1px)] [background-size:32px_32px] opacity-25 pointer-events-none"></div>
            <div class="absolute top-0 inset-x-0 h-px bg-gradient-to-r from-transparent via-cyan-400/70 to-transparent"></div>
            <div class="absolute -top-24 -right-24 w-72 h-72 bg-blue-600/25 rounded-full blur-3xl pointer-events-none"></div>
            <div class="absolute -bottom-24 -left-24 w-64 h-64 bg-cyan-500/15 rounded-full blur-3xl pointer-events-none"></div>

            <div class="relative flex flex-col md:flex-row md:items-center justify-between gap-6">
                <div>
                    <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/15 backdrop-blur-md text-xs font-semibold text-cyan-300 mb-3">
                        <span class="w-1.5 h-1.5 rounded-full bg-cyan-400"></span>
                        <span>Student Workspace</span>
                    </span>
                    <h1 class="text-2xl sm:text-4xl font-bold tracking-tight text-white">
                        Halo, <span id="student-name">Student</span>
                    </h1>
                    <p class="text-slate-300 text-sm sm:text-base mt-1.5 max-w-xl leading-relaxed">
                        Pantau progres belajarmu secara real-time dan unduh sertifikat kelulusan resmi di sini.
                    </p>
                </div>

                <!-- Frosted Stat Pills -->
                <div class="flex items-center gap-3.5">
                    <div class="bg-white/10 backdrop-blur-xl border border-white/15 px-5 py-4 rounded-2xl min-w-[130px]">
                        <p class="text-xs font-medium text-slate-300">Kelas Diikuti</p>
                        <p id="stat-courses" class="text-2xl sm:text-3xl font-bold text-white mt-1 tracking-tight">0</p>
                    </div>
                    <div class="bg-gradient-to-br from-[#0071E3] to-cyan-500 px-5 py-4 rounded-2xl min-w-[130px] shadow-lg shadow-blue-500/25">
                        <p class="text-xs font-semibold text-blue-50">Sertifikat Diraih</p>
                        <p id="stat-certs" class="text-2xl sm:text-3xl font-bold text-white mt-1 tracking-tight">0</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Workspace Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            
            <!-- Daftar Kelas Diikuti (Kiri - 8 Kolom) -->
            <div class="lg:col-span-8 space-y-4">
                <div class="flex items-center justify-between mb-2">
                    <h2 class="text-xl font-bold text-[#1D1D1F] tracking-tight">Kelas yang Sedang Dipelajari</h2>
                    <a href="/courses" class="text-xs font-semibold text-[#0071E3] hover:underline">
                        Tambah Kelas ›
                    </a>
                </div>
                <div id="my-courses" class="space-y-4">
                    <div class="bg-white rounded-[28px] p-8 border border-slate-200/70 text-center text-sm text-[#86868B]">
                        Memuat daftar kelasmu...
                    </div>
                </div>

                <!-- Pagination Kapsul Putih (3 Kelas per Halaman) -->
                <div id="my-courses-pagination-wrapper" class="hidden bg-white rounded-[24px] px-5 py-3.5 border border-slate-200/70 shadow-[0_4px_20px_rgba(0,0,0,0.02)] flex flex-col sm:flex-row items-center justify-between gap-3">
                    <p id="my-courses-pagination-info" class="text-xs font-medium text-[#6E6E73]"></p>
                    <div id="my-courses-pagination" class="flex items-center gap-1.5"></div>
                </div>
            </div>

            <!-- Daftar Sertifikat (Kanan - 4 Kolom dengan Scroll Vertikal) -->
<!-- Daftar Sertifikat (Kanan - 4 Kolom dengan Outer Card & Scroll Vertikal) -->
            <div class="lg:col-span-4 space-y-4">
                <div class="flex items-center justify-between mb-2">
                    <h2 class="text-xl font-bold text-[#1D1D1F] tracking-tight">Koleksi Sertifikat</h2>
                    <a href="/verify" class="text-xs font-semibold text-[#0071E3] hover:underline">
                        Cek ID ›
                    </a>
                </div>

                <!-- Outer Card Container (gaya seperti Pengumuman Terkini) -->
                <div class="bg-white rounded-[28px] border border-slate-200/70 shadow-[0_4px_24px_rgba(0,113,227,0.04)] overflow-hidden">
                    <!-- Aksen Garis Atas Biru -->
                    <div class="h-1.5 w-full bg-gradient-to-r from-[#0071E3] to-blue-500"></div>

                    <div class="p-5 sm:p-6">
                        <!-- Sub-Header di Dalam Card -->
                        <div class="flex items-center gap-3 pb-4 mb-4 border-b border-slate-100">
                            <div class="w-9 h-9 rounded-full bg-[#0071E3] text-white flex items-center justify-center shrink-0 shadow-xs">
                                <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-sm font-bold text-[#1D1D1F] leading-tight">Sertifikat Kelulusan</h3>
                            </div>
                        </div>

                        <!-- Area Scroll Vertikal -->
                        <div id="my-certificates" class="space-y-3.5 max-h-[420px] overflow-y-auto pr-1.5 overflow-x-hidden">
                            <div class="p-6 text-center text-xs text-[#86868B]">
                                Memuat sertifikat...
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
let allEnrolledCourses = [];
let currentDashboardPage = 1;
const dashboardPerPage = 3;

function goToDashboardPage(page) {
    currentDashboardPage = page;
    renderMyCourses();
}

function renderMyCourses() {
    const container = document.getElementById('my-courses');
    const pagWrapper = document.getElementById('my-courses-pagination-wrapper');
    const pag = document.getElementById('my-courses-pagination');

    if (!allEnrolledCourses.length) {
        pagWrapper.classList.add('hidden');
        container.innerHTML = `
            <div class="bg-white p-10 rounded-[28px] border border-slate-200/70 text-center shadow-[0_4px_24px_rgba(0,0,0,0.02)]">
                <p class="text-base font-bold text-[#1D1D1F]">Belum ada kelas yang diikuti</p>
                <p class="text-sm text-[#6E6E73] mt-1 mb-5">Mulai perjalanan belajarmu dengan memilih kelas dari katalog.</p>
                <a href="/courses" class="inline-flex items-center px-6 py-2.5 bg-[#0071E3] hover:bg-[#005BB5] text-white text-xs font-semibold rounded-full transition">
                    Jelajahi Katalog ›
                </a>
            </div>`;
        return;
    }

    const totalPages = Math.ceil(allEnrolledCourses.length / dashboardPerPage);
    if (currentDashboardPage > totalPages) currentDashboardPage = totalPages;

    const startIdx = (currentDashboardPage - 1) * dashboardPerPage;
    const pageItems = allEnrolledCourses.slice(startIdx, startIdx + dashboardPerPage);

    container.innerHTML = pageItems.map(item => {
        const isDone = item.progress.percentage === 100;
        return `
        <div class="bg-white p-6 sm:p-7 rounded-[28px] border border-slate-200/70 shadow-[0_4px_24px_rgba(0,113,227,0.04)] hover:shadow-[0_12px_32px_rgba(0,113,227,0.08)] transition duration-300">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-5">
                <div>
                    <div class="flex items-center gap-2 mb-1.5">
                        <span class="px-2.5 py-0.5 rounded-full bg-[#0071E3]/10 text-[#0071E3] text-[11px] font-semibold">
                            ${item.course.category?.name ?? 'Kelas'}
                        </span>
                        ${isDone ? '<span class="px-2.5 py-0.5 rounded-full bg-[#34C759]/15 text-[#248A3D] text-[11px] font-semibold">Selesai</span>' : ''}
                    </div>
                    <h3 class="font-bold text-[#1D1D1F] text-lg sm:text-xl tracking-tight leading-snug">
                        ${item.course.title}
                    </h3>
                    <p class="text-xs text-[#6E6E73] mt-1">
                        Selesai <strong class="text-[#1D1D1F]">${item.progress.completed_lessons}</strong> dari ${item.progress.total_lessons} materi
                    </p>
                </div>

                <a href="/courses/${item.course.slug}"
                    class="shrink-0 px-5 py-2.5 ${isDone ? 'bg-[#F5F7FA] hover:bg-slate-200/80 text-[#1D1D1F]' : 'bg-[#0071E3] hover:bg-[#005BB5] text-white shadow-xs'} text-xs font-semibold rounded-full transition text-center">
                    ${isDone ? 'Review Materi' : 'Lanjut Belajar'} ›
                </a>
            </div>

            <!-- iOS Slim Progress Bar -->
            <div>
                <div class="flex items-center justify-between text-xs font-semibold mb-1.5">
                    <span class="text-[#86868B]">Progres Belajar</span>
                    <span class="${isDone ? 'text-[#248A3D]' : 'text-[#0071E3]'}">${item.progress.percentage}%</span>
                </div>
                <div class="w-full bg-[#F5F7FA] h-2 rounded-full overflow-hidden">
                    <div class="${isDone ? 'bg-[#34C759]' : 'bg-[#0071E3]'} h-2 rounded-full transition-all duration-500" style="width: ${item.progress.percentage}%"></div>
                </div>
            </div>
        </div>
        `;
    }).join('');

    if (totalPages > 1) {
        pagWrapper.classList.remove('hidden');
        const endShow = Math.min(startIdx + dashboardPerPage, allEnrolledCourses.length);
        document.getElementById('my-courses-pagination-info').textContent = `Menampilkan ${startIdx + 1}–${endShow} dari ${allEnrolledCourses.length} kelas`;

        let btns = `
            <button onclick="goToDashboardPage(${currentDashboardPage - 1})" ${currentDashboardPage === 1 ? 'disabled' : ''}
                class="px-3.5 py-1.5 rounded-full text-xs font-semibold transition ${currentDashboardPage === 1 ? 'bg-[#F5F7FA] text-slate-300 cursor-not-allowed' : 'bg-[#F5F7FA] hover:bg-slate-200/80 text-[#1D1D1F] cursor-pointer'}">
                ‹ Prev
            </button>
        `;

        for (let p = 1; p <= totalPages; p++) {
            btns += `
                <button onclick="goToDashboardPage(${p})"
                    class="w-7 h-7 rounded-full text-xs font-bold transition cursor-pointer ${p === currentDashboardPage ? 'bg-[#0071E3] text-white shadow-sm shadow-[#0071E3]/25' : 'bg-[#F5F7FA] hover:bg-slate-200/80 text-[#6E6E73]'}">
                    ${p}
                </button>
            `;
        }

        btns += `
            <button onclick="goToDashboardPage(${currentDashboardPage + 1})" ${currentDashboardPage === totalPages ? 'disabled' : ''}
                class="px-3.5 py-1.5 rounded-full text-xs font-semibold transition ${currentDashboardPage === totalPages ? 'bg-[#F5F7FA] text-slate-300 cursor-not-allowed' : 'bg-[#F5F7FA] hover:bg-slate-200/80 text-[#1D1D1F] cursor-pointer'}">
                Next ›
            </button>
        `;

        pag.innerHTML = btns;
    } else {
        pagWrapper.classList.add('hidden');
    }
}

async function loadDashboard() {
    if (!getToken()) return window.location.href = '/login';
    const user = getUser();

    if (user && (user.role === 'mentor' || user.role === 'admin')) {
        window.location.href = '/mentor';
        return;
    }

    if (user) document.getElementById('student-name').textContent = user.name;

    const resCourses = await apiFetch('/my-courses');
    const jsonCourses = await resCourses.json();
    allEnrolledCourses = jsonCourses.data || [];
    document.getElementById('stat-courses').textContent = allEnrolledCourses.length;
    renderMyCourses();

    const resCerts = await apiFetch('/my-certificates');
    const jsonCerts = await resCerts.json();
    document.getElementById('stat-certs').textContent = jsonCerts.data.length;

    document.getElementById('my-certificates').innerHTML = jsonCerts.data.map(cert => `
        <div class="rounded-[28px] bg-gradient-to-br from-[#1D1D1F] to-[#2C2C2E] text-white p-6 shadow-[0_12px_30px_rgba(0,0,0,0.12)] relative overflow-hidden">
            <div class="absolute -top-12 -right-12 w-32 h-32 bg-[#0071E3]/30 rounded-full blur-2xl pointer-events-none"></div>
            
            <div class="relative flex items-center justify-between mb-4">
                <span class="text-[11px] font-mono font-bold text-blue-300 bg-white/10 px-3 py-1 rounded-full">
                    ${cert.certificate_code}
                </span>
                <span class="px-2.5 py-0.5 rounded-full bg-[#34C759]/20 text-[#30D158] text-[11px] font-semibold">
                    Verified
                </span>
            </div>

            <h4 class="relative font-bold text-white text-base leading-snug mb-5">
                ${cert.course.title}
            </h4>

            <button onclick="downloadCert('${cert.certificate_code}')"
                class="relative w-full py-3 bg-[#0071E3] hover:bg-[#0077ED] text-white text-xs font-semibold rounded-full transition cursor-pointer">
                Unduh Sertifikat PDF
            </button>
        </div>
    `).join('') || `
        <div class="bg-white p-7 rounded-[28px] border border-slate-200/70 shadow-[0_4px_24px_rgba(0,0,0,0.02)]">
            <div class="w-10 h-10 rounded-2xl bg-[#0071E3]/10 text-[#0071E3] flex items-center justify-center mb-3">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <p class="text-sm font-bold text-[#1D1D1F]">Belum Ada Sertifikat</p>
            <p class="text-xs text-[#6E6E73] mt-1 leading-relaxed">
                Selesaikan 100% materi pada salah satu kelas untuk menerbitkan sertifikat kelulusan resmi secara otomatis.
            </p>
        </div>`;
}

async function downloadCert(code) {
    showToast('Menyiapkan file PDF sertifikat...');
    const res = await fetch(`/api/certificates/${code}/download`, {
        headers: { 'Authorization': `Bearer ${getToken()}` }
    });
    const blob = await res.blob();
    const url = window.URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = `Sertifikat-${code}.pdf`;
    a.click();
}

document.addEventListener('DOMContentLoaded', loadDashboard);
</script>
@endpush