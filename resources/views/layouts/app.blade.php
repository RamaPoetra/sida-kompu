<!DOCTYPE html>

<!-- =========================================================
* Sneat - Bootstrap 5 HTML Admin Template - Pro | v1.0.0
==============================================================

* Product Page: https://themeselection.com/products/sneat-bootstrap-html-admin-template/
* Created by: ThemeSelection
* License: You must have a valid license purchased in order to legally use the theme for your project.
* Copyright ThemeSelection (https://themeselection.com)

=========================================================
 -->
<!-- beautify ignore:start -->
<html
  lang="en"
  class="light-style layout-menu-fixed"
  dir="ltr"
  data-theme="theme-default"
  data-assets-path="{{ asset('../assets/') }}"
  data-template="vertical-menu-template-free"
>
  <head>
    <meta charset="utf-8" />
    <meta
      name="viewport"
      content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0"
    />

    <title>@yield('title', 'Admin')</title>

    <meta name="description" content="" />

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('../assets/img/favicon/favicon.ico') }}" />

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap"
      rel="stylesheet"
    />

    <!-- Icons. Uncomment required icon fonts -->
    <link rel="stylesheet" href="{{ asset('../assets/vendor/fonts/boxicons.css') }}" />

    <!-- Core CSS -->
    <link rel="stylesheet" href="{{ asset('../assets/vendor/css/core.css') }}" class="template-customizer-core-css" />
    <link rel="stylesheet" href="{{ asset('../assets/vendor/css/theme-default.css') }}" class="template-customizer-theme-css" />
    <link rel="stylesheet" href="{{ asset('../assets/css/demo.css') }}" />
    
    <!-- Vendors CSS -->
    <link rel="stylesheet" href="{{ asset('../assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css') }}" />
    
    <link rel="stylesheet" href="{{ asset('../assets/vendor/libs/apex-charts/apex-charts.css') }}" />
    
    <!-- Page CSS -->
    
    <!-- Helpers -->
    <script src="{{ asset('../assets/vendor/js/helpers.js') }}"></script>
    
    <!--! Template customizer & Theme config files MUST be included after core stylesheets and helpers.js in the <head> section -->
      <!--? Config:  Mandatory theme config file contain global vars & default theme options, Set your preferred theme option in this file.  -->
      <script src="{{ asset('../assets/js/config.js') }}"></script>
      
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <link rel="stylesheet" href="{{ asset('../assets/vendor/css/app.css') }}" />

    <style>
      .hover-bg:hover {
        background:#f3f4f6;
      }
    </style>

    @stack('styles')
    
  </head>
  
  <body>
    
    @yield('layout-content')
    
    <!-- Core JS -->
    <!-- build:js assets/vendor/js/core.js -->
    <script src="{{ asset('../assets/vendor/libs/jquery/jquery.js') }}"></script>
    <script src="{{ asset('../assets/vendor/libs/popper/popper.js') }}"></script>
    <script src="{{ asset('../assets/vendor/js/bootstrap.js') }}"></script>
    <script src="{{ asset('../assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js') }}"></script>

    <script src="{{ asset('../assets/vendor/js/menu.js') }}"></script>
    <!-- endbuild -->

    <!-- Vendors JS -->
    <script src="{{ asset('../assets/vendor/libs/apex-charts/apexcharts.js') }}"></script>

    <!-- Main JS -->
    <script src="{{ asset('../assets/js/main.js') }}"></script>

    <!-- Page JS -->
    <script src="{{ asset('../assets/js/dashboards-analytics.js') }}"></script>

    <!-- Place this tag in your head or just before your close body tag. -->
    <script async defer src="https://buttons.github.io/buttons.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    @stack('scripts')

    @if (session('success'))
    <script>
    Swal.fire({
        icon: 'success',
        title: 'Berhasil!',
        text: '{{ session('success') }}',
        timer: 2000,
        showConfirmButton: false
    });
    </script>
    @endif
    @if(session('error'))
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Akses Ditolak',
            text: "{{ session('error') }}",
            confirmButtonText: 'OK'
        });
    </script>
    @endif

    @if(session('success'))
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil',
            text: "{{ session('success') }}",
            timer: 1500,
            showConfirmButton: false
        });
    </script>
    @endif

    <script>
      const input = document.getElementById('globalSearch');
      const resultBox = document.getElementById('searchResult');
      
      const searchUrl = "{{ route('search.live') }}"; 
      
      let timeout = null;
      
      input.addEventListener('focus', function() {
          if(this.value.trim().length >= 2) {
              resultBox.style.display = 'block';
          }
      });
      
      input.addEventListener('keyup', function () {
          clearTimeout(timeout);
          const q = this.value.trim();
      
          if(q.length < 2){
              resultBox.style.display = 'none';
              resultBox.innerHTML = '';
              return;
          }
      
          timeout = setTimeout(() => {
              fetch(`${searchUrl}?q=${q}`)
                  .then(res => {
                      if (!res.ok) throw new Error('Network response was not ok');
                      return res.json();
                  })
                  .then(data => renderResult(data))
                  .catch(err => {
                      console.error("Search Error:", err);
                      resultBox.innerHTML = `<div class="px-3 py-2 text-danger small">Gagal memuat data...</div>`;
                  });
          }, 300);
      });
      
      function renderResult(data){
          let html = '';
      
          if(data.pegawai && data.pegawai.length > 0){
              html += `<div class="px-3 pt-2 pb-1 text-muted small fw-bold bg-light">PEGAWAI</div>`;
              data.pegawai.forEach(p => {
                  html += `
                      <a href="${p.url}" class="d-block px-3 py-2 text-dark text-decoration-none hover-bg border-bottom">
                          <div class="fw-semibold"><i class="bx bx-user me-2"></i>${p.name}</div>
                          <small class="text-muted"><i class="bx bx-id-card me-2"></i>${p.nip}</small>
                      </a>`;
              });
          }
      
          if(data.kegiatan && data.kegiatan.length > 0){
              html += `<div class="px-3 pt-2 pb-1 text-muted small fw-bold bg-light">KEGIATAN</div>`;
              data.kegiatan.forEach(k => {
                  html += `
                      <a href="${k.url}" class="d-block px-3 py-2 text-dark text-decoration-none hover-bg border-bottom">
                          <div class="fw-semibold text-primary"><i class="bx bx-spreadsheet me-2"></i>${k.judul}</div>
                          <small class="text-muted"><i class="bx bx-user-circle me-1"></i>Oleh: ${k.user}</small>
                      </a>`;
              });
          }
      
          if(html === ''){
              html = `<div class="px-3 py-3 text-center text-muted small">Data tidak ditemukan</div>`;
          }
      
          resultBox.innerHTML = html;
          resultBox.style.display = 'block';
      }
      
      document.addEventListener('click', function(e){
          if(!e.target.closest('#globalSearch') && !e.target.closest('#searchResult')){
              resultBox.style.display = 'none';
          }
      });
  </script>    
      
  </body>
</html>
