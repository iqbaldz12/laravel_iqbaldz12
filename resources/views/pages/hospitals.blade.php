@extends('layouts.app')
@section('title', 'Rumah Sakit')
@push('style')
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
@endpush

@section('content')
  <div class="page-header">
    <div class="page-block">
      <div class="row align-items-center">
        <div class="col-md-12">
          <div class="page-header-title"><h5 class="m-b-10">Rumah Sakit</h5></div>
          <ul class="breadcrumb">
            <li class="breadcrumb-item" aria-current="page">Rumah Sakit</li>
          </ul>
        </div>
      </div>
    </div>
  </div>

  <div class="card shadow mb-4">
    <div class="card-header d-flex justify-content-between align-items-center py-3">
      <h5 class="m-0 font-weight-bold text-primary mb-0">Data Rumah Sakit</h5>
      <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalAddHospital">
        <i class="fa fa-plus"></i> Tambah Rumah Sakit
      </button>
    </div>
    <div class="card-body">
      <div class="table-responsive">
        <table class="table table-bordered align-middle" id="tblHospitals" width="100%" cellspacing="0">
          <thead>
            <tr>
              <th>Nama</th>
              <th>Email</th>
              <th>No Telepon</th>
              <th>Alamat</th>
              <th style="width: 140px;">Aksi</th>
            </tr>
          </thead>
          <tfoot>
            <tr>
              <th>Nama</th>
              <th>Email</th>
              <th>No Telepon</th>
              <th>Alamat</th>
              <th>Aksi</th>
            </tr>
          </tfoot>
          <tbody></tbody>
        </table>
      </div>
    </div>
  </div>

  <div class="modal fade" id="modalAddHospital" tabindex="-1" aria-labelledby="modalAddHospitalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <form id="formAdd" action="{{ route('hospitals.store') }}" method="POST">
          @csrf
          <div class="modal-header">
            <h5 class="modal-title" id="modalAddHospitalLabel">Tambah Rumah Sakit</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
          </div>
          <div class="modal-body">
            <div class="mb-3">
              <label class="form-label">Nama <span class="text-danger">*</span></label>
              <input type="text" name="name" class="form-control" placeholder="Nama Rumah Sakit" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Email</label>
              <input type="email" name="email" class="form-control" placeholder="email@contoh.com">
            </div>
            <div class="mb-3">
              <label class="form-label">No Telepon</label>
              <input type="text" name="phone" class="form-control" placeholder="08xxxxxxxxxx">
            </div>
            <div class="mb-3">
              <label class="form-label">Alamat</label>
              <textarea name="address" class="form-control" rows="3" placeholder="Alamat lengkap"></textarea>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
            <button type="submit" id="btnSaveAdd" class="btn btn-primary">Simpan</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  {{-- Edit --}}
  <div class="modal fade" id="modalEditHospital" tabindex="-1" aria-labelledby="modalEditHospitalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <form id="formEdit" action="#" method="POST">
          @csrf
          @method('PUT')
          <div class="modal-header">
            <h5 class="modal-title" id="modalEditHospitalLabel">Edit Rumah Sakit</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
          </div>
          <div class="modal-body">
            <div class="mb-3">
              <label class="form-label">Nama <span class="text-danger">*</span></label>
              <input type="text" id="edit_name" name="name" class="form-control" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Email</label>
              <input type="email" id="edit_email" name="email" class="form-control">
            </div>
            <div class="mb-3">
              <label class="form-label">No Telepon</label>
              <input type="text" id="edit_phone" name="phone" class="form-control">
            </div>
            <div class="mb-3">
              <label class="form-label">Alamat</label>
              <textarea id="edit_address" name="address" class="form-control" rows="3"></textarea>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
            <button type="submit" id="btnSaveEdit" class="btn btn-primary">Update</button>
          </div>
        </form>
      </div>
    </div>
  </div>
@endsection
