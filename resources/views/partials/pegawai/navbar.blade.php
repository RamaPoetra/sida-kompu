<nav
  class="layout-navbar container-xxl navbar navbar-expand-xl navbar-detached align-items-center bg-white shadow-sm"
  id="layout-navbar"
>
  <div class="layout-menu-toggle navbar-nav align-items-xl-center me-3 d-xl-none">
    <a class="nav-item nav-link px-0" href="javascript:void(0)">
      <i class="bx bx-menu bx-sm text-primary"></i>
    </a>
  </div>

  <div class="navbar-nav-right d-flex align-items-center w-100" id="navbar-collapse">

    <div class="navbar-nav align-items-center flex-grow-1">
      <div class="nav-item position-relative w-100" style="max-width:360px">
        <i class="bx bx-search position-absolute top-50 start-0 translate-middle-y ms-3 text-muted"></i>

        <input
          type="text"
          id="globalSearch"
          class="form-control ps-5 rounded-pill bg-light border-0"
          placeholder="Cari Kegiatan"
          autocomplete="off"
        />

        <div id="searchResult"
             class="position-absolute bg-white shadow rounded mt-1 w-100"
             style="display:none; z-index:999;"></div>
      </div>
    </div>

    <ul class="navbar-nav flex-row align-items-center ms-auto">
      <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle d-flex align-items-center gap-2"
           href="#"
           data-bs-toggle="dropdown"
           aria-expanded="false">

          <div class="avatar avatar-online">
            <img src="{{ asset('assets/img/avatars/1.png') }}"
                 class="rounded-circle"
                 width="38">
          </div>

          <div class="d-none d-md-flex flex-column text-start">
            <span class="fw-semibold text-dark lh-1">
              {{ Auth::user()->name }}
            </span>
            <small class="text-muted text-capitalize">
              {{ Auth::user()->getRoleNames()->first() }}
            </small>
          </div>
        </a>

        <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 py-2">
          <li class="px-3 py-2">
            <div class="d-flex align-items-center">
              <div class="avatar me-3">
                <img src="{{ asset('assets/img/avatars/1.png') }}"
                     class="rounded-circle"
                     width="40">
              </div>
              <div>
                <span class="fw-semibold d-block">
                  {{ Auth::user()->name }}
                </span>
                <small class="text-muted">
                  {{ Auth::user()->email }}
                </small>
              </div>
            </div>
          </li>

          <li><hr class="dropdown-divider"></li>

          <li>
            <form method="POST" action="{{ route('logout') }}">
              @csrf
              <button type="submit"
                      class="dropdown-item text-danger d-flex align-items-center">
                <i class="bx bx-power-off me-2"></i> Logout
              </button>
            </form>
          </li>
        </ul>
      </li>
    </ul>

  </div>
</nav>
