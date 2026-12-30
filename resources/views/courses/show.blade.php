@extends('layouts.app')
@section('title', 'Detail Kelas — BuildWithAndre')

@section('content')
<div class="bg-[#F5F7FA] min-h-screen pb-16">
    <div id="course-detail" class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 pt-10">
        <div class="bg-white rounded-3xl p-10 border border-slate-200 text-center text-slate-400 text-sm">Memuat informasi kelas...</div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const slug = window.location.pathname.split('/').pop();
let currentCourseId = null;

async function loadCourseDetail() {
    const res = await apiFetch(`/courses/${slug}`);
    const json = await res.json();
    const c = json.data;
    currentCourseId = c.id;

    const isEnrolled = Boolean(c.is_enrolled);
    const completedIds = c.completed_lesson_ids || [];

    const allLessons = c.sections.flatMap(s => s.lessons || []);
    const totalLessons = allLessons.length;
    const completedCount = completedIds.length;

    const hasQuiz = Boolean(c.has_quiz);
    const isQuizPassed = Boolean(c.is_quiz_passed);

    // Hitung total item (semua materi/tugas/ujian yang ada di dalam silabus)
    const totalItems = totalLessons;
    const completedItems = completedCount;
    const percentage = totalItems > 0 ? Math.round((completedItems / totalItems) * 100) : 0;

    // Cari item pertama yang belum selesai untuk tombol "Lanjut Belajar"
    const nextLesson = allLessons.find(l => !completedIds.includes(l.id)) || allLessons[0];
    const isAllDone = totalItems > 0 && completedItems === totalItems;

    const sectionsHtml = c.sections.map((sec) => `
        <div class="bg-white border border-slate-200/80 rounded-[28px] p-6 mb-4 shadow-[0_4px_20px_rgba(0,0,0,0.02)]">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-bold text-[#1D1D1F] text-base">${sec.title}</h3>
                <span class="text-xs font-semibold text-[#86868B]">${sec.lessons.length} Item</span>
            </div>
            <div class="space-y-2.5">
                ${sec.lessons.map(l => {
                    const isDone = completedIds.includes(l.id);
                    const type = l.type || (l.video_url ? 'video' : 'text');
                    const href = type === 'quiz' ? `/courses/${c.id}/quiz` : `/learn/${l.id}`;
                    const typeLabel = type === 'assignment'
                        ? 'Tugas / Project'
                        : type === 'quiz'
                            ? 'Ujian / Quiz'
                            : type === 'video'
                                ? 'Video'
                                : 'Bacaan';

                    const iconHtml = isDone
                        ? `<span class="w-6 h-6 rounded-full bg-[#34C759] text-white text-xs font-bold flex items-center justify-center shrink-0">✓</span>`
                        : type === 'assignment'
                            ? `<span class="w-6 h-6 rounded-lg bg-[#FF9500]/15 border border-[#FF9500]/30 text-[10px] font-bold flex items-center justify-center text-[#B26B00] shrink-0">T</span>`
                            : type === 'quiz'
                                ? `<span class="w-6 h-6 rounded-lg bg-[#0071E3]/15 border border-[#0071E3]/30 text-[10px] font-bold flex items-center justify-center text-[#0071E3] shrink-0">?</span>`
                                : `<span class="w-6 h-6 rounded-lg bg-white border border-slate-200 text-[10px] font-bold flex items-center justify-center text-slate-500 group-hover:border-[#0071E3]/40 group-hover:text-[#0071E3] shrink-0">▶</span>`;

                    return `
                    <a href="${href}"
                        class="flex items-center justify-between text-sm px-4 py-3.5 rounded-2xl border transition group ${
                            isDone
                                ? 'bg-[#34C759]/[0.08] border-[#34C759]/30 text-[#1D1D1F] hover:bg-[#34C759]/[0.14]'
                                : 'bg-[#F5F7FA] border-transparent text-[#3A3A3C] hover:bg-[#0071E3]/[0.07] hover:text-[#0071E3]'
                        }">
                        <div class="flex items-center gap-3 min-w-0">
                            ${iconHtml}
                            <div class="min-w-0">
                                <p class="font-semibold truncate ${isDone ? 'text-[#1D1D1F]' : ''}">${l.title}</p>
                                <p class="text-[11px] text-[#6E6E73] font-normal mt-0.5">${typeLabel}</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-2 shrink-0 ml-3">
                            ${isDone ? `<span class="hidden sm:inline-block px-2.5 py-0.5 rounded-full bg-[#34C759]/15 text-[#248A3D] text-[10px] font-bold">Selesai</span>` : ''}
                            <span class="text-xs text-[#86868B] font-medium">Buka ›</span>
                        </div>
                    </a>`;
                }).join('')}
            </div>
        </div>
    `).join('');

    document.getElementById('course-detail').innerHTML = `
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <div class="lg:col-span-8">
                <div class="bg-white rounded-[32px] p-8 border border-slate-200/80 shadow-[0_4px_24px_rgba(0,0,0,0.03)] mb-6">
                    <div class="flex items-center gap-2 mb-4">
                        <span class="px-3 py-1 bg-[#0071E3]/10 text-[#0071E3] text-xs font-bold rounded-full">${c.category.name}</span>
                        <span class="px-3 py-1 bg-[#F5F7FA] text-[#6E6E73] text-xs font-bold rounded-full uppercase">${c.level}</span>
                    </div>
                    <h1 class="text-3xl font-bold text-[#1D1D1F] tracking-tight leading-tight">${c.title}</h1>
                    <p class="text-[#6E6E73] mt-4 leading-relaxed text-sm">${c.description}</p>
                </div>

                <h2 class="text-xl font-bold text-[#1D1D1F] mb-4">Silabus & Kurikulum Kelas</h2>
                ${sectionsHtml || '<div class="bg-white p-6 rounded-2xl border border-slate-200 text-sm text-slate-500 mb-4">Materi sedang disiapkan oleh mentor.</div>'}
            </div>

            <div class="lg:col-span-4">
                <div class="bg-white rounded-[32px] p-6 sm:p-7 border border-slate-200/80 shadow-[0_4px_24px_rgba(0,0,0,0.03)] sticky top-24">
                    <p class="text-xs font-bold uppercase tracking-wider text-[#86868B]">Akses Kelas</p>
                    <p class="text-3xl font-bold text-[#1D1D1F] mt-1">${isEnrolled ? (isAllDone ? 'Lulus' : 'Terdaftar') : 'Gratis'}</p>

                    ${isEnrolled ? `
                        <div class="mt-4">
                            <div class="flex justify-between text-xs font-semibold mb-1.5">
                                <span class="text-[#6E6E73]">Progres Belajar</span>
                                <span class="${isAllDone ? 'text-[#248A3D]' : 'text-[#0071E3]'}">${percentage}% (${completedItems}/${totalItems})</span>
                            </div>
                            <div class="w-full bg-[#F5F7FA] h-2 rounded-full overflow-hidden">
                                <div class="${isAllDone ? 'bg-[#34C759]' : 'bg-[#0071E3]'} h-2 rounded-full transition-all duration-500" style="width: ${percentage}%"></div>
                            </div>
                        </div>
                    ` : ''}

                    <ul class="mt-5 space-y-3 text-xs text-[#6E6E73] border-t border-slate-100 pt-5">
                        <li class="flex justify-between"><span>Mentor</span><strong class="text-[#1D1D1F]">${c.mentor.name}</strong></li>
                        <li class="flex justify-between"><span>Total Modul</span><strong class="text-[#1D1D1F]">${c.sections.length} Bab</strong></li>
                        <li class="flex justify-between"><span>Total Item</span><strong class="text-[#1D1D1F]">${totalLessons} Item</strong></li>
                        ${hasQuiz ? `<li class="flex justify-between"><span>Ujian Akhir</span><strong class="${isQuizPassed ? 'text-[#248A3D]' : 'text-[#0071E3]'}">${isQuizPassed ? 'Lulus' : 'Wajib'}</strong></li>` : ''}
                        <li class="flex justify-between"><span>Sertifikat</span><strong class="text-[#248A3D]">Tersedia (PDF)</strong></li>
                    </ul>

                    ${isEnrolled && nextLesson
                        ? `<a href="${nextLesson.type === 'quiz' ? `/courses/${c.id}/quiz` : `/learn/${nextLesson.id}`}" class="mt-6 w-full py-3.5 ${isAllDone ? 'bg-[#34C759] hover:bg-[#2db34f]' : 'bg-[#0071E3] hover:bg-[#005BB5]'} text-white text-sm font-semibold rounded-full shadow-md transition flex items-center justify-center">
                                ${isAllDone ? 'Review Materi ›' : 'Lanjut Belajar ›'}
                           </a>`
                        : `<button onclick="enrollCourse()" class="mt-6 w-full py-3.5 bg-[#0071E3] hover:bg-[#005BB5] text-white text-sm font-semibold rounded-full shadow-md shadow-[#0071E3]/25 transition cursor-pointer">
                                Daftar Kelas Sekarang
                           </button>`
                    }
                </div>
            </div>
        </div>
    `;
}

async function enrollCourse() {
    if (!getToken()) {
        window.location.href = '/login';
        return;
    }
    const res = await apiFetch(`/courses/${currentCourseId}/enroll`, { method: 'POST' });
    const json = await res.json();
    if (res.ok) {
        showToast(json.message);
        loadCourseDetail();
    } else if (res.status === 409) {
        showToast('Kamu sudah terdaftar di kelas ini.');
        loadCourseDetail();
    } else {
        showToast(json.message || 'Gagal mendaftar kelas.', 'error');
    }
}

document.addEventListener('DOMContentLoaded', loadCourseDetail);
</script>
@endpush