<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <script src="https://code.jquery.com/jquery-3.6.0.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script>
    


    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'MedLink') }}</title>

    <!-- Scripts -->
    <script src="{{ asset('js/app.js') }}" defer></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css"
    integrity="sha512-vKMx8UnXk60zUwyUnUPM3HbQo8QfmNx7+ltw8Pm5zLusl1XIfwcxo8DbWCqMGKaWeNxWA8yrx5v3SaVpMvR3CA=="
    crossorigin="anonymous" referrerpolicy="no-referrer" />
 <!-- SilverBoxAlert -->
    <link href="{{ asset('silverBox.min/silverBox.min.css') }}" rel="stylesheet" />
    <script src="{{ asset('silverBox.min/silverBox.min.js') }}" ></script>
    <!-- Styles -->
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.min.js"
        integrity="sha512-WW8/jxkELe2CAiE4LvQfwm1rajOS8PHasCCx+knHG0gBHt8EXxS6T6tJRTGuDQVnluuAvMxWF4j8SNFDKceLFg=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css?family=Nunito" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"
        integrity="sha512-9usAa10IRO0HhonpyAIVpjrylPvoDwiPUiKdWk5t3PyolY1cOd4DSE0Ga+ri4AuTroPR5aQvXU9xC6qOPnzFeg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
        #wrapper {
            padding-left: 0;
            transition: all 0.5s ease;

        }

        #sidebar-wrapper {
            z-index: 1000;
            position: fixed;
            left: 250px;
            width: 0;
            height: 100%;
            margin-left: -250px;
            overflow-y: auto;
            overflow-x: hidden;
            background: #222;
            transition: all 0.5s ease;
        }

        #wrapper.toggled #sidebar-wrapper {
            width: 250px;
        }

        .sidebar-brand {
            position: absolute;
            top: 0;
            /*width: 250px;*/
            text-align: center;
            padding: 20px 0;
        }

        .sidebar-brand h2 {
            margin: 0;
            font-weight: 600;
            font-size: 24px;
            color: #fff;
        }

        .sidebar-nav {
            position: absolute;
            /*top: 5px;*/
            width: 250px;
            margin: 0;
            padding: 0;
            list-style: none;
        }

        .sidebar-nav>li {
            text-indent: 3px;
            line-height: 60px;
        }

        .sidebar-nav>li a {
            display: block;
            text-decoration: none;
            /* color: black; */
            color: linear-gradient(310deg, #7505ff 0%, #44b9fe 100%);
            font-weight: 600;
            font-size: 15px;
        }

        .sidebar-nav>li>a:hover,
        .sidebar-nav>li.active>a {
            text-decoration: none;
            color: black;
            background: white;
        }

        .sidebar-nav>li>a i.fa {
            font-size: 24px;
            width: 33px;
        }

        #navbar-wrapper {
            width: 100%;
            position: absolute;
            z-index: 2;
        }

        #wrapper.toggled #navbar-wrapper {
            position: absolute;
            margin-right: -250px;
        }

        #navbar-wrapper .navbar {
            border-width: 0 0 0 0;
            background-color: #fff;
            font-size: 24px;
            margin-bottom: 0;
            border-radius: 0;
        }

        #navbar-wrapper .navbar a {
            color: black;
        }

        #navbar-wrapper .navbar a:hover {
            color: black;
        }

        #content-wrapper {
            width: 100%;
            position: absolute;
            padding: 15px;
            top: 100px;
        }

        #wrapper.toggled #content-wrapper {
            position: absolute;
            margin-right: -250px;
        }

        #togglebutton {
            display: none;
        }

        @media (min-width: 992px) {
            #wrapper {
                padding-left: 140px;
            }

            #wrapper.toggled {
                padding-left: 60px;
            }

            #sidebar-wrapper {
                width: 170px;
                padding:50px;
            }

            #wrapper.toggled #sidebar-wrapper {
                width: 60px;
            }

            #wrapper.toggled #navbar-wrapper {
                position: absolute;
                margin-right: -190px;
            }

            #wrapper.toggled #content-wrapper {
                position: absolute;
                margin-right: -190px;
            }

            #navbar-wrapper {
                position: relative;
            }

            #wrapper.toggled {
                padding-left: 60px;
            }

            #content-wrapper {
                position: relative;
                top: 0;
            }

            #wrapper.toggled #navbar-wrapper,
            #wrapper.toggled #content-wrapper {
                position: relative;
                margin-right: 60px;
            }
        }

        @media (min-width: 768px) and (max-width: 1100px) {
            #wrapper {
                padding-left: 60px;
            }

            #sidebar-wrapper {
                width: 40px;
            }

            #togglebutton {
                display: block;
            }

            #wrapper.toggled #navbar-wrapper {
                position: absolute;
                margin-right: -250px;
            }

            #wrapper.toggled #content-wrapper {
                position: absolute;
                margin-right: -250px;
            }

            #navbar-wrapper {
                position: relative;
            }

            #wrapper.toggled {
                padding-left: 250px;
            }

            #content-wrapper {
                position: relative;
                top: 0;
            }

            #wrapper.toggled #navbar-wrapper,
            #wrapper.toggled #content-wrapper {
                position: relative;
                margin-right: 250px;
            }
        }

        @media (max-width: 767px) {
            #wrapper {
                padding-left: 0;
            }

            #sidebar-wrapper {
                width: 0;
            }

            #togglebutton {
                display: block;
            }

            #wrapper.toggled #sidebar-wrapper {
                width: 250px;
            }

            #wrapper.toggled #navbar-wrapper {
                position: absolute;
                margin-right: -250px;
            }

            #wrapper.toggled #content-wrapper {
                position: absolute;
                margin-right: -250px;
            }

            #navbar-wrapper {
                position: relative;
            }

            #wrapper.toggled {
                padding-left: 250px;
            }

            #content-wrapper {
                position: relative;
                top: 0;
            }

            #wrapper.toggled #navbar-wrapper,
            #wrapper.toggled #content-wrapper {
                position: relative;
                margin-right: 250px;
            }
        }
    </style>
