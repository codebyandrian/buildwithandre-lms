@push('scripts')
<script>
function populateStudentsDropdown() {
    const selectEl = document.getElementById('students-course-select');
    if (!selectEl) return;
    const prev = selectEl.value;
    selectEl.innerHTML = mentoredCourses.map(c => `<option value="${c.id}">${c.title}</option>`).join('');
    if (prev && mentoredCourses.some(c => String(c.id) === String(prev))) {
        selectEl.value = prev;
    }
    loadCourseStudents();
}

async function loadCourseStudents() {
    const selectEl = document.getElementById('students-course-select');
    const courseId = selectEl?.value;
    const container = document.getElementById('students-list-container');

    if (!courseId) {
        container.innerHTML = '<div class="py-8 text-center text-xs text-[#86868B]">Belum ada kelas yang dipilih.</div>';
        return;
    }

    container.innerHTML = '<div class="py-8 text-center text-xs text-[#86868B]">Memuat data peserta...</div>';

    const res = await apiFetch(`/mentor/courses/${courseId}/students`);
    if (!res.ok) {
        container.innerHTML = '<div class="py-8 text-center text-xs text-[#FF3B30]">Gagal memuat daftar peserta.</div>';
        return;
    }

    const json = await res.json();
    const data = json.data;

    document.getElementById('stat-students-total').textContent = data.total_students;
    document.getElementById('stat-students-progress').textContent = data.in_progress_students;
    document.getElementById('stat-students-completed').textContent = data.completed_students;
    document.getElementById('students-count-badge').textContent = `${data.total_students} Student`;

    if (!data.students.length) {
        container.innerHTML = '<div class="py-10 text-center text-xs text-[#86868B]">Belum ada student yang mendaftar di kelas ini.</div>';
        return;
    }

    container.innerHTML = data.students.map(s => `
        <div class="py-4 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="min-w-0">
                <div class="flex items-center gap-2.5">
                    <p class="font-bold text-sm text-[#1D1D1F] truncate">${s.name}</p>
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold ${
                        s.is_completed
                            ? 'bg-[#34C759]/15 text-[#248A3D]'
                            : 'bg-[#0071E3]/10 text-[#0071E3]'
                    }">
                        ${s.is_completed ? 'Selesai ✓' : 'Belajar'}
                    </span>
                </div>
                <p class="text-xs text-[#86868B] mt-0.5">${s.email} • Daftar ${s.enrolled_at || '-'}</p>
                ${s.certificate_code ? `<p class="text-[11px] font-mono text-[#248A3D] mt-1">Sertifikat: ${s.certificate_code}</p>` : ''}
            </div>

            <div class="w-full md:w-56 shrink-0">
                <div class="flex justify-between text-[11px] font-semibold mb-1.5">
                    <span class="text-[#6E6E73]">${s.completed_lessons}/${s.total_lessons} materi</span>
                    <span class="${s.is_completed ? 'text-[#248A3D]' : 'text-[#0071E3]'}">${s.percentage}%</span>
                </div>
                <div class="w-full bg-[#F5F7FA] h-2 rounded-full overflow-hidden">
                    <div class="${s.is_completed ? 'bg-[#34C759]' : 'bg-[#0071E3]'} h-2 rounded-full transition-all duration-500" style="width: ${s.percentage}%"></div>
                </div>
            </div>
        </div>
    `).join('');
}
</script>
@endpush