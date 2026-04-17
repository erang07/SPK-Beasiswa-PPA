<!doctype html>
<html lang="en">

<head>
  @include('templates.partials.head')
</head>

<body>
  {{-- <script src="./dist/js/demo-theme.min.js?1674944402"></script> --}}
  <div class="app">
    <!-- Sidebar -->

    @include('templates.partials.sidebar')

    @yield('content')

  </div>
  @include('templates.partials.js')
  {{-- script --}}
  {{-- @include('templates.partials.script') --}}
  @yield('script')
</body>

</html>