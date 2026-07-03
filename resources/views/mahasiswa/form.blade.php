@extends('layouts.app')

@php
    $isEdit = $mahasiswa->exists;
@endphp

@section('title', $isEdit ? 'Ubah Mahasiswa' : 'Tambah Mahasiswa')

@section('content')
    <section class="page-head">
        <div>
            <p class="eyebrow">{{ $isEdit ? 'Ubah data' : 'Tambah data' }}</p>
            <h1>{{ $isEdit ? 'Ubah Mahasiswa' : 'Tambah Mahasiswa' }}</h1>
        </div>
        <a class="button ghost" href="{{ route('dashboard') }}">Kembali</a>
    </section>

    <form class="panel form-panel" action="{{ $isEdit ? route('mahasiswa.update', $mahasiswa) : route('mahasiswa.store') }}" method="POST">
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <div class="form-grid">
            <label>
                <span>NIM</span>
                <input type="text" name="nim" value="{{ old('nim', $mahasiswa->nim) }}" required autofocus>
                @error('nim')
                    <span class="error">{{ $message }}</span>
                @enderror
            </label>

            <label>
                <span>Nama</span>
                <input type="text" name="nama" value="{{ old('nama', $mahasiswa->nama) }}" required>
                @error('nama')
                    <span class="error">{{ $message }}</span>
                @enderror
            </label>

            <label>
                <span>Jenis Kelamin</span>
                <select name="jenis_kelamin" required>
                    <option value="">Pilih</option>
                    <option value="L" @selected(old('jenis_kelamin', $mahasiswa->jenis_kelamin) === 'L')>Laki-laki</option>
                    <option value="P" @selected(old('jenis_kelamin', $mahasiswa->jenis_kelamin) === 'P')>Perempuan</option>
                </select>
                @error('jenis_kelamin')
                    <span class="error">{{ $message }}</span>
                @enderror
            </label>

            <label>
                <span>Program Studi</span>
                <input type="text" name="prodi" value="{{ old('prodi', $mahasiswa->prodi) }}" required>
                @error('prodi')
                    <span class="error">{{ $message }}</span>
                @enderror
            </label>

            <label>
                <span>Angkatan</span>
                <input type="number" name="angkatan" min="2000" max="{{ now()->year + 1 }}" value="{{ old('angkatan', $mahasiswa->angkatan) }}" required>
                @error('angkatan')
                    <span class="error">{{ $message }}</span>
                @enderror
            </label>

            <label>
                <span>Semester</span>
                <input type="number" name="semester" min="1" max="14" value="{{ old('semester', $mahasiswa->semester) }}" required>
                @error('semester')
                    <span class="error">{{ $message }}</span>
                @enderror
            </label>

            <label>
                <span>IPK</span>
                <input type="number" name="ipk" min="0" max="4" step="0.01" value="{{ old('ipk', $mahasiswa->ipk) }}">
                @error('ipk')
                    <span class="error">{{ $message }}</span>
                @enderror
            </label>

            <label>
                <span>Status</span>
                <select name="status" required>
                    @foreach ($statusOptions as $status)
                        <option value="{{ $status }}" @selected(old('status', $mahasiswa->status ?? 'Aktif') === $status)>{{ $status }}</option>
                    @endforeach
                </select>
                @error('status')
                    <span class="error">{{ $message }}</span>
                @enderror
            </label>

            <label class="field-full">
                <span>Bio</span>
                <textarea name="bio" rows="5">{{ old('bio', $mahasiswa->bio) }}</textarea>
                @error('bio')
                    <span class="error">{{ $message }}</span>
                @enderror
            </label>

            <label class="field-full">
                <span>Motivasi</span>
                <textarea name="motivasi" rows="5">{{ old('motivasi', $mahasiswa->motivasi) }}</textarea>
                @error('motivasi')
                    <span class="error">{{ $message }}</span>
                @enderror
            </label>
        </div>

        <div class="form-actions">
            <button class="button primary" type="submit">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Data' }}</button>
            <a class="button ghost" href="{{ route('dashboard') }}">Batal</a>
        </div>
    </form>
@endsection
