<head>
    <link href="/css/app.css" rel="stylesheet">

    <title>Dashboard CPS | {{ $title }}</title>
</head>
@include('surat.mgmt.partials.sidebar')
@include('surat.mgmt.partials.navbar')

<body class="flex flex-col bg-slate-200 z-10">
    @yield('dashboard-body')
    <script src="{{ asset('js/flowbite.bundle.js') }}"></script>
</body>
