@extends('templates.main')
@section('content')
<style>
  .timer {
    width: 100%;
    display: flex;
    justify-content: space-between;
    margin-top: 30px;
  }

  .sub_timer {
    width: 220px;
    background: rgba(255, 255, 255, 0.19);
    backdrop-filter: blur(20px);
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 5px 5px 5px #f2f2f2;
  }

  .digit {
    color: #333;
    font-weight: lighter;
    font-size: 70px;
    text-align: center;
    padding: 0.5rem 0;
  }

  .digit_name {
    color: #333;
    background: #fff;
    text-align: center;
    padding: 0.6rem 0;
    font-size: 20px;
  }
</style>

<div id="main">
  <header class="mb-3">
    <a href="#" class="burger-btn d-block d-xl-none">
      <i class="bi bi-justify fs-3"></i>
    </a>
  </header>
  <div class="page-heading">
    <h3>Pengumuman</h3>
    <div class="tes-alert"></div>
  </div>
  <div class="page-content">
    <section class="row">
      <div class="col-12">
        <div class="card">
          <div class="card-content">
            <div class="card-body bg-slate-400">
              <div class="countdown-timer">
                <div class="timer">
                  <div class="sub_timer">
                    <h1 id="days" class="digit">00</h1>
                    <p class="digit_name">Hari</p>
                  </div>
                  <div class="sub_timer">
                    <h1 id="hours" class="digit">00</h1>
                    <p class="digit_name">Jam</p>
                  </div>
                  <div class="sub_timer">
                    <h1 id="minutes" class="digit">00</h1>
                    <p class="digit_name">Menit</p>
                  </div>
                  <div class="sub_timer">
                    <h1 id="seconds" class="digit">00</h1>
                    <p class="digit_name">Detik</p>
                  </div>
                </div>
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

@section('script')
<script>
  let endDate = new Date("{{ $periode->announcement }}").getTime();
  // let endDate = new Date("2023-08-23 17:12:30").getTime();

  let timer = setInterval(function() {
    let now = new Date().getTime();

    let timeRemaining = endDate - now;

    let days = Math.floor(timeRemaining / (1000 * 60 * 60 * 24));
    let hours = Math.floor((timeRemaining % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
    let minutes = Math.floor((timeRemaining % (1000 * 60 * 60)) / (1000 * 60));
    let seconds = Math.floor((timeRemaining % (1000 * 60)) / 1000);

    document.getElementById("days").innerHTML = days;
    document.getElementById("hours").innerHTML = hours;
    document.getElementById("minutes").innerHTML = minutes;
    document.getElementById("seconds").innerHTML = seconds;

    if (timeRemaining <= 0) {
      clearInterval(timer);
      document.getElementById("days").innerHTML = "00";
      document.getElementById("hours").innerHTML = "00";
      document.getElementById("minutes").innerHTML = "00";
      document.getElementById("seconds").innerHTML = "00";

      let announcementMessage = document.createElement("div");
      announcementMessage.className = "alert alert-primary";
      announcementMessage.innerHTML = "Pengumuman telah selesai, segera cek email anda!";
      
      let tesAlert = document.querySelector(".tes-alert");
      tesAlert.appendChild(announcementMessage);
    }
  }, 1000);
</script>
@endsection