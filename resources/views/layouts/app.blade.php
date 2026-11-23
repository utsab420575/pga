<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

  <link rel="icon" type="image/png" href="{{ asset('duet.png') }}">

    <!-- Bootstrap 4.1.3 (CDN) -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/css/bootstrap.min.css"
          integrity="sha384-MCw98/SFnGE8fJT3GXwEOngsV7Zt27NXFoaoApmYm81iuXoPkFOJwJ8ERdknLPMO"
          crossorigin="anonymous">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css"
    />

    @yield('css')
</head>
<body>
<nav class="navbar navbar-expand-md navbar-light bg-light fixed-top">
    <div class="container">
        <a class="navbar-brand" href="{{ url('/') }}">
            {{ config('app.name', 'Laravel') }}
        </a>

        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#main-navbar"
                aria-controls="main-navbar" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="main-navbar">
            <!-- Left -->
            <ul class="navbar-nav mr-auto">
                @auth
                    @if (auth()->user()->user_type === 'head')
                        <li class="nav-item">
                            <a class="nav-link" href="{{ url('home') }}">
                                <i class="fas fa-tachometer-alt mr-1"></i> Dashboard
                            </a>
                        </li>

                        {{-- Applicant Approval Dropdown --}}
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="approvalDropdown" role="button"
                               data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-user-check mr-1"></i> Applicant Approval
                            </a>
                            <div class="dropdown-menu" aria-labelledby="approvalDropdown">
                                <h6 class="dropdown-header">Application for Eligibility</h6>
                                <a class="dropdown-item pl-4" href="{{ url('approve-eligibility') }}">
                                    <i class="fas fa-check-circle mr-2 text-success"></i>Paid Applicant
                                </a>
                                <a class="dropdown-item pl-4" href="{{ url('unpaid-eligibility') }}">
                                    <i class="fas fa-times-circle mr-2 text-danger"></i>Unpaid Applicant
                                </a>
                                <div class="dropdown-divider"></div>
                                <h6 class="dropdown-header">Application for Admission Test</h6>
                                <a class="dropdown-item pl-4" href="{{ url('approve-admission') }}">
                                    <i class="fas fa-check-circle mr-2 text-success"></i>Paid Applicant
                                </a>
                                <a class="dropdown-item pl-4" href="{{ url('unpaid-admission') }}">
                                    <i class="fas fa-times-circle mr-2 text-danger"></i>Unpaid Applicant
                                </a>
                            </div>
                        </li>
                    @endif
                @endauth
            </ul>

            <!-- Right -->
            <ul class="navbar-nav ml-auto">
                @guest
                    <li class="nav-item mr-2">
                        <a class="nav-link btn btn-success text-white" href="{{ route('login') }}">
                            {{ __('Login') }}
                        </a>
                    </li>
                    @if (Route::has('register'))
                        <li class="nav-item">
                            <a class="nav-link btn btn-info text-white" href="{{ url('register') }}">
                                {{ __('Create Applicant Account') }}
                            </a>
                        </li>
                    @endif
                @else
                    @if (Auth::user()->user_type == 'admin')
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="studentsDropdown" role="button"
                               data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                Students
                            </a>
                            <div class="dropdown-menu" aria-labelledby="studentsDropdown">
                                <a class="dropdown-item" href="{{ url('approve-eligibility') }}">Eligibility for Application</a>
                                <a class="dropdown-item" href="{{ url('approve-admission') }}">Eligibility for Admission Test</a>
                                <a class="dropdown-item" href="{{ url('select-department-update-student-status') }}">Admin Status</a>
                                <a class="dropdown-item" href="{{ url('select-department-view-student-status') }}">View Status</a>
                            </div>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ url('payment-report') }}">Accounts Report</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('admin.github_deploy.index') }}">
                                <i class="fab fa-github mr-1"></i> GitHub Deploy
                            </a>
                        </li>

                        {{-- Settings Dropdown --}}
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="settingsDropdown" role="button"
                               data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-cog mr-1"></i> Settings
                            </a>
                            <div class="dropdown-menu dropdown-menu-right" aria-labelledby="settingsDropdown">
                                <h6 class="dropdown-header">Manage</h6>
                                <a class="dropdown-item" href="{{ route('admin.applicationtypes.index') }}">
                                    <i class="fas fa-file-alt mr-2 text-primary"></i>Application Types
                                </a>
                                <a class="dropdown-item" href="{{ route('admin.attachment_types.index') }}">
                                    <i class="fas fa-paperclip mr-2 text-info"></i>Attachment Types
                                </a>
                                <a class="dropdown-item" href="{{ route('admin.attachment_requirements.index') }}">
                                    <i class="fas fa-clipboard-check mr-2 text-success"></i>Required Attachments
                                </a>
                                <a class="dropdown-item" href="{{ route('admin.degrees.index') }}">
                                    <i class="fas fa-graduation-cap mr-2 text-success"></i>Degrees
                                </a>
                                <a class="dropdown-item" href="{{ route('admin.faculties.index') }}">
                                    <i class="fas fa-university mr-2 text-warning"></i>Faculties
                                </a>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="{{ route('admin.notices.index') }}">
                                    <i class="fas fa-bell mr-2 text-danger"></i>Notices
                                </a>
                                <a class="dropdown-item" href="{{ route('admin.settings.index') }}">
                                    <i class="fas fa-sliders-h mr-2 text-secondary"></i>Settings
                                </a>
                                <a class="dropdown-item" href="{{ route('admin.studenttypes.index') }}">
                                    <i class="fas fa-user-tag mr-2 text-primary"></i>Student Types
                                </a>
                                <a class="dropdown-item" href="{{ route('admin.departments.index') }}">
                                    <i class="fas fa-building mr-2 text-success"></i>Departments
                                </a>
                                <a class="dropdown-item" href="{{ route('admin.department_degrees.index') }}">
                                    <i class="fas fa-project-diagram mr-2 text-purple" style="color: #6f42c1;"></i>Dept-Degree Mapping
                                </a>
                                <div class="dropdown-divider"></div>
                                <h6 class="dropdown-header">Users</h6>
                                <a class="dropdown-item" href="{{ route('admin.users.index') }}">
                                    <i class="fas fa-users-cog mr-2 text-success"></i>Users (Add / Edit)
                                </a>
                                <h6 class="dropdown-header">Passwords</h6>
                                <a class="dropdown-item" href="{{ route('admin.passwords.head') }}">
                                    <i class="fas fa-key mr-2 text-warning"></i>Password Reset for Head
                                </a>
                                <a class="dropdown-item" href="{{ route('admin.passwords.applicant') }}">
                                    <i class="fas fa-user-lock mr-2 text-primary"></i>Applicant Passwords
                                </a>
                                <h6 class="dropdown-header">Submissions</h6>
                                <a class="dropdown-item" href="{{ route('admin.final_submit.index') }}">
                                    <i class="fas fa-undo-alt mr-2 text-warning"></i>Undo Final Submit
                                </a>
                                <a class="dropdown-item" href="{{ route('admin.applicants.index') }}">
                                    <i class="fas fa-user-edit mr-2 text-primary"></i>Edit Applicant Information
                                </a>
                                <div class="dropdown-divider"></div>
                                <h6 class="dropdown-header">Payments</h6>
                                <a class="dropdown-item" href="{{ route('admin.manual_payment.index') }}">
                                    <i class="fas fa-university mr-2 text-info"></i>Faculty Payment
                                </a>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="{{ route('admin.activity_logs.index') }}">
                                    <i class="fas fa-history mr-2 text-info"></i>Activity Log
                                </a>
                            </div>
                        </li>
                    @endif






                    @if (Auth::user()->user_type == 'applicant')
                        <li class="nav-item"><a class="nav-link" href="{{ url('home') }}">Dashboard</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ url('notice') }}">Notice</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ url('apply-now') }}">Apply</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ url('my-application') }}">My Applications</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ url('how-to-pay') }}">How to Pay?</a></li>
                    @endif

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                           data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            {{ Auth::user()->name }}
                        </a>
                        <div class="dropdown-menu dropdown-menu-right" aria-labelledby="userDropdown">
                            <a class="dropdown-item" href="{{ url('change-password') }}">Change Password</a>
                            <a class="dropdown-item" href="{{ route('logout') }}"
                               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                {{ __('Logout') }}
                            </a>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                @csrf
                            </form>
                        </div>
                    </li>
                @endguest
            </ul>
        </div>
    </div>
