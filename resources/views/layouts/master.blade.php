<!DOCTYPE html>
<html>

<head>
    <!-- Log on to codeastro.com for more projects! -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>NH & Sons</title>
    <!-- Tell the browser to be responsive to screen width -->
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="{{ asset('assets/bower_components/bootstrap/dist/css/bootstrap.min.css ') }}">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="{{ asset('assets/bower_components/font-awesome/css/font-awesome.min.css') }} ">
    <!-- Ionicons -->
    <link rel="stylesheet" href="{{ asset('assets/bower_components/Ionicons/css/ionicons.min.css') }} ">

    {{-- SweetAlert2 --}}
    <script src="{{ asset('assets/sweetalert2/sweetalert2.min.js') }}"></script>
    <link href="{{ asset('assets/sweetalert2/sweetalert2.min.css') }}" rel="stylesheet">


    <!-- Theme style -->
    <link rel="stylesheet" href="{{ asset('assets/dist/css/AdminLTE.min.css') }} ">
    <!-- AdminLTE Skins. We have chosen the skin-blue for this starter
          page. However, you can choose any other skin. Make sure you
          apply the skin class to the body tag so the changes take effect. -->
    <link rel="stylesheet" href="{{ asset('assets/dist/css/skins/skin-green.min.css') }} ">

    @yield('top')

    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">
        
    <style>
        /* Change Logout text color for screens smaller than 768px */
        @media screen and (max-width: 768px) {
            .btn-danger {
                /*color: black !important;*/
                /* Change this to your desired color */
                
                /*font-weight: bold;*/
                /* Optional: make it bold for better visibility */
            }
            
            .btn-info{
                color: red !important;
                font-weight: bold;
                
            }
        }
    </style>
</head>

