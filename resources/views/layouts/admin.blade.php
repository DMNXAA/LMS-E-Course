<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}"> <!-- ✅ DITAMBAHKAN -->
    <title>@yield('title', 'Admin')</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    {{-- Tambahan style --}}
    <style>
        body {
            overflow-x: hidden;
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            transition: all 0.3s ease-in-out;
            z-index: 1000;
        }

        #main-content {
            margin-left: 250px;
            transition: all 0.3s ease-in-out;
        }

        .sidebar.collapsed {
            margin-left: -250px;
        }

        #main-content.full {
            margin-left: 0;
        }

        #sidebarToggle {
            position: fixed;
            top: 10px;
            left: 260px;
            z-index: 1100;
            transition: left 0.3s ease-in-out;
        }

        .collapsed + #sidebarToggle {
            left: 10px !important;
        }
    </style>

    @stack('styles')
</head>
<body>
