@extends('templates.main')
@section('content')

<div id="main">
  <header class="mb-3">
    <a href="#" class="burger-btn d-block d-xl-none">
      <i class="bi bi-justify fs-3"></i>
    </a>
  </header>
  <div class="page-heading">
    <h3>Alternatif</h3>
  </div>
  @if(session()->has('success'))
  <div class="alert alert-success">
    {{ session()->get('success') }}
  </div>
  @endif
  <div class="page-content">
    <section class="row">
      <div class="col-12">
        <div class="card">
          <div class="card-header">
            <h4 class="card-title">Tabel Alternatif</h4>
          </div>
          <div class="card-content">
            <div class="card-body">
              <p class="card-text">
                Data-data mengenai kandidat mahasiswa yang akan dievaluasi di representasikan dalam
                tabel berikut:
              </p>
            </div>
            {{-- import --}}
            <button type="button" class="btn btn-outline-primary btn-sm mx-4" data-bs-toggle="modal"
              data-bs-target="#exampleModal">
              Import Excel
            </button>
            <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel"
              aria-hidden="true">
              <div class="modal-dialog">
                <form action="{{ route('forms.importExcel') }}" method="post" enctype="multipart/form-data">
                  <div class="modal-content">
                    <div class="modal-header">
                      <h5 class="modal-title" id="exampleModalLabel">Import Excel</h5>
                      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                      {{ csrf_field() }}
                      <label>Pilih file excel</label>
                      <div class="form-group">
                        <input type="file" name="file" required="required" accept=".csv, .xls, .xlsx">
                      </div>
                    </div>
                    <div class="modal-footer">
                      <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                      <button type="submit" class="btn btn-primary">Import</button>
                    </div>
                  </div>
                </form>
              </div>
            </div>
            <hr>
            <div class="table-responsive">
              <table class="table table-striped mb-0">
                <caption>
                  Tabel Alternatif A<sub>i</sub>
                </caption>
                <tr>
                  <th>No</th>
                  <th>Name</th>
                  <th>Jurusan</th>
                  <th>Aksi</th>
                </tr>

                @foreach ($users as $user)
                @if ($user->is_admin === 0)
                <tr>
                  <td>{{ ($users->currentPage() - 1) * $users->perPage() + $loop->iteration }}</td>
                  <td>{{ $user->name }}</td>
                  <td>{{ $user->major }}</td>
                  <td>
                    <a href="{{ route('alternatif.show', $user->id) }}" class='btn btn-info btn-sm'>Show</a>
                  </td>
                </tr>
                @endif
                @endforeach
              </table>
            </div>
            <div class="row">{{ $users->links() }}</div>
          </div>
        </div>
      </div>
    </section>
  </div>
  @include('templates.partials.footer')
</div>
@endsection