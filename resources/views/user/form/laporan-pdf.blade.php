<style type="text/css">
  .img-wrapper {
    text-align: center;
    margin-bottom: 15px;
  }

  table tr td,
  table tr th {
    font-size: 12pt;
  }

  .table {
    font-family: sans-serif;
    color: #232323;
    border-collapse: collapse;
    width: auto;
    margin: auto;
  }

  .table tr th {
    background: #3089af;
    color: #fff;
    font-weight: normal;
  }

  .table,
  th,
  td {
    border: 1px solid #999;
    padding: 8px 20px;
  }

  .table tr:hover {
    background-color: #f5f5f5;
  }

  .table tr:nth-child(even) {
    background-color: #f2f2f2;
  }
</style>
<div class="img-wrapper">
  <img src="data:image/png;base64,<?= base64_encode(file_get_contents($imgPath)) ?>" style="width:700px">
</div>
<center>
  <h3>Data 15 mahasiswa yang masuk kedalam list <br>kelayakan penerima beasiswa PPA</h3>
</center>

<table class='table'>
  <thead>
    <tr>
      <th>alternatif</th>
      <th>jurusan</th>
      <th>Nilai Akhir</th>
      <th>Rangking kelayakan</th>
    </tr>
  </thead>
  <tbody>
    @foreach ($datas as $key => $item)
    @if ($loop->iteration <= 15) <tr>
      <td>{{ $item->user->name }}</sub></td>
      <td>{{ $item->user->major }}</sub></td>
      <td>{{ number_format($item->final_score, 5) }}</td>
      <td>{{ $loop->iteration }}</td>
      </tr>
      @endif
      @endforeach
  </tbody>
</table>