@extends('templates.main')
@section('content')

<div id="main">
  <header class="mb-3">
    <a href="#" class="burger-btn d-block d-xl-none">
      <i class="bi bi-justify fs-3"></i>
    </a>
  </header>
  <div class="page-heading">
    <h3>Periode Edit</h3>
  </div>
  <div class="page-content">
    <section class="row">
      <div class="card">
        <div class="card-header">
          <h4 class="card-title">Edit Priode {{ $periode->periode }}</h4>
        </div>

        <div class="card-body">
          <div class="row">
            <div class="col">
              <form action="{{ route('periodes.update', $periode->id) }}" method="POST">
                @csrf
                @method('PATCH')
                <div class="form-group">
                  <label for="basicInput">Periode</label>
                  <input type="text" class="form-control mb-3" name="periode" value="{{ $periode->periode }}" disabled>
                </div>
                <div class="form-group">
                  <label for="basicInput">Status</label>
                  <select class="form-control form-select" name="status">
                    <option value="active">Aktif</option>
                    <option value="inactive">Tidak Aktif</option>
                  </select>
                </div>
                <div class="form-group">
                  <label for="basicInput">Batas Awal</label>
                  <input type="date" class="form-control mb-3" name="cutoff_start" value="{{ $periode->cutoff_start }}">
                </div>
                <div class="form-group">
                  <label for="basicInput">Batas Akhir</label>
                  <input type="date" class="form-control mb-3" name="cutoff_end" value="{{ $periode->cutoff_end }}">
                </div>
                <div class="form-group">
                  <label for="basicInput">Tanggal Pengumuman</label>
                  <input type="date" class="form-control mb-3" name="announcement" value="{{ $periode->announcement }}">
                </div>
                <div class="form-group">
                  <input type="submit" class="btn btn-info btn-sm">
                  <a class="btn btn-warning btn-sm" href="{{ route('periodes.index') }}"> Back</a>
                </div>
              </form>
            </div>
          </div>
        </div>

      </div>
    </section>
  </div>
  @include('templates.partials.footer')
</div>

@endsection