<body class="hold-transition skin-green sidebar-mini">
    <div class="wrapper">

        <!-- Main Header -->
        <header class="main-header">

            <!-- Logo -->
            <a href="index2.html" class="logo">
                <!-- mini logo for sidebar mini 50x50 pixels -->
                <span class="logo-mini"><b>N</b>H</span>
                <!-- logo for regular state and mobile devices -->
                <span class="logo-lg">
                    <img src="{{ asset('assets/img/nh_logo.png') }}" alt="NH & Sons Logo"
                        style="height:50px; width:50px; border-radius:50%; object-fit:cover;">
                    <b style="
                         font-family: Tahoma, sans-serif; 
                         font-size: 24px; 
                         font-weight: bold; 
                         color: transparent; 
                         -webkit-text-stroke: 1px #ebe3e2;">
                        NH & Sons
                    </b>


                </span>
            </a>

            <!-- Header Navbar -->
            <nav class="navbar navbar-static-top" role="navigation">
                <!-- Sidebar toggle button-->
                <a href="#" class="sidebar-toggle" data-toggle="push-menu" role="button">
                    <span class="sr-only">Toggle navigation</span>
                </a>
                <!-- Navbar Right Menu -->
                <div class="navbar-custom-menu">
                    <ul class="nav navbar-nav">
                        @if(auth()->check() && in_array(auth()->user()->role, ['admin', 'staff', 'hafiz']))
                        <li id="order-notify-toggle" title="Click to mute/unmute order alerts">
                            <a href="#"><i id="order-notify-bell" class="fa fa-bell"></i></a>
                        </li>
                        @endif
                        <!-- User Account Menu -->
                        <li class="dropdown user user-menu">
                            <!-- Menu Toggle Button -->
                            <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                                <!-- The user image in the navbar-->
                                <img src="{{ asset('user-profile.png') }}" class="user-image" alt="User Image">
                                <!-- hidden-xs hides the username on small devices so only the image appears. -->
                                <span class="hidden-xs">{{ \Auth::user()->name }}</span>
                            </a>
                            <ul class="dropdown-menu">
                                <!-- The user image in the menu -->
                                <li class="user-header">
                                    <img src="{{ asset('user-profile.png') }} " class="img-circle" alt="User Image">

                                    <p>
                                        {{ \Auth::user()->name }}
                                        <small>{{ \Auth::user()->email }}</small>
                                    </p>
                                </li>
                                <!-- Menu Footer-->
                                <li class="user-footer">
                                    {{-- <div class="pull-left"> --}}
                                    {{-- <a href="#" class="btn btn-default btn-flat">Profile</a> --}}
                                    {{-- </div> --}}
                                    <div class="pull-right">
                                        <a class="btn btn-info btn-flat" href="{{ route('logout') }}"
                                            onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">
                                            {{ __('Logout') }}
                                        </a>

                                        <form id="logout-form" action="{{ route('logout') }}" method="POST"
                                            style="display: none;">
                                            @csrf
                                        </form>
                                    </div>
                                </li>
                            </ul>
                        </li>
                        <!-- Control Sidebar Toggle Button -->
                        <!-- <li>
                        <a href="#" data-toggle="control-sidebar"><i class="fa fa-gears"></i></a>
                    </li> -->
                    </ul>
                </div>
            </nav>
        </header>
        <!-- Left side column. contains the logo and sidebar -->
        @include('layouts.sidebar')

        <div class="content-wrapper">
            <section class="content container-fluid">

                @yield('content')


            </section>
            <!-- /.content -->
        </div>
        <!-- /.content-wrapper -->

        <!-- Main Footer -->
        <footer class="main-footer" style="text-align: center;">
            <!-- To the right -->
            {{-- <div class="pull-right hidden-xs">
          <strong> Copyright © 2024 NH & Sons ® </strong>  
        </div> --}}
            <!-- Default to the left -->
            <?php $date = date('Y'); ?>
            <strong> Copyright &copy; {{ $date }} NH & Sons ® </strong>
        </footer>

        <!-- Control Sidebar -->

        <!-- /.control-sidebar -->
        <!-- Add the sidebar's background. This div must be placed
    immediately after the control sidebar -->
        <div class="control-sidebar-bg"></div>
    </div>
    <!-- ./wrapper -->

    <!-- REQUIRED JS SCRIPTS -->

    <!-- jQuery 3 -->
    <script src="{{ asset('assets/bower_components/jquery/dist/jquery.min.js') }} "></script>
    <!-- Bootstrap 3.3.7 -->
    <script src="{{ asset('assets/bower_components/bootstrap/dist/js/bootstrap.min.js') }} "></script>
    <!-- AdminLTE App -->
    <script src="{{ asset('assets/dist/js/adminlte.min.js') }}"></script>

    @if(auth()->check() && in_array(auth()->user()->role, ['admin', 'staff', 'hafiz']))
    <script src="{{ asset('assets/js/order-notifications.js') }}"></script>
    @endif

    @if(auth()->check() && auth()->user()->role === 'admin')
    <script>
        var lastPendingCount = null;
        var lastLatestId = null;

        function refreshPendingCount(isInitial) {
            $.get("{{ route('api.pendingOrders.count') }}", function (data) {
                var $badge = $('#pending-orders-badge');
                if (data.count > 0) {
                    $badge.text(data.count).show();
                } else {
                    $badge.hide();
                }

                var isNew = !isInitial && lastLatestId !== null && data.latest_id && data.latest_id > lastLatestId;
                if (isNew) {
                    var label = data.latest_bill ? ('Bill ' + data.latest_bill) : ('Order #' + data.latest_id);
                    OrderNotify.alert('New Sale Order', label + ' submitted for approval.', "{{ route('pending-orders.index') }}");
                    $(document).trigger('newPendingOrder');
                }

                lastPendingCount = data.count;
                lastLatestId = data.latest_id;
            });
        }

        $(function () {
            OrderNotify.bindToggle();
            OrderNotify.requestPermission();
            refreshPendingCount(true);
            setInterval(function () { refreshPendingCount(false); }, 15000);
        });
    </script>
    @elseif(auth()->check() && in_array(auth()->user()->role, ['staff', 'hafiz']))
    <script>
        var lastStaffPollTime = null;
        var notifiedStaffUpdates = {};

        function pollStaffOrderUpdates(isInitial) {
            var params = lastStaffPollTime ? { since: lastStaffPollTime } : {};
            $.get("{{ route('api.myPendingOrders.updates') }}", params, function (data) {
                if (!isInitial && data.updates && data.updates.length) {
                    data.updates.forEach(function (u) {
                        if (notifiedStaffUpdates[u.id + '-' + u.status]) return;
                        notifiedStaffUpdates[u.id + '-' + u.status] = true;
                        var statusLabel = u.status === 'approved' ? 'Approved' : 'Rejected';
                        OrderNotify.alert('Order ' + statusLabel, 'Bill ' + u.bill_number + ' was ' + u.status + '.', "{{ route('pending-orders.staff') }}");
                        $(document).trigger('staffOrderUpdated');
                    });
                }
                lastStaffPollTime = data.server_time;
            });
        }

        $(function () {
            OrderNotify.bindToggle();
            OrderNotify.requestPermission();
            pollStaffOrderUpdates(true);
            setInterval(function () { pollStaffOrderUpdates(false); }, 15000);
        });
    </script>
    @endif

    @yield('bot')
</body>

</html>
