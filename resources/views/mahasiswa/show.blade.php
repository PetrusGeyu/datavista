@extends('layouts.app')

@section('title', 'Detail Mahasiswa')

@section('content')
    <section class="page-head">
        <div>
            <p class="eyebrow">Detail</p>
            <h1>{{ $mahasiswa->nama }}</h1>
        </div>
        <a class="button ghost" href="{{ route('dashboard') }}">Kembali</a>
    </section>

    <section class="panel detail-panel">
        <div class="detail-list">
            <div class="detail-row">
                <span>NIM</span>
                <strong class="mono">{{ $mahasiswa->nim }}</strong>
            </div>
            <div class="detail-row">
                <span>Nama</span>
                <strong>{{ $mahasiswa->nama }}</strong>
            </div>
            <div class="detail-row">
                <span>Jenis Kelamin</span>
                <span>{{ $mahasiswa->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</span>
            </div>
            <div class="detail-row">
                <span>Program Studi</span>
                <span>{{ $mahasiswa->prodi }}</span>
            </div>
            <div class="detail-row">
                <span>Angkatan</span>
                <span>{{ $mahasiswa->angkatan }}</span>
            </div>
            <div class="detail-row">
                <span>Semester</span>
                <span>{{ $mahasiswa->semester }}</span>
            </div>
            <div class="detail-row">
                <span>IPK</span>
                <span>{{ $mahasiswa->ipk ?? '-' }}</span>
            </div>
            <div class="detail-row">
                <span>Status</span>
                <span>{{ $mahasiswa->status }}</span>
            </div>
            <div class="detail-row stacked">
                <span>Bio</span>
                <p>{{ $mahasiswa->bio ?: '-' }}</p>
            </div>
            <div class="detail-row stacked">
                <span>Motivasi</span>
                <p>{{ $mahasiswa->motivasi ?: '-' }}</p>
            </div>
        </div>

        <div class="detail-actions">
            <a class="button primary" href="{{ route('mahasiswa.edit', $mahasiswa) }}">Ubah Data</a>
            <form action="{{ route('mahasiswa.destroy', $mahasiswa) }}" method="POST" onsubmit="return confirm('Hapus data {{ $mahasiswa->nama }}?')">
                @csrf
                @method('DELETE')
                <button class="button ghost" type="submit">Hapus Data</button>
            </form>
        </div>
    </section>
@endsection
