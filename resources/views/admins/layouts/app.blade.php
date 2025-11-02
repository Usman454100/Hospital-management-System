<!doctype html>

<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Admin Laravel</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css"/>
    <link href="{{ config('app.url') }}assets/vendor/fontawesome/css/fontawesome.min.css" rel="stylesheet">
    <link href="{{ config('app.url') }}assets/vendor/fontawesome/css/solid.min.css" rel="stylesheet">
    <link href="{{ config('app.url') }}assets/vendor/fontawesome/css/brands.min.css" rel="stylesheet">
    <link href="{{ config('app.url') }}assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ config('app.url') }}assets/css/master.css" rel="stylesheet">
    {{-- <link href="{{  config('app.url') }}assets/vendor/chartsjs/Chart.min.css" rel="stylesheet"> --}}
    <link href="{{ config('app.url') }}assets/vendor/flagiconcss/css/flag-icon.min.css" rel="stylesheet">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @livewireStyles
</head>
<meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests"> 
<body class="clinic_version">

    <div class="wrapper">
        <nav id="sidebar" class=" mt-4">
            <ul class="mt-5 list-unstyled components text-secondary" >

                {{-- Admin Menues --}}
                @can('isadmin')
                <li>
                    <a href="{{ route('admin_dashboard') }}"><i class="fas fa-home"></i> Dashboard</a>
                </li>
                {{-- DropDown Menu --}}
                <li class="nav-item ml-1">
                    <a class="nav-link collapsed text-truncate" href="" data-toggle="collapse" data-target="#submenu1"><i class="fa fa-file-alt"></i>  Reports</a>
                    <div class="collapse" id="submenu1" aria-expanded="false">
                        <ul class="flex-column pl-2 nav">
                            <li class="nav-item"><a class="nav-link pt-2" href="{{ route('userreport') }}"><i class="fas fa-file-alt"></i> <span>User Report</span></a></li>
                            <li class="nav-item"><a class="nav-link pt-2" href="{{ route('radiologistreport') }}"><i class="fas fa-file-alt"></i> <span>Radiologist Report</span></a></li>
                            <li class="nav-item"><a class="nav-link pt-2" href="{{ route('pathologistreport') }}"><i class="fas fa-file-alt"></i> <span>Pathologist Report</span></a></li>
                            <li class="nav-item"><a class="nav-link pt-2" href="{{ route('staffattendance') }}"><i class="fas fa-file-alt"></i> <span>Attendance Report</span></a></li>
                            <li class="nav-item"><a class="nav-link pt-2" href="{{ route('appointmentreport') }}"><i class="fas fa-file-alt"></i> <span>Appointment Report</span></a></li>
                            <li class="nav-item"><a class="nav-link pt-2" href="{{ route('admin_operations_report') }}"><i class="fas fa-file-alt"></i> <span>Operation Report</span></a></li>
                            <li class="nav-item"><a class="nav-link pt-2" href="{{ route('admin_birth_report') }}"><i class="fas fa-file-alt"></i> <span>Birth Report</span></a></li>
                            <li class="nav-item"><a class="nav-link pt-2" href="{{ route('incomereport') }}"><i class="fas fa-file-alt"></i> <span>Income Report</span></a></li>
                            <li class="nav-item"><a class="nav-link pt-2" href="{{ route('expensereport') }}"><i class="fas fa-file-alt"></i> <span>Expense Report</span></a></li>
                        </ul>
                    </div>
                </li>
                {{-- DropDown Menu --}}
                <li class="nav-item ml-1">
                    <a class="nav-link collapsed text-truncate" href="" data-toggle="collapse" data-target="#submenu2"><i class="fa fa-file-alt"></i>  Finance</a>
                    <div class="collapse" id="submenu2" aria-expanded="false">
                        <ul class="flex-column pl-2 nav">
                            <li class="nav-item"><a class="nav-link pt-2" href="{{ route('incomes') }}"><i class="fas fa-file-alt"></i> <span> Income </span></a></li>
                            <li class="nav-item"><a class="nav-link pt-2" href="{{ route('expenses') }}"><i class="fas fa-file-alt"></i> <span> Expenses</span></a></li>
                        </ul>
                    </div>
                </li>
                {{-- DropDown Menu --}}
                <li class="nav-item ml-1">
                    <a class="nav-link collapsed text-truncate" href="" data-toggle="collapse" data-target="#submenu3"><i class="fa fa-file-alt"></i>  Setup</a>
                    <div class="collapse" id="submenu3" aria-expanded="false">
                        <ul class="flex-column pl-2 nav">
                            <li class="nav-item"><a class="nav-link pt-2" href="{{ route('incometypes') }}"><i class="fas fa-file-alt"></i> <span> Income Types</span></a></li>
                            <li class="nav-item"><a class="nav-link pt-2" href="{{ route('expensestype') }}"><i class="fas fa-file-alt"></i> <span> Expense Types</span></a></li>
                            <li class="nav-item"><a class="nav-link pt-2" href="{{ route('reporttest') }}"><i class="fas fa-file-alt"></i> <span>Reports Type</span></a></li>
                        </ul>
                    </div>
                </li>
                <li> 
                    <a href="{{ route('possystem') }}"><i class="fas fa-file-alt"></i>POS System</a>
                </li>
                <li> 
                    <a href="{{ route('reporcreateusercromemployeettest') }}"><i class="fas fa-file-alt"></i>Create User</a>
                </li>
                <li> 
                    <a href="{{ route('pathologist') }}"><i class="fas fa-file-alt"></i>Pathologist</a>
                </li>
                <li> 
                    <a href="{{ route('radiologist') }}"><i class="fas fa-file-alt"></i>Radiologist</a>
                </li>
                <li> 
                    <a href="{{ route('employees') }}"><i class="fas fa-file-alt"></i>Employees</a>
                </li>
                <li>
                    <a href="{{ route('attendence') }}"><i class="fas fa-file-alt"></i> Attendence</a>
                </li>
                <li> 
                    <a href="{{ route('doctoravailable') }}"><i class="fas fa-file-alt"></i>Doctor Profile</a>
                </li>
                {{-- <li>
                    <a href="{{ route('staffattendance') }}"><i class="fas fa-file-alt"></i>Read Attendence</a>
                </li> --}}
                {{-- <li>
                    <a href="{{ route('employeinfo') }}"><i class="fas fa-file-alt"></i>HRM</a>
                </li> --}}
                <li>
                    <a href="{{ route('app') }}"><i class="fas fa-file-alt"></i> Appointment</a>
                </li>
                {{-- <li>
                    <a href="{{ route('admin_docters') }}"><i class="fas fa-file-alt"></i>Docters</a>
                </li> --}}
                {{-- <li>
                    <a href="{{ route('admin_operations_report') }}"><i class="fas fa-file-alt"></i>Operation
                        report</a>
                </li> --}}
                {{-- <li>
                    <a href="{{ route('admin_birth_report') }}"><i class="fas fa-file-alt"></i>Birth Report</a>
                </li> --}}
                <li>
                    <a href="{{ route('charges') }}"><i class="fas fa-file-alt"></i>Charges</a>
                </li>
                <li>
                    <a href="{{ route('payment') }}"><i class="fas fa-file-alt"></i>Payments</a>
                </li>
                <li>
                    <a href="{{ route('campbanners') }}"><i class="fas fa-file-alt"></i>Banners</a>
                </li>
                <li>
                    <a href="{{ route('Addpatient') }}"><i class="fas fa-file-alt"></i>IPD Patients</a>
                </li>
                {{-- <li>
                    <a href="{{ route('nurses') }}"><i class="fas fa-file-alt"></i>Nurses</a>
                </li>--}}
                {{-- <li>
                    <a href="{{ route('departments') }}"><i class="fas fa-file-alt"></i>Department</a>
                </li> --}}
                {{-- <li>
                    <a href="{{ route('Rooms') }}"><i class="fas fa-file-alt"></i>Rooms</a>
                </li> --}}
                {{-- <li>
                    <a href="{{ route('patients_beds') }}"><i class="fas fa-file-alt"></i>Beds</a>
                </li> --}}
                <li>
                    <a href="{{ route('patient_bills') }}"><i class="fas fa-file-alt"></i>Bills</a>
                </li>
                <li>
                    <a href="{{ route('medicinesStore') }}"><i class="fas fa-file-alt"></i>Medicines</a>
                </li>
                <li>
                    <a href="{{ route('hods') }}"><i class="fas fa-file-alt"></i>HOD's</a>
                </li>
                {{-- <li>
                    <a href="{{ route('blocks') }}"><i class="fas fa-file-alt"></i>Blocks</a>
                </li> --}}
                {{-- <li>
                    <a href="{{ route('requestedAppointment') }}"><i class="fas fa-file-alt"></i>Appointment
                        Requests</a>
                </li> --}}
                {{-- <li>
                    <a href="{{ route('subscibers') }}"><i class="fas fa-file-alt"></i>Subscribers</a>
                </li>
                <li>
                    <a href="{{ route('contactedus') }}"><i class="fas fa-file-alt"></i>Contacted Messages</a>
                </li> --}}
                {{-- <li>
                    <a href="{{ route('admin_settings') }}"><i class="fas fa-cog"></i>Settings</a>
                </li> --}}
                <li class="nav-item">
                    <a class="nav-link collapsed text-truncate" href="{{ route('admin_settings') }}" data-toggle="collapse" data-target="#submenu4"><i class="fas fa-cog"></i> Settings</a></a>
                    <div class="collapse" id="submenu4" aria-expanded="false">
                        <ul class="flex-column pl-2 nav">
                            <li class="nav-item"><a class="nav-link pt-2" href="{{ route('patients_beds') }}"><span><i class="fas fa-file-alt"></i> Beds</span></a></li>
                            <li class="nav-item"><a class="nav-link pt-2" href="{{ route('Rooms') }}"><span><i class="fas fa-file-alt"></i> Rooms</span></a></li>
                            <li class="nav-item"><a class="nav-link pt-2" href="{{ route('blocks') }}"><span><i class="fas fa-file-alt"></i> Blocks</span></a></li>
                            <li class="nav-item"><a class="nav-link pt-2" href="{{ route('departments') }}"><span><i class="fas fa-file-alt"></i> Departments</span></a></li>
                        </ul>
                    </div>
                </li>
                @endcan

                {{-- Accountant Menues --}}
                @can('isaccountant')
                <li>
                    <a href="{{ route('accountant_dashboard') }}"><i class="fas fa-home"></i> Dashboard</a>
                </li>
                <li>
                    <a href="{{ route('accountant_bills') }}"><i class="fas fa-file-alt"></i>Bills</a>
                </li>
                @endcan

                {{-- Receptionist Menues --}}
                @can('isreceptionist')
                <li>
                    <a href="{{ route('receptionist_dashboard') }}"><i class="fas fa-home"></i> Dashboard</a>
                </li>
                <li>
                    <a href="{{ route('receptionist_requestedAppointment') }}"><i class="fas fa-file-alt"></i>Appointment Requests</a>
                </li>
                <li> 
                    <a href="{{ route('receptionist_employees') }}"><i class="fas fa-file-alt"></i>Employees</a>
                </li>
                @endcan

                {{-- Doctor Menues --}}
                @can('isdoctor')
                <li>
                    <a href="{{ route('doctor_dashboard') }}"><i class="fas fa-home"></i> Dashboard</a>
                </li>
                <li>
                    <a href="{{ route('doctor_patients') }}"><i class="fas fa-file-alt"></i>Patients</a>
                </li>
                <li>
                    <a href="{{ route('doctor_contactedus') }}"><i class="fas fa-file-alt"></i>Contacted Messages</a>
                </li>
                <li>
                    <a href="{{ route('changepassword') }}"><i class="fas fa-file-alt"></i> Change Password</a>
                </li>
                @endcan

                {{-- Pharmacist Menues --}}
                @can('ispharmacist')
                <li>
                    <a href="{{ route('pharmacist_dashboard') }}"><i class="fas fa-home"></i> Dashboard</a>
                </li>
                <li>
                    <a href="{{ route('pharmacist_medicinesStore') }}"><i class="fas fa-file-alt"></i>Medicines Store</a>
                </li>
                @endcan

                {{-- Pathologist Menues --}}
                @can('ispathologist')
                <li>
                    <a href="{{ route('pathologist_dashboard') }}"><i class="fas fa-home"></i> Dashboard</a>
                </li>
                <li>
                    <a href="{{ route('pathologist_operations_report') }}"><i class="fas fa-file-alt"></i>Operation
                        report</a>
                </li>
                <li>
                    <a href="{{ route('pathologist_birth_report') }}"><i class="fas fa-file-alt"></i>Birth Report</a>
                </li>
                @endcan

                {{-- Radiologist Menues --}}
                @can('isradiologist')
                <li>
                    <a href="{{ route('radiologist_dashboard') }}"><i class="fas fa-home"></i> Dashboard</a>
                </li>
                <li>
                    <a href="{{ route('radiologist_operations_report') }}"><i class="fas fa-file-alt"></i>Operation
                        report</a>
                </li>
                <li>
                    <a href="{{ route('radiologist_birth_report') }}"><i class="fas fa-file-alt"></i>Birth Report</a>
                </li>
                @endcan

                {{-- Patient Menues --}}
                @can('ispatient')
                <li>
                    <a href="{{ route('patient_dashboard') }}"><i class="fas fa-home"></i> Dashboard</a>
                </li>
                <li>
                    <a href="{{ route('patient_requestedAppointment') }}"><i class="fas fa-file-alt"></i>Appointment
                        Requests</a>
                </li>
                @endcan
            </ul> 
        </nav>
        <div id="body" class="active">
            <nav class="navbar navbar-expand-lg fixed-top navbar-white bg-white"  style="background: linear-gradient(135deg, #39b49b, #2575fc);">
                <button type="button" id="sidebarCollapse" class="btn btn-light btn-sm"><i
                        class="fas fa-bars"></i><span></span></button>
                        <h5 class="ml-3 mt-2 text-light">Hospital Management System</h5>
                <div class="collapse navbar-collapse" id="navbarSupportedContent" >
                    <ul class="nav navbar-nav ml-auto">
                        {{-- <li class="nav-item dropdown">
                            <div class="nav-dropdown">
                                <a href="" class="nav-item nav-link dropdown-toggle text-secondary"
                                    data-toggle="dropdown"><i class="fas fa-link"></i> <span>Quick Access</span> <i
                                        style="font-size: .8em;" class="fas fa-caret-down"></i></a>
                                <div class="dropdown-menu dropdown-menu-right nav-link-menu">
                                    <ul class="nav-list">
                                        <li><a href="" class="dropdown-item"><i class="fas fa-list"></i> Access
                                                Logs</a>
                                        </li>
                                        <div class="dropdown-divider"></div>
                                        <li><a href="" class="dropdown-item"><i class="fas fa-database"></i> Back
                                                ups</a></li>
                                        <div class="dropdown-divider"></div>
                                        <li><a href="" class="dropdown-item"><i
                                                    class="fas fa-cloud-download-alt"></i>
                                                Updates</a></li>
                                        <div class="dropdown-divider"></div>
                                        <li><a href="" class="dropdown-item"><i class="fas fa-user-shield"></i>
                                                Roles</a></li>
                                    </ul>
                                </div>
                            </div>
                        </li> --}}
                        <li class="nav-item dropdown">
                            <div class="nav-dropdown">
                                <a href="" class="nav-item nav-link dropdown-toggle text-light"
                                    data-toggle="dropdown"><i class="fas fa-user"></i>
                                    <span>{{ auth()->user()->name ?? '' }}</span> <i style="font-size: .8em;"
                                        class="fas fa-caret-down"></i></a>
                                <div class="dropdown-menu dropdown-menu-right nav-link-menu" >
                                    <ul class="nav-list">
                                        @can('isadmin')
                                        <li><a href="{{ route('changepassword') }}" class="dropdown-item"><i
                                            class="fas fa-address-card"></i> Change Password</a>
                                        </li>
                                        @endcan
                                        @can('isreceptionist')
                                        <li><a href="{{ route('changepassword_receptionist') }}" class="dropdown-item"><i
                                            class="fas fa-address-card"></i> Change Password</a>
                                        </li>
                                        @endcan
                                        @can('isaccountant')
                                        <li><a href="{{ route('changepassword_accountant') }}" class="dropdown-item"><i
                                            class="fas fa-address-card"></i> Change Password</a>
                                        </li>
                                        @endcan
                                        @can('isdoctor')
                                        <li><a href="{{ route('changepassword_doctor') }}" class="dropdown-item"><i
                                            class="fas fa-address-card"></i> Change Password</a>
                                        </li>
                                        @endcan
                                        @can('ispharmacist')
                                        <li><a href="{{ route('changepassword_pharmacist') }}" class="dropdown-item"><i
                                            class="fas fa-address-card"></i> Change Password</a>
                                        </li>
                                        @endcan
                                        @can('ispathologist')
                                        <li><a href="{{ route('changepassword_pathologist') }}" class="dropdown-item"><i
                                            class="fas fa-address-card"></i> Change Password</a>
                                        </li>
                                        @endcan
                                        @can('isradiologist')
                                        <li><a href="{{ route('changepassword_radiologist') }}" class="dropdown-item"><i
                                            class="fas fa-address-card"></i> Change Password</a>
                                        </li>
                                        @endcan
                                        @can('ispatient')
                                        <li><a href="{{ route('changepassword_patient') }}" class="dropdown-item"><i
                                            class="fas fa-address-card"></i> Change Password</a>
                                        </li>
                                        @endcan
                                        <li><a href="" class="dropdown-item"><i class="fas fa-envelope"></i>
                                                Messages</a></li>
                                        {{-- <li><a href="" class="dropdown-item"><i class="fas fa-cog"></i>
                                                Settings</a>
                                        </li> --}}
                                        <div class="dropdown-divider"></div>
                                        <li>
                                            <form method="POST" action="{{ route('logout') }}">
                                                @csrf
                                                <button type="submit" class="dropdown-item logout-button">
                                                    <i class="fas fa-sign-out-alt"></i> Logout
                                                </button>
                                            </form>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </li>
                    </ul>
                </div>
            </nav> 
            <div class="content">
                <div class="container">
                    <br><br><br>

                    {{ $slot }}

                    @yield('admin_content')
                    @livewireScripts

                    <script src="{{ config('app.url') }}js/livewire-turbolinks.js"></script>
                    <script src="{{ config('app.url') }}js/alpine.js"></script>
                    <script src="{{ config('app.url') }}assets/vendor/jquery/jquery.min.js"></script>
                    <script src="{{ config('app.url') }}assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
                    {{-- <script src="{{  config('app.url') }}assets/vendor/chartsjs/Chart.min.js"></script> --}}
                    {{-- <script src="{{  config('app.url') }}assets/js/dashboard-charts.js"></script> --}}
                    <script src="{{ config('app.url') }}assets/js/script.js"></script>
                    <script>
                        document.getElementById('sidebarCollapse').addEventListener('click', function () {
                            const sidebar = document.getElementById('sidebar');
                            sidebar.classList.toggle('d-none'); // Toggles the Bootstrap 'd-none' class
                        });
                    </script>   
                     
</body>
</html>
