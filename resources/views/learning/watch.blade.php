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
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script>
const lessonId = window.location.pathname.split('/').pop();
let nextLessonIdGlobal = null;

function getYoutubeEmbedUrl(url) {
    if (!url) return null;
    const match = url.match(/(?:youtu\.be\/|youtube\.com\/(?:watch\?v=|embed\/|shorts\/))([a-zA-Z0-9_-]{11})/);
    return match ? `https://www.youtube.com/embed/${match[1]}?rel=0` : null;
}

function renderAttachmentHtml(l) {
    if (!l.attachment_path) return '';

    const fileUrl = `/storage/${l.attachment_path}`;
    const fullUrl = `${window.location.origin}${fileUrl}`;
    const fileName = l.attachment_name || 'Lampiran Materi';
    const isVideo = /\.mp4$/i.test(l.attachment_path);
    const isImage = /\.(jpg|jpeg|png|webp)$/i.test(l.attachment_path);
    const isPdf = /\.pdf$/i.test(l.attachment_path);
    const isOffice = /\.(ppt|pptx|doc|docx)$/i.test(l.attachment_path);
    const isLocalhost = ['127.0.0.1', 'localhost'].includes(window.location.hostname);

    if (isVideo) {
        return `
            <div class="mt-8 rounded-[24px] border border-slate-200/80 bg-[#F5F7FA] p-4 sm:p-5">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-3">
                    <div class="min-w-0">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-[#0071E3]">Lampiran Video</p>
                        <p class="text-sm font-semibold text-[#1D1D1F] truncate">${fileName}</p>
                    </div>
                    <a href="${fileUrl}" target="_blank"
                        class="inline-flex items-center justify-center px-4 py-2 rounded-full bg-white hover:bg-[#0071E3] text-[#0071E3] hover:text-white border border-slate-200/80 text-xs font-semibold transition shrink-0">
                        Buka Ukuran Penuh ↗
                    </a>
                </div>
                <video controls class="w-full max-h-[520px] rounded-2xl bg-black border border-slate-200/60">
                    <source src="${fileUrl}" type="video/mp4">
                    Browser Anda tidak mendukung pemutaran video MP4.
                </video>
            </div>
        `;
    }

    if (isImage) {
        return `
            <div class="mt-8 rounded-[24px] border border-slate-200/80 bg-[#F5F7FA] p-4 sm:p-5">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-3">
                    <div class="min-w-0">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-[#0071E3]">Lampiran Gambar</p>
                        <p class="text-sm font-semibold text-[#1D1D1F] truncate">${fileName}</p>
                    </div>
                    <a href="${fileUrl}" target="_blank"
                        class="inline-flex items-center justify-center px-4 py-2 rounded-full bg-white hover:bg-[#0071E3] text-[#0071E3] hover:text-white border border-slate-200/80 text-xs font-semibold transition shrink-0">
                        Buka Ukuran Penuh ↗
                    </a>
                </div>
                <img src="${fileUrl}" alt="${fileName}"
                    class="w-full max-h-[520px] object-contain rounded-2xl bg-white border border-slate-200/60">
            </div>
        `;
    }

    if (isPdf) {
        return `
            <div class="mt-8 rounded-[24px] border border-slate-200/80 bg-[#F5F7FA] p-4 sm:p-5">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-3">
                    <div class="min-w-0">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-[#0071E3]">Dokumen PDF</p>
                        <p class="text-sm font-semibold text-[#1D1D1F] truncate">${fileName}</p>
                    </div>
                    <a href="${fileUrl}" target="_blank"
                        class="inline-flex items-center justify-center px-4 py-2 rounded-full bg-white hover:bg-[#0071E3] text-[#0071E3] hover:text-white border border-slate-200/80 text-xs font-semibold transition shrink-0">
                        Buka Layar Penuh / Unduh ↗
                    </a>
                </div>
                <iframe src="${fileUrl}#view=FitH" title="${fileName}"
                    class="w-full h-[600px] rounded-2xl bg-white border border-slate-200/60">
                </iframe>
            </div>
        `;
    }

    if (isOffice) {
        if (!isLocalhost) {
            const viewerUrl = `https://view.officeapps.live.com/op/embed.aspx?src=${encodeURIComponent(fullUrl)}`;
            return `
                <div class="mt-8 rounded-[24px] border border-slate-200/80 bg-[#F5F7FA] p-4 sm:p-5">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-3">
                        <div class="min-w-0">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-[#0071E3]">Slide Presentasi</p>
                            <p class="text-sm font-semibold text-[#1D1D1F] truncate">${fileName}</p>
                        </div>
                        <a href="${fileUrl}" target="_blank"
                            class="inline-flex items-center justify-center px-4 py-2 rounded-full bg-white hover:bg-[#0071E3] text-[#0071E3] hover:text-white border border-slate-200/80 text-xs font-semibold transition shrink-0">
                            Unduh File ↗
                        </a>
                    </div>
                    <iframe src="${viewerUrl}" title="${fileName}"
                        class="w-full h-[540px] rounded-2xl bg-white border border-slate-200/60">
                    </iframe>
                </div>
            `;
        }

        // Mode lokal: Slide Viewer kanan-kiri khusus .pptx menggunakan JSZip
        const isPptx = /\.pptx$/i.test(l.attachment_path);
        if (isPptx) {
            setTimeout(() => initLocalPptxSlider(fileUrl), 100);
            return `
                <div class="mt-8 rounded-[24px] border border-slate-200/80 bg-[#F5F7FA] p-4 sm:p-5">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-3">
                        <div class="min-w-0">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-[#0071E3]">Slide Presentasi (Pratinjau Lokal)</p>
                            <p class="text-sm font-semibold text-[#1D1D1F] truncate">${fileName}</p>
                        </div>
                        <a href="${fileUrl}" target="_blank"
                            class="inline-flex items-center justify-center px-4 py-2 rounded-full bg-white hover:bg-[#0071E3] text-[#0071E3] hover:text-white border border-slate-200/80 text-xs font-semibold transition shrink-0">
                            Unduh File ↗
                        </a>
                    </div>

                    <div id="pptx-viewer" class="bg-white rounded-2xl border border-slate-200/70 overflow-hidden shadow-xs">
                        <div id="pptx-slide-content" class="min-h-[340px] p-8 sm:p-10 flex flex-col justify-center items-center text-center text-sm text-[#86868B]">
                            Memuat slide presentasi...
                        </div>
                        <div class="px-5 py-3.5 bg-[#F5F7FA] border-t border-slate-200/70 flex items-center justify-between">
                            <button type="button" id="pptx-prev" onclick="changePptxSlide(-1)"
                                class="px-4 py-2 rounded-full bg-white hover:bg-slate-100 border border-slate-200/80 text-xs font-semibold text-[#1D1D1F] disabled:opacity-40 cursor-pointer transition">
                                ‹ Slide Sebelumnya
                            </button>
                            <span id="pptx-counter" class="text-xs font-bold text-[#6E6E73]">0 / 0</span>
                            <button type="button" id="pptx-next" onclick="changePptxSlide(1)"
                                class="px-4 py-2 rounded-full bg-[#0071E3] hover:bg-[#005BB5] text-white text-xs font-semibold disabled:opacity-40 cursor-pointer transition">
                                Slide Selanjutnya ›
                            </button>
                        </div>
                    </div>
                </div>
            `;
        }

        return `
            <div class="mt-8 rounded-[24px] border border-slate-200/80 bg-[#F5F7FA] p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="min-w-0">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-[#0071E3]">Dokumen Office</p>
                    <p class="text-sm font-semibold text-[#1D1D1F] truncate mt-0.5">${fileName}</p>
                    <p class="text-xs text-[#6E6E73] mt-1">Pratinjau otomatis aktif setelah online (Railway).</p>
                </div>
                <a href="${fileUrl}" target="_blank"
                    class="shrink-0 px-6 py-2.5 rounded-full bg-[#0071E3] hover:bg-[#005BB5] text-white text-xs font-semibold text-center shadow-sm transition">
                    Unduh File
                </a>
            </div>
        `;
    }

    return `
        <div class="mt-8 rounded-[24px] border border-slate-200/80 bg-[#F5F7FA] p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="min-w-0">
                <p class="text-[11px] font-bold uppercase tracking-wider text-[#0071E3]">Lampiran Materi</p>
                <p class="text-sm font-semibold text-[#1D1D1F] truncate mt-0.5">${fileName}</p>
            </div>
            <a href="${fileUrl}" target="_blank"
                class="shrink-0 px-6 py-2.5 rounded-full bg-[#0071E3] hover:bg-[#005BB5] text-white text-xs font-semibold text-center shadow-sm transition">
                Lihat / Unduh File
            </a>
        </div>
    `;
}

