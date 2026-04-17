@extends('templates.main')

@section('content')

<div id="main">
  <header class="mb-3">
    <a href="#" class="burger-btn d-block d-xl-none">
      <i class="bi bi-justify fs-3"></i>
    </a>
  </header>
  <div class="page-heading">
    <h3>Matriks Nilai Utilitas Akhir</h3>
  </div>
  <div class="page-content">
    <section class="row">
      <div class="col-12">
        <div class="card">
          <div class="card-content">
            <div class="card-body">
              <p class="card-text">
                Rumus dari proses menghitung nilai utilitas akhir :<br><br>
                u<sub>ij</sub> = ∑(<sub>i=1</sub>)<sup>^m</sup>u<sub>ij</sub> * w<sub>ij</sub>
              </p>
              <div class="form-group mt-5">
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
            </div>
            {{-- <form action="{{ route('uploadToReport') }}" method="POST">
              @csrf
              <button type="submit" class="btn btn-outline-primary btn-sm m-2">upload to report</button>
            </form> --}}
            <div class="table-responsive">
              <table class="table table-striped mb-0">
                <tr class="table-danger">
                  <th colspan="1">alternatif</th>
                  <th colspan="2">Nilai Akhir</th>
                  {{-- <th>Rangking kelayakan</th> --}}
                </tr>

                @php
                // $result = arsort($results);
                $name = null;
                $hasData = false;
                @endphp
                @foreach ($results as $key => $item)
                @php
                $hasData = true;
                @endphp
                <tr>
                  <td colspan="1">A<sub>{{ $key + 1 }}</sub></td>
                  <td colspan="2">{{ number_format($item, 5) }}</td>
                  {{-- <td>{{ $loop->iteration }}</td> --}}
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
        const url = '{{ route("resultMatrix") }}';
        window.location.href = selectedPeriodeId ? `${url}?periode=${selectedPeriodeId}` : url;
    });
</script>
@endsection