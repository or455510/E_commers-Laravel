<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>لوحة التحكم</title>

    <!-- CSS من AdminLTE -->
    <link rel="stylesheet" href="{{ asset('node_modules/admin-lte/dist/css/adminlte.min.css') }}">
    <link rel="stylesheet" href="{{ asset('node_modules/admin-lte/plugins/fontawesome-free/css/all.min.css') }}">
</head>

<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

    <!-- شريط علوي -->
    @include('admin.partials.navbar')

    <!-- القائمة الجانبية -->
    @include('admin.partials.sidebar')

    <!-- محتوى الصفحة -->
    <div class="content-wrapper p-4">
        @yield('content')
    </div>

    <!-- فوتر -->
    @include('admin.partials.footer')

</div>

<!-- JS -->
<script src="{{ asset('node_modules/admin-lte/plugins/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('node_modules/admin-lte/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('node_modules/admin-lte/dist/js/adminlte.min.js') }}"></script>

</body>
</html>