let pptxSlidesData = [];
let pptxCurrentIndex = 0;

async function initLocalPptxSlider(fileUrl) {
    const contentEl = document.getElementById('pptx-slide-content');
    if (!contentEl) return;

    try {
        const res = await fetch(fileUrl);
        const buffer = await res.arrayBuffer();
        const zip = await JSZip.loadAsync(buffer);

        const slideFiles = Object.keys(zip.files)
            .filter(name => /^ppt\/slides\/slide\d+\.xml$/i.test(name))
            .sort((a, b) => {
                const numA = parseInt(a.match(/slide(\d+)\.xml/i)[1], 10);
                const numB = parseInt(b.match(/slide(\d+)\.xml/i)[1], 10);
                return numA - numB;
            });

        const parser = new DOMParser();
        pptxSlidesData = [];

        for (const slidePath of slideFiles) {
            const xmlText = await zip.file(slidePath).async('string');
            const xmlDoc = parser.parseFromString(xmlText, 'application/xml');
            const paragraphs = Array.from(xmlDoc.getElementsByTagName('a:p'))
                .map(p => Array.from(p.getElementsByTagName('a:t')).map(t => t.textContent).join('').trim())
                .filter(Boolean);

            pptxSlidesData.push(paragraphs);
        }

        pptxCurrentIndex = 0;
        renderCurrentPptxSlide();
    } catch (err) {
        contentEl.innerHTML = `<p class="text-sm text-[#FF3B30]">Gagal membaca pratinjau PPTX di lokal. Silakan klik tombol Unduh File.</p>`;
    }
}

