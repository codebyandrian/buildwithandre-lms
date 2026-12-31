@push('scripts')
<script>
let mentorCurrentPage = 1;
const mentorPerPage = 6;

function previewCourseThumbnail(event) {
    const file = event.target.files[0];
    const preview = document.getElementById('form-course-thumbnail-preview');
    const placeholder = document.getElementById('form-course-thumbnail-placeholder');

    if (file) {
        preview.src = URL.createObjectURL(file);
        preview.classList.remove('hidden');
        placeholder.classList.add('hidden');
    } else {
        preview.src = '';
        preview.classList.add('hidden');
        placeholder.classList.remove('hidden');
    }
}

function handleMentorFilterChange() {
    mentorCurrentPage = 1;
    renderFilteredMentorCourses();
}

function resetMentorFilters() {
    document.getElementById('mentor-search-input').value = '';
    document.getElementById('mentor-filter-category').value = '';
    document.getElementById('mentor-filter-level').value = '';
    mentorCurrentPage = 1;
    renderFilteredMentorCourses();
}

function goToMentorPage(page) {
    mentorCurrentPage = page;
    renderFilteredMentorCourses();
    document.getElementById('tab-courses').scrollIntoView({ behavior: 'smooth', block: 'start' });
}

function renderFilteredMentorCourses() {
    const searchVal = (document.getElementById('mentor-search-input')?.value || '').toLowerCase().trim();
    const categoryVal = document.getElementById('mentor-filter-category')?.value || '';
    const levelVal = (document.getElementById('mentor-filter-level')?.value || '').toLowerCase();

    const filtered = mentoredCourses.filter(c => {
        const matchSearch = !searchVal
            || c.title.toLowerCase().includes(searchVal)
            || (c.description || '').toLowerCase().includes(searchVal);
        const matchCategory = !categoryVal || (c.category?.name === categoryVal);
        const matchLevel = !levelVal || ((c.level || '').toLowerCase() === levelVal);
        return matchSearch && matchCategory && matchLevel;
    });

    const badgeEl = document.getElementById('mentor-courses-count-badge');
    if (badgeEl) badgeEl.textContent = `${filtered.length} Kelas Ditemukan`;

    const gridEl = document.getElementById('mentor-courses-grid');
    const paginationWrapper = document.getElementById('mentor-courses-pagination');

    if (!filtered.length) {
        paginationWrapper.classList.add('hidden');
        gridEl.innerHTML = `
            <div class="bg-white rounded-[28px] p-10 border border-slate-200/70 text-center col-span-full space-y-3">
                <p class="text-sm font-bold text-[#1D1D1F]">Kelas tidak ditemukan</p>
                <p class="text-xs text-[#6E6E73]">Tidak ada kelas yang cocok dengan kata kunci atau filter yang dipilih.</p>
                ${mentoredCourses.length ? `<button onclick="resetMentorFilters()" class="px-5 py-2 rounded-full bg-[#0071E3] text-white text-xs font-semibold cursor-pointer">Reset Filter</button>` : ''}
            </div>`;
        return;
    }

    const totalPages = Math.ceil(filtered.length / mentorPerPage);
    if (mentorCurrentPage > totalPages) mentorCurrentPage = totalPages;

    const startIdx = (mentorCurrentPage - 1) * mentorPerPage;
    const paginatedItems = filtered.slice(startIdx, startIdx + mentorPerPage);

    gridEl.innerHTML = paginatedItems.map(c => {
        const secCount = (c.sections || []).length;
        const lesCount = (c.sections || []).reduce((acc, s) => acc + (s.lessons || []).length, 0);
        return `
            <div class="bg-white rounded-[28px] p-6 border border-slate-200/70 shadow-[0_4px_20px_rgba(0,0,0,0.02)] hover:shadow-[0_10px_28px_rgba(0,113,227,0.06)] transition flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between gap-2 mb-3">
                        <span class="px-3 py-1 rounded-full bg-[#0071E3]/10 text-[#0071E3] text-xs font-semibold">${c.category?.name ?? 'Kelas'}</span>
                        <span class="px-3 py-1 rounded-full bg-[#F5F7FA] text-[#6E6E73] text-[11px] font-bold uppercase">${c.level}</span>
                    </div>
                    <h3 class="text-lg font-bold text-[#1D1D1F] leading-snug">${c.title}</h3>
                    <p class="text-xs text-[#6E6E73] mt-2 line-clamp-2 leading-relaxed">${c.description || ''}</p>
                </div>
                <div class="mt-6 pt-4 border-t border-slate-100 flex items-center justify-between gap-2">
                    <span class="text-xs font-semibold text-[#86868B]">${secCount} Bab • ${lesCount} Materi</span>
                    <div class="flex items-center gap-2">
                        <button onclick="openEditCourseForm(${c.id})" class="px-3.5 py-2 rounded-full bg-[#F5F7FA] hover:bg-slate-200/80 text-[#1D1D1F] text-xs font-semibold transition cursor-pointer">
                            Edit
                        </button>
                        <button onclick="openCurriculumForCourse(${c.id})" class="px-4 py-2 rounded-full bg-[#0071E3] hover:bg-[#005BB5] text-white text-xs font-semibold transition cursor-pointer">
                            Kurikulum
                        </button>
                        <button onclick="deleteCourse(${c.id})" class="px-3.5 py-2 rounded-full bg-[#FF3B30]/10 hover:bg-[#FF3B30] text-[#FF3B30] hover:text-white text-xs font-semibold transition cursor-pointer">
                            Hapus
                        </button>
                    </div>
                </div>
            </div>
        `;
    }).join('');

    if (totalPages > 1) {
        paginationWrapper.classList.remove('hidden');
        const endShow = Math.min(startIdx + mentorPerPage, filtered.length);
        document.getElementById('mentor-pagination-info').textContent = `Menampilkan ${startIdx + 1}–${endShow} dari ${filtered.length} kelas`;

        let btnsHtml = `
            <button onclick="goToMentorPage(${mentorCurrentPage - 1})" ${mentorCurrentPage === 1 ? 'disabled' : ''}
                class="px-3.5 py-2 rounded-full text-xs font-semibold transition ${mentorCurrentPage === 1 ? 'bg-[#F5F7FA] text-slate-300 cursor-not-allowed' : 'bg-[#F5F7FA] hover:bg-slate-200/80 text-[#1D1D1F] cursor-pointer'}">
                ‹ Prev
            </button>
        `;

        for (let p = 1; p <= totalPages; p++) {
            btnsHtml += `
                <button onclick="goToMentorPage(${p})"
                    class="w-8 h-8 rounded-full text-xs font-bold transition cursor-pointer ${p === mentorCurrentPage ? 'bg-[#0071E3] text-white shadow-sm shadow-[#0071E3]/25' : 'bg-[#F5F7FA] hover:bg-slate-200/80 text-[#6E6E73]'}">
                    ${p}
                </button>
            `;
        }

        btnsHtml += `
            <button onclick="goToMentorPage(${mentorCurrentPage + 1})" ${mentorCurrentPage === totalPages ? 'disabled' : ''}
                class="px-3.5 py-2 rounded-full text-xs font-semibold transition ${mentorCurrentPage === totalPages ? 'bg-[#F5F7FA] text-slate-300 cursor-not-allowed' : 'bg-[#F5F7FA] hover:bg-slate-200/80 text-[#1D1D1F] cursor-pointer'}">
                Next ›
            </button>
        `;

        document.getElementById('mentor-pagination-buttons').innerHTML = btnsHtml;
    } else {
        paginationWrapper.classList.add('hidden');
    }
}

