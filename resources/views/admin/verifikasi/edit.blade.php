@extends('templates.main')
@section('content')

<div id="main">
  <header class="mb-3">
    <a href="#" class="burger-btn d-block d-xl-none">
      <i class="bi bi-justify fs-3"></i>
    </a>
  </header>
  <div class="page-heading">
    <h3>Status Edit</h3>
  </div>
  <div class="page-content">
    <section class="row">
      <div class="card">
        <div class="card-header">
          <h4 class="card-title">Edit Status {{ $form->user->name }}</h4>
        </div>
        <div class="card-body">
          <div class="row">
            <div class="col">
              <form action="{{ route('forms.verifikasiDataUpdate', $form->id) }}" method="POST">
                @csrf
                @method('PATCH')
                <div class="form-group">
                  <label for="basicInput">Periode</label>
                  <input type="text" class="form-control mb-3" name="periode" value="{{ $form->periode->periode }}"
                    disabled>
                </div>
                <div class="form-group">
                  <label for="basicInput">Ipk</label>
                  <input type="text" class="form-control mb-3" name="ipk" value="{{ $form->ipk }}" disabled>
                </div>
                <div class="form-group">
                  <label for="basicInput">Prestas</label>
                  <input type="text" class="form-control mb-3" name="achievement" value="{{ $form->achievement }}"
                    disabled>
                </div>
                <div class="form-group">
                  <label for="basicInput">Gaji Orangtua</label>
                  <input type="text" class="form-control mb-3" name="salary" value="{{ $form->salary }}" disabled>
                </div>
                <div class="form-group">
                  <label for="basicInput">Semester</label>
                  <input type="text" class="form-control mb-3" name="semester" value="{{ $form->semester }}" disabled>
                </div>
                <div class="form-group">
                  <label for="basicInput">Terima / Tolak</label>
                  <select class="form-control form-select" name="status">
                    <option value="accept">Terima</option>
                    <option value="reject">Tolak</option>
                  </select>
                </div>

                <div class="form-group">
                  <input type="submit" class="btn btn-info btn-sm">
                  <a class="btn btn-warning btn-sm" href="{{ route('forms.verifikasiData') }}">Back</a>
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