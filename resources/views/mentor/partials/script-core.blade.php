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
            const idEl = document.getElementById('form-course-id');
            const titleEl = document.getElementById('form-course-title');
            const catEl = document.getElementById('form-course-category');
            const levelEl = document.getElementById('form-course-level');
            const descEl = document.getElementById('form-course-description');

            if (idEl) idEl.value = '';
            if (titleEl) titleEl.value = '';
            if (catEl && catEl.options.length > 0) catEl.selectedIndex = 0;
            if (levelEl) levelEl.value = 'beginner';
            if (descEl) descEl.value = '';

            // Reset input file & preview thumbnail
            const fileInput = document.getElementById('form-course-thumbnail');
            if (fileInput) fileInput.value = '';
            const preview = document.getElementById('form-course-thumbnail-preview');
            const placeholder = document.getElementById('form-course-thumbnail-placeholder');
            if (preview && placeholder) {
                preview.src = '';
                preview.classList.add('hidden');
                placeholder.classList.remove('hidden');
            }

            const headingEl = document.getElementById('course-form-heading');
            const badgeEl = document.getElementById('course-form-badge');
            const btnEl = document.getElementById('btn-submit-full-course');
            const topbarEl = document.getElementById('topbar-title');

            if (headingEl) headingEl.textContent = 'Buat Kelas Baru';
            if (badgeEl) badgeEl.textContent = 'Mode: Buat Kelas Baru';
            if (btnEl) btnEl.textContent = 'Simpan Kelas';

            switchMentorTab('course-form');
            if (topbarEl) topbarEl.textContent = 'Buat Kelas Baru';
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
            if (typeof populateQuizCourseDropdown === 'function') populateQuizCourseDropdown();
        }

        document.addEventListener('DOMContentLoaded', loadMentorData);

        function populateQuizCourseDropdown() {
            const select = document.getElementById('quiz-csv-course-id');
            if (!select) return;

            if (!mentoredCourses.length) {
                select.innerHTML = '<option value="">Belum ada kelas</option>';
                return;
            }

            select.innerHTML = mentoredCourses.map(c =>
                `<option value="${c.id}">${c.title} (ID: ${c.id})</option>`
            ).join('');
        }

        function downloadSampleLessonCsv() {
            const csvContent = [
                'title,video_url,content,duration_minutes,order_index',
                '"Pengenalan REST API",https://www.youtube.com/watch?v=244b8-Yf-I8,"Materi dasar arsitektur REST API dan metode HTTP.",15,1',
                '"Autentikasi Laravel Sanctum",,"Pembahasan penerbitan Bearer Token dan middleware auth.",20,2',
                '"Optimasi Query Eloquent",,"Pencegahan N+1 query menggunakan eager loading with().",18,3'
            ].join('\n');

            const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = 'template_materi_buildwithandre.csv';
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
            URL.revokeObjectURL(url);
        }

        async function submitLessonCsvImport(event) {
            event.preventDefault();

            const sectionId = document.getElementById('lesson-section-id').value;
            const fileInput = document.getElementById('lesson-csv-file');
            const btn = document.getElementById('btn-submit-csv-lesson');

            if (!sectionId) {
                alert('Section ID tidak ditemukan. Buka form dari salah satu bab di Kurikulum.');
                return;
            }

            if (!fileInput.files.length) {
                alert('Pilih file CSV terlebih dahulu.');
                return;
            }

            const formData = new FormData();
            formData.append('file', fileInput.files[0]);

            const originalText = btn.innerText;
            btn.disabled = true;
            btn.innerText = 'Mengimpor...';

            try {
                let token = localStorage.getItem('token')
                    || localStorage.getItem('auth_token')
                    || localStorage.getItem('access_token')
                    || localStorage.getItem('bwa_token')
                    || '';

                // Kalau nama key di localStorage berbeda, cari otomatis yang formatnya token Sanctum (angka|hash)
                if (!token) {
                    for (let i = 0; i < localStorage.length; i++) {
                        const val = localStorage.getItem(localStorage.key(i));
                        if (val && /^\d+\|[A-Za-z0-9]+$/.test(val)) {
                            token = val;
                            break;
                        }
                    }
                }
                const response = await fetch(`/api/sections/${sectionId}/lessons/import-csv`, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        ...(token ? { 'Authorization': `Bearer ${token}` } : {})
                    },
                    body: formData
                });

                const result = await response.json();

                if (!response.ok) {
                    throw new Error(result.message || 'Gagal mengimpor file CSV.');
                }

                if (typeof showToast === 'function') {
                    showToast(result.message || 'Materi berhasil diimpor dari CSV.', 'success');
                } else {
                    alert(result.message || 'Materi berhasil diimpor dari CSV.');
                }

                document.getElementById('csv-lesson-import-form').reset();

                if (typeof loadMentorData === 'function') {
                    await loadMentorData();
                }
                switchMentorTab('curriculum');
            } catch (error) {
                if (typeof showToast === 'function') {
                    showToast(error.message, 'error');
                } else {
                    alert(error.message);
                }
            } finally {
                btn.disabled = false;
                btn.innerText = originalText;
            }
        }

        // =====================================================
        // 2. IMPORT CSV SOAL UJIAN (QUIZ)
        // =====================================================
        function downloadSampleQuizCsv() {
            const csvContent = [
                'question,option_a,option_b,option_c,option_d,correct_answer',
                'Framework PHP apa yang digunakan pada proyek BuildWithAndre?,Laravel,CodeIgniter,Symfony,Yii2,A',
                'Paket Laravel apa yang digunakan untuk autentikasi API berbasis token?,Laravel Breeze,Laravel Sanctum,Laravel Mix,Laravel Scout,B',
                'Status HTTP apa yang dikembalikan jika endpoint privat diakses tanpa token?,200 OK,404 Not Found,401 Unauthorized,500 Server Error,C',
                'Fitur apa yang digunakan untuk membatasi jumlah request API dalam waktu singkat?,Caching,Pagination,Migration,Throttling,D',
                'Perintah Artisan apa yang digunakan untuk menjalankan unit testing di Laravel?,php artisan migrate,php artisan test,php artisan serve,php artisan seed,B'
            ].join('\n');

            const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = 'template_soal_ujian.csv';
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
            URL.revokeObjectURL(url);
        }

        async function submitQuizCsvImport(event) {
            event.preventDefault();

            const courseId = document.getElementById('quiz-csv-course-id').value;
            const passingScore = document.getElementById('quiz-csv-passing-score').value || 70;
            const fileInput = document.getElementById('quiz-csv-file');
            const btn = document.getElementById('btn-submit-csv-quiz');

            if (!fileInput.files.length) {
                alert('Pilih file CSV terlebih dahulu.');
                return;
            }

            const formData = new FormData();
            formData.append('file', fileInput.files[0]);
            formData.append('passing_score', passingScore);

            const originalText = btn.innerText;
            btn.disabled = true;
            btn.innerText = 'Mengimpor...';

            try {
                let token = localStorage.getItem('token')
                    || localStorage.getItem('auth_token')
                    || localStorage.getItem('access_token')
                    || localStorage.getItem('bwa_token')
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

                const response = await fetch(`/api/mentor/courses/${courseId}/quiz/import-csv`, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        ...(token ? { 'Authorization': `Bearer ${token}` } : {})
                    },
                    body: formData
                });

                const result = await response.json();

                if (!response.ok) {
                    throw new Error(result.message || 'Gagal mengimpor soal CSV.');
                }

                if (typeof showToast === 'function') {
                    showToast(result.message || 'Soal ujian berhasil diimpor.', 'success');
                } else {
                    alert(result.message || 'Soal ujian berhasil diimpor.');
                }

                document.getElementById('csv-quiz-import-form').reset();
                document.getElementById('quiz-csv-course-id').value = courseId;
                document.getElementById('quiz-csv-passing-score').value = passingScore;
            } catch (error) {
                if (typeof showToast === 'function') {
                    showToast(error.message, 'error');
                } else {
                    alert(error.message);
                }
            } finally {
                btn.disabled = false;
                btn.innerText = originalText;
            }
        }
    </script>
@endpush