function openEditCourseForm(courseId) {
    const c = mentoredCourses.find(item => String(item.id) === String(courseId));
    if (!c) return;

    const idEl = document.getElementById('form-course-id');
    const titleEl = document.getElementById('form-course-title');
    const catEl = document.getElementById('form-course-category');
    const levelEl = document.getElementById('form-course-level');
    const descEl = document.getElementById('form-course-description');

    if (idEl) idEl.value = c.id;
    if (titleEl) titleEl.value = c.title || '';
    if (catEl) {
        const targetCat = c.category_id || c.category?.id;
        if (targetCat) {
            catEl.value = targetCat;
        } else if (catEl.options.length > 0) {
            catEl.selectedIndex = 0;
        }
    }
    if (levelEl) levelEl.value = (c.level || 'beginner').toLowerCase();
    if (descEl) descEl.value = c.description || '';

    // Reset input file & tampilkan preview thumbnail yang sudah ada
    const fileInput = document.getElementById('form-course-thumbnail');
    if (fileInput) fileInput.value = '';
    const preview = document.getElementById('form-course-thumbnail-preview');
    const placeholder = document.getElementById('form-course-thumbnail-placeholder');
    if (preview && placeholder) {
        if (c.thumbnail) {
            preview.src = c.thumbnail;
            preview.classList.remove('hidden');
            placeholder.classList.add('hidden');
        } else {
            preview.src = '';
            preview.classList.add('hidden');
            placeholder.classList.remove('hidden');
        }
    }

    const headingEl = document.getElementById('course-form-heading');
    const badgeEl = document.getElementById('course-form-badge');
    const btnEl = document.getElementById('btn-submit-full-course');
    const topbarEl = document.getElementById('topbar-title');

    if (headingEl) headingEl.textContent = 'Edit Informasi Kelas';
    if (badgeEl) badgeEl.textContent = 'Mode: Edit Kelas';
    if (btnEl) btnEl.textContent = 'Simpan Perubahan';

    switchMentorTab('course-form');
    if (topbarEl) topbarEl.textContent = 'Edit Kelas';
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

async function submitFullCourseForm(e) {
    e.preventDefault();
    const editId = document.getElementById('form-course-id')?.value || '';
    const btn = document.getElementById('btn-submit-full-course');
    const originalText = btn ? btn.textContent : 'Simpan';

    if (btn) {
        btn.disabled = true;
        btn.textContent = 'Menyimpan...';
    }

    try {
        const formData = new FormData();
        formData.append('title', document.getElementById('form-course-title')?.value || '');
        formData.append('category_id', document.getElementById('form-course-category')?.value || '');
        formData.append('level', document.getElementById('form-course-level')?.value || 'beginner');
        formData.append('description', document.getElementById('form-course-description')?.value || '');

        const fileInput = document.getElementById('form-course-thumbnail');
        if (fileInput && fileInput.files[0]) {
            formData.append('thumbnail', fileInput.files[0]);
        }

        if (editId) {
            formData.append('_method', 'PUT');
        }

        const res = await apiFetch(editId ? `/courses/${editId}` : '/courses', {
            method: 'POST',
            body: formData,
        });
        const json = await res.json();

        if (res.ok) {
            showToast(editId ? 'Perubahan kelas berhasil disimpan!' : 'Kelas baru berhasil dibuat!');
            await loadMentorData();
            switchMentorTab('courses');
        } else {
            showToast(json.message || 'Gagal menyimpan kelas.', 'error');
        }
    } catch (err) {
        console.error(err);
        showToast('Terjadi kesalahan saat menyimpan kelas.', 'error');
    } finally {
        if (btn) {
            btn.disabled = false;
            btn.textContent = originalText;
        }
    }
}

async function deleteCourse(courseId) {
    if (!confirm('Yakin ingin menghapus kelas ini beserta seluruh materinya?')) return;
    const res = await apiFetch(`/courses/${courseId}`, { method: 'DELETE' });
    if (res.ok) {
        showToast('Kelas berhasil dihapus.');
        loadMentorData();
    } else {
        showToast('Gagal menghapus kelas.', 'error');
    }
}
</script>
@endpush