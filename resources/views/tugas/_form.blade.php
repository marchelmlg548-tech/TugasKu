@php
    $selectedPrioritas = old('prioritas', $task->prioritas ?? 'sedang');
    $selectedTenggat = old('tenggat', isset($task) && $task->tenggat ? $task->tenggat->format('Y-m-d') : '');
@endphp

<div class="form-group">
    <label for="judul" class="form-label">Judul Tugas <span class="required-mark" aria-hidden="true">*</span></label>
    <input
        type="text"
        id="judul"
        name="judul"
        class="form-control @error('judul') is-invalid @enderror"
        value="{{ old('judul', $task->judul ?? '') }}"
        minlength="3"
        maxlength="100"
        required
        @error('judul') aria-invalid="true" aria-describedby="judul-error" @enderror
    >
    <p class="form-hint">Minimal 3 karakter, maksimal 100 karakter.</p>
    @error('judul')
        <p id="judul-error" class="form-error">{{ $message }}</p>
    @enderror
</div>

<div class="form-group">
    <label for="deskripsi" class="form-label">Deskripsi</label>
    <textarea
        id="deskripsi"
        name="deskripsi"
        class="form-control @error('deskripsi') is-invalid @enderror"
        maxlength="500"
        @error('deskripsi') aria-invalid="true" aria-describedby="deskripsi-error" @enderror
    >{{ old('deskripsi', $task->deskripsi ?? '') }}</textarea>
    <p class="form-hint">Opsional, maksimal 500 karakter.</p>
    @error('deskripsi')
        <p id="deskripsi-error" class="form-error">{{ $message }}</p>
    @enderror
</div>

<div class="form-row">
    <div class="form-group">
        <label for="prioritas" class="form-label">Prioritas <span class="required-mark" aria-hidden="true">*</span></label>
        <select
            id="prioritas"
            name="prioritas"
            class="form-control @error('prioritas') is-invalid @enderror"
            required
            @error('prioritas') aria-invalid="true" aria-describedby="prioritas-error" @enderror
        >
            <option value="rendah" {{ $selectedPrioritas === 'rendah' ? 'selected' : '' }}>Rendah</option>
            <option value="sedang" {{ $selectedPrioritas === 'sedang' ? 'selected' : '' }}>Sedang</option>
            <option value="tinggi" {{ $selectedPrioritas === 'tinggi' ? 'selected' : '' }}>Tinggi</option>
        </select>
        @error('prioritas')
            <p id="prioritas-error" class="form-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="form-group">
        <label for="tenggat" class="form-label">Tenggat Waktu</label>
        <input
            type="date"
            id="tenggat"
            name="tenggat"
            class="form-control @error('tenggat') is-invalid @enderror"
            value="{{ $selectedTenggat }}"
            @error('tenggat') aria-invalid="true" aria-describedby="tenggat-error" @enderror
        >
        @error('tenggat')
            <p id="tenggat-error" class="form-error">{{ $message }}</p>
        @enderror
    </div>
</div>

<div class="form-actions">
    <button type="submit" class="btn btn-primary">Simpan</button>
    <a href="{{ route('tugas.index') }}" class="btn btn-outline">Batal</a>
</div>
