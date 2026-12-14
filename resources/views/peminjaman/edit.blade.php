@extends('layouts.app')

@section('title', 'Update Status Peminjaman')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-white fw-bold">Update Pengembalian / Status Peminjaman</div>
    <div class="card-body">
        <div class="alert alert-light border small mb-3">
            Peminjam: {{ $peminjaman->anggota->nama }} ({{ $peminjaman->anggota->nim }}) <br>
            Buku: {{ $peminjaman->buku->judul }} | Tgl Pinjam: {{ $peminjaman->tanggal_pinjam }}
        </div>

        <form action="{{ route('peminjaman.update', $peminjaman) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Status Peminjaman</label>
                    <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                        <option value="Dipinjam" {{ old('status', $peminjaman->status) === 'Dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                        <option value="Dikembalikan" {{ old('status', $peminjaman->status) === 'Dikembalikan' ? 'selected' : '' }}>Dikembalikan</option>
                    </select>
                    @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Tanggal Kembali</label>
                    <input type="date" name="tanggal_kembali" value="{{ old('tanggal_kembali', $peminjaman->tanggal_kembali ?? date('Y-m-d')) }}"
                           class="form-control @error('tanggal_kembali') is-invalid @enderror">
                    @error('tanggal_kembali')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Simpan Status</button>
                <a href="{{ route('peminjaman.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection