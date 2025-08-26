<!DOCTYPE html>
<html lang="en">
<head>
	@include('layouts.app.header')
</head>
<body data-background-color="dark">
	<div class="wrapper">
		@include('layouts.app.navbar')

		<!-- Sidebar -->
		@include('layouts.app.sidebar')
		<!-- End Sidebar -->

		<div class="main-panel">
			<div class="content">
				<div class="page-inner">
					@yield('content')
				</div>
			</div>
			{{-- <footer class="footer">
				<div class="container-fluid">
					<div class="copyright ml-auto">
						2018, made with <i class="fa fa-heart heart text-danger"></i> by <a href="https://www.themekita.com">ThemeKita</a>
					</div>
				</div>
			</footer> --}}
            @include('layouts.app.footer')
		</div>

		<!-- Custom template | don't include it in your project! -->
        {{-- @include('layouts.app.setting') --}}
		<!-- End Custom template -->
	</div>
	@include('layouts.app.scripts')
</body>
</html>
