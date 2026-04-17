@extends('templates.main')
@section('content')

<div id="main">
  <header class="mb-3">
    <a href="#" class="burger-btn d-block d-xl-none">
      <i class="bi bi-justify fs-3"></i>
    </a>
  </header>
  <div class="page-heading">
    <h3>Detail Alternatif</h3>
  </div>
  <div class="page-content">
    <section class="row">
      <div class="card">
        <div class="card-header">
          <h4 class="card-title">Data Alternatif</h4>
        </div>

        <div class="card-body">
          <div class="row">
            <div class="col">
              <div class="form-group">
                <label for="basicInput">Nim</label>
                <input type="text" class="form-control mb-3" name="information" value="{{ $data->nim }}" disabled>
              </div>
              <div class="form-group">
                <label for="basicInput">Nama</label>
                <input type="text" class="form-control mb-3" name="information" value="{{ $data->name }}" disabled>
              </div>
              <div class="form-group">
                <label for="basicInput">Jurusan</label>
                <input type="text" class="form-control mb-3" name="information" value="{{ $data->major }}" disabled>
              </div>
              <div class="form-group">
                <label for="basicInput">Email</label>
                <input type="text" class="form-control mb-3" name="information" value="{{ $data->email }}" disabled>
              </div>
              <div class="form-group">
                <a class="btn btn-warning btn-sm" href="{{ route('alternatif.index') }}"> Back</a>
              </div>
            </div>
          </div>
        </div>

      </div>
    </section>
  </div>
  @include('templates.partials.footer')
</div>

@endsection