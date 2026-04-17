<?php 
use Carbon\Carbon;
?>

@extends('templates.main')
@section('content')

<div id="main">
  <header class="mb-3">
    <a href="#" class="burger-btn d-block d-xl-none">
      <i class="bi bi-justify fs-3"></i>
    </a>
  </header>
  <div class="page-heading">
    <h3>Periode</h3>
  </div>
  <div class="page-content">
    <section class="row">
      <div class="col-12">
        <div class="card">

          <div class="card-header">
            <h4 class="card-title">Tabel Periode</h4>
          </div>
          <div class="card-content">
            <div class="ml-4">
            <button type="button" class="btn btn-outline-success btn-sm m-2 ms-4" data-bs-toggle="modal"
              data-bs-target="#inlineForm">
              Tambah Periode
            </button>
          </div>
            @if(session()->has('success'))
            <div class="alert alert-success">
              {{ session()->get('success') }}
            </div>
            @endif
            <hr>
            <div class="table-responsive">
              <table class="table table-striped mb-0">
                <caption>
                  Tabel Periode
                </caption>

                <tr>
                  <th>No</th>
                  <th>Periode</th>
                  <th>Status</th>
                  <th>Batas Awal</th>
                  <th>Batas Akhir</th>
                  <th>Tanggal Pengumuman</th>
                  <th>Aksi</th>
                </tr>

                @foreach ($periodes as $key => $periode)
                <tr>
                  <td>{{ $loop->iteration }}</td>
                  <td>{{ $periode->periode }}</td>
                  @if ($periode->status == 'active')
                  <td>Aktif</td>
                  @else
                  <td>Tidak Aktif</td>
                  @endif
                  @if ($periode->cutoff_start !== NULL)                      
                  <td>{{ Carbon::parse($periode->cutoff_start)->format('d F Y') }}</td>
                  @else
                  <td><i>Belum di set</i></td>
                  @endif
                  @if ($periode->cutoff_end !== NULL)                      
                  <td>{{ Carbon::parse($periode->cutoff_end)->format('d F Y') }}</td>
                  @else
                  <td><i>Belum di set</i></td>
                  @endif
                  @if ($periode->announcement !== NULL)                      
                  <td>{{ Carbon::parse($periode->announcement)->format('d F Y') }}</td>
                  @else
                  <td><i>Belum di set</i></td>
                  @endif                              
                  <td>
                    <form action="{{ route('periodes.destroy',$periode->id) }}" method="POST">
                      @csrf
                      @method("DELETE")
                      <a href="{{ route('periodes.edit', $periode->id) }}" class='btn btn-info btn-sm'>Edit</a>

                      <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                  </td>
                </tr>
                @endforeach

              </table>
            </div>
          </div>
        </div>
      </div>
    </section>
  </div>
  <div class="modal fade text-left" id="inlineForm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel33"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title" id="myModalLabel33">Tambah Periode </h4>
          <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
            <i data-feather="x"></i>
          </button>
        </div>
        <form action="{{ route('periodes.store') }}" method="POST">
          @csrf

          <div class="modal-body">
            <div class="form-group">
              <label>Periode: </label>
              <input type="text" name="periode" placeholder="contoh: 2022/2023" class="form-control" required>
            </div>
            <div class="form-group">
              <label for="basicInput">Status</label>
              <select class="form-control form-select" name="status">
                <option value="active">Aktif</option>
                <option value="inactive">Tidak Aktif</option>
              </select>
            </div>
            <div class="form-group">
            <label>Batas Awal: </label>
              <input type="date" name="cutoff_start" class="form-control" required>
            </div>
            <div class="form-group">
            <label>Batas Akhir: </label>
              <input type="date" name="cutoff_end" class="form-control" required>
            </div>
            <div class="form-group">
            <label>Tanggal Pengumuman: </label>
              <input type="date" name="announcement" class="form-control" required>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-light-secondary" data-bs-dismiss="modal">
              <i class="bx bx-x d-block d-sm-none"></i>
              <span class="d-none d-sm-block">Close</span>
            </button>
            <button type="submit" name="submit" class="btn btn-primary ml-1">
              <i class="bx bx-check d-block d-sm-none"></i>
              <span class="d-none d-sm-block">Simpan</span>
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
  @include('templates.partials.footer')
</div>

@endsection