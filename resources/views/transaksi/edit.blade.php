@extends('layouts.app')

@section('content')

<div class="row">
    <div class="col-12 col-lg-8 mx-auto">

        <div class="card my-4">

            <!-- Header -->
            <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                <div class="bg-gradient-warning shadow-warning border-radius-lg pt-4 pb-3 d-flex align-items-center px-3">
                    <i class="material-symbols-rounded text-white me-2">edit</i>
                    <h6 class="text-white text-capitalize mb-0">Edit Transaksi</h6>
                </div>
            </div>

            <!-- Body -->
            <div class="card-body p-4">

                @if($errors->any())
                    <div class="alert alert-danger text-white pb-0">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li><small>{{ $error }}</small></li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="/transaksi/{{ $transaksi->id }}/update" method="POST">
                    @csrf

                    <!-- Pilih Barang -->
                    <div class="mb-4">
                        <label class="form-label fw-bold text-sm">Pilih Barang</label>
                        <select name="barang_id" class="form-control @error('barang_id') is-invalid @enderror" required>
                            <option value="">-- Pilih Barang --</option>
                            @foreach($barangs as $barang)
                                <option value="{{ $barang->id }}"
                                    {{ $transaksi->barang_id == $barang->id ? 'selected' : '' }}>
                                    {{ $barang->nama_barang }} (Stok: {{ $barang->stok }})
                                </option>
                            @endforeach
                        </select>
                        @error('barang_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Tanggal Pinjam -->
                    <div class="mb-4">
                        <label class="form-label fw-bold text-sm">Tanggal Pinjam</label>
                        <input type="date" name="tanggal_pinjam"
                               class="form-control @error('tanggal_pinjam') is-invalid @enderror"
                               value="{{ $transaksi->tanggal_pinjam }}" required>
                        @error('tanggal_pinjam')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Status -->
                    <div class="mb-4">
                        <label class="form-label fw-bold text-sm">Status</label>
                        <select name="status" class="form-control @error('status') is-invalid @enderror" required>
                            <option value="dipinjam"   {{ $transaksi->status == 'dipinjam'    ? 'selected' : '' }}>Dipinjam</option>
                            <option value="dikembalikan" {{ $transaksi->status == 'dikembalikan' ? 'selected' : '' }}>Dikembalikan</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Tombol -->
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn bg-gradient-warning">
                            <i class="material-symbols-rounded align-middle me-1" style="font-size:16px;">update</i>
                            Update
                        </button>
                        <a href="/transaksi" class="btn btn-outline-secondary">
                            <i class="material-symbols-rounded align-middle me-1" style="font-size:16px;">arrow_back</i>
                            Kembali
                        </a>
                    </div>

                </form>

            </div>
        </div>

    </div>
</div>

@endsection