</head>

<body>
<!-- Check if there are any validation errors -->
@if ($errors->any())
    <!-- Display each error message -->
    <div id="error-alert" class="alert alert-danger alert-dismissible fade show" role="alert">
        <ul style="margin-bottom: 0;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
@endif

<!-- Display success message if present -->
@if (session('success'))
    <div id="success-alert" class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
@endif

<!-- Display error message if present -->
<!--@if (session('error'))-->
<!--    <div id="error-alert" class="alert alert-danger alert-dismissible fade show" role="alert">-->
<!--        {{ session('error') }}-->
<!--        <button type="button" class="close" data-dismiss="alert" aria-label="Close">-->
<!--            <span aria-hidden="true">&times;</span>-->
<!--        </button>-->
<!--    </div>-->
<!--@endif-->
@if(session('error'))
<script>
    alert("{{ session('error') }}");
</script>
@endif

<script>
    // Automatically close the error alert after 3 seconds
    $(document).ready(function() {
        setTimeout(function() {
            $('#error-alert').alert('close');
        }, 3000);
    });
            // Automatically close the sucess alert after 3 seconds
        $(document).ready(function() {
        setTimeout(function() {
            $('#success-alert').alert('close');
        }, 3000);
    });
</script>


    <div id="app" class=" overflow-hidden d-flex flex-column w-100 vh-100">
        <nav
            class="navbar navbar-expand-md d-flex flex-row align-items-center  justify-content-around  bg-white shadow-sm">


            <div id="togglebutton">
                <a href="#" class="navbar-brand" id="sidebar-toggle"><i class="fa fa-bars"></i></a>
            </div>
            <!--Medlink Logo-->
            <div class="text-start cursor-pointer">
                <img src="{{ asset('assets/img/logos/logo.png') }}" alt="Medlink" style="height:40px;">
            </div>
            <!--Date and Time -->
            <div class="text-center d-none d-md-flex gap-2">
                <i class="fa fa-clock" style="font-size:24px"></i> <span id="myDiv"></span>
            </div>
            <!-- User Name and Log out dropdown item-->
            <div class="text-end">
                @guest
                    @if (Route::has('login'))
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">{{ __('Login') }}</a>
                        </li>
                    @endif

                    @if (Route::has('register'))
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('register') }}">{{ __('Register') }}</a>
                        </li>
                    @endif
                @else
               {{-- User Info --}}

    <div class="dropdown">
        <a id="navbarDropdown" class="nav-link dropdown-toggle d-flex align-items-center" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
            @if(Auth::user()->profile_picture)
                 <img src="{{ asset('storage/app/public/' . Auth::user()->profile_picture) }}" alt="Profile Picture"
             class="rounded-circle mr-3" style="width: 40px; height: 40px; object-fit: cover;">
        <div class="text-left">
            <div class="font-weight-bold small mb-1">{{ Auth::user()->name ?? 'Doctor' }}</div>
            <div class="text-muted small">{{ Auth::user()->email ?? 'user@example.com' }}</div>
        </div>
            @else
                <span>{{ Auth::user()->name }}</span>
            @endif
        </a>
        <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdown">
           <a class="dropdown-item" href="{{ route('profile') }}">
    <div class="d-flex align-items-center">
        <img src="{{ asset('storage/app/public/' . Auth::user()->profile_picture) }}" alt="Profile Picture"
             class="rounded-circle mr-3" style="width: 40px; height: 40px; object-fit: cover;">
        <div class="text-left">
            <div class="font-weight-bold small mb-1">{{ Auth::user()->name ?? 'Doctor' }}</div>
            <div class="text-muted small">{{ Auth::user()->email ?? 'user@example.com' }}</div>
        </div>
    </div>
