<section class="bg-[#F5F7FA] py-20 sm:py-24 border-t border-slate-200/70">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- iOS Style Section Header -->
        <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-12 gap-4">
            <div>
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#0071E3]/10 text-[#0071E3] text-xs font-bold tracking-tight mb-2.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#0071E3]"></span>
                    <span>Mulai Sekarang</span>
                </div>
                <h2 class="text-3xl sm:text-4xl font-bold text-[#1D1D1F] tracking-tight">
                    Kelas Pilihan Terbaru
                </h2>
            </div>
            <a href="/courses" class="self-start sm:self-auto px-5 py-2.5 bg-white hover:bg-[#0071E3] border border-slate-200/80 hover:border-[#0071E3] rounded-full text-xs font-semibold text-[#1D1D1F] hover:text-white shadow-2xs transition duration-300">
                Lihat Semua Katalog &rsaquo;
            </a>
        </div>

        <!-- Course Cards Grid (Original Structure + iOS Polish) -->
        <div id="featured-courses" class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="col-span-3 bg-white rounded-[28px] p-12 text-center border border-slate-200/70 text-[#86868B] text-sm shadow-[0_4px_24px_rgba(0,0,0,0.02)]">
                Memuat daftar kelas terbaru...
            </div>
        </div>
    </div>
</section>

@push('scripts')
<script>
function getCourseThumbnail(c, index) {
    const codingPhotos = [
        'https://images.unsplash.com/photo-1555066931-4365d14bab8c?auto=format&fit=crop&w=800&q=80',
        'https://images.unsplash.com/photo-1498050108023-c5249f4df085?auto=format&fit=crop&w=800&q=80',
        'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?auto=format&fit=crop&w=800&q=80',
        'https://images.unsplash.com/photo-1542831371-29b0f74f9713?auto=format&fit=crop&w=800&q=80',
        'https://images.unsplash.com/photo-1526374965328-7f61d4dc18c5?auto=format&fit=crop&w=800&q=80',
        'https://images.unsplash.com/photo-1587620962725-abab7fe55159?auto=format&fit=crop&w=800&q=80',
        'https://images.unsplash.com/photo-1504639725590-34d0984388bd?auto=format&fit=crop&w=800&q=80',
        'https://images.unsplash.com/photo-1516116216624-53e697fedbea?auto=format&fit=crop&w=800&q=80',
        'https://images.unsplash.com/photo-1537432376769-00f5c2f4c8d2?auto=format&fit=crop&w=800&q=80'
    ];

    const designPhotos = [
        'https://images.unsplash.com/photo-1561070791-2526d30994b5?auto=format&fit=crop&w=800&q=80',
        'https://images.unsplash.com/photo-1586717791821-3f44a563fa4c?auto=format&fit=crop&w=800&q=80',
        'https://images.unsplash.com/photo-1618761714954-0b8cd0026356?auto=format&fit=crop&w=800&q=80',
        'https://images.unsplash.com/photo-1581291518633-83b4ebd1d83e?auto=format&fit=crop&w=800&q=80',
        'https://images.unsplash.com/photo-1545235617-9465d2a55698?auto=format&fit=crop&w=800&q=80',
        'https://images.unsplash.com/photo-1559028012-481c04fa702d?auto=format&fit=crop&w=800&q=80',
        'https://images.unsplash.com/photo-1507238691740-187a5b1d37b8?auto=format&fit=crop&w=800&q=80'
    ];

    if (c.thumbnail) return c.thumbnail;
    const pool = c.category?.slug === 'ui-ux-design' ? designPhotos : codingPhotos;
    const seed = (c.id || index + 1);
    return pool[seed % pool.length];
}

document.addEventListener('DOMContentLoaded', async () => {
    const res = await apiFetch('/courses?per_page=3');
    const json = await res.json();
    const container = document.getElementById('featured-courses');

    if (!json.data || json.data.data.length === 0) {
        container.innerHTML = `<div class="col-span-3 bg-white rounded-[28px] p-10 text-center border border-slate-200/70 text-[#86868B] text-sm">Belum ada kelas tersedia.</div>`;
        return;
    }

    container.innerHTML = json.data.data.map((c, idx) => `
        <div class="group bg-white rounded-[28px] p-5 border border-slate-200/70 shadow-[0_4px_24px_rgba(0,113,227,0.04)] hover:shadow-[0_14px_36px_rgba(0,113,227,0.09)] hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between">
            <div>
                <div class="h-44 rounded-[20px] mb-5 overflow-hidden relative bg-[#1D1D1F]">
                    <img src="${getCourseThumbnail(c, idx)}" 
                        alt="${c.title}" class="w-full h-full object-cover opacity-95 group-hover:scale-105 transition duration-500">
                    
                    <span class="absolute top-3 left-3 px-3 py-1 bg-[#1D1D1F]/75 backdrop-blur-md text-white text-[11px] font-semibold rounded-full">
                        ${c.category?.name ?? 'Coding'}
                    </span>
                    <span class="absolute top-3 right-3 px-2.5 py-1 bg-white/90 backdrop-blur-md text-[#1D1D1F] text-[10px] font-bold uppercase tracking-wide rounded-full shadow-2xs">
                        ${c.level}
                    </span>
                </div>

                <h3 class="text-lg font-bold text-[#1D1D1F] tracking-tight mb-2 leading-snug group-hover:text-[#0071E3] transition">
                    ${c.title}
                </h3>
                <p class="text-sm text-[#6E6E73] line-clamp-2 mb-6 leading-relaxed">
                    ${c.description}
                </p>
            </div>

            <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                <div class="text-xs text-[#86868B]">
                    <strong class="text-[#1D1D1F] font-semibold">${c.lessons_count}</strong> Materi • ${c.mentor?.name ?? 'Mentor'}
                </div>
                <a href="/courses/${c.slug}" class="px-4 py-2 bg-[#0071E3] hover:bg-[#005BB5] text-white text-xs font-semibold rounded-full shadow-xs transition">
                    Pelajari ›
                </a>
            </div>
        </div>
    `).join('');
});
</script>
@endpush