</nav>

<!-- Push content below fixed navbar -->
<div class="container" style="padding-top: 70px;">
    @yield('content')
</div>

<!-- JS (CDN): jQuery -> Popper -> Bootstrap -->
<!-- JS order matters: jQuery -> Popper -> Bootstrap -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/popper.js@1.14.3/dist/umd/popper.min.js"
        integrity="sha384-ZMP7rVo3mIykV+2+9J3UJ46jBk0WLaUAdn689aCwoqbBJiSnjAK/l8WvCWPIPm49"
        crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/js/bootstrap.min.js"
        integrity="sha384-ChfqqxuZUCnJSK3+MXmPNIyE6ZbWh2IMqE241rYiqJxyMiZ6OW/JmZQ5stwEULTy"
        crossorigin="anonymous"></script>
{{--for sweetalert--}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- Add Script Data(You can write it any javascript file and than just import this js) -->
{{--this will be fire for any 'delete' class element[const target = event.target.closest('.delete');]--}}

{{-- Toastr --}}
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css"/>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.addEventListener('click', function (event) {
            // Check if the clicked element or its parent has the 'delete' class
            const target = event.target.closest('.delete');
            if (target) {
                event.preventDefault(); // Prevent default action

                // Get the deletion URL
                const deleteUrl = target.getAttribute('href');

                // Show SweetAlert2 confirmation
                Swal.fire({
                    title: "Are you sure?",
                    text: "This action cannot be undone!",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonText: "Yes, delete it!",
                    cancelButtonText: "Cancel",
                    confirmButtonColor: "#d33",
                    cancelButtonColor: "#3085d6",
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Redirect to the deletion URL
                        window.location.href = deleteUrl;
                    }
                });
            }
        });
    });
</script>



@yield('script')
@stack('scripts')
</body>
</html>