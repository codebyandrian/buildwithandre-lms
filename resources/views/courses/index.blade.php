@extends('layouts.app')
@section('title', 'Katalog Kelas — BuildWithAndre')

@section('content')
<div class="bg-[#F5F7FA] pb-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-12 sm:pt-16">
        
        <!-- Apple iOS Style Page Header -->
        <div class="max-w-2xl mb-10">
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-[#0071E3]/10 text-[#0071E3] text-xs font-bold tracking-tight mb-3">
                <span class="w-1.5 h-1.5 rounded-full bg-[#0071E3]"></span>
                <span>Katalog Pembelajaran</span>
            </div>
            <h1 class="text-3xl sm:text-5xl font-bold text-[#1D1D1F] tracking-tight leading-[1.12]">
                Semua Kelas <span class="bg-gradient-to-r from-[#0071E3] to-indigo-600 bg-clip-text text-transparent">BuildWithAndre.</span>
            </h1>
            <p class="text-[#6E6E73] text-sm sm:text-base mt-3 leading-relaxed">
                Temukan kelas pemrograman dan desain UI/UX terstruktur sesuai tingkat keahlianmu.
            </p>
        </div>

        <!-- iOS Spotlight Filter & Search Bar -->
        <div class="bg-white/90 backdrop-blur-xl p-3.5 sm:p-4 rounded-[24px] shadow-[0_4px_24px_rgba(0,113,227,0.04)] border border-slate-200/70 mb-10 grid grid-cols-1 md:grid-cols-12 gap-3">
            <!-- Search Input with Icon -->
            <div class="md:col-span-6 relative">
                <span class="absolute inset-y-0 left-4 flex items-center text-[#86868B] pointer-events-none">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 104.5 4.5a7.5 7.5 0 0012.15 12.15z" />
                    </svg>
                </span>
                <input type="text" id="search" placeholder="Cari judul atau topik kelas (misal: Laravel, Figma)..."
                    class="w-full pl-11 pr-4 py-3 rounded-2xl bg-[#F5F7FA] border border-transparent focus:bg-white focus:border-[#0071E3] focus:ring-4 focus:ring-[#0071E3]/10 text-sm text-[#1D1D1F] placeholder-[#86868B] outline-none transition">
            </div>

            <!-- Category Select -->
            <div class="md:col-span-3">
                <select id="category" class="w-full px-4 py-3 rounded-2xl bg-[#F5F7FA] border border-transparent focus:bg-white focus:border-[#0071E3] focus:ring-4 focus:ring-[#0071E3]/10 text-sm font-medium text-[#1D1D1F] outline-none transition cursor-pointer">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $category)
                       <option value="{{ $category->slug }}">{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Level Select -->
            <div class="md:col-span-3">
                <select id="level" class="w-full px-4 py-3 rounded-2xl bg-[#F5F7FA] border border-transparent focus:bg-white focus:border-[#0071E3] focus:ring-4 focus:ring-[#0071E3]/10 text-sm font-medium text-[#1D1D1F] outline-none transition cursor-pointer">
                    <option value="">Semua Level</option>
                    <option value="beginner">Beginner</option>
                    <option value="intermediate">Intermediate</option>
                    <option value="advanced">Advanced</option>
                </select>
            </div>
        </div>

        <!-- Grid Kelas (iOS App-Store Style) -->
        <div id="course-grid" class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="col-span-3 bg-white rounded-[28px] p-12 text-center border border-slate-200/70 text-[#86868B] text-sm shadow-[0_4px_24px_rgba(0,0,0,0.02)]">
                Memuat katalog kelas...
            </div>
        </div>

        <!-- iOS Pill Pagination (Seragam dengan Mentor Studio) -->
        <div id="pagination-wrapper" class="hidden mt-10 bg-white rounded-[24px] px-6 py-4 border border-slate-200/70 shadow-[0_4px_20px_rgba(0,0,0,0.02)] flex flex-col sm:flex-row items-center justify-between gap-4">
            <p id="pagination-info" class="text-xs font-medium text-[#6E6E73]">
                Menampilkan 1–6 dari 17 kelas
            </p>
            <div id="pagination" class="flex items-center gap-1.5"></div>
        </div>
    </div>
</div>
@endsection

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
        'https://images.unsplash.com/photo-1537432376769-00f5c2f4c8d2?auto=format&fit=crop&w=800&q=80',
        'https://images.unsplash.com/photo-1571171637578-41bc2dd41cd2?auto=format&fit=crop&w=800&q=80',
        'https://images.unsplash.com/photo-1607799279861-4dd421887fb3?auto=format&fit=crop&w=800&q=80'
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

async function loadCourses(page = 1) {
    const search = document.getElementById('search').value;
    const category = document.getElementById('category').value;
    const level = document.getElementById('level').value;

    const params = new URLSearchParams({ page, per_page: 6, search, category, level });
    const res = await apiFetch(`/courses?${params.toString()}`);
    const json = await res.json();

    const grid = document.getElementById('course-grid');
    const courses = json.data.data;

    if (courses.length === 0) {
        grid.innerHTML = `
            <div class="col-span-3 bg-white rounded-[28px] p-14 text-center border border-slate-200/70 shadow-[0_4px_24px_rgba(0,0,0,0.02)]">
                <div class="w-12 h-12 rounded-2xl bg-[#0071E3]/10 text-[#0071E3] flex items-center justify-center mx-auto mb-3">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 104.5 4.5a7.5 7.5 0 0012.15 12.15z" />
                    </svg>
                </div>
                <p class="text-base font-bold text-[#1D1D1F]">Kelas tidak ditemukan</p>
                <p class="text-sm text-[#86868B] mt-1">Coba ubah kata kunci pencarian atau pilih kategori lain.</p>
            </div>`;
        document.getElementById('pagination-wrapper').classList.add('hidden');
        return;
    }

    grid.innerHTML = courses.map((c, idx) => `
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

                <h2 class="text-lg font-bold text-[#1D1D1F] tracking-tight mb-2 leading-snug group-hover:text-[#0071E3] transition">
                    ${c.title}
                </h2>
                <p class="text-sm text-[#6E6E73] line-clamp-2 mb-6 leading-relaxed">
                    ${c.description}
                </p>
            </div>

            <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                <div class="text-xs text-[#86868B]">
                    <strong class="text-[#1D1D1F] font-semibold">${c.lessons_count}</strong> Materi • ${c.mentor?.name ?? 'Mentor'}
                </div>
                <a href="/courses/${c.slug}" class="px-4 py-2 bg-[#0071E3] hover:bg-[#005BB5] text-white text-xs font-semibold rounded-full shadow-xs transition">
                    Lihat Kelas ›
                </a>
            </div>
        </div>
    `).join('');

    const pagWrapper = document.getElementById('pagination-wrapper');
    const pag = document.getElementById('pagination');
    const meta = json.data;

    if (meta.last_page > 1) {
        pagWrapper.classList.remove('hidden');
        const fromItem = meta.from ?? ((meta.current_page - 1) * meta.per_page + 1);
        const toItem = meta.to ?? Math.min(meta.current_page * meta.per_page, meta.total);
        document.getElementById('pagination-info').textContent = `Menampilkan ${fromItem}–${toItem} dari ${meta.total} kelas`;

        let buttons = `
            <button onclick="changeCoursePage(${meta.current_page - 1})" ${meta.current_page === 1 ? 'disabled' : ''}
                class="px-3.5 py-2 rounded-full text-xs font-semibold transition ${meta.current_page === 1 ? 'bg-[#F5F7FA] text-slate-300 cursor-not-allowed' : 'bg-[#F5F7FA] hover:bg-slate-200/80 text-[#1D1D1F] cursor-pointer'}">
                ‹ Prev
            </button>
        `;

        for (let i = 1; i <= meta.last_page; i++) {
            buttons += `
                <button onclick="changeCoursePage(${i})"
                    class="w-8 h-8 rounded-full text-xs font-bold transition cursor-pointer ${i === meta.current_page ? 'bg-[#0071E3] text-white shadow-sm shadow-[#0071E3]/25' : 'bg-[#F5F7FA] hover:bg-slate-200/80 text-[#6E6E73]'}">
                    ${i}
                </button>
            `;
        }

        buttons += `
            <button onclick="changeCoursePage(${meta.current_page + 1})" ${meta.current_page === meta.last_page ? 'disabled' : ''}
                class="px-3.5 py-2 rounded-full text-xs font-semibold transition ${meta.current_page === meta.last_page ? 'bg-[#F5F7FA] text-slate-300 cursor-not-allowed' : 'bg-[#F5F7FA] hover:bg-slate-200/80 text-[#1D1D1F] cursor-pointer'}">
                Next ›
            </button>
        `;

        pag.innerHTML = buttons;
    } else {
        pagWrapper.classList.add('hidden');
    }
}

['search', 'category', 'level'].forEach(id => {
    document.getElementById(id).addEventListener('input', () => loadCourses(1));
});

function changeCoursePage(page) {
    loadCourses(page);
    document.getElementById('course-grid').scrollIntoView({ behavior: 'smooth', block: 'start' });
}

document.addEventListener('DOMContentLoaded', () => loadCourses());
</script>
@endpush