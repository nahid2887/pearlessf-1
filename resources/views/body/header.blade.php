<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=yes">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'User | Dashboard')</title>

    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&amp;display=fallback">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="{{asset('assets')}}/plugins/fontawesome-free/css/all.min.css">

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

    <!-- Bootstrap 4 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('assets/dist/img/favicon.png') }}">

    <!-- Global Responsive Styles -->
    <style>
        /* ============================================
           GLOBAL RESPONSIVE STYLES
           ============================================ */

        /* Root Variables */
        :root {
            --mobile-breakpoint: 768px;
            --tablet-breakpoint: 992px;
            --desktop-breakpoint: 1200px;
        }

        /* Base Responsive Container */
        .content-wrapper {
            transition: all 0.3s ease;
        }

        /* Responsive Card Header */
        .card-header .d-flex {
            flex-wrap: wrap;
            gap: 10px;
        }

        @media (max-width: 768px) {
            .card-header .d-flex {
                flex-direction: column;
                align-items: stretch !important;
            }

            .card-header .d-flex .gap-2,
            .card-header .d-flex .d-flex {
                flex-direction: column;
                width: 100%;
            }

            .card-header .d-flex .btn-group,
            .card-header .d-flex .dropdown {
                width: 100%;
                margin: 5px 0;
            }

            .card-header .d-flex .btn-group .btn {
                flex: 1;
            }

            .card-header .d-flex .input-group {
                width: 100% !important;
                max-width: 100%;
            }
        }

        /* Responsive Grid System */
        @media (max-width: 576px) {
            .row {
                margin-left: -8px;
                margin-right: -8px;
            }

            .col-12, .col-sm-6, .col-md-4, .col-lg-3 {
                padding-left: 8px;
                padding-right: 8px;
            }
        }

        /* Responsive Tables */
        @media (max-width: 768px) {
            .table-responsive {
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
            }

            .table {
                min-width: 600px;
            }

            .table th,
            .table td {
                white-space: nowrap;
            }
        }

        /* Hide on Mobile */
        @media (max-width: 768px) {
            .hide-on-mobile {
                display: none !important;
            }

            .show-on-mobile {
                display: block !important;
            }
        }

        /* Show on Desktop */
        @media (min-width: 769px) {
            .show-on-mobile {
                display: none !important;
            }
        }

        /* Responsive Cards */
        @media (max-width: 768px) {
            .card.bg-light {
                margin-bottom: 15px;
            }

            .card-body .row {
                flex-direction: column;
            }

            .card-body .col-7,
            .card-body .col-5 {
                width: 100%;
                text-align: center;
            }

            .col-7 .lead {
                font-size: 1.2rem;
            }

            .fa-ul {
                text-align: left;
                display: inline-block;
            }
        }

        /* Responsive Buttons */
        @media (max-width: 768px) {
            .btn-group-sm .btn,
            .btn-sm {
                padding: 6px 10px;
                font-size: 12px;
            }

            .card-footer .text-right {
                text-align: center !important;
            }

            .card-footer .btn {
                margin: 3px;
                width: auto;
                display: inline-block;
            }
        }

        /* Responsive Badges */
        @media (max-width: 480px) {
            .badge {
                font-size: 9px;
                padding: 3px 6px;
            }
        }

        /* Responsive Pagination */
        @media (max-width: 768px) {
            .pagination {
                flex-wrap: wrap;
                justify-content: center;
            }

            .page-item {
                margin: 2px;
            }

            .page-link {
                padding: 6px 10px;
                font-size: 12px;
            }
        }

        /* Responsive Forms */
        @media (max-width: 768px) {
            .form-group {
                margin-bottom: 15px;
            }

            .form-control {
                font-size: 14px;
                padding: 8px 12px;
            }

            label {
                font-size: 13px;
            }
        }

        /* Responsive Modal */
        @media (max-width: 768px) {
            .modal-dialog {
                margin: 10px;
                max-width: calc(100% - 20px);
            }

            .modal-body {
                padding: 15px;
                max-height: 70vh;
                overflow-y: auto;
            }

            .modal-footer {
                flex-direction: column;
                gap: 8px;
            }

            .modal-footer .btn {
                width: 100%;
                margin: 0;
            }
        }

        /* Responsive Filter Section */
        @media (max-width: 768px) {
            .filter-section {
                flex-direction: column;
            }

            .filter-section > div,
            .filter-section .dropdown,
            .filter-section .btn-group {
                width: 100%;
                margin-bottom: 10px;
            }

            .dropdown-menu {
                width: 100%;
                min-width: auto;
            }
        }

        /* Responsive Stats Cards */
        @media (max-width: 768px) {
            .small-box {
                margin-bottom: 15px;
            }

            .small-box .inner h3 {
                font-size: 24px;
            }

            .small-box .inner p {
                font-size: 12px;
            }
        }

        /* Responsive Profile Section */
        @media (max-width: 768px) {
            .profile-user-img {
                width: 80px !important;
                height: 80px !important;
            }

            .profile-username {
                font-size: 18px;
            }

            .list-group-item {
                padding: 10px 12px;
            }
        }

        /* Responsive Tab Navigation */
        @media (max-width: 768px) {
            .nav-pills {
                flex-direction: column;
            }

            .nav-pills .nav-item {
                width: 100%;
                margin: 2px 0;
            }

            .nav-pills .nav-link {
                text-align: center;
            }
        }

        /* Responsive Breadcrumb */
        @media (max-width: 768px) {
            .content-header .row {
                flex-direction: column;
            }

            .content-header .col-sm-6 {
                text-align: center;
                margin-bottom: 10px;
            }

            .breadcrumb {
                justify-content: center;
            }
        }

        /* Responsive Alerts */
        @media (max-width: 768px) {
            .alert {
                padding: 10px 12px;
                font-size: 13px;
            }

            .alert .float-right {
                float: none !important;
                display: inline-block;
                margin-top: 10px;
            }
        }

        /* Mobile Card Grid Adjustment */
        @media (max-width: 768px) {
            #gridView .col-12 {
                padding: 8px;
            }

            .user-card .circular-frame,
            .user-card .letter-avatar {
                width: 70px;
                height: 70px;
            }

            .user-card .lead {
                font-size: 1.1rem;
            }
        }

        /* Touch-friendly improvements */
        @media (max-width: 768px) {
            button,
            .btn,
            a,
            .nav-link,
            .dropdown-item {
                cursor: pointer;
                min-height: 40px;
                display: inline-flex;
                align-items: center;
                justify-content: center;
            }

            input,
            select,
            textarea {
                font-size: 16px !important; /* Prevents zoom on iOS */
            }
        }

        /* Landscape mode adjustments */
        @media (max-width: 768px) and (orientation: landscape) {
            .modal-body {
                max-height: 60vh;
            }

            .sidebar {
                overflow-y: auto;
            }
        }

        /* Print styles */
        @media print {
            .sidebar,
            .main-header,
            .btn,
            .dropdown,
            .no-print {
                display: none !important;
            }

            .content-wrapper {
                margin-left: 0 !important;
            }
        }

        /* Loading Spinner */
        .loading-spinner {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 2px solid #f3f3f3;
            border-top: 2px solid #3498db;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        /* Utility Classes */
        .text-truncate-mobile {
            white-space: normal;
            word-wrap: break-word;
        }

        @media (max-width: 768px) {
            .text-truncate-mobile {
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
            }
        }

        /* Flex Responsive */
        .flex-responsive {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        @media (max-width: 768px) {
            .flex-responsive {
                flex-direction: column;
            }

            .flex-responsive > * {
                width: 100%;
            }
        }

        /* Sidebar Responsive */
        @media (max-width: 768px) {
            .main-sidebar {
                position: fixed;
                z-index: 1050;
            }

            .sidebar-mini .main-sidebar:not(.sidebar-no-expand) {
                transform: translateX(-100%);
            }

            .sidebar-mini.sidebar-open .main-sidebar {
                transform: translateX(0);
            }
        }

        /* Additional Responsive Fixes */
        @media (max-width: 768px) {
            /* Better card spacing on mobile */
            .card-body {
                padding: 12px;
            }

            /* Better form spacing */
            .form-group {
                margin-bottom: 15px;
            }

            /* Better table spacing */
            .table td, .table th {
                padding: 8px;
            }
        }
    </style>

    <script>
        // Global responsive functions
        (function() {
            'use strict';

            // Check if device is mobile
            window.isMobile = function() {
                return window.innerWidth <= 768;
            };

            // Check if device is tablet
            window.isTablet = function() {
                return window.innerWidth > 768 && window.innerWidth <= 992;
            };

            // Check if device is desktop
            window.isDesktop = function() {
                return window.innerWidth > 992;
            };

            // Add responsive classes to body
            function updateResponsiveClasses() {
                if (window.isMobile()) {
                    document.body.classList.add('mobile-view');
                    document.body.classList.remove('tablet-view', 'desktop-view');
                } else if (window.isTablet()) {
                    document.body.classList.add('tablet-view');
                    document.body.classList.remove('mobile-view', 'desktop-view');
                } else {
                    document.body.classList.add('desktop-view');
                    document.body.classList.remove('mobile-view', 'tablet-view');
                }
            }

            // Run on load and resize
            window.addEventListener('load', updateResponsiveClasses);
            window.addEventListener('resize', updateResponsiveClasses);

            // Fix for modals on mobile
            if (typeof $ !== 'undefined') {
                $(document).ready(function() {
                    if (window.isMobile()) {
                        $('.modal').on('shown.bs.modal', function() {
                            $('.modal-dialog').addClass('modal-dialog-centered');
                        });
                    }
                });
            }
        })();
    </script>

    <!-- Make sidebar scrollable -->
    <style>
        .main-sidebar {
            height: 100vh;
            overflow: hidden;
        }

        .sidebar {
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        nav.mt-2 {
            flex: 1;
            overflow-y: auto;
            overflow-x: hidden;
            scrollbar-width: thin;
            scrollbar-color: #1abc9c #2c3e50;
        }

        nav.mt-2::-webkit-scrollbar {
            width: 5px;
        }

        nav.mt-2::-webkit-scrollbar-track {
            background: #2c3e50;
            border-radius: 10px;
        }

        nav.mt-2::-webkit-scrollbar-thumb {
            background: #1abc9c;
            border-radius: 10px;
        }

        nav.mt-2::-webkit-scrollbar-thumb:hover {
            background: #16a085;
        }

        .nav-treeview {
            overflow: visible;
        }

        .user-panel,
        .form-inline {
            flex-shrink: 0;
        }

        .mt-auto {
            flex-shrink: 0;
            margin-top: auto;
        }

        nav.mt-2 {
            scroll-behavior: smooth;
        }

        .sidebar-collapse .brand-expanded {
            display: none !important;
        }

        .sidebar-collapse .brand-collapsed {
            display: block !important;
        }

        .brand-expanded {
            display: flex !important;
            align-items: center;
        }

        .brand-collapsed {
            display: none !important;
        }

        .sidebar-collapse .brand-link {
            text-align: center;
            padding: 12px 5px;
        }

        /* Responsive sidebar for mobile */
        @media (max-width: 768px) {
            .main-sidebar {
                position: fixed;
                z-index: 1050;
                transition: transform 0.3s ease;
            }

            .sidebar-mini .main-sidebar {
                transform: translateX(-100%);
            }

            .sidebar-mini.sidebar-open .main-sidebar {
                transform: translateX(0);
            }
        }
    </style>
</head>
