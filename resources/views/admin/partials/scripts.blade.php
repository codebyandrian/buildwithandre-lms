<script>
    // State Pagination
    let allCoursesData = [];
    let recentPage = 1;
    const RECENT_PER_PAGE = 5;
    let coursesPage = 1;
    const COURSES_PER_PAGE = 6;
    let allStudentsData = [];
    let studentsPage = 1;
    const STUDENTS_PER_PAGE = 6;

    function getSanctumToken() {
        let token = localStorage.getItem('bwa_token')
            || localStorage.getItem('token')
            || localStorage.getItem('auth_token')
            || localStorage.getItem('access_token')
            || '';

        if (!token) {
            for (let i = 0; i < localStorage.length; i++) {
                const val = localStorage.getItem(localStorage.key(i));
                if (val && /^\d+\|[A-Za-z0-9]+$/.test(val)) {
                    token = val;
                    break;
                }
            }
        }
        return token;
    }

    function fillAdminProfile() {
        try {
            const raw = localStorage.getItem('bwa_user');
            if (!raw) return;
            const user = JSON.parse(raw);
            if (user.name) document.getElementById('admin-name').textContent = user.name;
            if (user.email) document.getElementById('admin-email').textContent = user.email;
        } catch (_) {}
    }

    async function adminLogout() {
        try {
            await adminFetch('/api/auth/logout', { method: 'POST' });
        } catch (_) {}
        localStorage.removeItem('bwa_token');
        localStorage.removeItem('bwa_user');
        window.location.href = '/login';
    }

    async function adminFetch(url, options = {}) {
        const token = getSanctumToken();
        const headers = {
            'Accept': 'application/json',
            ...(options.body ? { 'Content-Type': 'application/json' } : {}),
            ...(token ? { 'Authorization': `Bearer ${token}` } : {}),
            ...(options.headers || {})
        };
        const res = await fetch(url, { ...options, headers });
        const json = await res.json();
        if (!res.ok) throw new Error(json.message || 'Terjadi kesalahan pada server.');
        return json;
    }

    function switchAdminTab(tab) {
        document.querySelectorAll('.admin-tab').forEach(el => el.classList.add('hidden'));
        document.getElementById(`tab-${tab}`).classList.remove('hidden');

        const titles = {
            overview: 'Ringkasan Platform',
            categories: 'Kategori Kelas',
            courses: 'Semua Kelas',
            students: 'Daftar Student'
        };
        document.getElementById('topbar-title').textContent = titles[tab] || 'Admin Panel';

        document.querySelectorAll('.admin-nav-btn').forEach(btn => {
            if (btn.dataset.tab === tab) {
                btn.className = 'admin-nav-btn w-full flex items-center gap-3 px-3.5 py-2.5 rounded-2xl text-sm font-semibold transition bg-[#0071E3] text-white shadow-sm shadow-[#0071E3]/25 cursor-pointer';
            } else {
                btn.className = 'admin-nav-btn w-full flex items-center gap-3 px-3.5 py-2.5 rounded-2xl text-sm font-semibold transition text-[#6E6E73] hover:bg-[#F5F7FA] hover:text-[#1D1D1F] cursor-pointer';
            }
        });
    }

    async function loadAdminData() {
        try {
            const [dash, cats, courses, students] = await Promise.all([
                adminFetch('/api/admin/dashboard'),
                adminFetch('/api/admin/categories'),
                adminFetch('/api/admin/courses'),
                adminFetch('/api/admin/students'),
            ]);

            const d = dash.data;
            document.getElementById('stat-users').textContent = d.total_users;
            document.getElementById('stat-users-detail').textContent = `${d.total_students} Student • ${d.total_mentors} Mentor`;
            document.getElementById('stat-courses').textContent = d.total_courses;
            document.getElementById('stat-categories').textContent = `${d.total_categories} Kategori Terdaftar`;
            document.getElementById('stat-enrollments').textContent = d.total_enrollments;
            document.getElementById('stat-certificates').textContent = d.total_certificates;

            allCoursesData = courses.data || [];
            allStudentsData = students.data || [];

            renderCategories(cats.data || []);
            renderCourses(coursesPage);
            renderRecentCourses(recentPage);
            renderStudents(studentsPage);
        } catch (err) {
            alert(err.message + ' Pastikan kamu sudah login sebagai akun Admin.');
        }
    }

    function renderPaginationControls(containerId, currentPage, totalItems, perPage, onPageChangeFn, label = 'kelas') {
        const container = document.getElementById(containerId);
        if (!container) return;

        const totalPages = Math.ceil(totalItems / perPage);
        const start = (currentPage - 1) * perPage + 1;
        const end = Math.min(currentPage * perPage, totalItems);

        if (totalPages <= 1) {
            container.innerHTML = `<span class="text-xs text-[#6E6E73]">Menampilkan ${totalItems} ${label}</span><div></div>`;
            return;
        }

        let pageButtons = '';
        for (let i = 1; i <= totalPages; i++) {
            const isActive = i === currentPage;
            pageButtons += `
                <button onclick="${onPageChangeFn}(${i})"
                    class="w-8 h-8 rounded-full text-xs font-bold flex items-center justify-center transition ${
                        isActive
                            ? 'bg-[#0071E3] text-white shadow-sm shadow-[#0071E3]/25'
                            : 'bg-[#F5F7FA] text-[#1D1D1F] hover:bg-slate-200/80 cursor-pointer'
                    }">
                    ${i}
                </button>
            `;
        }

        container.innerHTML = `
            <span class="text-xs text-[#6E6E73]">Menampilkan ${start}–${end} dari ${totalItems} ${label}</span>
            <div class="flex items-center gap-1.5">
                <button ${currentPage === 1 ? 'disabled' : ''} onclick="${onPageChangeFn}(${currentPage - 1})"
                    class="px-3.5 h-8 rounded-full bg-[#F5F7FA] text-xs font-semibold transition ${
                        currentPage === 1
                            ? 'text-slate-300 cursor-not-allowed'
                            : 'text-[#1D1D1F] hover:bg-slate-200/80 cursor-pointer'
                    }">
                    ‹ Prev
                </button>
                ${pageButtons}
                <button ${currentPage === totalPages ? 'disabled' : ''} onclick="${onPageChangeFn}(${currentPage + 1})"
                    class="px-3.5 h-8 rounded-full bg-[#F5F7FA] text-xs font-semibold transition ${
                        currentPage === totalPages
                            ? 'text-slate-300 cursor-not-allowed'
                            : 'text-[#1D1D1F] hover:bg-slate-200/80 cursor-pointer'
                    }">
                    Next ›
                </button>
            </div>
        `;
    }

    function changeRecentPage(page) {
        recentPage = page;
        renderRecentCourses(page);
    }

    function changeCoursesPage(page) {
        coursesPage = page;
        renderCourses(page);
    }

    function changeStudentsPage(page) {
        studentsPage = page;
        renderStudents(page);
    }

    function renderRecentCourses(page = 1) {
        const container = document.getElementById('overview-recent-courses');
        const paginationContainer = document.getElementById('overview-recent-pagination');
        if (!allCoursesData.length) {
            container.innerHTML = '<p class="py-6 text-center text-xs text-[#86868B]">Belum ada kelas yang terdaftar.</p>';
            if (paginationContainer) paginationContainer.innerHTML = '';
            return;
        }

        const totalPages = Math.ceil(allCoursesData.length / RECENT_PER_PAGE);
        if (page > totalPages) recentPage = page = totalPages;

        const slice = allCoursesData.slice((page - 1) * RECENT_PER_PAGE, page * RECENT_PER_PAGE);
        container.innerHTML = slice.map(c => `
            <div class="py-3.5 flex items-center justify-between gap-4">
                <div class="min-w-0">
                    <p class="font-semibold text-[#1D1D1F] truncate">${c.title}</p>
                    <p class="text-xs text-[#86868B] mt-0.5">${c.mentor ? c.mentor.name : '-'} • ${c.category ? c.category.name : '-'}</p>
                </div>
                <span class="shrink-0 px-3 py-1 rounded-full bg-[#F5F7FA] text-[10px] font-bold uppercase text-[#6E6E73]">
                    ${c.level}
                </span>
            </div>
        `).join('');

        renderPaginationControls('overview-recent-pagination', page, allCoursesData.length, RECENT_PER_PAGE, 'changeRecentPage', 'kelas');
    }

    function renderCategories(items) {
        const tbody = document.getElementById('categories-table-body');
        if (!items.length) {
            tbody.innerHTML = '<tr><td colspan="4" class="py-6 text-center text-[#86868B]">Belum ada kategori.</td></tr>';
            return;
        }
        tbody.innerHTML = items.map(c => `
            <tr>
                <td class="py-3.5 pr-4 font-semibold">${c.name}</td>
                <td class="py-3.5 pr-4 text-[#86868B]">${c.slug}</td>
                <td class="py-3.5 pr-4">${c.courses_count ?? 0} Kelas</td>
                <td class="py-3.5 text-right space-x-2">
                    <button onclick="editCategory(${c.id}, '${c.name.replace(/'/g, "\\'")}')" class="px-3.5 py-1.5 rounded-full bg-[#F5F7FA] hover:bg-slate-200 text-xs font-semibold cursor-pointer">Edit</button>
                    <button onclick="deleteCategory(${c.id})" class="px-3.5 py-1.5 rounded-full bg-red-50 hover:bg-red-100 text-red-600 text-xs font-semibold cursor-pointer">Hapus</button>
                </td>
            </tr>
        `).join('');
    }

    function renderCourses(page = 1) {
        const tbody = document.getElementById('courses-table-body');
        const paginationContainer = document.getElementById('courses-pagination');
        if (!allCoursesData.length) {
            tbody.innerHTML = '<tr><td colspan="6" class="py-6 text-center text-[#86868B]">Belum ada kelas.</td></tr>';
            if (paginationContainer) paginationContainer.innerHTML = '';
            return;
        }

        const totalPages = Math.ceil(allCoursesData.length / COURSES_PER_PAGE);
        if (page > totalPages) coursesPage = page = totalPages;

        const slice = allCoursesData.slice((page - 1) * COURSES_PER_PAGE, page * COURSES_PER_PAGE);
        tbody.innerHTML = slice.map(c => `
            <tr>
                <td class="py-3.5 pr-4 font-semibold">${c.title}</td>
                <td class="py-3.5 pr-4 text-[#6E6E73]">${c.mentor ? c.mentor.name : '-'}</td>
                <td class="py-3.5 pr-4 text-[#6E6E73]">${c.category ? c.category.name : '-'}</td>
                <td class="py-3.5 pr-4 uppercase text-xs font-semibold">${c.level}</td>
                <td class="py-3.5 pr-4">${c.sections_count ?? 0}</td>
                <td class="py-3.5 text-right">
                    <button onclick="deleteCourse(${c.id})" class="px-3.5 py-1.5 rounded-full bg-red-50 hover:bg-red-100 text-red-600 text-xs font-semibold cursor-pointer">Hapus</button>
                </td>
            </tr>
        `).join('');

        renderPaginationControls('courses-pagination', page, allCoursesData.length, COURSES_PER_PAGE, 'changeCoursesPage', 'kelas');
    }

    function renderStudents(page = 1) {
        const tbody = document.getElementById('students-table-body');
        const paginationContainer = document.getElementById('students-pagination');
        if (!tbody) return;
        if (!allStudentsData.length) {
            tbody.innerHTML = '<tr><td colspan="4" class="py-6 text-center text-[#86868B]">Belum ada student terdaftar.</td></tr>';
            if (paginationContainer) paginationContainer.innerHTML = '';
            return;
        }

        const totalPages = Math.ceil(allStudentsData.length / STUDENTS_PER_PAGE);
        if (page > totalPages) studentsPage = page = totalPages;

        const slice = allStudentsData.slice((page - 1) * STUDENTS_PER_PAGE, page * STUDENTS_PER_PAGE);
        tbody.innerHTML = slice.map(s => {
            const joined = s.created_at
                ? new Date(s.created_at).toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' })
                : '-';
            return `
                <tr>
                    <td class="py-3.5 pr-4 font-semibold">${s.name}</td>
                    <td class="py-3.5 pr-4 text-[#6E6E73]">${s.email}</td>
                    <td class="py-3.5 pr-4">
                        <span class="px-2.5 py-1 rounded-full bg-[#0071E3]/10 text-[#0071E3] text-xs font-semibold">
                            ${s.enrollments_count ?? 0} Kelas
                        </span>
                    </td>
                    <td class="py-3.5 text-right text-xs text-[#86868B]">${joined}</td>
                </tr>
            `;
        }).join('');

        renderPaginationControls('students-pagination', page, allStudentsData.length, STUDENTS_PER_PAGE, 'changeStudentsPage', 'student');
    }

    function focusCategoryForm() {
        switchAdminTab('categories');
        const input = document.getElementById('cat-name');
        if (input) {
            input.scrollIntoView({ behavior: 'smooth', block: 'center' });
            setTimeout(() => input.focus(), 150);
        }
    }

    function editCategory(id, name) {
        document.getElementById('cat-id').value = id;
        const input = document.getElementById('cat-name');
        input.value = name;
        document.getElementById('btn-save-cat').textContent = 'Update';
        input.scrollIntoView({ behavior: 'smooth', block: 'center' });
        setTimeout(() => input.focus(), 150);
    }

    function resetCategoryForm() {
        document.getElementById('cat-id').value = '';
        document.getElementById('cat-name').value = '';
        document.getElementById('btn-save-cat').textContent = 'Simpan';
    }

    async function submitCategory(e) {
        e.preventDefault();
        const id = document.getElementById('cat-id').value;
        const name = document.getElementById('cat-name').value.trim();
        try {
            if (id) {
                await adminFetch(`/api/admin/categories/${id}`, {
                    method: 'PUT',
                    body: JSON.stringify({ name })
                });
            } else {
                await adminFetch('/api/admin/categories', {
                    method: 'POST',
                    body: JSON.stringify({ name })
                });
            }
            resetCategoryForm();
            loadAdminData();
        } catch (err) {
            alert(err.message);
        }
    }

    async function deleteCategory(id) {
        if (!confirm('Hapus kategori ini?')) return;
        try {
            await adminFetch(`/api/admin/categories/${id}`, { method: 'DELETE' });
            loadAdminData();
        } catch (err) {
            alert(err.message);
        }
    }

    async function deleteCourse(id) {
        if (!confirm('Hapus kelas ini secara permanen?')) return;
        try {
            await adminFetch(`/api/admin/courses/${id}`, { method: 'DELETE' });
            loadAdminData();
        } catch (err) {
            alert(err.message);
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        fillAdminProfile();
        loadAdminData();
    });

    function toggleAdminSidebar() {
        const sidebar = document.getElementById('admin-sidebar');
        const overlay = document.getElementById('sidebar-overlay');
        if (!sidebar || !overlay) return;
        sidebar.classList.toggle('-translate-x-full');
        overlay.classList.toggle('hidden');
    }

    function closeAdminSidebarOnMobile() {
        if (window.innerWidth < 1024) {
            const sidebar = document.getElementById('admin-sidebar');
            const overlay = document.getElementById('sidebar-overlay');
            if (sidebar) sidebar.classList.add('-translate-x-full');
            if (overlay) overlay.classList.add('hidden');
        }
    }
</script>