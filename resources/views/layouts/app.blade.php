<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>


    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="shortcut icon" href="{{ asset('assets/images/favicon.ico') }}" type="image/x-icon">

    <!-- Libs CSS -->
    <link rel="stylesheet" href="{{ asset('assets/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }} ">
    <link rel="stylesheet" href="{{ asset('assets/libs/fullcalendar/main.min.css') }} ">
    <link rel="stylesheet" href="{{ asset('assets/libs/quill/dist/quill.snow.css') }} ">

    <!-- Theme CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/theme.min.css') }}?v={{ filemtime(public_path('assets/css/theme.min.css')) }}">
    <title> @yield('page-title') {{ env('APP_NAME') }}</title>
    @yield('css')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker.min.css">

</head>

<body>
    <div class="dashboard-main-wrapper">
        @include('layouts.dashboard-header')
        @include('layouts.sidebars.left-sidebar')
        <div class="dashboard-wrapper">
            <div class="dashboard-ecommerce">
                <div class="container-fluid dashboard-content ">
                    @yield('main-content')
                </div>
            </div>
            <div class="footer">
                <div class="container-fluid">
                    <div class="row">
                        <div class="copy-right col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12">
                            © {{ date('Y') }} {{ env('APP_NAME') }}. All Right Reserved
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <!-- Libs JS -->
    <script src="{{ asset('assets/libs/jquery/dist/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.24.0/moment.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js"></script>

    <script>
         $(document).ready(function() {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
        });
            $('.datepicker').datepicker({
                'format': 'dd-mm-yyyy'
            });
         
         

            $('#date_of_dose1').on('change', function(e) {
               
                $.ajax({
                    type:'POST',
                    url:"{{ route('set_dose_date_1') }}",
                    data:{date:$('#date_of_dose1').val()},
                    success:function(data){
                        console.log(data)
                    }
                });
            });

            $('#date_of_dose2').on('change', function(e) {
               
               $.ajax({
                   type:'POST',
                   url:"{{ route('set_dose_date_2') }}",
                   data:{date:$('#date_of_dose2').val()},
                   success:function(data){
                       console.log(data)
                   }
               });
           });

           $('#date_of_dose3').on('change', function(e) {
               
               $.ajax({
                   type:'POST',
                   url:"{{ route('set_dose_date_3') }}",
                   data:{date:$('#date_of_dose3').val()},
                   success:function(data){
                       console.log(data)
                   }
               });
           });
    </script>
    @if (session('success'))
        <script>
            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 2000,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.addEventListener('mouseenter', Swal.stopTimer)
                    toast.addEventListener('mouseleave', Swal.resumeTimer)
                }
            })
            Toast.fire({
                icon: 'success',
                title: '{{ session('success') }}'
            })
        </script>
    @endif
    
     @if (session('error'))
        <script>
            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 4000,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.addEventListener('mouseenter', Swal.stopTimer)
                    toast.addEventListener('mouseleave', Swal.resumeTimer)
                }
            })
            Toast.fire({
                icon: 'warning',
                title: '{{ session('error') }}'
            })
        </script>
    @endif
    @yield('javascript')
</body>

</html>
