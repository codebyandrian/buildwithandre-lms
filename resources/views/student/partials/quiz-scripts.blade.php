<script>
    const COURSE_ID = @json($courseId);
    let totalQuizQuestions = 0;

    function getToken() {
        return localStorage.getItem('bwa_token')
            || localStorage.getItem('token')
            || localStorage.getItem('auth_token')
            || '';
    }

    async function quizFetch(url, options = {}) {
        const token = getToken();
        const res = await fetch(url, {
            ...options,
            headers: {
                'Accept': 'application/json',
                ...(options.body ? { 'Content-Type': 'application/json' } : {}),
                ...(token ? { 'Authorization': `Bearer ${token}` } : {}),
                ...(options.headers || {})
            }
        });
        const json = await res.json();
        if (!res.ok) throw new Error(json.message || 'Gagal memproses permintaan.');
        return json;
    }

    function scrollToQuestion(questionId) {
        const el = document.getElementById(`question-card-${questionId}`);
        if (el) {
            el.scrollIntoView({ behavior: 'smooth', block: 'center' });
            el.classList.add('ring-2', 'ring-[#0071E3]/40');
            setTimeout(() => el.classList.remove('ring-2', 'ring-[#0071E3]/40'), 900);
        }
    }

    function updateNavStatus() {
        const answeredInputs = document.querySelectorAll('#quiz-form input[type="radio"]:checked');
        const answeredIds = new Set(Array.from(answeredInputs).map(input => input.name.replace('q_', '')));

        const countEl = document.getElementById('nav-answered-count');
        if (countEl) {
            countEl.textContent = `${answeredIds.size}/${totalQuizQuestions} terjawab`;
        }

        document.querySelectorAll('[data-nav-qid]').forEach(btn => {
            const qid = btn.getAttribute('data-nav-qid');
            if (answeredIds.has(qid)) {
                btn.className = 'h-10 rounded-xl text-xs font-bold bg-[#0071E3] text-white shadow-sm shadow-[#0071E3]/25 transition cursor-pointer hover:bg-[#005BB5]';
            } else {
                btn.className = 'h-10 rounded-xl text-xs font-bold bg-slate-100 text-[#1D1D1F] border border-slate-200 hover:bg-slate-200/80 transition cursor-pointer';
            }
        });
    }

    async function loadQuiz() {
        try {
            const res = await quizFetch(`/api/courses/${COURSE_ID}/quiz`);
            const quiz = res.data;
            totalQuizQuestions = quiz.questions.length;

            document.getElementById('quiz-title').textContent = quiz.title;
            document.getElementById('quiz-meta').textContent =
                `Jumlah soal: ${quiz.questions.length} • Nilai minimum kelulusan: ${quiz.passing_score}`;

            const container = document.getElementById('questions-container');
            if (!quiz.questions.length) {
                container.innerHTML = `<div class="bg-white rounded-[24px] p-6 border border-slate-200/70 text-center text-sm text-[#86868B]">Belum ada soal untuk ujian ini.</div>`;
                return;
            }

            // Render daftar kartu soal
            container.innerHTML = quiz.questions.map((q, idx) => `
                <div id="question-card-${q.id}" class="bg-white rounded-[24px] p-6 border border-slate-200/70 shadow-sm space-y-4 transition-all duration-300">
                    <p class="font-semibold text-sm leading-relaxed">
                        <span class="text-[#0071E3] mr-1">${idx + 1}.</span> ${q.question}
                    </p>
                    <div class="space-y-2">
                        ${(q.options || []).map((opt) => `
                            <label class="flex items-center gap-3 px-4 py-3 rounded-2xl bg-[#F5F7FA] hover:bg-slate-200/60 transition cursor-pointer text-sm">
                                <input type="radio" name="q_${q.id}" value="${opt.replace(/"/g, '"')}" required onchange="updateNavStatus()" class="accent-[#0071E3] w-4 h-4 shrink-0">
                                <span>${opt}</span>
                            </label>
                        `).join('')}
                    </div>
                </div>
            `).join('');

            // Render grid tombol nomor soal di panel kanan (Navigasi Soal)
            const navGrid = document.getElementById('question-nav-grid');
            if (navGrid) {
                navGrid.innerHTML = quiz.questions.map((q, idx) => `
                    <button type="button" data-nav-qid="${q.id}" onclick="scrollToQuestion(${q.id})"
                        class="h-10 rounded-xl text-xs font-bold bg-slate-100 text-[#1D1D1F] border border-slate-200 hover:bg-slate-200/80 transition cursor-pointer">
                        ${idx + 1}
                    </button>
                `).join('');
            }

            const navSidebar = document.getElementById('nav-sidebar');
            if (navSidebar) navSidebar.classList.remove('hidden');

            const submitWrapper = document.getElementById('submit-wrapper');
            if (submitWrapper) submitWrapper.classList.remove('hidden');

            updateNavStatus();
            loadAttempts();
        } catch (err) {
            document.getElementById('quiz-title').textContent = 'Ujian Belum Tersedia';
            document.getElementById('questions-container').innerHTML =
                `<div class="bg-white rounded-[24px] p-6 border border-slate-200/70 text-center text-sm text-[#86868B]">${err.message}</div>`;
        }
    }

    async function loadAttempts() {
        try {
            const res = await quizFetch(`/api/courses/${COURSE_ID}/quiz/attempts`);
            const list = document.getElementById('attempts-list');
            const items = res.data || [];

            if (!items.length) {
                list.innerHTML = '<p class="py-3 text-xs text-[#86868B]">Belum ada riwayat percobaan.</p>';
                return;
            }

            list.innerHTML = items.map(a => {
                const date = a.created_at
                    ? new Date(a.created_at).toLocaleString('id-ID', { day: 'numeric', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit' })
                    : '-';
                return `
                    <div class="py-3 flex items-center justify-between gap-4">
                        <div>
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase ${
                                a.is_passed ? 'bg-emerald-50 text-emerald-700' : 'bg-red-50 text-red-600'
                            }">
                                ${a.is_passed ? 'Lulus' : 'Belum Lulus'}
                            </span>
                            <p class="text-xs text-[#86868B] mt-1">${date}</p>
                        </div>
                        <p class="text-lg font-extrabold">${a.score}</p>
                    </div>
                `;
            }).join('');
        } catch (_) {}
    }

    async function submitQuiz(e) {
        e.preventDefault();
        const btnMobile = document.getElementById('btn-submit-quiz');
        const btnSidebar = document.getElementById('btn-submit-quiz-sidebar');
        const btns = [btnMobile, btnSidebar].filter(Boolean);

        btns.forEach(b => {
            b.disabled = true;
            b.textContent = 'Menilai...';
        });

        const answers = {};
        document.querySelectorAll('#quiz-form input[type="radio"]:checked').forEach(input => {
            const qId = input.name.replace('q_', '');
            answers[qId] = input.value;
        });

        try {
            const res = await quizFetch(`/api/courses/${COURSE_ID}/quiz/submit`, {
                method: 'POST',
                body: JSON.stringify({ answers })
            });

            const d = res.data;
            const box = document.getElementById('result-box');
            box.classList.remove('hidden', 'bg-emerald-50/70', 'border-emerald-200', 'bg-red-50/70', 'border-red-200');
            box.classList.add(
                d.is_passed ? 'bg-emerald-50/70' : 'bg-red-50/70',
                d.is_passed ? 'border-emerald-200' : 'border-red-200'
            );

            const badge = document.getElementById('result-badge');
            badge.textContent = d.is_passed ? 'Lulus' : 'Belum Lulus';
            badge.className = `inline-block px-3 py-1 rounded-full text-[11px] font-bold uppercase ${
                d.is_passed ? 'bg-emerald-600 text-white' : 'bg-red-600 text-white'
            }`;

            document.getElementById('result-message').textContent = res.message;
            document.getElementById('result-detail').textContent =
                `Benar ${d.correct_count} dari ${d.total_questions} soal (Minimum kelulusan: ${d.passing_score}).`;
            document.getElementById('result-score').textContent = d.score;

            box.scrollIntoView({ behavior: 'smooth', block: 'center' });
            loadAttempts();
        } catch (err) {
            alert(err.message);
        } finally {
            btns.forEach(b => {
                b.disabled = false;
                b.textContent = 'Kirim Jawaban & Lihat Nilai';
            });
        }
    }

    document.addEventListener('DOMContentLoaded', loadQuiz);
</script>