@extends('templates.main')

@section('content')

<div id="main">
  <header class="mb-3">
    <a href="#" class="burger-btn d-block d-xl-none">
      <i class="bi bi-justify fs-3"></i>
    </a>
  </header>
  <div class="page-heading">
    <h3>Laporan Kelayakan</h3>
  </div>
  <div class="page-content">
    <section class="row">
      <div class="col-12">
        <div class="card">
          <div class="card-content">
            <div class="card-body">
              <p class="card-text">
                Data seleksi mahasiswa yang masuk kedalam daftar 15 top kelayakan penerima beasiswa PPA.<br>
                Langkah-langkah generate data kelayakan :
              <ol type="1">
                <li>Pilih periode yang akan diambil</li>
                <li>Klik tombol Generate Data Kelayakan</li>
                <li>Kemudian, klik tombol export to pdf jika ingin dicetak menggunakan pdf</li>
              </ol>
              <span style="color: salmon">note: pastikan selalu klik generate ketika ingin pilih periode, agar bisa
                melihat hasilnya</span>
              </p>
              <div class="form-group mt-4">
                <form action="{{ route('uploadToReport') }}" method="POST">
                  @csrf
                  <label for="periode">Pilih Periode:</label>
                  <select style="width: 290px" class="form-control" id="periodeId" name="periode">
                    <option value="">Pilih Periode</option>
                    @foreach ($periodes as $periode)
                    <option value="{{ $periode->id }}" {{ $selectedPeriodeId==$periode->id ? 'selected' : '' }}>
                      {{ $periode->periode }}
                    </option>
                    @endforeach
                  </select>
                  <button type="submit" class="btn btn-outline-success btn-sm mt-3" id="generateButton">Generate Data
                    Kelayakan</button>
                  <a href="{{ route('laporanAkhirPDF') }}" class="btn btn-outline-primary btn-sm mt-3"
                    target="_blank">Export to
                    PDF</a>
                </form>
              </div>
              <div class="table-responsive mt-5">
                <table class="table table-striped mb-0">
                  <tr class="table-danger">
                    <th colspan="1">alternatif</th>
                    <th colspan="2">Nilai Akhir</th>
                    <th>Rangking kelayakan</th>
                  </tr>

                  @php
                  $hasData = false;
                  @endphp
                  @foreach ($datas as $key => $item)
                  @if ($loop->iteration <= 15) @php $hasData=true; @endphp <tr>
                    <td colspan="1">{{ $item->user->name }}</sub></td>
                    <td colspan="2">{{ number_format($item->final_score, 5) }}</td>
                    <td>{{ $loop->iteration }}</td>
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
        const url = '{{ route("laporanAkhir") }}';
        window.location.href = selectedPeriodeId ? `${url}?periode=${selectedPeriodeId}` : url;
    });
</script>
@endsection