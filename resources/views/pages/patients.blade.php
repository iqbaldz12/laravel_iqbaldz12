@extends('layouts.app')
@section('title','Pasien')

@push('style')
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
@endpush

@section('content')
  <div class="page-header">
    <div class="page-block">
      <div class="row align-items-center">
        <div class="col-md-12">
          <div class="page-header-title"><h5 class="m-b-10">Pasien</h5></div>
          <ul class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('hospitals.index') }}">Home</a></li>
            <li class="breadcrumb-item" aria-current="page">Pasien</li>
          </ul>
        </div>
      </div>
    </div>
  </div>

  <div class="card mb-3">
    <div class="card-body">
      <label class="form-label fw-bolder mb-2" for="filterHospital">Filter berdasarkan Rumah Sakit:</label>
      <div class="row g-3 align-items-center">
        <div class="col-md-6">
          <select class="form-control" id="filterHospital">
            <option selected value="">-- Pilih Rumah Sakit --</option>
            @foreach ($hospitals as $hospital)
              <option value="{{ $hospital->id }}">{{ $hospital->name }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-md-6 text-md-end">
          <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalAddPatient">
            <i class="fa fa-plus"></i> Tambah Pasien
          </button>
        </div>
      </div>
    </div>
  </div>

  {{-- Tabel --}}
  <div class="card shadow mb-4">
    <div class="card-header py-3"><h5 class="m-0 font-weight-bold text-primary">Data Pasien</h5></div>
    <div class="card-body">
      <div class="table-responsive">
        <table class="table table-bordered align-middle" id="tblPatients" width="100%" cellspacing="0">
          <thead>
            <tr><th>Nama</th><th>No Telepon</th><th>Alamat</th><th style="width:140px;">Aksi</th></tr>
          </thead>
          <tfoot>
            <tr><th>Nama</th><th>No Telepon</th><th>Alamat</th><th>Aksi</th></tr>
          </tfoot>
          <tbody></tbody>
        </table>
      </div>
    </div>
  </div>

  <div class="modal fade" id="modalAddPatient" tabindex="-1" aria-labelledby="modalAddPatientLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg"><div class="modal-content">
      <form id="formAdd" action="{{ route('patients.store') }}" method="POST">
        @csrf
        <div class="modal-header">
          <h5 class="modal-title" id="modalAddPatientLabel">Tambah Pasien</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Rumah Sakit <span class="text-danger">*</span></label>
            <select name="hospital_id" class="form-control" required>
              <option value="" selected disabled>-- Pilih Rumah Sakit --</option>
              @foreach ($hospitals as $hospital)
                <option value="{{ $hospital->id }}">{{ $hospital->name }}</option>
              @endforeach
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label">Nama <span class="text-danger">*</span></label>
            <input type="text" name="name" class="form-control" placeholder="Nama Pasien" required>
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
    </div></div>
  </div>

  <div class="modal fade" id="modalEditPatient" tabindex="-1" aria-labelledby="modalEditPatientLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg"><div class="modal-content">
      <form id="formEdit" action="#" method="POST">
        @csrf @method('PUT')
        <div class="modal-header">
          <h5 class="modal-title" id="modalEditPatientLabel">Edit Pasien</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Rumah Sakit <span class="text-danger">*</span></label>
            <select id="edit_hospital_id" name="hospital_id" class="form-control" required>
              <option value="" disabled>-- Pilih Rumah Sakit --</option>
              @foreach ($hospitals as $hospital)
                <option value="{{ $hospital->id }}">{{ $hospital->name }}</option>
              @endforeach
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label">Nama <span class="text-danger">*</span></label>
            <input type="text" id="edit_name" name="name" class="form-control" required>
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
    </div></div>
  </div>
@endsection
