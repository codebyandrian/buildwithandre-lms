@push('scripts')
<script>
let mentoredCourses = [];
let overviewCurrentPage = 1;
const overviewPerPage = 5;

function switchMentorTab(tabName) {
    document.querySelectorAll('.mentor-tab').forEach(el => el.classList.add('hidden'));
    document.getElementById(`tab-${tabName}`).classList.remove('hidden');

    const titles = {
        overview: 'Ringkasan Studio',
        courses: 'Kelola Kelas Saya',
        'course-form': 'Editor Kelas',
        curriculum: 'Kurikulum & Materi',
        'section-form': 'Editor Bab',
        'lesson-form': 'Editor Materi',
        students: 'Peserta Kelas'
    };
    document.getElementById('topbar-title').textContent = titles[tabName] || 'Mentor Studio';

    document.querySelectorAll('.mentor-nav-btn').forEach(btn => {
        if (btn.dataset.tab === tabName) {
            btn.className = 'mentor-nav-btn w-full flex items-center gap-3 px-4 py-3 rounded-2xl text-sm font-semibold transition bg-[#0071E3] text-white shadow-sm shadow-[#0071E3]/25';
        } else {
            btn.className = 'mentor-nav-btn w-full flex items-center gap-3 px-4 py-3 rounded-2xl text-sm font-semibold transition text-[#6E6E73] hover:bg-[#F5F7FA] hover:text-[#1D1D1F]';
        }
    });
}

function openCreateCourseModal() {
    document.getElementById('form-course-id').value = '';
    document.getElementById('form-course-title').value = '';
    document.getElementById('form-course-category').value = '1';
    document.getElementById('form-course-level').value = 'beginner';
    document.getElementById('form-course-description').value = '';

    document.getElementById('course-form-heading').textContent = 'Buat Kelas Baru';
    document.getElementById('course-form-badge').textContent = 'Mode: Buat Kelas Baru';
    document.getElementById('btn-submit-full-course').textContent = 'Simpan Kelas';

    switchMentorTab('course-form');
    document.getElementById('topbar-title').textContent = 'Buat Kelas Baru';
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

function closeModal(id) {
    document.getElementById(id).classList.add('hidden');
    document.getElementById(id).classList.remove('flex');
}

function goToOverviewPage(page) {
    overviewCurrentPage = page;
    renderOverviewCourses();
}

function renderOverviewCourses() {
    const overviewEl = document.getElementById('overview-courses-list');
    const pagWrapper = document.getElementById('overview-pagination-wrapper');
    const pagButtons = document.getElementById('overview-pagination-buttons');

    if (!mentoredCourses.length) {
        pagWrapper.classList.add('hidden');
        overviewEl.innerHTML = '<p class="py-6 text-center text-xs text-[#86868B]">Belum ada kelas yang dibuat. Klik "+ Buat Kelas Baru" untuk memulai.</p>';
        return;
    }

    const totalPages = Math.ceil(mentoredCourses.length / overviewPerPage);
    if (overviewCurrentPage > totalPages) overviewCurrentPage = totalPages;

    const startIdx = (overviewCurrentPage - 1) * overviewPerPage;
    const pageItems = mentoredCourses.slice(startIdx, startIdx + overviewPerPage);

    overviewEl.innerHTML = pageItems.map(c => `
        <div class="py-3.5 flex items-center justify-between gap-4">
            <div>
                <p class="font-bold text-[#1D1D1F]">${c.title}</p>
                <p class="text-xs text-[#86868B] mt-0.5">${(c.sections || []).length} Bab • Level ${c.level.toUpperCase()}</p>
            </div>
            <button onclick="openCurriculumForCourse(${c.id})" class="px-4 py-2 rounded-full bg-[#F5F7FA] hover:bg-[#0071E3] hover:text-white text-[#1D1D1F] text-xs font-semibold transition cursor-pointer shrink-0">
                Kelola Materi
            </button>
        </div>
    `).join('');

    if (totalPages > 1) {
        pagWrapper.classList.remove('hidden');
        const endShow = Math.min(startIdx + overviewPerPage, mentoredCourses.length);
        document.getElementById('overview-pagination-info').textContent = `Menampilkan ${startIdx + 1}–${endShow} dari ${mentoredCourses.length} kelas`;

        let btns = `
            <button onclick="goToOverviewPage(${overviewCurrentPage - 1})" ${overviewCurrentPage === 1 ? 'disabled' : ''}
                class="px-3.5 py-1.5 rounded-full text-xs font-semibold transition ${overviewCurrentPage === 1 ? 'bg-[#F5F7FA] text-slate-300 cursor-not-allowed' : 'bg-[#F5F7FA] hover:bg-slate-200/80 text-[#1D1D1F] cursor-pointer'}">
                ‹ Prev
            </button>
        `;

        for (let p = 1; p <= totalPages; p++) {
            btns += `
                <button onclick="goToOverviewPage(${p})"
                    class="w-7 h-7 rounded-full text-xs font-bold transition cursor-pointer ${p === overviewCurrentPage ? 'bg-[#0071E3] text-white shadow-sm shadow-[#0071E3]/25' : 'bg-[#F5F7FA] hover:bg-slate-200/80 text-[#6E6E73]'}">
                    ${p}
                </button>
            `;
        }

        btns += `
            <button onclick="goToOverviewPage(${overviewCurrentPage + 1})" ${overviewCurrentPage === totalPages ? 'disabled' : ''}
                class="px-3.5 py-1.5 rounded-full text-xs font-semibold transition ${overviewCurrentPage === totalPages ? 'bg-[#F5F7FA] text-slate-300 cursor-not-allowed' : 'bg-[#F5F7FA] hover:bg-slate-200/80 text-[#1D1D1F] cursor-pointer'}">
                Next ›
            </button>
        `;

        pagButtons.innerHTML = btns;
    } else {
        pagWrapper.classList.add('hidden');
    }
}

async function loadMentorData() {
    const res = await apiFetch('/mentor/courses');
    if (!res.ok) return;
    const json = await res.json();
    mentoredCourses = json.data || [];

    let totalSections = 0;
    let totalLessons = 0;
    mentoredCourses.forEach(c => {
        const secs = c.sections || [];
        totalSections += secs.length;
        secs.forEach(s => totalLessons += (s.lessons || []).length);
    });

    document.getElementById('stat-total-courses').textContent = mentoredCourses.length;
    document.getElementById('stat-total-sections').textContent = totalSections;
    document.getElementById('stat-total-lessons').textContent = totalLessons;

    renderOverviewCourses();

    if (typeof renderFilteredMentorCourses === 'function') renderFilteredMentorCourses();
    if (typeof populateCurriculumDropdown === 'function') populateCurriculumDropdown();
    if (typeof populateStudentsDropdown === 'function') populateStudentsDropdown();
}

document.addEventListener('DOMContentLoaded', loadMentorData);
</script>
@endpush