</a>

            <a class="dropdown-item" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                <i class="fas fa-sign-out-alt mr-2 ml-3"></i> Logout
            </a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                @csrf
            </form>
            <div class="dropdown-divider"></div>
            <div class="px-3 pb-2">
                <div class="font-weight-bold small">{{ Auth::user()->name ?? 'Doctor' }}</div>
                <div class="text-muted small">{{ Auth::user()->email ?? 'user@example.com' }}</div>
            </div>
        </div>
    </div>

                @endguest
                
            </div>

        </nav>
        <div class="d-flex flex-grow-1 overflow-hidden vw-100">
<script src="https://unpkg.com/lucide@latest"></script>

            <div id="wrapper">

<aside id="sidebar-wrapper"
    style="width: 200px;"
    class="border-0 border-radius-xl hover:bg-primary navbar-light p-0 bg-white rounded">

                    <ul class="sidebar-nav mr-6 pr-6 ml-2 ">
<!--                        <li class="{{ Request::is('homeview') ? 'active' : '' }}">-->
<!--                            <a href="{{ route('homeview') }}">-->

<!--<svg id="home" xmlns="http://www.w3.org/2000/svg" class="lucide lucide-home" width="30" height="20" fill="none" stroke="currentColor" stroke-width="2">-->
<!--  <path d="M3 9L12 2l9 7v11a1 1 0 0 1-1 1h-6a1 1 0 0 1-1-1v-5H10v5a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1V9z"/>-->
<!--</svg>-->

<!--                                Home-->
<!--                            </a>-->
<!--                        </li>-->


                        <li class="{{ Request::is('home') ? 'active' : '' }}">
                            <a href="{{ route('home') }}">

<svg id="home" xmlns="http://www.w3.org/2000/svg" class="lucide lucide-home" width="30" height="30" fill="none" stroke="currentColor" stroke-width="2">
  <path d="M3 9L12 2l9 7v11a1 1 0 0 1-1 1h-6a1 1 0 0 1-1-1v-5H10v5a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1V9z"/>
</svg>

                                Home
                            </a>
                        </li>
                         <li class="{{ Request::is('addAppoinmentWithId') ? 'active' : '' }}">
                            <a href="{{ route('addAppoinmentWithId') }}">
<svg xmlns="http://www.w3.org/2000/svg" class="lucide lucide-calendar-plus" width="30" height="30" fill="none" stroke="currentColor" stroke-width="2">
  <rect x="3" y="4" width="18" height="18" rx="2"/>
  <path d="M16 2v4"/>
  <path d="M8 2v4"/>
  <path d="M3 10h18"/>
  <path d="M12 14v6"/>
  <path d="M9 17h6"/>
</svg>
                                Add Appoiment
                            </a>
                        </li>
                        <li class="{{ Request::is('appointmentListView') ? 'active' : '' }}">
                            <a href="{{ route('appointments_view') }}">

<svg xmlns="http://www.w3.org/2000/svg" class="lucide lucide-calendar-check" width="30" height="30" fill="none" stroke="currentColor" stroke-width="2">
  <rect x="3" y="4" width="18" height="18" rx="2"/>
  <path d="M16 2v4"/>
  <path d="M8 2v4"/>
  <path d="M3 10h18"/>
  <path d="m9 16 2 2 4-4"/>
</svg>

                                Appoinment

                            </a>
                        </li>
                        <li class="{{ Request::is('drugsListView') ? 'active' : '' }}">
                            <a href="{{ route('drugs_view') }}">
<svg xmlns="http://www.w3.org/2000/svg" class="lucide lucide-pill" width="30" height="30" fill="none" stroke="currentColor" stroke-width="2">
  <path d="m10.5 4.5 9 9"/>
  <rect x="3" y="3" width="18" height="18" rx="9"/>
  <path d="m8.5 15.5 7-7"/>
</svg>

                                Drugs Manage
                            </a>
                        </li>
                        <li class="{{ Request::is('patient_list_view') ? 'active' : '' }}">
                            <a href="{{ route('patient_list.view') }}">

<svg xmlns="http://www.w3.org/2000/svg" class="lucide lucide-user-plus" width="30" height="30" fill="none" stroke="currentColor" stroke-width="2">
  <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
  <circle cx="8.5" cy="7" r="4"/>
  <path d="M20 8v6"/>
  <path d="M23 11h-6"/>
