@extends('templates.main')

@section('content')
<div id="main">
  <header class="mb-3">
    <a href="#" class="burger-btn d-block d-xl-none">
      <i class="bi bi-justify fs-3"></i>
    </a>
  </header>
  <div class="page-heading">
    <h3>Matriks Keputusan</h3>
  </div>
  <div class="page-content">
    <section class="row">
      <div class="col-12">
        <div class="card">
          <div class="card-content">
            <div class="card-body">
              <p class="card-text">
                Keterangan Kriteria C<sub>i</sub><br><br>
                @foreach ($criterias as $criteria)
                <tr>
                  <td>{{ $criteria->criteria }} - {{ $criteria->information }}<br>
                  </td>
                </tr>
                @endforeach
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
            <hr>
            <div class="table-responsive">
              <table class="table table-striped mb-0">
                <tr class="table-danger">
                  <th>Alternatif</th>
                  @foreach ($criterias as $criteria)
                  <th>{{ $criteria->criteria }}</th>
                  @endforeach
                </tr>

                @php
                $hasData = false;
                @endphp
                @foreach ($forms as $key => $form)
                @if ($form->status == 'accept')
                @php
                $hasData = true;
                @endphp
                <tr>
                  <td>A<sub>{{ ($forms->currentPage() - 1) * $forms->perPage() + $loop->iteration }}</sub> {{
                    $form->name }}</td>
                  <td>{{ $form->ipk }}</td>
                  <td>{{ $form->achievement }}</td>
                  <td>{{ $form->salary }}</td>
                  <td>{{ $form->semester }}</td>
                </tr>
                @endif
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
            @if ($forms instanceof \Illuminate\Pagination\LengthAwarePaginator && $forms->count() > 0)
            <div class="row mt-3">{{ $forms->appends(['periode' => $selectedPeriodeId])->links() }}</div>
            @endif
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
        const url = '{{ route("decisionMatrix") }}';
        window.location.href = selectedPeriodeId ? `${url}?periode=${selectedPeriodeId}` : url;
    });
</script>
@endsection