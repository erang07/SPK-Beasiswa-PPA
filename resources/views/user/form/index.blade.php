@extends('templates.main')

@section('content')
<div id="main">
  <header class="mb-3">
    <a href="#" class="burger-btn d-block d-xl-none">
      <i class="bi bi-justify fs-3"></i>
    </a>
  </header>
  <div class="page-heading">
    <h3>Pendaftaran</h3>
  </div>
  @if (session()->has('success'))
  <div class="alert alert-success">
    {{ session()->get('success') }}
  </div>
  @endif
  <div class="page-content">
    <section class="row">
      <div class="col-12">
        <div class="card">
          <div class="card-header">
            <h4 class="card-title">Pendaftaran Beasiswa</h4>
            <p>
              Form pendaftaran pada beasiswa PPA adalah formulir yang harus diisi oleh calon penerima
              beasiswa untuk
              mengajukan permohonan. Formulir ini mencakup berbagai informasi pribadi dan akademik yang
              diperlukan untuk
              mengevaluasi kelayakan calon penerima beasiswa. Dimana mahasiswa akan memasukkan data yang
              sesuai dengan
              form yang telah disediakan. Persyaratan meliputi: <br>
              1. Upload Kartu Tanda Mahasiswa (KTM) <br>
              2. Upload bukti prestasi <sup>*</sup>jika ada <br>
              3. Upload bukti tidak menerima beasiswa lainnya <br>
              4. Rekomendasi dari Wakil Dekan Bidang Kemahasiswaan dan Alumni <br>
              5. Upload Kartu Keluarga (KK) <br>
              6. Upload transkrip ipk <br><br>
              Setelah upload persyaratan, dimohon untuk memasukkan data sesuai dengan persyaratan
              tersebut. Seperti IPK,
              Prestasi, Gaji Orangtua dan Semester
            </p>
          </div>
          <div class="card-content">
            <?php
            if(empty($formIdUser)) {
              if(strtotime($periodeActive->cutoff_end) > time()) {
             ?>
            <button type="button" class="btn btn-outline-primary btn-sm mx-4" data-bs-toggle="modal"
              data-bs-target="#inlineForm">
              Pendaftaran Beasiswa
            </button>
            <?php 
              } else {
                 ?>
            <button type="button" class="btn btn-outline-primary btn-sm mx-4" disabled>
              Pendaftaran Beasiswa telah selesai
            </button>
            <?php
              }
          } else {
          ?>
            <button type="button" class="btn btn-outline-secondary btn-sm mx-4" disabled>
              Anda Telah Mendaftar <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                class="bi bi-check" viewBox="0 0 16 16">
                <path
                  d="M10.97 4.97a.75.75 0 0 1 1.07 1.05l-3.99 4.99a.75.75 0 0 1-1.08.02L4.324 8.384a.75.75 0 1 1 1.06-1.06l2.094 2.093 3.473-4.425a.267.267 0 0 1 .02-.022z" />
              </svg>
            </button>
            <?php } ?>
            {{-- <a href="{{ route('requirements.create') }}" class="btn btn-outline-success btn-sm">
              Upload Persyaratan
            </a> --}}
            <hr>

          </div>
        </div>
      </div>
    </section>
  </div>
  {{-- data --}}
  <div class="modal fade text-left" id="inlineForm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel33"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title" id="myModalLabel33">Form Pendaftaran</h4>
          <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
            <i data-feather="x"></i>
          </button>
        </div>
        {{-- <form action="{{ route('forms.store') }}" method="POST">
          @csrf
          <div class="modal-body">
            <div class="form-group">
              <label>Nama: </label>
              <input type="text" name="user_id" value="{{ $user->name }}" class="form-control" disabled>
            </div>
            <div class="form-group">
              <label>Ipk: </label>
              <input type="text" name="ipk" placeholder="contoh 3.55" class="form-control" required>
            </div>
            <div class="form-group">
              <label for="basicInput">Prestasi</label>
              <select class="form-control form-select" name="achievement">
                <option value="2">Internasional</option>
                <option value="1">Nasional</option>
                <option value="0">Tidak Ada</option>
              </select>
            </div>
            <div class="form-group">
              <label for="basicInput">Gaji OrangTua</label>
              <select class="form-control form-select" name="salary">
                <option value="0.5">> 500.000</option>
                <option value="2.5">500.000 - 2.500.000</option>
                <option value="5.0">2.500.000 - 5.000.000</option>
                <option value="7.5">5.000.000 - 7.500.000</option>
                <option value="10.0">7.500.000 - 10.000.000</option>
              </select>
            </div>
            <div class="form-group">
              <label for="basicInput">Semester</label>
              <select class="form-control form-select" name="semester">
                <option value="2">semester 2</option>
                <option value="3">semester 3</option>
                <option value="4">semester 4</option>
                <option value="5">semester 5</option>
                <option value="6">semester 6</option>
                <option value="7">semester 7</option>
                <option value="8">semester 8</option>
              </select>
            </div>
          </div>
          <input type="text" name="status" value="pending" class="form-control" hidden>
          <div class="modal-footer">
            <button type="button" class="btn btn-light-secondary" data-bs-dismiss="modal">
              <i class="bx bx-x d-block d-sm-none"></i>
              <span class="d-none d-sm-block">Close</span>
            </button>
            <button type="submit" name="submit" class="btn btn-primary ml-1">
              <i class="bx bx-check d-block d-sm-none"></i>
              <span class="d-none d-sm-block">Simpan</span>
            </button>
          </div>
        </form> --}}
        <div class="modal-body">
          <form action="{{ route('forms.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="card">
              <div class="card-body">
                <div class="progress mb-4">
                  <div class="progress-bar" role="progressbar" style="width: 33%;" aria-valuenow="33" aria-valuemin="0"
                    aria-valuemax="100">
                  </div>
                </div>
                <div class="step">
                  <h5 class="mb-3 text-center">Data Diri</h5>
                  <div class="form-group">
                    <label>Nama: </label>
                    <input type="text" name="user_id" value="{{ $user->name }}" class="form-control" disabled>
                  </div>
                  <div class="form-group">
                    <label for="basicInput">Periode</label>
                    <select class="form-control form-select" name="periode">
                      @foreach ($periodes as $key => $periode)
                      <option value="{{ $periode->id }}">{{ $periode->periode }}</option>
                      @endforeach
                    </select>
                  </div>
                  <div class="form-group">
                    <label>Ipk: </label>
                    <input type="text" name="ipk" placeholder="contoh 3.55" class="form-control" required>
                  </div>
                  <div class="form-group">
                    <label for="basicInput">Prestasi</label>
                    <select class="form-control form-select" name="achievement">
                      <option value="2">Internasional</option>
                      <option value="1">Nasional</option>
                      <option value="0">Tidak Ada</option>
                    </select>
                  </div>
                  <div class="form-group">
                    <label for="basicInput">Gaji OrangTua</label>
                    <select class="form-control form-select" name="salary">
                      <option value="0.5">
                        < 500.000</option>
                      <option value="2.5">500.000 - 2.500.000</option>
                      <option value="5.0">2.500.000 - 5.000.000</option>
                      <option value="7.5">5.000.000 - 7.500.000</option>
                      <option value="10.0">7.500.000 - 10.000.000</option>
                    </select>
                  </div>
                  <div class="form-group">
                    <label for="basicInput">Semester</label>
                    <select class="form-control form-select" name="semester">
                      <option value="2">semester 2</option>
                      <option value="3">semester 3</option>
                      <option value="4">semester 4</option>
                      <option value="5">semester 5</option>
                      <option value="6">semester 6</option>
                      <option value="7">semester 7</option>
                      <option value="8">semester 8</option>
                    </select>
                  </div>
                  <input type="text" name="status" value="pending" class="form-control" hidden>
                </div>
                <div class="step">
                  <h5 class="mb-3 text-center">Upload Berkas</h5>
                  <div class="form-group">
                    <label>Kartu Tanda Mahasiswa: <sup class="text-danger">*</sup></label>
                    <input type="file" name="ktm" class="form-control" accept="image/*, application/pdf">
                  </div>
                  <div class="form-group">
                    <label>Kartu Keluarga: <sup class="text-danger">*</sup></label>
                    <input type="file" name="kk" class="form-control" accept="image/*, application/pdf">
                  </div>
                  <div class="form-group">
                    <label>Transkrip IPK: <sup class="text-danger">*</sup></label>
                    <input type="file" name="transcript_ipk" class="form-control" accept="image/*, application/pdf">
                  </div>
                  <div class="form-group">
                    <label>Bukti Gaji Orang tua: <sup class="text-danger">*</sup></label>
                    <input type="file" name="proof_salary" class="form-control" accept="image/*, application/pdf">
                  </div>
                </div>
                <div class="step">
                  <div class="form-group">
                    <label>Rekomendasi Wakil Dekan Bidang Kemahasiswaan dan Alumni: <sup
                        class="text-danger">*</sup></label>
                    <input type="file" name="recommendation" class="form-control" accept="image/*, application/pdf">
                  </div>
                  <div class="form-group">
                    <label>Bukti Prestasi: <span class="text-sm">(Optional)</span> </label>
                    <input type="file" name="proof_achievement" class="form-control" accept="image/*, application/pdf">
                  </div>
                  <div class="form-group">
                    <label>Bukti Tidak Menerima Beasiswa Lainnya: <sup class="text-danger">*</sup></label>
                    <input type="file" name="proof_beasiswa" class="form-control" accept="image/*, application/pdf">
                  </div>
                </div>
              </div>
            </div>
            <div class="modal-footer d-flex justify-content-between">
              {{-- <div class="d-flex justify-content-between"> --}}
                <button type="button" class="btn btn-warning" id="prevBtn">Previous</button>
                <button type="button" class="btn btn-primary" id="nextBtn">Next</button>
                <button type="submit" name="submit" class="btn btn-success" id="submitBtn">Submit</button>
                {{--
              </div> --}}
            </div>
          </form>
        </div>

      </div>
    </div>
  </div>
  @include('templates.partials.footer')
