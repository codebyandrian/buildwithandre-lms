@extends('layouts.mentor')
@section('title', 'Review Project — Mentor Studio BuildWithAndre')

@section('content')
<div class="bg-[#F5F7FA] min-h-screen pb-16">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 pt-10">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-6">
            <div>
                <span class="inline-flex items-center px-3 py-1 rounded-full bg-[#0071E3]/10 text-[#0071E3] text-[11px] font-bold uppercase tracking-wider">
                    Mentor Studio
                </span>
                <h1 class="text-2xl sm:text-3xl font-bold text-[#1D1D1F] tracking-tight mt-2">
                    Review Project Student
                </h1>
                <p class="text-xs sm:text-sm text-[#6E6E73] mt-1">
                    Periksa tautan project GitHub, Figma, atau Drive yang dikirim student dan berikan feedback.
                </p>
            </div>
            <a href="/mentor" class="shrink-0 inline-flex items-center gap-1.5 px-5 py-2.5 rounded-full bg-white border border-slate-200 hover:bg-slate-50 text-[#1D1D1F] text-xs font-semibold transition">
                ‹ Kembali ke Mentor Studio
            </a>
        </div>

        <!-- Filter Tab -->
        <div class="flex flex-wrap items-center gap-2 mb-6">
            <button type="button" onclick="loadProjects('')" id="tab-all"
                class="filter-tab px-4 py-2 rounded-full text-xs font-semibold transition cursor-pointer bg-[#0071E3] text-white">
                Semua
            </button>
            <button type="button" onclick="loadProjects('pending')" id="tab-pending"
                class="filter-tab px-4 py-2 rounded-full text-xs font-semibold transition cursor-pointer bg-white border border-slate-200 text-[#6E6E73] hover:text-[#1D1D1F]">
                Menunggu Review
            </button>
            <button type="button" onclick="loadProjects('revision')" id="tab-revision"
                class="filter-tab px-4 py-2 rounded-full text-xs font-semibold transition cursor-pointer bg-white border border-slate-200 text-[#6E6E73] hover:text-[#1D1D1F]">
                Perlu Revisi
            </button>
            <button type="button" onclick="loadProjects('approved')" id="tab-approved"
                class="filter-tab px-4 py-2 rounded-full text-xs font-semibold transition cursor-pointer bg-white border border-slate-200 text-[#6E6E73] hover:text-[#1D1D1F]">
                Disetujui ✓
            </button>
        </div>

        <!-- List Submissions -->
        <div id="projects-container" class="space-y-4">
            <div class="bg-white rounded-3xl p-10 border border-slate-200/80 text-center text-sm text-[#86868B]">
                Memuat daftar project...
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
let currentFilter = '';

function setActiveTab(status) {
    currentFilter = status;
    document.querySelectorAll('.filter-tab').forEach(btn => {
        btn.className = 'filter-tab px-4 py-2 rounded-full text-xs font-semibold transition cursor-pointer bg-white border border-slate-200 text-[#6E6E73] hover:text-[#1D1D1F]';
    });

    const activeId = status ? `tab-${status}` : 'tab-all';
    const activeBtn = document.getElementById(activeId);
    if (activeBtn) {
        activeBtn.className = 'filter-tab px-4 py-2 rounded-full text-xs font-semibold transition cursor-pointer bg-[#0071E3] text-white shadow-sm';
    }
}

