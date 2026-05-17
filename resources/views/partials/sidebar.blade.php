<aside class="sidenav navbar navbar-vertical navbar-expand-xs border-radius-lg fixed-start ms-2 bg-white my-2" id="sidenav-main">
  <div class="sidenav-header">
    <i class="fas fa-times p-3 cursor-pointer text-dark opacity-5 position-absolute end-0 top-0 d-none d-xl-none" aria-hidden="true" id="iconSidenav"></i>
    
    <a class="navbar-brand px-4 py-3 m-0" href="{{ url('/') }}">
      <i class="material-symbols-rounded text-dark" style="font-size:26px; vertical-align:middle;">storefront</i>
      <span class="ms-1 text-sm text-dark fw-bold">Zanandra Store</span>
    </a>
  </div>

  <hr class="horizontal dark mt-0 mb-2">

  <div class="collapse navbar-collapse w-auto" id="sidenav-collapse-main">
    <ul class="navbar-nav">

      <!-- Dashboard -->
      <li class="nav-item">
        <a class="nav-link text-dark {{ request()->is('/') || request()->is('') ? 'active bg-gradient-dark text-white border-radius-lg' : '' }}" href="{{ url('/') }}">
          <i class="material-symbols-rounded opacity-5">dashboard</i>
          <span class="nav-link-text ms-1">Dashboard</span>
        </a>
      </li>

      <!-- Barang -->
      <li class="nav-item">
        <a class="nav-link text-dark {{ request()->is('barang*') ? 'active bg-gradient-dark text-white border-radius-lg' : '' }}" href="{{ url('/barang') }}">
          <i class="material-symbols-rounded opacity-5">inventory_2</i>
          <span class="nav-link-text ms-1">Data Barang</span>
        </a>
      </li>

      <!-- Transaksi -->
      <li class="nav-item">
        <a class="nav-link text-dark {{ request()->is('transaksi*') ? 'active bg-gradient-dark text-white border-radius-lg' : '' }}" href="{{ url('/transaksi') }}">
          <i class="material-symbols-rounded opacity-5">receipt_long</i>
          <span class="nav-link-text ms-1">Transaksi</span>
        </a>
      </li>

    </ul>
  </div>

  <div class="mt-auto pb-3">
    <hr class="horizontal dark my-2">
    <ul class="navbar-nav">

      <!-- Info User -->
      <li class="nav-item px-4 py-2">
        <div class="d-flex align-items-center">
          <div class="icon icon-shape icon-sm bg-gradient-dark text-center border-radius-sm me-2">
            <i class="material-symbols-rounded text-white opacity-10" style="font-size:14px;">person</i>
          </div>
          <div>
            <p class="mb-0 text-xs font-weight-bold">{{ Auth::user()->name }}</p>
            <p class="mb-0 text-xs text-secondary">{{ Auth::user()->email }}</p>
          </div>
        </div>
      </li>

      <!-- Logout -->
      <li class="nav-item">
        <form action="{{ route('logout') }}" method="POST">
          @csrf
          <button type="submit" class="nav-link border-0 bg-transparent text-dark w-100 text-start">
            <i class="material-symbols-rounded opacity-5">logout</i>
            <span class="nav-link-text ms-1">Logout</span>
          </button>
        </form>
      </li>

    </ul>
  </div>
</aside>