<div class="mb-3">
    <label for="nama_alat" class="form-label fw-semibold">Nama Alat <span class="text-danger">*</span></label>
    <input
        type="text"
        id="nama_alat"
        name="nama_alat"
        maxlength="100"
        value="{{ old('nama_alat', $alat->nama_alat ?? '') }}"
        class="form-control @error('nama_alat') is-invalid @enderror"
        placeholder="Contoh: Tensimeter Digital"
        required
    >
    @error('nama_alat')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="row">
    <div class="col-md-4 mb-3">
        <label for="tahun" class="form-label fw-semibold">Tahun <span class="text-danger">*</span></label>
        <input
            type="number"
            id="tahun"
            name="tahun"
            min="1901"
            max="2155"
            value="{{ old('tahun', $alat->tahun ?? date('Y')) }}"
            class="form-control @error('tahun') is-invalid @enderror"
            placeholder="Contoh: 2024"
            required
        >
        @error('tahun')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-5 mb-3">
        <label for="merek" class="form-label fw-semibold">Merek <span class="text-danger">*</span></label>
        <input
            type="text"
            id="merek"
            name="merek"
            maxlength="60"
            value="{{ old('merek', $alat->merek ?? '') }}"
            class="form-control @error('merek') is-invalid @enderror"
            placeholder="Contoh: Omron"
            required
        >
        @error('merek')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-3 mb-3">
        <label for="lokasi" class="form-label fw-semibold">Lokasi <span class="text-danger">*</span></label>
        <input
            type="text"
            id="lokasi"
            name="lokasi"
            maxlength="10"
            value="{{ old('lokasi', $alat->lokasi ?? '') }}"
            class="form-control @error('lokasi') is-invalid @enderror"
            placeholder="Contoh: IGD-01"
            required
        >
        <div class="form-text">Maksimal 10 karakter.</div>
        @error('lokasi')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="d-flex justify-content-end gap-2 mt-3">
    <a href="{{ route('alat.index') }}" class="btn btn-secondary">Batal</a>
    <button type="submit" class="btn btn-primary">{{ $submitLabel ?? 'Simpan' }}</button>
</div>
