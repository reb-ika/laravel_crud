<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Records</title>
    
    <!-- Tailwind CSS + DaisyUI -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/daisyui@4.12.10/dist/full.min.css" rel="stylesheet" type="text/css" />
    
    <style>
        body {
            font-family: 'Inter', system-ui, sans-serif;
        }
    </style>
</head>
<body class="bg-gray-950 text-gray-200 min-h-screen">
    <div class="navbar bg-base-900 border-b border-gray-800">
        <div class="container mx-auto px-6">
            <div class="flex-1">
                <h1 class="text-2xl font-bold text-white">Student record</h1>
            </div>
            <div class="flex-none">
                <a href="{{ route('students.index') }}" 
                   class="btn btn-ghost btn-sm text-white hover:bg-gray-800">
                    All Students
                </a>
            </div>
        </div>
    </div>

    <div class="container mx-auto px-6 py-8">
        @yield('content')
    </div>

    <!-- Toast Notification -->
    @if (session('success'))
    <div id="toast" class="fixed bottom-5 right-5 alert alert-success shadow-lg w-96">
        <span>{{ session('success') }}</span>
        
    </div>
    @endif
</body>
</html>