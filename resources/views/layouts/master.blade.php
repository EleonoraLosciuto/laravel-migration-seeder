<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="favicon.svg" type="image/x-icon">
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    <title>@yield('page-title')</title>
</head>

<body>

@include('partials/header')

@yield('content')

</body>
</html>