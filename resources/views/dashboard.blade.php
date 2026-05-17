@extends('layouts.app')

@section('content')

{{-- ===== HEADER GREETING ===== --}}
<div class="row mt-3 mb-2">
  <div class="col-12">
    <div class="d-flex align-items-center justify-content-between px-1">
      <div>
        <h4 class="mb-0 fw-bold text-dark">
          <i class="material-symbols-rounded align-middle me-1" style="font-size:28px;">storefront</i>
          Zanandra Store
        </h4>
        <p class="text-sm text-muted mb-0">
          <i class="material-symbols-rounded align-middle" style="font-size:14px;">calendar_today</i>
          {{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}
        </p>
      </div>
      <a href="{{ url('/transaksi/create') }}" class="btn btn-dark btn-sm mb-0">
        <i class="material-symbols-rounded align-middle me-1" style="font-size:16px;">add</i>
        Pinjam Barang
      </a>
    </div>
  </div>
</div>

{{-- ===== STAT CARDS ===== --}}
<div class="row mt-3">

  {{-- Total Jenis Barang --}}
  <div class="col-xl-3 col-sm-6 mb-4">
    <div class="card">
      <div class="card-header p-3 pt-2">
        <div class="icon icon-lg icon-shape bg-gradient-dark shadow-dark text-center border-radius-xl mt-n4 position-absolute">
          <i class="material-symbols-rounded opacity-10 text-white">inventory_2</i>
        </div>
        <div class="text-end pt-1">
          <p class="text-sm mb-0 text-capitalize">Jenis Barang</p>
          <h4 class="mb-0">{{ $totalBarang }}</h4>
        </div>
      </div>
      <hr class="dark horizontal my-0">
      <div class="card-footer p-3">
        <p class="mb-0 text-sm">
          <span class="text-success text-sm font-weight-bolder">Total</span> jenis barang tersedia
        </p>
      </div>
    </div>
  </div>

  {{-- Total Stok --}}
  <div class="col-xl-3 col-sm-6 mb-4">
    <div class="card">
      <div class="card-header p-3 pt-2">
        <div class="icon icon-lg icon-shape bg-gradient-primary shadow-primary text-center border-radius-xl mt-n4 position-absolute">
          <i class="material-symbols-rounded opacity-10 text-white">package_2</i>
        </div>
        <div class="text-end pt-1">
          <p class="text-sm mb-0 text-capitalize">Total Stok</p>
          <h4 class="mb-0">{{ $totalStok }}</h4>
        </div>
      </div>
      <hr class="dark horizontal my-0">
      <div class="card-footer p-3">
        <p class="mb-0 text-sm">
          <span class="text-info text-sm font-weight-bolder">Unit</span> stok keseluruhan
        </p>
      </div>
    </div>
  </div>

  {{-- Sedang Dipinjam --}}
  <div class="col-xl-3 col-sm-6 mb-4">
    <div class="card">
      <div class="card-header p-3 pt-2">
        <div class="icon icon-lg icon-shape bg-gradient-warning shadow-warning text-center border-radius-xl mt-n4 position-absolute">
          <i class="material-symbols-rounded opacity-10 text-white">pending_actions</i>
        </div>
        <div class="text-end pt-1">
          <p class="text-sm mb-0 text-capitalize">Sedang Dipinjam</p>
          <h4 class="mb-0">{{ $sedangDipinjam }}</h4>
        </div>
      </div>
      <hr class="dark horizontal my-0">
      <div class="card-footer p-3">
        <p class="mb-0 text-sm">
          <span class="text-warning text-sm font-weight-bolder">Aktif</span> belum dikembalikan
        </p>
      </div>
    </div>
  </div>

  {{-- Sudah Kembali --}}
  <div class="col-xl-3 col-sm-6 mb-4">
    <div class="card">
      <div class="card-header p-3 pt-2">
        <div class="icon icon-lg icon-shape bg-gradient-success shadow-success text-center border-radius-xl mt-n4 position-absolute">
          <i class="material-symbols-rounded opacity-10 text-white">task_alt</i>
        </div>
        <div class="text-end pt-1">
          <p class="text-sm mb-0 text-capitalize">Sudah Kembali</p>
          <h4 class="mb-0">{{ $sudahKembali }}</h4>
        </div>
      </div>
      <hr class="dark horizontal my-0">
      <div class="card-footer p-3">
        <p class="mb-0 text-sm">
          <span class="text-success text-sm font-weight-bolder">Selesai</span> dari {{ $totalTransaksi }} transaksi
        </p>
      </div>
    </div>
  </div>

</div>

{{-- ===== TRANSAKSI TERBARU + RINGKASAN ===== --}}
<div class="row">

  {{-- Tabel Transaksi Terbaru --}}
  <div class="col-lg-8 mb-4">
    <div class="card">
      <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
        <div class="bg-gradient-dark shadow-dark border-radius-lg pt-4 pb-3 d-flex align-items-center justify-content-between px-3">
          <h6 class="text-white text-capitalize mb-0">
            <i class="material-symbols-rounded align-middle me-1" style="font-size:18px;">receipt_long</i>
            Transaksi Terbaru
          </h6>
          <a href="{{ url('/transaksi') }}" class="btn btn-sm btn-outline-light mb-0 py-1 px-3">Lihat Semua</a>
        </div>
      </div>
      <div class="card-body px-0 pb-2">
        <div class="table-responsive">
          <table class="table align-items-center mb-0">
            <thead>
              <tr>
                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Barang</th>
                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Peminjam</th>
                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Tgl Pinjam</th>
                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Status</th>
              </tr>
            </thead>
            <tbody>
              @forelse($transaksiTerbaru as $t)
              <tr>
                <td>
                  <div class="d-flex px-2 py-1">
                    <div class="d-flex align-items-center justify-content-center me-2" style="width:36px;height:36px;border-radius:8px;background:#f0f2f5;">
                      <i class="material-symbols-rounded text-dark" style="font-size:18px;">inventory_2</i>
                    </div>
                    <div class="d-flex flex-column justify-content-center">
                      <h6 class="mb-0 text-sm">{{ $t->nama_barang }}</h6>
                      <p class="text-xs text-secondary mb-0">ID #{{ $t->id }}</p>
                    </div>
                  </div>
                </td>
                <td>
                  <p class="text-xs font-weight-bold mb-0">User #{{ $t->user_id }}</p>
                </td>
                <td class="align-middle text-center">
                  <span class="text-secondary text-xs font-weight-bold">{{ \Carbon\Carbon::parse($t->tanggal_pinjam)->format('d M Y') }}</span>
                </td>
                <td class="align-middle text-center text-sm">
                  @if($t->status === 'dipinjam')
                    <span class="badge badge-sm bg-gradient-warning">Dipinjam</span>
                  @else
                    <span class="badge badge-sm bg-gradient-success">Dikembalikan</span>
                  @endif
                </td>
              </tr>
              @empty
              <tr>
                <td colspan="4" class="text-center py-4 text-secondary">Belum ada transaksi</td>
              </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  {{-- Ringkasan Status --}}
  <div class="col-lg-4 mb-4">
    <div class="card h-100">
      <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
        <div class="bg-gradient-dark shadow-dark border-radius-lg pt-4 pb-3 px-3">
          <h6 class="text-white text-capitalize mb-0">
            <i class="material-symbols-rounded align-middle me-1" style="font-size:18px;">bar_chart</i>
            Ringkasan Status
          </h6>
        </div>
      </div>
      <div class="card-body">

        {{-- Progress Dipinjam --}}
        <div class="mb-4">
          <div class="d-flex justify-content-between mb-1">
            <span class="text-sm font-weight-bold">Dipinjam</span>
            <span class="text-sm font-weight-bold text-warning">{{ $totalTransaksi > 0 ? round($sedangDipinjam/$totalTransaksi*100) : 0 }}%</span>
          </div>
          <div class="progress" style="height:8px;border-radius:4px;">
            <div class="progress-bar bg-gradient-warning" style="width: {{ $totalTransaksi > 0 ? round($sedangDipinjam/$totalTransaksi*100) : 0 }}%;"></div>
          </div>
          <p class="text-xs text-secondary mt-1 mb-0">{{ $sedangDipinjam }} dari {{ $totalTransaksi }} transaksi</p>
        </div>

        {{-- Progress Dikembalikan --}}
        <div class="mb-4">
          <div class="d-flex justify-content-between mb-1">
            <span class="text-sm font-weight-bold">Dikembalikan</span>
            <span class="text-sm font-weight-bold text-success">{{ $totalTransaksi > 0 ? round($sudahKembali/$totalTransaksi*100) : 0 }}%</span>
          </div>
          <div class="progress" style="height:8px;border-radius:4px;">
            <div class="progress-bar bg-gradient-success" style="width: {{ $totalTransaksi > 0 ? round($sudahKembali/$totalTransaksi*100) : 0 }}%;"></div>
          </div>
          <p class="text-xs text-secondary mt-1 mb-0">{{ $sudahKembali }} dari {{ $totalTransaksi }} transaksi</p>
        </div>

        <hr class="horizontal dark my-3">

        {{-- Quick Info --}}
        <div class="d-flex justify-content-between align-items-center mb-2">
          <div class="d-flex align-items-center">
            <div class="icon icon-shape icon-sm bg-gradient-dark text-center border-radius-sm me-2">
              <i class="material-symbols-rounded text-white opacity-10" style="font-size:14px;">shopping_bag</i>
            </div>
            <span class="text-sm">Total Transaksi</span>
          </div>
          <span class="badge bg-gradient-dark">{{ $totalTransaksi }}</span>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-2">
          <div class="d-flex align-items-center">
            <div class="icon icon-shape icon-sm bg-gradient-info text-center border-radius-sm me-2">
              <i class="material-symbols-rounded text-white opacity-10" style="font-size:14px;">category</i>
            </div>
            <span class="text-sm">Jenis Barang</span>
          </div>
          <span class="badge bg-gradient-info">{{ $totalBarang }}</span>
        </div>

        <div class="d-flex justify-content-between align-items-center">
          <div class="d-flex align-items-center">
            <div class="icon icon-shape icon-sm bg-gradient-primary text-center border-radius-sm me-2">
              <i class="material-symbols-rounded text-white opacity-10" style="font-size:14px;">package_2</i>
            </div>
            <span class="text-sm">Total Stok</span>
          </div>
          <span class="badge bg-gradient-primary">{{ $totalStok }}</span>
        </div>

      </div>
    </div>
  </div>

</div>

@endsection