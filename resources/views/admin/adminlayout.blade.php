<!DOCTYPE html>
<html lang="en">

@include('adminlayouts.header')

<body class="sb-nav-fixed">

    @include('adminlayouts.navbar')

    <div id="layoutSidenav">
        <div id="layoutSidenav_nav">

            @include('adminlayouts.sidebar')

        </div>
        <div id="layoutSidenav_content">
            <main>

                @yield('content')
            </main>

            @include('adminlayouts.footer')

        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"
        integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    {{-- <script src="/DataTables/datatables.js"></script> --}}

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous">
    </script>

    <script src="{{ asset('assets/js/scripts.js') }}"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js" crossorigin="anonymous"></script>
    {{-- 
    <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js"
        crossorigin="anonymous"></script> --}}





    <script src="https://cdn.datatables.net/2.3.5/js/dataTables.js"></script>



    {{-- <script src="{{ asset('assets/js/datatables-simple-demo.js') }}"></script> --}}

    @stack('scripts')
</body>

</html>
