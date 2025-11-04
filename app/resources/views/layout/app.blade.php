<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-bs-theme="auto">
<head>
@include('layout.head')
@stack('head')
<title>@yield('title')</title>
</head>
<body class="container">
@yield('content')
</body>
</html>