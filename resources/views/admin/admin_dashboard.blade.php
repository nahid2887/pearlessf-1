<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @php
        $layoutRoleLabel = Auth::check() ? ucfirst(Auth::user()->role ?? 'User') : 'Pearless';
    @endphp
    <title>@yield('title', $layoutRoleLabel . ' | Dashboard')</title>

    <!-- Theme Preference Initialization (Prevents white flash on dark mode reload) -->
    <script>
        (function() {
            var savedTheme = localStorage.getItem('peerless_theme') || 'light';
            if (savedTheme === 'dark') {
                document.documentElement.classList.add('dark-mode');
            }
        })();
    </script>

    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&amp;display=fallback">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="{{asset('assets')}}/plugins/fontawesome-free/css/all.min.css">
    <!-- Font Awesome 6 (CDN) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Ionicons -->
    <link rel="stylesheet" href="{{asset('assets')}}/../../../code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">

    <!-- Tempusdominus Bootstrap 4 -->
    <link rel="stylesheet" href="{{asset('assets')}}/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">

    <!-- iCheck -->
    <link rel="stylesheet" href="{{asset('assets')}}/plugins/icheck-bootstrap/icheck-bootstrap.min.css">

    <!-- JQVMap -->
    <link rel="stylesheet" href="{{asset('assets')}}/plugins/jqvmap/jqvmap.min.css">

    <!-- Theme style -->
    <link rel="stylesheet" href="{{asset('assets')}}/dist/css/adminlte.min2167.css?v=3.2.0">

    <!-- overlayScrollbars -->
    <link rel="stylesheet" href="{{asset('assets')}}/plugins/overlayScrollbars/css/OverlayScrollbars.min.css">

    <!-- Daterange picker -->
    <link rel="stylesheet" href="{{asset('assets')}}/plugins/daterangepicker/daterangepicker.css">

    <!-- summernote -->
    <link rel="stylesheet" href="{{asset('assets')}}/plugins/summernote/summernote-bs4.min.css">

    <!-- Chart.js for Dashboard Charts -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- SweetAlert2 CSS & JS -->
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Select2 -->
    <link rel="stylesheet" href="{{asset('assets')}}/plugins/select2/css/select2.min.css">
    <link rel="stylesheet" href="{{asset('assets')}}/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css">

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('assets/dist/img/favicon.png') }}">

    <!-- Global mobile / media responsive layer -->
    <link rel="stylesheet" href="{{ asset('assets/dist/css/responsive.css') }}?v={{ @filemtime(public_path('assets/dist/css/responsive.css')) }}">

    @stack('styles')
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

    @include('admin.body.navbar')
    @include('admin.body.sidebar')

    <!-- Content Wrapper -->
    <div class="content-wrapper">
        @yield('admin')
    </div>

    <!-- Footer -->
    <footer class="main-footer">
        <center>
            <strong>Copyright &copy; {{ date('Y') }} <a href="#">Pearless</a>.</strong> All rights reserved.
            <div class="float-right d-none d-sm-inline-block">
                <b>Version</b> Beta 1.0.0
            </div>
        </center>
    </footer>

    @include('admin.body.footer')

</div>
<!-- ./wrapper -->

<!-- Bootstrap 4 Bundle -->
<script src="{{asset('assets')}}/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- Select2 JS -->
<script src="{{asset('assets')}}/plugins/select2/js/select2.full.min.js"></script>
<!-- AdminLTE App -->
<script src="{{asset('assets')}}/dist/js/adminlte.min2167.js?v=3.2.0"></script>

<!-- Initialize Select2 Globally -->
<script>
    $(document).ready(function() {
        if ($.fn.select2) {
            $('.select2').select2({
                theme: 'bootstrap4',
                width: '100%',
                placeholder: function() {
                    return $(this).data('placeholder') || 'Search and select an option...';
                },
                allowClear: true
            });
        }
    });
</script>

