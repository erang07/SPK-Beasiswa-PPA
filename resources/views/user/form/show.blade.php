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
  <div class="page-content">
    <section class="row">
      <div class="card">
        <div class="card-header">
          <h4 class="card-title">Show Data => {{ $form->user->name }}</h4>
        </div>

        <div class="card-body">
          <div class="row">
            <div class="col">
              <div class="form-group">
                <label>ktm: </label>
                <div class="form-control mb-3" style="background-color: #e9ecef">
                  <a href="{{ asset('storage/ktm/'. $form->ktm) }}" target="_blank" class="text-black">{{
                    $form->ktm }}</a>
                </div>
              </div>
              <div class="form-group">
                <label>Bukti Prestasi: </label>
                <div class="form-control mb-3" style="background-color: #e9ecef">
                  <a href="{{ asset('storage/proof_achievement/'. $form->proof_achievement) }}" target="_blank"
                    class="text-black">{{
                    $form->proof_achievement }}</a>
                </div>
              </div>
              <div class="form-group">
                <label>Bukti Tidak Mengikuti Beasiswa: </label>
                <div class="form-control mb-3" style="background-color: #e9ecef">
                  <a href="{{ asset('storage/proof_beasiswa/'. $form->proof_beasiswa) }}" target="_blank"
                    class="text-black">{{
                    $form->proof_beasiswa }}</a>
                </div>
              </div>
              <div class="form-group">
                <label>Bukti Gaji Orangtua: </label>
                <div class="form-control mb-3" style="background-color: #e9ecef">
                  <a href="{{ asset('storage/proof_salary/'. $form->proof_salary) }}" target="_blank"
                    class="text-black">{{
                    $form->proof_salary }}</a>
                </div>
              </div>
              <div class="form-group">
                <label>Bukti Rekomendasi Dekan: </label>
                <div class="form-control mb-3" style="background-color: #e9ecef">
                  <a href="{{ asset('storage/recommendation/'. $form->recommendation) }}" target="_blank"
                    class="text-black">{{
                    $form->recommendation }}</a>
                </div>
              </div>
              <div class="form-group">
                <label>Kartu keluarga: </label>
                <div class="form-control mb-3" style="background-color: #e9ecef">
                  <a href="{{ asset('storage/kk/'. $form->kk) }}" target="_blank" class="text-black">{{
                    $form->kk }}</a>
                </div>
              </div>
              <div class="form-group">
                <label>Transkrip IPK: </label>
                <div class="form-control mb-3" style="background-color: #e9ecef">
                  <a href="{{ asset('storage/transcript_ipk/'. $form->transcript_ipk) }}" target="_blank"
                    class="text-black">{{
                    $form->transcript_ipk }}</a>
                </div>
              </div>

              <div class="form-group">
                <a class="btn btn-warning btn-sm" href="{{ route('forms.verifikasiData') }}"> Back</a>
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