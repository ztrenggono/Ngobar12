@php($murid = $murid ?? null)

<div class="mb-3">
    <label for="{{ $formPrefix ?? 'murid' }}-inputNis" class="form-label"><strong>NIS:</strong></label>
    <input type="text" name="nis" value="{{ old('nis', $murid?->nis) }}" class="form-control @error('nis') is-invalid @enderror" id="{{ $formPrefix ?? 'murid' }}-inputNis" placeholder="NIS" inputmode="numeric" pattern="[0-9]*" maxlength="20" data-digits>
    @error('nis')
        <div class="form-text text-danger">{{ $message }}</div>
    @enderror
</div>
<div class="mb-3">
    <label for="{{ $formPrefix ?? 'murid' }}-inputName" class="form-label"><strong>Nama:</strong></label>
    <input type="text" name="nama" value="{{ old('nama', $murid?->nama) }}" class="form-control @error('nama') is-invalid @enderror" id="{{ $formPrefix ?? 'murid' }}-inputName" placeholder="Nama">
    @error('nama')
        <div class="form-text text-danger">{{ $message }}</div>
    @enderror
</div>
<div class="mb-3">
    <label for="{{ $formPrefix ?? 'murid' }}-inputRombel" class="form-label"><strong>Rombel:</strong></label>
    <select name="rombel_id" class="form-control @error('rombel_id') is-invalid @enderror" id="{{ $formPrefix ?? 'murid' }}-inputRombel">
        <option value="">-- Pilih Rombel --</option>
        @forelse ($rombels as $rb)
            <option value="{{ $rb->id }}" @selected(old('rombel_id', $murid?->rombel_id) == $rb->id)>{{ $rb->rombel }}</option>
        @empty
            <option value="" disabled>Belum ada rombel</option>
        @endforelse
    </select>
    @if ($rombels->isEmpty())
        <div class="form-text">Belum ada data rombel. <a href="{{ route('rombels.create') }}">Tambah rombel</a> dulu.</div>
    @endif
    @error('rombel_id')
        <div class="form-text text-danger">{{ $message }}</div>
    @enderror
</div>
<div class="mb-3">
    <label for="{{ $formPrefix ?? 'murid' }}-inputRayon" class="form-label"><strong>Rayon:</strong></label>
    <select name="rayon_id" class="form-control @error('rayon_id') is-invalid @enderror" id="{{ $formPrefix ?? 'murid' }}-inputRayon">
        <option value="">-- Pilih Rayon --</option>
        @forelse ($rayons as $ry)
            <option value="{{ $ry->id }}" @selected(old('rayon_id', $murid?->rayon_id) == $ry->id)>{{ $ry->rayon }}</option>
        @empty
            <option value="" disabled>Belum ada rayon</option>
        @endforelse
    </select>
    @if ($rayons->isEmpty())
        <div class="form-text">Belum ada data rayon. <a href="{{ route('rayons.create') }}">Tambah rayon</a> dulu.</div>
    @endif
    @error('rayon_id')
        <div class="form-text text-danger">{{ $message }}</div>
    @enderror
</div>
<div class="mb-3">
    <label for="{{ $formPrefix ?? 'murid' }}-inputAlamat" class="form-label"><strong>Alamat:</strong></label>
    <input type="text" name="alamat" value="{{ old('alamat', $murid?->alamat) }}" class="form-control @error('alamat') is-invalid @enderror" id="{{ $formPrefix ?? 'murid' }}-inputAlamat" placeholder="Alamat">
    @error('alamat')
        <div class="form-text text-danger">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="{{ $formPrefix ?? 'murid' }}-inputNo_Telp" class="form-label"><strong>No_Telp:</strong></label>
    <div class="input-group">
        <span class="input-group-text">+62</span>
        <input type="text" name="no_telp" value="{{ \App\Support\PhoneNumber::national(old('no_telp', $murid?->no_telp)) }}" class="form-control @error('no_telp') is-invalid @enderror" id="{{ $formPrefix ?? 'murid' }}-inputNo_Telp" placeholder="81234567890" inputmode="numeric" pattern="[0-9]*" maxlength="12" data-digits data-maxlength="12">
    </div>
    <div class="form-text">Tanpa angka 0 di depan, maksimal 12 digit.</div>
    @error('no_telp')
        <div class="form-text text-danger">{{ $message }}</div>
    @enderror
</div>
<div class="mb-3">
    <label for="{{ $formPrefix ?? 'murid' }}-inputJenis_Kelamin" class="form-label"><strong>Jenis Kelamin:</strong></label>
    <select name="jenis_kelamin" class="form-control @error('jenis_kelamin') is-invalid @enderror" id="{{ $formPrefix ?? 'murid' }}-inputJenis_Kelamin">
        <option value="">-- Pilih Jenis Kelamin --</option>
        @foreach (\App\Enums\JenisKelamin::cases() as $jenisKelamin)
            <option value="{{ $jenisKelamin->value }}" @selected(old('jenis_kelamin', $murid?->jenis_kelamin?->value) === $jenisKelamin->value)>{{ $jenisKelamin->label() }}</option>
        @endforeach
    </select>
    @error('jenis_kelamin')
        <div class="form-text text-danger">{{ $message }}</div>
    @enderror
</div>