</div>

<script>
  const steps = Array.from(document.querySelectorAll('.step'));
  const prevBtn = document.getElementById('prevBtn');
  const nextBtn = document.getElementById('nextBtn');
  const submitBtn = document.getElementById('submitBtn');
  const progressBar = document.querySelector('.progress-bar');
  let currentStep = 0;

  function showStep(stepIndex) {
    steps.forEach((step, index) => {
      if (index === stepIndex) {
        step.style.display = 'block';
      } else {
        step.style.display = 'none';
      }
    });

    if (stepIndex === 0) {
      prevBtn.style.display = 'none';
    } else {
      prevBtn.style.display = 'inline-block';
    }

    if (stepIndex === steps.length - 1) {
      nextBtn.style.display = 'none';
      submitBtn.style.display = 'inline-block';
    } else {
      nextBtn.style.display = 'inline-block';
      submitBtn.style.display = 'none';
    }

    // Menghitung persentase progress bar
    const progressPercent = ((stepIndex + 1) / steps.length) * 100;
    progressBar.style.width = `${progressPercent}%`;
    progressBar.setAttribute('aria-valuenow', progressPercent);
  }

  function goToNextStep() {
    currentStep++;
    showStep(currentStep);
  }

  function goToPrevStep() {
    currentStep--;
    showStep(currentStep);
  }

  showStep(currentStep);

  nextBtn.addEventListener('click', goToNextStep);
  prevBtn.addEventListener('click', goToPrevStep);
</script>
@endsection