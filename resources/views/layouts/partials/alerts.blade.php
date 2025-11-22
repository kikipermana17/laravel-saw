@if (session('success'))
  <div class="alert alert-success alert-dismissible fade show" role="alert">
    <strong>Berhasil!</strong> {{ session('success') }}
    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
      <span aria-hidden="true">&times;</span>
    </button>
  </div>
@endif

@if (session('error') || $errors->any())
  <div class="alert alert-danger alert-dismissible fade show" role="alert">
    <strong>Error!</strong>

    @if (session('error'))
      <span class="d-block">{{ session('error') }}</span>
    @endif

    @if ($errors->any())
      <ul class="mb-0 pl-3">
        @foreach ($errors->all() as $err)
          <li>{{ $err }}</li>
        @endforeach
      </ul>
    @endif

    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
      <span aria-hidden="true">&times;</span>
    </button>
  </div>
@endif
