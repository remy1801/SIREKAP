<div class="grid grid-cols-1 gap-4">

    <div>
        <label class="font-medium text-gray-700 dark:text-gray-300">Nomor Surat</label>
        <input type="text" name="nomor_surat"
               class="w-full border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-200 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500"
               value="{{ old('nomor_surat', $meeting->nomor_surat ?? '') }}" required>
    </div>

    <div>
        <label class="font-medium text-gray-700 dark:text-gray-300">Judul Rapat</label>
        <input type="text" name="judul"
               class="w-full border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-200 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500"
               value="{{ old('judul', $meeting->judul ?? '') }}" required>
    </div>

    <div>
        <label class="font-medium text-gray-700 dark:text-gray-300">Tanggal</label>
        <input type="date" name="tanggal"
               class="w-full border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-200 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500"
               value="{{ old('tanggal', isset($meeting) ? $meeting->tanggal->format('Y-m-d') : '') }}" required>
    </div>

    <div>
        <label class="font-medium text-gray-700 dark:text-gray-300">Waktu Mulai</label>
        <input type="time" name="waktu_mulai"
               class="w-full border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-200 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500"
               value="{{ old('waktu_mulai', $meeting->waktu_mulai ?? '') }}" required>
    </div>

    <div>
        <label class="font-medium text-gray-700 dark:text-gray-300">Tempat</label>
        <input type="text" name="tempat"
               class="w-full border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-200 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500"
               value="{{ old('tempat', $meeting->tempat ?? '') }}" required>
    </div>

    <div>
        <label class="font-medium text-gray-700 dark:text-gray-300">Sifat</label>
        <input type="text" name="sifat"
               class="w-full border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-200 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500"
               value="{{ old('sifat', $meeting->sifat ?? '') }}">
    </div>

    <div>
        <label class="font-medium text-gray-700 dark:text-gray-300">Lampiran</label>
        <input type="text" name="lampiran"
               class="w-full border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-200 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500"
               value="{{ old('lampiran', $meeting->lampiran ?? '') }}">
    </div>

    <div>
        <label class="font-medium text-gray-700 dark:text-gray-300">Penandatangan</label>
    
        <select name="penandatangan"
            class="w-full border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-200
                rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500" required>

            <option value="">-- Pilih Pejabat --</option>

            <option value="ketua" {{ old('penandatangan', $meeting->penandatangan ?? '') == 'ketua' ? 'selected' : '' }}>
                Ketua PTA Pekanbaru
            </option>

            <option value="wakil" {{ old('penandatangan', $meeting->penandatangan ?? '') == 'wakil' ? 'selected' : '' }}>
                Wakil Ketua PTA Pekanbaru
            </option>

            <option value="sekretaris" {{ old('penandatangan', $meeting->penandatangan ?? '') == 'sekretaris' ? 'selected' : '' }}>
                Sekretaris
            </option>

            <option value="panitera" {{ old('penandatangan', $meeting->penandatangan ?? '') == 'panitera' ? 'selected' : '' }}>
                Panitera
            </option>

        </select>
    </div>


    {{-- ========================= --}}
    {{-- AUDIENCE — TAGIFY HYBRID --}}
    {{-- ========================= --}}
    <div>
        <label class="font-medium text-gray-700 dark:text-gray-300">Peserta / Audience</label>

        <input id="audience-input" name="audience"
               class="w-full border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-200 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500"
               placeholder="Ketik untuk menambah peserta...">

        {{-- jika edit, kirim data audience lama ke JS --}}
        <input type="hidden" id="audience-old"
               value="{{ old('audience', isset($meeting) ? json_encode($meeting->audience) : '[]') }}">
    </div>

</div>


{{-- ========================================================== --}}
{{-- TAGIFY JS — Auto-suggest + boleh tambah manual (Hybrid)   --}}
{{-- ========================================================== --}}

{{-- Tagify CSS --}}
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@yaireo/tagify/dist/tagify.css">

{{-- Tagify JS --}}
<script src="https://cdn.jsdelivr.net/npm/@yaireo/tagify"></script>

<script>
document.addEventListener("DOMContentLoaded", async () => {

    // ----------------------------
    // 1. Ambil whitelist suggestions dari server
    // ----------------------------
    const res = await fetch("{{ route('audiences.index') }}");
    const suggestionList = await res.json(); // array contoh: ["Ketua", "Sekretaris", ...]

    // ----------------------------
    // 2. Inisialisasi Tagify
    // ----------------------------
    const input = document.querySelector("#audience-input");

    const tagify = new Tagify(input, {
        whitelist: suggestionList,
        dropdown: {
            enabled: 1,
            maxItems: 20,
            position: "input",
            closeOnSelect: false
        }
    });

    // ----------------------------
    // 3. Preload data saat edit (old value)
    // ----------------------------
    const oldAudience = document.querySelector("#audience-old").value;

    if (oldAudience && oldAudience !== "[]") {
        try {
            const parsed = JSON.parse(oldAudience); // -> ["Sekretaris", "Panitera"]
            const tags = parsed.map(a => ({ value: a }));
            tagify.addTags(tags);
        } catch (err) {
            console.error("Gagal parsing audience lama:", err);
        }
    }

    // ----------------------------
    // 4. Ketika user menambahkan tag baru (tidak ada di whitelist)
    //    → kirim ke server untuk disimpan sebagai suggestion
    // ----------------------------
    tagify.on("add", function(e) {
        const value = e.detail.data.value.trim();

        // Jika tidak ada di whitelist, kirim ke server
        if (!suggestionList.includes(value)) {

            fetch("{{ route('audiences.store') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                body: JSON.stringify({ name: value })
            })
            .then(res => res.json())
            .then(data => {
                // Tambahkan ke whitelist Tagify
                suggestionList.push(data.name);
                tagify.settings.whitelist.push(data.name);
            })
            .catch(err => console.error("Gagal simpan audience baru:", err));
        }
    });

});
</script>
