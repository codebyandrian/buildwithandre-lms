<section id="tab-students" class="admin-tab hidden space-y-6">
    <div class="bg-white rounded-[24px] p-6 border border-slate-200/70 shadow-sm">
        <h3 class="text-sm font-bold mb-4">Daftar Student Terdaftar</h3>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="text-[11px] uppercase tracking-wider text-[#86868B] border-b border-slate-100">
                    <tr>
                        <th class="py-3 pr-4">Nama Student</th>
                        <th class="py-3 pr-4">Email</th>
                        <th class="py-3 pr-4">Kelas Diikuti</th>
                        <th class="py-3 text-right">Bergabung</th>
                    </tr>
                </thead>
                <tbody id="students-table-body" class="divide-y divide-slate-100">
                    <tr><td colspan="4" class="py-6 text-center text-[#86868B]">Memuat data...</td></tr>
                </tbody>
            </table>
        </div>
        <div id="students-pagination" class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between"></div>
    </div>
</section>