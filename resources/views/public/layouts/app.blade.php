<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>JPhone — Apple Authorized Store</title>
    @include('public.layouts.css')
</head>

<body>
    @include('public.layouts.navbar')
    <main class="content">
        @yield('content')
    </main>
    <footer class="site-footer">
        <div class="site-footer-inner">
            <div class="site-footer-brand">
                <strong>JPhone</strong>
                <span>Temukan perangkat dan aksesori Apple terbaik untuk kebutuhan Anda.</span>
            </div>
            <div class="site-footer-meta">
                <span>&copy; {{ date('Y') }} JPhone. All rights reserved.</span>
            </div>
        </div>
    </footer>
    @include('public.layouts.js')
</body>

</html>
