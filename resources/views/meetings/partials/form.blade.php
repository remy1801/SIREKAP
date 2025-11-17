<div class="grid grid-cols-1 gap-4">

    <div>
        <label class="font-medium">Nomor Surat</label>
        <input type="text" name="nomor_surat"
               class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500"
               value="{{ old('nomor_surat', $meeting->nomor_surat ?? '') }}" required>
    </div>

    <div>
        <label class="font-medium">Judul Rapat</label>
        <input type="text" name="judul"
               class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500"
               value="{{ old('judul', $meeting->judul ?? '') }}" required>
    </div>

    <div>
        <label class="font-medium">Tanggal</label>
        <input type="date" name="tanggal"
               class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500"
               value="{{ old('tanggal', isset($meeting) ? $meeting->tanggal->format('Y-m-d') : '') }}" required>
    </div>

    <div>
        <label class="font-medium">Waktu Mulai</label>
        <input type="time" name="waktu_mulai"
               class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500"
               value="{{ old('waktu_mulai', $meeting->waktu_mulai ?? '') }}" required>
    </div>

    <div>
        <label class="font-medium">Tempat</label>
        <input type="text" name="tempat"
               class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500"
               value="{{ old('tempat', $meeting->tempat ?? '') }}" required>
    </div>

    <div>
        <label class="font-medium">Sifat</label>
        <input type="text" name="sifat"
               class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500"
               value="{{ old('sifat', $meeting->sifat ?? '') }}">
    </div>

    <div>
        <label class="font-medium">Lampiran</label>
        <input type="text" name="lampiran"
               class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500"
               value="{{ old('lampiran', $meeting->lampiran ?? '') }}">
    </div>

</div>
