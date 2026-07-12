@if(session('success'))

<div class="toast toast-success" id="toast">

    <div class="toast-content">

        <span class="toast-icon">
            ✓
        </span>

        <div>
            <strong>Success</strong>
            <p>{{ session('success') }}</p>
        </div>

    </div>

    <button
        class="toast-close"
        onclick="closeToast()">

        ×

    </button>

</div>

@endif


@if(session('error'))

<div class="toast toast-error" id="toast">

    <div class="toast-content">

        <span class="toast-icon">
            !
        </span>

        <div>
            <strong>Error</strong>
            <p>{{ session('error') }}</p>
        </div>

    </div>

    <button
        class="toast-close"
        onclick="closeToast()">

        ×

    </button>

</div>

@endif
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CHARME Admin</title>

    <link rel="stylesheet" href="{{ asset('assets/admin/css/admin.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/admin/css/serviceform.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/admin/css/service.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/admin/css/staff.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/admin/css/scheduler.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/admin/css/waitlist.css') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @vite([
'resources/js/admin/calendar.js'
])
</head>
<body>

<div class="admin-wrapper">

    @include('Admin.layout.sidebar')

    <main class="main-content">
        @yield('content')
    </main>

</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
function closeToast()
{
    const toast = document.getElementById('toast');

    if(toast)
    {
        toast.style.display = 'none';
    }
}

setTimeout(() => {

    const toast = document.getElementById('toast');

    if(toast)
    {
        toast.style.opacity = '0';

        setTimeout(() => {

            toast.remove();

        },300);
    }

},4000);
</script>
</body>
</html>