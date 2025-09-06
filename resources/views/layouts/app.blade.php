<!DOCTYPE html>
<html lang="en">
<head>
  <title>@yield('title', 'App') | Mantis</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@300;400;500;600;700&display=swap" id="main-font-link">
  <link rel="stylesheet" href="{{ asset('template/fonts/tabler-icons.min.css') }}">
  <link rel="stylesheet" href="{{ asset('template/fonts/feather.css') }}">
  <link rel="stylesheet" href="{{ asset('template/fonts/fontawesome.css') }}">
  <link rel="stylesheet" href="{{ asset('template/fonts/material.css') }}">
  <link rel="stylesheet" href="{{ asset('template/css/style.css') }}" id="main-style-link">
  <link rel="stylesheet" href="{{ asset('template/css/style-preset.css') }}">
  @stack('style')
</head>

<body data-pc-preset="preset-1" data-pc-direction="ltr" data-pc-theme="light">
  {{-- Preloader --}}
  <div class="loader-bg"><div class="loader-track"><div class="loader-fill"></div></div></div>

  {{-- Sidebar --}}
  @include('layouts.partials.sidebar')

  {{-- Header --}}
  <header class="pc-header">
    <div class="header-wrapper">
      <div class="me-auto pc-mob-drp">
        <ul class="list-unstyled">
          <li class="pc-h-item pc-sidebar-collapse">
            <a href="#" class="pc-head-link ms-0" id="sidebar-hide"><i class="ti ti-menu-2"></i></a>
          </li>
          <li class="pc-h-item pc-sidebar-popup">
            <a href="#" class="pc-head-link ms-0" id="mobile-collapse"><i class="ti ti-menu-2"></i></a>
          </li>
        </ul>
      </div>
      <div class="ms-auto">
        <ul class="list-unstyled">
          <li class="dropdown pc-h-item header-user-profile">
            <a class="pc-head-link dropdown-toggle arrow-none me-0" data-bs-toggle="dropdown" href="#" role="button" aria-expanded="false">
              <img src="{{ asset('template/images/user/avatar-2.jpg') }}" alt="user-image" class="user-avtar">
              <span>{{ auth()->user()->name ?? auth()->user()->username }}</span>
            </a>
            <div class="dropdown-menu dropdown-user-profile dropdown-menu-end pc-h-dropdown">
              <div class="dropdown-header">
                <div class="d-flex mb-1">
                  <div class="flex-shrink-0">
                    <img src="{{ asset('template/images/user/avatar-2.jpg') }}" class="user-avtar wid-35" alt="user">
                  </div>
                  <div class="flex-grow-1 ms-3">
                    <h6 class="mb-1">{{ auth()->user()->name ?? auth()->user()->username }}</h6>
                    <span>{{ auth()->user()->email ?? '-' }}</span>
                  </div>
                  {{-- <a href="#" id="btnLogoutTop" class="pc-head-link bg-transparent"><i class="ti ti-power text-danger"></i></a> --}}
                </div>
              </div>
              <a href="#" id="btnLogoutDrop" class="dropdown-item"><i class="ti ti-power"></i><span>Logout</span></a>
            </div>
          </li>
        </ul>
      </div>
    </div>
  </header>

  {{-- Main --}}
  <div class="pc-container">
    <div class="pc-content">
      @yield('content')
    </div>
  </div>

  {{-- Footer --}}
  <footer class="pc-footer">
    <div class="footer-wrapper container-fluid">
      <div class="row">
        <div class="col-sm my-1"><p class="m-0">© {{ date('Y') }} Hospital App</p></div>
        <div class="col-auto my-1">
          <ul class="list-inline footer-link mb-0">
            <li class="list-inline-item"><a href="{{ route('hospitals.index') }}"></a></li>

          </ul>
        </div>
      </div>
    </div>
  </footer>
  <script src="{{ asset('template/js/plugins/popper.min.js') }}"></script>
  <script src="{{ asset('template/js/plugins/simplebar.min.js') }}"></script>
  <script src="{{ asset('template/js/plugins/bootstrap.min.js') }}"></script>
  <script src="{{ asset('template/js/fonts/custom-font.js') }}"></script>
  <script src="{{ asset('template/js/pcoded.js') }}"></script>
  <script src="{{ asset('template/js/plugins/feather.min.js') }}"></script>
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
  <script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script>layout_change('light'); change_box_container('false'); layout_rtl_change('false'); preset_change("preset-1"); font_change("Public-Sans");</script>

  <script>
    (function(){
      const csrf = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
      $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' } });

      function doLogout() {
        Swal.fire({
          title: 'Logout sekarang?',
          icon: 'question',
          showCancelButton: true,
          confirmButtonText: 'Ya, logout',
          cancelButtonText: 'Batal'
        }).then((res) => {
          if (!res.isConfirmed) return;
          fetch(@json(route('logout')), { method: 'POST', headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' } })
            .then(() => location.href = @json(route('login')))
            .catch(() => Swal.fire('Gagal','Logout gagal. Coba lagi.','error'));
        });
      }
      document.getElementById('btnLogout')?.addEventListener('click', (e)=>{ e.preventDefault(); doLogout(); });
      document.getElementById('btnLogoutTop')?.addEventListener('click', (e)=>{ e.preventDefault(); doLogout(); });
      document.getElementById('btnLogoutDrop')?.addEventListener('click', (e)=>{ e.preventDefault(); doLogout(); });
    })();
  </script>

  {{-- =============== AJAX: HOSPITALS  =============== --}}
  @if(request()->routeIs('hospitals.*'))
  <script>
    (function () {
      const endpoints = {
        list   : @json(route('hospitals.data')),
        store  : @json(route('hospitals.store')),
        show   : (id) => @json(url('/hospitals')).replace(/\/$/, '') + '/' + id,
        update : (id) => @json(url('/hospitals')).replace(/\/$/, '') + '/' + id,
        destroy: (id) => @json(url('/hospitals')).replace(/\/$/, '') + '/' + id
      };

      const $tbl = $('#tblHospitals');
      if (!$tbl.length) return;

      const modalAdd  = document.getElementById('modalAddHospital')  ? new bootstrap.Modal(document.getElementById('modalAddHospital'))  : null;
      const modalEdit = document.getElementById('modalEditHospital') ? new bootstrap.Modal(document.getElementById('modalEditHospital')) : null;

      const table = $tbl.DataTable({
        processing: true,
        serverSide: false,
        ajax: { url: endpoints.list, type: 'GET', dataSrc: (json) => json.hospitals || [] },
        columns: [
          { data: 'name',    defaultContent: '-' },
          { data: 'email',   defaultContent: '-' },
          { data: 'phone',   defaultContent: '-' },
          { data: 'address', defaultContent: '-' },
          {
            data: null, orderable: false, searchable: false,
            render: function (row) {
              return `
                <div class="btn-group" role="group">
                  <button type="button" class="btn btn-warning btn-sm btn-edit" data-id="${row.id}">
                    <i class="fas fa-edit"></i> Edit
                  </button>
                  <button type="button" class="btn btn-danger btn-sm btn-delete" data-id="${row.id}">
                    <i class="fas fa-trash-alt"></i> Hapus
                  </button>
                </div>`;
            }
          }
        ],
        order: [[0, 'asc']],
        language: {
          emptyTable: "Data rumah sakit tidak ditemukan",
          processing: "Memproses...",
          search: "Cari:",
          lengthMenu: "Tampilkan _MENU_ data",
          info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
          infoEmpty: "Menampilkan 0 data",
          paginate: { first: "Awal", last: "Akhir", next: "Lanjut", previous: "Sebelum" }
        }
      });

      // CREATE
      $('#formAdd').on('submit', function(e){
        e.preventDefault();
        const $btn = $('#btnSaveAdd').prop('disabled', true);
        $.post(endpoints.store, $(this).serialize())
          .done(() => { modalAdd?.hide(); this.reset(); Swal.fire('Berhasil','Rumah sakit berhasil ditambahkan.','success'); table.ajax.reload(null,false); })
          .fail((xhr) => {
            let msg = 'Gagal menyimpan data.';
            if (xhr.status === 422 && xhr.responseJSON?.errors) { msg = Object.values(xhr.responseJSON.errors).flat().join('<br>'); }
            Swal.fire('Gagal', msg, 'error');
          })
          .always(() => $btn.prop('disabled', false));
      });

      // OPEN EDIT
      $(document).on('click', '.btn-edit', function(){
        const id = $(this).data('id');
        $.get(endpoints.show(id))
          .done((res) => {
            const h = res.data;
            $('#formEdit').attr('action', endpoints.update(h.id));
            $('#edit_name').val(h.name || '');
            $('#edit_email').val(h.email || '');
            $('#edit_phone').val(h.phone || '');
            $('#edit_address').val(h.address || '');
            modalEdit?.show();
          })
          .fail(() => Swal.fire('Gagal', 'Tidak bisa mengambil data rumah sakit.', 'error'));
      });

      // UPDATE
      $('#formEdit').on('submit', function(e){
        e.preventDefault();
        const action = $(this).attr('action');
        const $btn = $('#btnSaveEdit').prop('disabled', true);
        $.ajax({ url: action, type: 'POST', data: $(this).serialize() }) // _method=PUT dari form
          .done(() => { modalEdit?.hide(); Swal.fire('Berhasil','Data rumah sakit berhasil diperbarui.','success'); table.ajax.reload(null,false); })
          .fail((xhr) => {
            let msg = 'Gagal memperbarui data.';
            if (xhr.status === 422 && xhr.responseJSON?.errors) { msg = Object.values(xhr.responseJSON.errors).flat().join('<br>'); }
            Swal.fire('Gagal', msg, 'error');
          })
          .always(() => $btn.prop('disabled', false));
      });

      // DELETE
      $(document).on('click', '.btn-delete', function(){
        const id = $(this).data('id');
        Swal.fire({ title: 'Apakah Anda yakin?', text: 'Data yang sudah dihapus tidak bisa dikembalikan!', icon: 'warning', showCancelButton: true, confirmButtonText: 'Ya, hapus!', cancelButtonText: 'Batal' })
          .then((r) => {
            if (!r.isConfirmed) return;
            $.ajax({ url: endpoints.destroy(id), type: 'DELETE' })
              .done(() => { Swal.fire('Terhapus!','Data rumah sakit berhasil dihapus.','success'); table.ajax.reload(null,false); })
              .fail(() => Swal.fire('Gagal!','Data rumah sakit gagal dihapus.','error'));
          });
      });
    })();
  </script>
  @endif

  {{-- =============== AJAX PATIENTS  =============== --}}
  @if(request()->routeIs('patients.*'))
  <script>
    (function () {
      const endpoints = {
        filter : @json(route('patients.filter')),
        store  : @json(route('patients.store')),
        show   : (id) => @json(url('/patients')).replace(/\/$/, '') + '/' + id,
        update : (id) => @json(url('/patients')).replace(/\/$/, '') + '/' + id,
        destroy: (id) => @json(url('/patients')).replace(/\/$/, '') + '/' + id
      };

      const $tbl = $('#tblPatients');
      if (!$tbl.length) return;

      const modalAdd  = document.getElementById('modalAddPatient')  ? new bootstrap.Modal(document.getElementById('modalAddPatient'))  : null;
      const modalEdit = document.getElementById('modalEditPatient') ? new bootstrap.Modal(document.getElementById('modalEditPatient')) : null;

      const table = $tbl.DataTable({
        processing: true,
        serverSide: false,
        ajax: {
          url: endpoints.filter,
          type: 'GET',
          data: d => { d.hospital_id = $('#filterHospital').val() || ''; },
          dataSrc: json => json.patients || []
        },
        columns: [
          { data: 'name',    defaultContent: '-' },
          { data: 'phone',   defaultContent: '-' },
          { data: 'address', defaultContent: '-' },
          {
            data: null, orderable: false, searchable: false,
            render: (row) => `
              <div class="btn-group" role="group">
                <button type="button" class="btn btn-warning btn-sm btn-edit" data-id="${row.id}">
                  <i class="fas fa-edit"></i> Edit
                </button>
                <button type="button" class="btn btn-danger btn-sm btn-delete" data-id="${row.id}">
                  <i class="fas fa-trash-alt"></i> Hapus
                </button>
              </div>`
          }
        ],
        order: [[0, 'asc']],
        language: {
          emptyTable: "Data pasien tidak ditemukan",
          processing: "Memproses...",
          search: "Cari:",
          lengthMenu: "Tampilkan _MENU_ data",
          info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
          infoEmpty: "Menampilkan 0 data",
          paginate: { first: "Awal", last: "Akhir", next: "Lanjut", previous: "Sebelum" }
        }
      });

      // Filter RS
      $('#filterHospital').on('change', () => table.ajax.reload(null, false));

      // CREATE
      $('#formAdd').on('submit', function(e){
        e.preventDefault();
        const $btn = $('#btnSaveAdd').prop('disabled', true);
        $.post(endpoints.store, $(this).serialize())
          .done(() => { modalAdd?.hide(); this.reset(); Swal.fire('Berhasil','Pasien berhasil ditambahkan.','success'); table.ajax.reload(null,false); })
          .fail((xhr) => {
            let msg = 'Gagal menyimpan data.';
            if (xhr.status === 422 && xhr.responseJSON?.errors) { msg = Object.values(xhr.responseJSON.errors).flat().join('<br>'); }
            Swal.fire('Gagal', msg, 'error');
          })
          .always(() => $btn.prop('disabled', false));
      });

      // OPEN EDIT
      $(document).on('click', '.btn-edit', function(){
        const id = $(this).data('id');
        $.get(endpoints.show(id))
          .done((res) => {
            const p = res.data;
            $('#formEdit').attr('action', endpoints.update(p.id));
            $('#edit_hospital_id').val(p.hospital_id);
            $('#edit_name').val(p.name || '');
            $('#edit_phone').val(p.phone || '');
            $('#edit_address').val(p.address || '');
            modalEdit?.show();
          })
          .fail(() => Swal.fire('Gagal', 'Tidak bisa mengambil data pasien.', 'error'));
      });

      // UPDATE
      $('#formEdit').on('submit', function(e){
        e.preventDefault();
        const action = $(this).attr('action');
        const $btn = $('#btnSaveEdit').prop('disabled', true);
        $.ajax({ url: action, type: 'POST', data: $(this).serialize() }) // _method=PUT ikut dari form
          .done(() => { modalEdit?.hide(); Swal.fire('Berhasil','Data pasien berhasil diperbarui.','success'); table.ajax.reload(null,false); })
          .fail((xhr) => {
            let msg = 'Gagal memperbarui data.';
            if (xhr.status === 422 && xhr.responseJSON?.errors) { msg = Object.values(xhr.responseJSON.errors).flat().join('<br>'); }
            Swal.fire('Gagal', msg, 'error');
          })
          .always(() => $btn.prop('disabled', false));
      });

      // DELETE
      $(document).on('click', '.btn-delete', function(){
        const id = $(this).data('id');
        Swal.fire({ title:'Apakah Anda yakin?', text:'Data yang sudah dihapus tidak bisa dikembalikan!', icon:'warning', showCancelButton:true, confirmButtonText:'Ya, hapus!', cancelButtonText:'Batal' })
          .then((r) => {
            if (!r.isConfirmed) return;
            $.ajax({ url: endpoints.destroy(id), type: 'DELETE' })
              .done(() => { Swal.fire('Terhapus!','Data pasien berhasil dihapus.','success'); table.ajax.reload(null,false); })
              .fail(() => Swal.fire('Gagal!','Data pasien gagal dihapus.','error'));
          });
      });
    })();
  </script>
  @endif
  @stack('script')
</body>
</html>
