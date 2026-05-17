@extends('layouts.app')

@section('content')

<div class="row">
    <div class="col-12">

        <div class="card my-4">

            <!-- Header -->
            <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                <div class="bg-gradient-dark shadow-dark border-radius-lg pt-4 pb-3 d-flex justify-content-between align-items-center px-3">
                    <h6 class="text-white text-capitalize mb-0">
                        <i class="material-symbols-rounded align-middle me-1" style="font-size:18px;">inventory_2</i>
                        Data Barang
                    </h6>
                    <a href="/barang/create" class="btn btn-sm bg-gradient-success mb-0">
                        <i class="material-symbols-rounded align-middle me-1" style="font-size:14px;">add</i>
                        Tambah Barang
                    </a>
                </div>
            </div>

            <!-- Body -->
            <div class="card-body px-0 pb-2">

                @if(session('success'))
                    <div class="alert alert-success mx-3">{{ session('success') }}</div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger text-white mx-3">{{ session('error') }}</div>
                @endif

                <div class="table-responsive p-0">
                    <table class="table align-items-center mb-0">
                        <thead>
                            <tr>
                                <th class="text-secondary text-xs font-weight-bolder ps-3">No</th>
                                <th class="text-secondary text-xs font-weight-bolder">Kode Barang</th>
                                <th class="text-secondary text-xs font-weight-bolder">Nama Barang</th>
                                <th class="text-secondary text-xs font-weight-bolder text-center">Stok</th>
                                <th class="text-secondary text-xs font-weight-bolder">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($barangs as $index => $barang)
                            <tr>
                                <td class="text-sm px-3">{{ $index + 1 }}</td>
                                <td>
                                    <span class="badge bg-gradient-secondary">{{ $barang->kode_barang }}</span>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="d-flex align-items-center justify-content-center me-2"
                                             style="width:32px;height:32px;border-radius:8px;background:#f0f2f5;">
                                            <i class="material-symbols-rounded text-dark" style="font-size:16px;">inventory_2</i>
                                        </div>
                                        <p class="text-sm font-weight-bold mb-0">{{ $barang->nama_barang }}</p>
                                    </div>
                                </td>
                                <td class="text-center">
                                    @if($barang->stok > 5)
                                        <span class="badge bg-gradient-success">{{ $barang->stok }}</span>
                                    @elseif($barang->stok > 0)
                                        <span class="badge bg-gradient-warning">{{ $barang->stok }}</span>
                                    @else
                                        <span class="badge bg-gradient-danger">Habis</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="/barang/{{ $barang->id }}/edit" class="btn btn-sm btn-warning me-1">
                                        <i class="material-symbols-rounded" style="font-size:14px;">edit</i>
                                        Edit
                                    </a>
                                    <form action="/barang/{{ $barang->id }}/delete" method="POST" style="display:inline;">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-danger"
                                                onclick="return confirm('Yakin hapus barang ini?')">
                                            <i class="material-symbols-rounded" style="font-size:14px;">delete</i>
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center text-sm py-4 text-secondary">
                                    <i class="material-symbols-rounded d-block mb-2" style="font-size:40px;">inventory_2</i>
                                    Belum ada data barang
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>

    </div>
</div>

@endsection
