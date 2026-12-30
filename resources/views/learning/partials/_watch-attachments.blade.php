<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script>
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
</script>