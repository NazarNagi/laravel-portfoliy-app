import os

file_path = r'c:\xampp\htdocs\PHP\Personal_Website\laravel-portfoliy-app\resources\views\custom\user\OwnerView\index.blade.php'

with open(file_path, 'r', encoding='utf-8') as f:
    content = f.read()

prefix = """<?php
// Data is now provided directly by the DashboardController.
// Variables available: $userId, $page, $title, $projects, $certifications
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ htmlspecialchars($title) }} - Admin</title>
    <link rel="stylesheet" href="{{ asset('assets/admin.css') }}">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <style>
        .dataTables_wrapper { margin-top: 20px; }
        .dataTables_wrapper .dataTables_paginate .paginate_button { padding: 0.2em 0.8em; margin-left: 2px; }
    </style>
</head>

<body>

    <!-- Sidebar Layout -->
    <div class="sidebar-overlay"></div>
    <aside>
        <div class="logo">Admin Panel</div>
        <a href="{{ route('dashboard', ['page' => 'dashboard']) }}" class="{{ $page === 'dashboard' ? 'active' : '' }}">Dashboard
            Overview</a>
"""

suffix = """
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script>
        $(document).ready(function() {
            $('.datatable').DataTable({
                pageLength: 10,
                responsive: true
            });
        });
    </script>
"""

new_content = prefix + content

# Inject suffix right before </body>
new_content = new_content.replace('</body>', suffix + '\n</body>')

with open(file_path, 'w', encoding='utf-8') as f:
    f.write(new_content)

print("Fixed index.blade.php")
