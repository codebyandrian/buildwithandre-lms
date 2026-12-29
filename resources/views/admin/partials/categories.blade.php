<section id="tab-categories" class="admin-tab hidden space-y-6">
    <div class="bg-white rounded-[24px] p-6 border border-slate-200/70 shadow-sm">
        <h3 class="text-sm font-bold mb-4">Tambah / Edit Kategori</h3>
        <form onsubmit="submitCategory(event)" class="flex flex-col sm:flex-row gap-3">
            <input type="hidden" id="cat-id">
            <input type="text" id="cat-name" required placeholder="Contoh: Web Development"
                class="flex-1 px-4 py-2.5 rounded-2xl bg-[#F5F7FA] border border-transparent focus:bg-white focus:border-[#0071E3] focus:ring-4 focus:ring-[#0071E3]/10 text-sm outline-none transition">
            <button type="submit" id="btn-save-cat"
                class="px-6 py-2.5 rounded-full bg-[#0071E3] hover:bg-[#005BB5] text-white text-xs font-semibold transition cursor-pointer">
                Simpan
            </button>
            <button type="button" onclick="resetCategoryForm()"
                class="px-5 py-2.5 rounded-full bg-[#F5F7FA] hover:bg-slate-200/80 text-[#1D1D1F] text-xs font-semibold transition cursor-pointer">
                Batal
            </button>
        </form>
    </div>

    <div class="bg-white rounded-[24px] p-6 border border-slate-200/70 shadow-sm">
        <h3 class="text-sm font-bold mb-4">Daftar Kategori</h3>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="text-[11px] uppercase tracking-wider text-[#86868B] border-b border-slate-100">
                    <tr>
                        <th class="py-3 pr-4">Nama Kategori</th>
                        <th class="py-3 pr-4">Slug</th>
                        <th class="py-3 pr-4">Jumlah Kelas</th>
                        <th class="py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody id="categories-table-body" class="divide-y divide-slate-100">
                    <tr><td colspan="4" class="py-6 text-center text-[#86868B]">Memuat data...</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</section>