@extends('layouts.app')
@section('title', 'Ruang Belajar — BuildWithAndre')

@section('content')
<div class="bg-[#F5F7FA] min-h-screen pb-16">
    <div id="lesson-container" class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 pt-10 sm:pt-12">
        <div class="bg-white p-10 rounded-[28px] border border-slate-200/70 text-center text-sm text-[#86868B] shadow-[0_4px_24px_rgba(0,0,0,0.02)]">
            Memuat materi pembelajaran...
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const lessonId = window.location.pathname.split('/').pop();
let nextLessonIdGlobal = null;

function getYoutubeEmbedUrl(url) {
    if (!url) return null;
    const match = url.match(/(?:youtu\.be\/|youtube\.com\/(?:watch\?v=|embed\/|shorts\/))([a-zA-Z0-9_-]{11})/);
    return match ? `https://www.youtube.com/embed/${match[1]}?rel=0` : null;
}

async function loadLesson() {
    if (!getToken()) return window.location.href = '/login';

    const res = await apiFetch(`/lessons/${lessonId}`);
    const json = await res.json();

    if (!res.ok) {
        document.getElementById('lesson-container').innerHTML = `
            <div class="bg-white p-10 rounded-[32px] border border-slate-200/70 text-center shadow-[0_4px_24px_rgba(0,0,0,0.03)]">
                <div class="w-12 h-12 rounded-2xl bg-[#FF3B30]/10 text-[#FF3B30] flex items-center justify-center mx-auto mb-3 font-bold text-lg">!</div>
                <p class="text-[#1D1D1F] font-bold text-base mb-1">Akses Materi Terkunci</p>
                <p class="text-sm text-[#6E6E73] mb-6">${json.message}</p>
                <a href="/courses" class="inline-flex items-center px-6 py-2.5 bg-[#0071E3] hover:bg-[#005BB5] text-white font-semibold rounded-full text-xs transition">
                    Kembali ke Katalog ›
                </a>
            </div>`;
        return;
    }

    const l = json.data.lesson;
    const courseSlug = json.data.course_slug;
    const prevId = json.data.prev_lesson_id;
    const nextId = json.data.next_lesson_id;
    nextLessonIdGlobal = nextId;

    const embedUrl = getYoutubeEmbedUrl(l.video_url);
    const metaLabel = l.duration_minutes
        ? `Durasi Estimasi: ${l.duration_minutes} Menit`
        : (embedUrl ? 'Video Tutorial' : 'Modul Bacaan');

    document.getElementById('lesson-container').innerHTML = `
        <!-- Top iOS Breadcrumb -->
        <div class="flex items-center justify-between mb-6">
            <a href="${courseSlug ? `/courses/${courseSlug}` : '/dashboard'}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#0071E3] hover:text-[#005BB5] transition">
                <span>‹</span>
                <span>Kembali ke Silabus Kelas</span>
            </a>
            <span class="px-3 py-1 rounded-full bg-white border border-slate-200/70 text-[11px] font-semibold text-[#6E6E73]">
                ${embedUrl ? 'Video & Ringkasan' : 'Artikel Teknis'}
            </span>
        </div>

        <!-- Main iOS Learning Card -->
        <div class="bg-white rounded-[32px] border border-slate-200/70 shadow-[0_8px_32px_rgba(0,113,227,0.05)] overflow-hidden">
            ${embedUrl ? `
                <div class="p-3 sm:p-4 pb-0">
                    <div class="aspect-video w-full rounded-[22px] overflow-hidden bg-slate-950 shadow-md border border-slate-200/60">
                        <iframe 
                            class="w-full h-full" 
                            src="${embedUrl}" 
                            title="${l.title}" 
                            frameborder="0" 
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" 
                            allowfullscreen>
                        </iframe>
                    </div>
                </div>
            ` : ''}

            <div class="p-7 sm:p-10">
                <!-- Lesson Title & Complete Button -->
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-5 pb-7 border-b border-slate-100">
                    <div>
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#0071E3]/10 text-[#0071E3] text-xs font-semibold">
                            ${metaLabel}
                        </span>
                        <h1 class="text-2xl sm:text-3xl font-bold text-[#1D1D1F] tracking-tight mt-2.5 leading-snug">
                            ${l.title}
                        </h1>
                    </div>

                    <button onclick="markComplete()" id="btn-complete"
                        class="shrink-0 px-6 py-3 ${json.data.is_completed ? 'bg-[#34C759]/15 text-[#248A3D] border border-[#34C759]/30' : 'bg-[#0071E3] hover:bg-[#005BB5] text-white shadow-md shadow-[#0071E3]/25'} text-xs sm:text-sm font-semibold rounded-full transition cursor-pointer">
                        ${json.data.is_completed ? 'Materi Sudah Selesai ✓' : 'Tandai Selesai'}
                    </button>
                </div>

                <!-- Readable Article / Lesson Notes -->
                <div class="mt-7 text-[#3A3A3C] text-sm sm:text-[15px] leading-relaxed whitespace-pre-line">
                    ${l.content || 'Silakan simak materi pembelajaran di atas hingga selesai.'}
                </div>

                <!-- Bottom Lesson Navigation Bar -->
                <div class="mt-10 pt-6 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-3">
                    ${prevId
                        ? `<a href="/learn/${prevId}" class="w-full sm:w-auto px-5 py-2.5 rounded-full bg-[#F5F7FA] hover:bg-slate-200/80 text-[#1D1D1F] text-xs font-semibold transition text-center">‹ Materi Sebelumnya</a>`
                        : `<a href="/dashboard" class="w-full sm:w-auto px-5 py-2.5 rounded-full bg-[#F5F7FA] hover:bg-slate-200/80 text-[#6E6E73] text-xs font-semibold transition text-center">‹ Dashboard Belajar</a>`
                    }

                    ${nextId
                        ? `<a href="/learn/${nextId}" class="w-full sm:w-auto px-6 py-2.5 rounded-full bg-[#0071E3] hover:bg-[#005BB5] text-white text-xs font-semibold shadow-sm transition text-center">Materi Selanjutnya ›</a>`
                        : `<a href="/dashboard" class="w-full sm:w-auto px-6 py-2.5 rounded-full bg-[#34C759] hover:bg-[#2db34f] text-white text-xs font-semibold shadow-sm transition text-center">Selesai & Lihat Dashboard ›</a>`
                    }
                </div>
            </div>
        </div>
    `;
}

async function markComplete() {
    const btn = document.getElementById('btn-complete');
    btn.disabled = true;
    btn.textContent = 'Menyimpan Progres...';

    const res = await apiFetch(`/lessons/${lessonId}/complete`, { method: 'POST' });
    const json = await res.json();
    showToast(json.message);

    if (json.data.progress.percentage === 100) {
        setTimeout(() => window.location.href = '/dashboard', 1200);
    } else if (nextLessonIdGlobal) {
        loadLesson();
    } else {
        loadLesson();
    }
}

document.addEventListener('DOMContentLoaded', loadLesson);
</script>
@endpush