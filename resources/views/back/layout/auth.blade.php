<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    <title> @yield('pageTitle') | PDL</title>
    <link rel="icon" href="{{asset('images/logo.png')}}" />
    <link href="{{ asset('dist/css/tabler.min.css') }}" rel="stylesheet" />
</head>

<body  class=" d-flex flex-column" style="background-image: url({{asset('images/erb.png')}});background-size: cover; background-repeat: no-repeat; background-position: center center;">

    <div class="page page-center">
        @yield('content')

    </div>
  </body>
</html>
