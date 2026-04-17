@extends('templates.main')
@section('content')

<div id="main">
  <header class="mb-3">
    <a href="#" class="burger-btn d-block d-xl-none">
      <i class="bi bi-justify fs-3"></i>
    </a>
  </header>
  <div class="page-heading">
    <h3>Kriteria Edit</h3>
  </div>
  <div class="page-content">
    <section class="row">
      <div class="card">
        <div class="card-header">
          <h4 class="card-title">Edit Data {{ $criteria->criteria }}</h4>
        </div>

        <div class="card-body">
          <div class="row">
            <div class="col">
              <form action="{{ route('criterias.update', $criteria->id) }}" method="POST">
                @csrf
                @method('PATCH')
                <div class="form-group">
                  <label for="basicInput">Keterangan</label>
                  <input type="text" class="form-control mb-3" name="information" value="{{ $criteria->information }}">
                </div>
                <div class="form-group">
                  <label for="basicInput">Benefit / Cost</label>
                  <select class="form-control form-select" name="type">
                    <option value="benefit">Benefit</option>
                    <option value="cost">Cost</option>
                  </select>
                </div>
                <div class="form-group">
                  <input type="submit" class="btn btn-info btn-sm">
                  <a class="btn btn-warning btn-sm" href="{{ route('criterias.index') }}"> Back</a>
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