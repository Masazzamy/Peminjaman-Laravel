@extends('layouts.app')

@section('content')

<div class="row">
    <div class="col-12 col-lg-7 mx-auto">

        <div class="card my-4">

            <!-- Header -->
            <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                <div class="bg-gradient-success shadow-success border-radius-lg pt-4 pb-3 d-flex align-items-center px-3">
                    <i class="material-symbols-rounded text-white me-2">add_box</i>
                    <h6 class="text-white text-capitalize mb-0">Tambah Barang Baru</h6>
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

                <form action="/barang/store" method="POST">
                    @csrf

                    <!-- Nama Barang -->
                    <div class="mb-4">
                        <label class="form-label fw-bold text-sm">Nama Barang</label>
                        <input type="text" name="nama_barang"
                               class="form-control @error('nama_barang') is-invalid @enderror"
                               value="{{ old('nama_barang') }}"
                               placeholder="Contoh: Laptop ASUS VivoBook" required>
                        @error('nama_barang')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Kode Barang -->
                    <div class="mb-4">
                        <label class="form-label fw-bold text-sm">Kode Barang</label>
                        <input type="text" name="kode_barang"
                               class="form-control @error('kode_barang') is-invalid @enderror"
                               value="{{ old('kode_barang') }}"
                               placeholder="Contoh: LPT-001" required>
                        @error('kode_barang')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Stok -->
                    <div class="mb-4">
                        <label class="form-label fw-bold text-sm">Jumlah Stok</label>
                        <input type="number" name="stok"
                               class="form-control @error('stok') is-invalid @enderror"
                               value="{{ old('stok', 0) }}"
                               min="0" required>
                        @error('stok')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Tombol -->
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn bg-gradient-success">
                            <i class="material-symbols-rounded align-middle me-1" style="font-size:16px;">save</i>
                            Simpan
                        </button>
                        <a href="/barang" class="btn btn-outline-secondary">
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