function renderCurrentPptxSlide() {
    const contentEl = document.getElementById('pptx-slide-content');
    const counterEl = document.getElementById('pptx-counter');
    const prevBtn = document.getElementById('pptx-prev');
    const nextBtn = document.getElementById('pptx-next');
    if (!contentEl || pptxSlidesData.length === 0) return;

    const lines = pptxSlidesData[pptxCurrentIndex];
    const title = lines[0] || `Slide ${pptxCurrentIndex + 1}`;
    const bodyLines = lines.slice(1);

    contentEl.innerHTML = `
        <div class="w-full max-w-2xl text-left">
            <h3 class="text-xl sm:text-2xl font-bold text-[#1D1D1F] mb-4 leading-snug">${title}</h3>
            <div class="space-y-2.5 text-sm sm:text-[15px] text-[#3A3A3C] leading-relaxed">
                ${bodyLines.length
                    ? bodyLines.map(line => `<p>${line}</p>`).join('')
                    : '<p class="text-[#86868B] italic">(Slide ini tidak berisi teks tambahan)</p>'
                }
            </div>
        </div>
    `;

    counterEl.textContent = `${pptxCurrentIndex + 1} / ${pptxSlidesData.length}`;
    prevBtn.disabled = pptxCurrentIndex === 0;
    nextBtn.disabled = pptxCurrentIndex === pptxSlidesData.length - 1;
}

function changePptxSlide(step) {
    const nextIndex = pptxCurrentIndex + step;
    if (nextIndex < 0 || nextIndex >= pptxSlidesData.length) return;
    pptxCurrentIndex = nextIndex;
    renderCurrentPptxSlide();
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

                <!-- Lampiran File / Gambar Materi -->
                ${renderAttachmentHtml(l)}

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