<!-- Core UI Behaviors (PushMenu Toggle + Dark/Light Theme) -->
<script>
    (function () {
        // Theme Management
        function applyTheme(theme) {
            var body = document.body;
            var nav = document.querySelector('.main-header.navbar');
            var icon = document.getElementById('theme-toggle-icon');

            if (theme === 'dark') {
                body.classList.add('dark-mode');
                if (nav) {
                    nav.classList.remove('navbar-white', 'navbar-light');
                    nav.classList.add('navbar-dark');
                }
                if (icon) {
                    icon.classList.remove('fa-moon');
                    icon.classList.add('fa-sun');
                    icon.style.color = '#ffc107'; // gold sun
                }
            } else {
                body.classList.remove('dark-mode');
                if (nav) {
                    nav.classList.remove('navbar-dark');
                    nav.classList.add('navbar-white', 'navbar-light');
                }
                if (icon) {
                    icon.classList.remove('fa-sun');
                    icon.classList.add('fa-moon');
                    icon.style.color = '';
                }
            }
        }

        $(document).ready(function () {
            // Apply saved theme
            var currentTheme = localStorage.getItem('peerless_theme') || 'light';
            applyTheme(currentTheme);

            // Theme toggle click
            $(document).on('click', '#theme-toggle-btn', function (e) {
                e.preventDefault();
                var isDark = document.body.classList.contains('dark-mode');
                var newTheme = isDark ? 'light' : 'dark';
                localStorage.setItem('peerless_theme', newTheme);
                applyTheme(newTheme);
            });

            // Sidebar Collapse (PushMenu) Toggle Handler (overrides conflicting AdminLTE double-toggle)
            $(document).off('click', '[data-widget="pushmenu"]').on('click', '[data-widget="pushmenu"]', function (e) {
                e.preventDefault();
                e.stopImmediatePropagation();
                if ($(window).width() >= 992) {
                    $('body').removeClass('sidebar-open sidebar-closed').toggleClass('sidebar-collapse');
                } else {
                    if ($('body').hasClass('sidebar-open')) {
                        $('body').removeClass('sidebar-open').addClass('sidebar-closed sidebar-collapse');
                    } else {
                        $('body').removeClass('sidebar-closed sidebar-collapse').addClass('sidebar-open');
                    }
                }
            });

            // Ensure mobile backdrop overlay exists and closes sidebar on tap
            if (!$('#sidebar-overlay').length) {
                $('.wrapper').append('<div id="sidebar-overlay"></div>');
            }
            $(document).on('click', '#sidebar-overlay', function () {
                if ($(window).width() < 992) {
                    $('body').removeClass('sidebar-open').addClass('sidebar-closed sidebar-collapse');
                }
            });
        });

        // ============================================
        // GLOBAL CERTIFICATE NOTES SECTION HANDLER
        // ============================================
        window.toggleNotesSection = function(e) {
            if (e && e.preventDefault) e.preventDefault();
            var $body = $('#notesSectionBody');
            if ($body.length) {
                if ($body.is(':visible')) {
                    $body.stop(true, true).slideUp(180);
                    $('#notesBadgeToggle').removeClass('badge-primary').addClass('badge-secondary')
                        .html('<i class="fas fa-chevron-down mr-1"></i> <span id="notesToggleText">Click to Expand</span>');
                } else {
                    $body.stop(true, true).slideDown(180);
                    $('#notesBadgeToggle').removeClass('badge-secondary').addClass('badge-primary')
                        .html('<i class="fas fa-chevron-up mr-1"></i> <span id="notesToggleText">Click to Collapse</span>');
                }
                return;
            }

            var body = document.getElementById('notesSectionBody');
            var badgeToggle = document.getElementById('notesBadgeToggle');
            if (!body) return;
            var isHidden = (body.style.display === 'none' || window.getComputedStyle(body).display === 'none');
            if (isHidden) {
                body.style.display = 'block';
                if (badgeToggle) {
                    badgeToggle.className = 'badge badge-primary';
                    badgeToggle.innerHTML = '<i class="fas fa-chevron-up mr-1"></i> <span id="notesToggleText">Click to Collapse</span>';
                }
            } else {
                body.style.display = 'none';
                if (badgeToggle) {
                    badgeToggle.className = 'badge badge-secondary';
                    badgeToggle.innerHTML = '<i class="fas fa-chevron-down mr-1"></i> <span id="notesToggleText">Click to Expand</span>';
                }
            }
        };

        window.addNoteRow = function() {
            var tableBody = document.getElementById('notesTableBody');
            if (!tableBody) return;
            var rows = tableBody.querySelectorAll('.note-row');
            if (rows.length >= 50) {
                if (window.Swal) {
                    Swal.fire({ icon: 'warning', title: 'Limit Reached', text: 'Maximum 50 notes allowed.' });
                } else {
                    alert('Maximum 50 notes allowed.');
                }
                return;
            }
            var newRowNum = rows.length + 1;
            var tr = document.createElement('tr');
            tr.className = 'note-row';
            tr.setAttribute('data-row', newRowNum);
            tr.innerHTML = `
                <td class="font-weight-bold text-center align-middle">${newRowNum}</td>
                <td>
                    <input type="text" name="note_${newRowNum}" class="form-control note-text" placeholder="Enter note detail..." style="width:100%;">
                </td>
                <td class="text-center align-middle">
                    <button type="button" class="btn btn-danger btn-sm remove-note-row" onclick="removeNoteRow(this)" title="Remove this note">
                        <i class="fas fa-times"></i>
                    </button>
                </td>
            `;
            tableBody.appendChild(tr);
            if (window.updateNoteButtons) window.updateNoteButtons();
        };

        window.removeNoteRow = function(btn) {
            var row = btn ? btn.closest('.note-row') : null;
            var tableBody = document.getElementById('notesTableBody');
            if (!tableBody || !row) return;
            var rows = tableBody.querySelectorAll('.note-row');
            if (rows.length <= 1) return;
            row.remove();
            
            // Renumber
            var remaining = tableBody.querySelectorAll('.note-row');
            remaining.forEach(function(r, idx) {
                var num = idx + 1;
                r.setAttribute('data-row', num);
                var firstTd = r.querySelector('td:first-child');
                if (firstTd) firstTd.innerText = num;
                var input = r.querySelector('.note-text');
                if (input) input.name = 'note_' + num;
            });
            if (window.updateNoteButtons) window.updateNoteButtons();
        };

        window.updateNoteButtons = function() {
            var tableBody = document.getElementById('notesTableBody');
            if (!tableBody) return;
            var rows = tableBody.querySelectorAll('.note-row');
            var addBtn = document.getElementById('addNoteRow');
            if (addBtn) {
                addBtn.style.display = (rows.length >= 50) ? 'none' : 'inline-block';
            }
            var removeBtns = tableBody.querySelectorAll('.remove-note-row');
            removeBtns.forEach(function(b) {
                b.style.display = (rows.length <= 1) ? 'none' : 'inline-block';
            });
        };

        $(document).on('click', '#notesSectionHeader', function(e) {
            // Prevent toggling when clicking directly on buttons or inputs inside header if any
            if ($(e.target).is('button, input, select, a') || $(e.target).closest('button, input, select, a').length) {
                return;
            }
            toggleNotesSection(e);
        });

        $(document).on('click', '#addNoteRow', function(e) {
            e.preventDefault();
            addNoteRow();
        });

        $(document).on('click', '.remove-note-row', function(e) {
            e.preventDefault();
            removeNoteRow(this);
        });
    })();
