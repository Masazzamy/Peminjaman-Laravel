@extends('layouts.app')

@section('content')

<div class="row">
    <div class="col-12 col-lg-8 mx-auto">

        <div class="card my-4">

            <!-- Header -->
            <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                <div class="bg-gradient-dark shadow-dark border-radius-lg pt-4 pb-3 d-flex align-items-center px-3">
                    <i class="material-symbols-rounded text-white me-2">add_shopping_cart</i>
                    <h6 class="text-white text-capitalize mb-0">Form Peminjaman Barang</h6>
                </div>
            </div>

            <!-- Body -->
            <div class="card-body p-4">

                @if(session('error'))
                    <div class="alert alert-danger text-white">{{ session('error') }}</div>
                @endif

                <form action="/transaksi/store" method="POST">
                    @csrf

                    <!-- Pilih Barang -->
                    <div class="mb-4">
                        <label class="form-label fw-bold text-sm">Pilih Barang</label>
                        <select name="barang_id" class="form-control @error('barang_id') is-invalid @enderror" required>
                            <option value="">-- Pilih Barang --</option>
                            @foreach($barangs as $barang)
                                <option value="{{ $barang->id }}" {{ old('barang_id') == $barang->id ? 'selected' : '' }}>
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
                               value="{{ old('tanggal_pinjam', date('Y-m-d')) }}" required>
                        @error('tanggal_pinjam')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Tombol -->
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn bg-gradient-dark">
                            <i class="material-symbols-rounded align-middle me-1" style="font-size:16px;">save</i>
                            Simpan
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