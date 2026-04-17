@extends('templates.main')

@section('content')

<div id="main">
  <header class="mb-3">
    <a href="#" class="burger-btn d-block d-xl-none">
      <i class="bi bi-justify fs-3"></i>
    </a>
  </header>
  <div class="page-heading">
    <h3>Matriks Nilai Utilitas Normalisasi</h3>
  </div>
  <div class="page-content">
    <section class="row">
      <div class="col-12">
        <div class="card">
          <div class="card-content">
            <div class="card-body">
              <p class="card-text">
                Rumus dari proses menghitung nilai normalisasi :<br><br>
                r<sub>ij</sub> = (r<sub>ij</sub> - min(r<sub>ij</sub>)) / (max(r<sub>ij</sub>) - min(r<sub>ij</sub>))
                digunakan untuk nilai <b>benefit</b><br>
                r<sub>ij</sub> = 1 + ((r<sub>ij</sub> - min(r<sub>ij</sub>)) / (max(r<sub>ij</sub>) -
                min(r<sub>ij</sub>)))
                digunakan untuk nilai <b>cost</b>
              </p>
            </div>
            <div class="form-group card-body">
              <label for="periode">Pilih Periode:</label>
              <select style="width: 290px" class="form-control" id="periodeId" name="periode">
                {{-- <option value="">Pilih Periode</option> --}}
                @foreach ($periodes as $periode)
                <option value="{{ $periode->id }}" {{ $selectedPeriodeId==$periode->id ? 'selected' : '' }}>
                  {{ $periode->periode }}
                </option>
                @endforeach
              </select>
            </div>
            <div class="table-responsive">
              <table class="table table-striped mb-0">
                <tr class="table-danger">
                  <th rowspan="2">alternatif</th>
                  @foreach ($criterias as $criteria)
                  <th>{{ $criteria->information }}</th>
                  @endforeach
                </tr>
                <tr class="table-danger">
                  @foreach ($criterias as $criteria)
                  <th>{{ $criteria->criteria }}</th>
                  @endforeach
                </tr>

                @php
                $hasData = false;
                @endphp
                @foreach ($result as $key => $item)
                @php
                $count = count($item);
                $hasData = true;
                @endphp
                <tr>
                  <td>A<sub>{{ $key + 1 }}</sub></td>
                  @foreach ($item as $data)
                  <td>{{ number_format($data, 3) }}</td>
                  @endforeach
                </tr>
                @endforeach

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
        const url = '{{ route("normalisasiMatrix") }}';
        window.location.href = selectedPeriodeId ? `${url}?periode=${selectedPeriodeId}` : url;
    });
</script>
@endsection