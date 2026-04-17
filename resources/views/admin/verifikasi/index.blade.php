@extends('templates.main')
@section('content')

<div id="main">
  <header class="mb-3">
    <a href="#" class="burger-btn d-block d-xl-none">
      <i class="bi bi-justify fs-3"></i>
    </a>
  </header>
  <div class="page-heading">
    <h3>Verifikasi Data</h3>
  </div>
  <div class="page-content">
    <section class="row">
      <div class="col-12">
        <div class="card">

          <div class="card-header">
            <h4 class="card-title">Tabel data dari semua pendaftar</h4>
            <div class="form-group mt-4">
              <label for="periode">Pilih Periode:</label>
              <select style="width: 290px" class="form-control" id="periodeId" name="periode">
                <option value="">Semua Periode</option>
                @foreach ($periodes as $periode)
                <option value="{{ $periode->id }}" {{ $selectedPeriodeId==$periode->id ? 'selected' : '' }}>
                  {{ $periode->periode }}
                </option>
                @endforeach
              </select>
            </div>
          </div>
          <div class="card-content">
            <div class="table-responsive">

              <table class="table table-striped mb-0">
                <tr>
                  <th>No</th>
                  <th>Name</th>
                  <th>Ipk</th>
                  <th>Prestasi</th>
                  <th>Gaji Orangtua</th>
                  <th>Semester</th>
                  <th>Periode</th>
                  <th>Status</th>
                  <th>Aksi</th>
                </tr>

                @php
                $hasData = false;
                @endphp
                @forelse ($forms as $form)
                @if ($form->status == 'pending')
                @php
                $hasData = true;
                @endphp
                <tr>
                  <td>{{ $loop->iteration }}</td>
                  <td>{{ $form->user->name }}</td>
                  <td>{{ $form->ipk }}</td>
                  <td>{{ $form->achievement }}</td>
                  <td>{{ $form->salary }}</td>
                  <td>{{ $form->semester }}</td>
                  <td>{{ $form->periode->periode }}</td>
                  <td>{{ $form->status }}</td>
                  <td>
                    <a href="{{ route('forms.verifikasiDataEdit', $form->id) }}" class='btn btn-primary btn-sm'>Terima /
                      Tolak</a>
                    <a href="{{ route('forms.show', $form->id) }}" class='btn btn-info btn-sm'>Show
                      All</a>
                  </td>
                </tr>
                @endif
                @empty
                @endforelse

                @if (!$hasData)
                <tr>
                  <td colspan="8" class="text-center py-4">
                    <span class="text-danger">Tidak ada data yang sesuai</span>
                  </td>
                </tr>
                @endif

              </table>
            </div>
          </div>
        </div>
      </div>
    </section>
  </div>
  @include('templates.partials.footer')
</div>

@endsection

@section('script')
<script>
  document.getElementById('periodeId').addEventListener('change', function() {
        const selectedPeriodeId = this.value;
        // console.log('d');
        const url = '{{ route("forms.verifikasiData") }}';
        window.location.href = selectedPeriodeId ? `${url}?periode=${selectedPeriodeId}` : url;
    });
</script>
@endsection