</svg>

                                Patient Manage
                            </a>
                        </li>
                        <li class="{{ Request::is('diagnosticCategoriesListView') ? 'active' : '' }}">
                            <a href="{{ route('diagnosticCategories_view') }}">
        <svg xmlns="http://www.w3.org/2000/svg" class="lucide lucide-activity" width="30" height="30" fill="none" stroke="currentColor" stroke-width="2">
  <path d="M22 12h-4l-3 9L9 3l-3 9H2"/>
</svg>

            Diagnostic Manage
</a>
                        </li>
                        <li class="{{ Request::is('medicalTestView') ? 'active' : '' }}">
                            <a href="{{ route('medical_test_view') }}">

<svg xmlns="http://www.w3.org/2000/svg" class="lucide lucide-file-text" width="30" height="30" fill="none" stroke="currentColor" stroke-width="2">
  <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
  <path d="M14 2v6h6"/>
  <path d="M16 13H8"/>
  <path d="M16 17H8"/>
  <path d="M10 9H8"/>
</svg>

                                Medical Manage
                            </a>
                        </li>
                        <li class="{{ Request::is('reports') ? 'active' : '' }}">
                            <a href="{{ route('reports') }}">

<svg xmlns="http://www.w3.org/2000/svg" class="lucide lucide-bar-chart-2" width="30" height="30" fill="none" stroke="currentColor" stroke-width="2">
  <line x1="18" y1="20" x2="18" y2="10"/>
  <line x1="12" y1="20" x2="12" y2="4"/>
  <line x1="6" y1="20" x2="6" y2="14"/>
</svg>

                               Reoprts
                            </a>
                        </li>
<li class="{{ request()->routeIs('report.index') ? 'active' : '' }}">
    <a href="{{ route('report.index') }}">
        <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-file-medical">
            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
            <path d="M14 2v6h6"/>
            <path d="M12 11v6"/>
            <path d="M9 14h6"/>
        </svg>
        Medical Reports
    </a>
</li>

                        <li class="{{ Request::is('helps') ? 'active' : '' }}">
                            <a href="{{ route('helps') }}">
<svg xmlns="http://www.w3.org/2000/svg" class="lucide lucide-help-circle " width="30" height="30" fill="none" stroke="currentColor" stroke-width="2">
  <circle cx="12" cy="12" r="10"/>
  <path d="M9.09 9a3 3 0 1 1 5.91 1c0 2-3 3-3 3"/>
  <line x1="12" y1="17" x2="12.01" y2="17"/>
</svg>

                                Helps
                            </a>
<li class="mt-6 px-1">
    <div class="card border-0 mt-5 text-center w-70 rounded-3" style="background-color: #ecf1f5;">
        <div class="card-body p-2">
            <h6 class="text-muted mb-1"><b>New Features</b></h6>
            <p class="mb-1 text-sm text-dark">You will receive the premium features here.</p>
            <button class="btn btn-info btn-sm w-75 rounded-2" disabled>Coming Soon</button>
        </div>
    </div>
</li>


                    </ul>
                </aside>

                <!-- Another Componenet-->
            </div>
            
            <div class="d-flex flex-grow-1 overflow-y-auto">
                
               

                <main class="w-100">
            <div class="position-relative ">

          <div class="position-absolute bg-top-0 end-0">
            <x-tostmessage />
          </div>
        </div>
        <div class="container-fluid py-2">
            
                    @yield('content')
        </div>
                    
                     
                </main>
            </div>
        </div>
    </div>
        
     <script>
      // A $( document ).ready() block.
      $(document).ready(function () {
        $('.toast').toast('show')
      });
    </script>
 

    <script>
        const $button = document.querySelector('#sidebar-toggle');
        const $wrapper = document.querySelector('#wrapper');

        $button.addEventListener('click', (e) => {
            e.preventDefault();
            $wrapper.classList.toggle('toggled');
        });

        function showDateTime() {
            var myDiv = document.getElementById("myDiv");

            var date = new Date();
            var dayList = ["Sun", "Mon", "Tue", "Wed", "Thu", "Fri", "Sat"];
            var monthNames = [
                "January",
                "February",
                "March",
                "April",
                "May",
                "June",
                "July",
                "August",
                "September",
                "October",
                "November",
                "December"
            ];
            var dayName = dayList[date.getDay()];
            var monthName = monthNames[date.getMonth()];
            var today = `${dayName}, ${monthName} ${date.getDate()}, ${date.getFullYear()}`;

            var hour = date.getHours();
            var min = date.getMinutes();
            var sec = date.getSeconds();

            var time = hour + ":" + min + ":" + sec;
            myDiv.innerText = `${today} ${time}`;
        }
        setInterval(showDateTime, 1000);
    </script>
   <script>
      // A $( document ).ready() block.
      $(document).ready(function () {
        $('.toast').toast('show');
        // alert("okay");
      });
    </script>
</body>

</html>
