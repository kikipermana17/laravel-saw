<!doctype html>
<html lang="en">

<head>
    @include('layouts.app.header')
</head>

<body class="vertical light">
    <div class="wrapper">
        @include('layouts.app.navbar')
        @include('layouts.app.sidebar')
        <main role="main" class="main-content">
            <div class="container-fluid">
                <div class="row justify-content-center">
                    <div class="col-12">
                    @include('layouts.partials.alerts')
                    </div>
                </div>

                <div class="row justify-content-center">
                    @yield('content')
                </div>
            </div>
        </main>
    </div>
    @include('layouts.app.scripts')
</body>

</html>