async function loadProjects(status = '') {
    if (!getToken()) return window.location.href = '/login';

    setActiveTab(status);
    const container = document.getElementById('projects-container');
    container.innerHTML = `<div class="bg-white rounded-3xl p-10 border border-slate-200/80 text-center text-sm text-[#86868B]">Memuat daftar project...</div>`;

    const query = status ? `?status=${status}` : '';
    const res = await apiFetch(`/mentor/projects${query}`);
    const json = await res.json();

    if (!res.ok) {
        container.innerHTML = `
            <div class="bg-white rounded-3xl p-10 border border-slate-200/80 text-center">
                <p class="text-sm font-bold text-[#FF3B30]">${json.message || 'Gagal memuat daftar project.'}</p>
            </div>`;
        return;
    }

    const items = json.data || [];
    if (items.length === 0) {
        container.innerHTML = `
            <div class="bg-white rounded-3xl p-10 border border-slate-200/80 text-center text-sm text-[#86868B]">
                Belum ada project student pada kategori ini.
            </div>`;
        return;
    }

    container.innerHTML = items.map(sub => {
        let badge = '';
        if (sub.status === 'pending') {
            badge = `<span class="px-2.5 py-0.5 rounded-full bg-[#FF9500]/15 text-[#B26B00] text-[10px] font-bold">Menunggu Review</span>`;
        } else if (sub.status === 'approved') {
            badge = `<span class="px-2.5 py-0.5 rounded-full bg-[#34C759]/15 text-[#248A3D] text-[10px] font-bold">Disetujui ✓</span>`;
        } else {
            badge = `<span class="px-2.5 py-0.5 rounded-full bg-[#FF3B30]/15 text-[#C62828] text-[10px] font-bold">Perlu Revisi</span>`;
        }

        return `
            <div class="bg-white rounded-[28px] p-6 border border-slate-200/80 shadow-[0_4px_20px_rgba(0,0,0,0.02)]">
                <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3 pb-4 border-b border-slate-100">
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <h3 class="font-bold text-[#1D1D1F] text-base">${sub.user?.name || 'Student'}</h3>
                            ${badge}
                        </div>
                        <p class="text-xs text-[#6E6E73] mt-0.5">
                            ${sub.user?.email || ''} • Kelas: <strong class="text-[#1D1D1F]">${sub.course?.title || '-'}</strong>
                        </p>
                    </div>
                    <a href="${sub.submission_url}" target="_blank"
                        class="shrink-0 inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-[#0071E3]/10 hover:bg-[#0071E3]/20 text-[#0071E3] text-xs font-semibold transition">
                        Buka Link Project ↗
                    </a>
                </div>

                ${sub.student_notes ? `
                    <div class="mt-4 p-3.5 rounded-2xl bg-[#F5F7FA] text-xs text-[#3A3A3C]">
                        <span class="font-bold text-[#1D1D1F]">Catatan Student:</span> ${sub.student_notes}
                    </div>
                ` : ''}

                <div class="mt-4">
                    <label class="block text-[11px] font-bold text-[#1D1D1F] mb-1">Feedback / Catatan Mentor</label>
                    <textarea id="feedback-${sub.id}" rows="2"
                        placeholder="Tuliskan apresiasi atau hal yang perlu diperbaiki..."
                        class="w-full px-4 py-2.5 rounded-2xl bg-[#F5F7FA] border border-slate-200/80 text-xs text-[#1D1D1F] focus:outline-none focus:border-[#0071E3] focus:bg-white transition resize-none">${sub.mentor_feedback || ''}</textarea>
                </div>

                <div class="mt-4 flex flex-wrap items-center justify-end gap-2">
                    <button type="button" onclick="reviewProject(${sub.id}, 'revision')"
                        class="px-5 py-2 rounded-full bg-[#FF3B30]/10 hover:bg-[#FF3B30]/20 text-[#C62828] text-xs font-semibold transition cursor-pointer">
                        Minta Revisi
                    </button>
                    <button type="button" onclick="reviewProject(${sub.id}, 'approved')"
                        class="px-5 py-2 rounded-full bg-[#34C759] hover:bg-[#2db34f] text-white text-xs font-semibold shadow-sm transition cursor-pointer">
                        Approve Project ✓
                    </button>
                </div>
            </div>
        `;
    }).join('');
}

async function reviewProject(submissionId, status) {
    const feedbackEl = document.getElementById(`feedback-${submissionId}`);
    const feedback = feedbackEl ? feedbackEl.value.trim() : '';

    const res = await apiFetch(`/mentor/projects/${submissionId}/review`, {
        method: 'POST',
        body: JSON.stringify({
            status,
            mentor_feedback: feedback || null,
        }),
    });

    const json = await res.json();
    if (res.ok) {
        showToast(json.message);
        loadProjects(currentFilter);
    } else {
        showToast(json.message || 'Gagal menyimpan review.', 'error');
    }
}

document.addEventListener('DOMContentLoaded', () => loadProjects('pending'));
window.switchMentorTab = function(tab) {
    window.location.href = `/mentor?tab=${tab}`;
};
</script>
@endpush