<!DOCTYPE html>
<html lang="en">
<head>
  <title>Login </title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="description" content="Mantis is made using Bootstrap 5 design framework. Download the free admin template & use it for your project.">
  <meta name="keywords" content="Mantis, Dashboard UI Kit, Bootstrap 5, Admin Template, Admin Dashboard, CRM, CMS, Bootstrap Admin Template">
  <meta name="author" content="CodedThemes">

  {{-- Fonts & Icons --}}
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@300;400;500;600;700&display=swap" id="main-font-link">
  <link rel="stylesheet" href="{{ asset('template/fonts/tabler-icons.min.css') }}">
  <link rel="stylesheet" href="{{ asset('template/fonts/feather.css') }}">
  <link rel="stylesheet" href="{{ asset('template/fonts/fontawesome.css') }}">
  <link rel="stylesheet" href="{{ asset('template/fonts/material.css') }}">

  {{-- Template CSS --}}
  <link rel="stylesheet" href="{{ asset('template/css/style.css') }}" id="main-style-link">
  <link rel="stylesheet" href="{{ asset('template/css/style-preset.css') }}">
</head>

<body>
  {{-- Preloader --}}
  <div class="loader-bg"><div class="loader-track"><div class="loader-fill"></div></div></div>

  <div class="auth-main">
    <div class="auth-wrapper v3">
      <div class="auth-form">
        <div class="auth-header">
        </div>

        <div class="card my-5">
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-end mb-4">
              <h3 class="mb-0"><b>Login</b></h3>
            </div>

            {{-- Notifikasi error umum --}}
            @if ($errors->any())
              <div class="alert alert-danger py-2">
                <small class="mb-0">Kredensial tidak valid atau ada data yang belum diisi.</small>
              </div>
            @endif

            {{-- FORM LOGIN --}}
            <form method="POST" action="{{ route('login.post') }}" novalidate>
              @csrf

              <div class="form-group mb-3">
                <label class="form-label">Username</label>
                <input
                  type="text"
                  name="username"
                  class="form-control @error('username') is-invalid @enderror"
                  placeholder="Username"
                  value="{{ old('username') }}"
                  required
                  autofocus
                >
                @error('username')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>

              <div class="form-group mb-3">
                <label class="form-label">Password</label>
                <input
                  type="password"
                  name="password"
                  class="form-control @error('password') is-invalid @enderror"
                  placeholder="Password"
                  required
                >
                @error('password')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>

              <div class="d-flex mt-1 justify-content-between">
              </div>

              <div class="d-grid mt-4">
                <button type="submit" class="btn btn-primary">Login</button>
              </div>
            </form>
            {{-- /FORM LOGIN --}}
          </div>
        </div>

        <div class="auth-footer row">
          <div class="col my-1">
            <p class="mb-0 text-muted">© {{ date('Y') }} Hospital App</p>
          <div class="col-auto my-1">
            
          </div>
        </div>

      </div>
    </div>
  </div>

  {{-- Required JS --}}
  <script src="{{ asset('template/js/plugins/popper.min.js') }}"></script>
  <script src="{{ asset('template/js/plugins/simplebar.min.js') }}"></script>
  <script src="{{ asset('template/js/plugins/bootstrap.min.js') }}"></script>
  <script src="{{ asset('template/js/fonts/custom-font.js') }}"></script>
  <script src="{{ asset('template/js/pcoded.js') }}"></script>
  <script src="{{ asset('template/js/plugins/feather.min.js') }}"></script>

  <script>layout_change('light');</script>
  <script>change_box_container('false');</script>
  <script>layout_rtl_change('false');</script>
  <script>preset_change("preset-1");</script>
  <script>font_change("Public-Sans");</script>
</body>
</html>
