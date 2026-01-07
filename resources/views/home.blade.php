<!DOCTYPE html>
<head>
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>

<body>
    <div class="bg-primary container-fluid">
        <div class="row">
            <div class="col-xxl-2 col-xl-3">A</div>
            <div class="col-xxl-2 col-xl-3">B</div>
            <div class="col-xxl-2 col-xl-3">C</div>
            <div class="col-xxl-2 col-xl-3">D</div>
            <div class="col-xxl-2 col-xl-3">E</div>
        </div>
    </div>
    <a href='{{ route('profile') }}'>Profile</a>
</body>

