@extends('templates.main')
@section('content')
<div id="main">
  <header class="mb-3">
    <a href="#" class="burger-btn d-block d-xl-none">
      <i class="bi bi-justify fs-3"></i>
    </a>
  </header>
  <div class="page-heading">
    <h3>Hai, {{ Auth::user()->name }}</h3>
  </div>
  <div class="page-content">
    <section class="row">
      <div class="col-12">
        <div class="card">
          <div class="card-header">
            <h4>Sistem Pendukung Keputusan Kelayakan Penerima Beasiswa PPA</h4>
          </div>
          <div class="card-content">
            <div class="card-body">
              <p class="card-text">
                ROC adalah metode yang berfokus pada prioritas kriteria pertama, yang merupakan kriteria utama. Pada
                metode
                ini, kriteria dibobotkan sesuai dengan kepentingannya dengan memberikan bobot pada setiap kriteria
                menurut
                peringkat berdasarkan evaluasi prioritas. Dalam hal ini, kriteria ke satu lebih penting dari
                kriteria ke
                dua, kriteria ke dua lebih penting dari kriteria ke tiga, dan seterusnya sampai kriteria ke n.
                <br><br>
                Sedangkan MAUT adalah metode yang digunakan untuk membuat perbandingan kuantitatif ketika
                menggabungkan
                perkiraan biaya, dan risiko. Kriteria yang termasuk dalam alternatif dapat membantu memecahkan
                masalah, dan
                untuk menemukan alternatif yang diinginkan seseorang, nilai keunggulan yang telah ditentukan dapat
                dikalikan
                bersama. Metode MAUT menggunakan nilai dalam rentang 0-1 menggantikan beberapa kepentingan, dengan
                nol
                menjadi pilihan terburuk dan satu menjadi pilihan terbaik.
              </p>
              <hr>
              <p class="card-text">
                Langkah Penyelesaian Rank Order Centroid (ROC) dan Multi-Attribute Utility Theory (MAUT) adalah
                sebagai berikut
                :
              </p>
              <ol type="1">
                <li>Menentukan kriteria-kriteria yang akan dijadikan acuan. dalam
                  pengambilan keputusan.
                </li>
                <li>Menentukan nilai bobot dari tiap kriteria tersebut.</li>
                <li>Membuat matriks keputusan.</li>
                <li>Membuat Nilai Utilitas Marjinal</li>
                <li>Membuat Nilai Utilitas Akhir</li>
              </ol>
            </div>
          </div>
        </div>
      </div>
    </section>
  </div>
  @include('templates.partials.footer')
</div>

@endsection