</script>

<script src="{{ asset('assets/dist/js/responsive.js') }}?v={{ @filemtime(public_path('assets/dist/js/responsive.js')) }}"></script>

@stack('scripts')

<style>
    /* Ensure footer stays at bottom */
    .wrapper {
        display: flex;
        flex-direction: column;
        min-height: 100vh;
    }

    .content-wrapper {
        flex: 1;
    }

    .main-footer {
        background: #f4f6f9;
        padding: 15px;
        border-top: 1px solid #dee2e6;
        transition: background-color 0.3s ease, border-color 0.3s ease, color 0.3s ease;
    }

    /* Dark mode styling overrides */
    body.dark-mode .main-footer {
        background: #343a40 !important;
        border-top: 1px solid #4b545c !important;
        color: #c2c7d0 !important;
    }

    body.dark-mode .main-footer a {
        color: #3f94e9 !important;
    }

    body.dark-mode .dropdown-menu {
        background-color: #343a40;
        color: #fff;
        border-color: #4b545c;
    }

    body.dark-mode .dropdown-menu .bg-light,
    body.dark-mode .dropdown-menu .bg-white {
        background-color: #2b3035 !important;
        color: #fff !important;
    }

    body.dark-mode .dropdown-item {
        color: #c2c7d0;
    }

    body.dark-mode .dropdown-item:hover,
    body.dark-mode .dropdown-item:focus {
        background-color: #3f474e;
        color: #fff;
    }

    body.dark-mode .dropdown-divider {
        border-top: 1px solid #4b545c;
    }

    #theme-toggle-btn {
        cursor: pointer;
        transition: transform 0.2s ease;
    }

    #theme-toggle-btn:hover {
        transform: scale(1.15);
    }

    /* Responsive footer */
    @media (max-width: 768px) {
        .main-footer {
            text-align: center;
            font-size: 12px;
            padding: 10px;
        }

        .main-footer .float-right {
            float: none !important;
            display: block;
            margin-top: 5px;
        }
    }
</style>

</body>
</html>
