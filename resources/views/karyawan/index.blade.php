@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="text-white">
                        <i class="fas fa-users me-2"></i>&ensp;Data Karyawan
                    </h2>
                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('karyawan.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus me-2"></i>Tambah Karyawan
                        </a>
                    @endif
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="basic-datatables" class="display table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>NIP</th>
                                        <th>Nama</th>
                                        <th>Role</th>
                                        <th>Jabatan</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($karyawanList as $karyawan)
                                        <tr>
                                            <td>{{ $loop->iteration + ($karyawanList->currentPage() - 1) * $karyawanList->perPage() }}
                                            </td>
                                            <td>{{ $karyawan->nip }}</td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div
                                                        class="avatar-sm bg-primary rounded-circle d-flex align-items-center justify-content-center me-2">
                                                        <i class="fas fa-user text-white"></i>
                                                    </div>&ensp;
                                                    {{ $karyawan->name }}
                                                </div>
                                            </td>
                                            <td>
                                                @switch($karyawan->role)
                                                    @case('admin')
                                                        <span class="badge bg-danger text-dark">Admin</span>
                                                    @break

                                                    @case('manager')
                                                        <span class="badge bg-warning text-dark">Manager</span>
                                                    @break

                                                    @case('staf')
                                                        <span class="badge bg-success text-dark">Staff</span>
                                                    @break
                                                @endswitch
                                            </td>
                                            <td>{{ $karyawan->jabatan ?? '-' }}</td>
                                            <td>
                                                @if (auth()->user()->isAdmin())
                                                    <label class="switch">
                                                        <input type="checkbox" class="toggle-status"
                                                            data-id="{{ $karyawan->id }}"
                                                            {{ $karyawan->status_aktif ? 'checked' : '' }}>
                                                        <span class="slider round"></span>
                                                    </label>
                                                @else
                                                    <span
                                                        class="badge {{ $karyawan->status_aktif ? 'badge-success' : 'badge-secondary' }}">
                                                        {{ $karyawan->status_aktif ? 'Aktif' : 'Nonaktif' }}
                                                    </span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <a href="{{ route('karyawan.show', $karyawan->id) }}"
                                                        class="btn btn-sm btn-outline-info mr-2">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    @can('update', $karyawan)
                                                        <a href="{{ route('karyawan.edit', $karyawan->id) }}"
                                                            class="btn btn-sm btn-outline-warning">
                                                            <i class="fas fa-edit"></i>
                                                        </a>
                                                    @endcan
                                                    @can('delete', $karyawan)
                                                        <form action="{{ route('karyawan.destroy', $karyawan->id) }}"
                                                            method="POST" class="d-inline">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-sm btn-outline-danger ml-2"
                                                                onclick="return confirm('Yakin ingin menghapus karyawan ini?')">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        </form>
                                                    @endcan
                                                </div>
                                            </td>
                                        </tr>
                                        @empty
                                            <tr>
                                                <td colspan="9" class="text-center">
                                                    <div class="py-4">
                                                        <i class="fas fa-users fa-3x text-muted mb-3"></i>
                                                        <p class="text-muted">Belum ada data karyawan</p>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @push('styles')
            <style>
                .avatar-sm {
                    width: 35px;
                    height: 35px;
                }

                .switch {
                    position: relative;
                    display: inline-block;
                    width: 46px;
                    height: 24px;
                }

                .switch input {
                    opacity: 0;
                    width: 0;
                    height: 0;
                }

                .slider {
                    position: absolute;
                    cursor: pointer;
                    top: 0;
                    left: 0;
                    right: 0;
                    bottom: 0;
                    background-color: #ccc;
                    transition: 0.4s;
                    border-radius: 24px;
                }

                .slider:before {
                    position: absolute;
                    content: "";
                    height: 18px;
                    width: 18px;
                    left: 3px;
                    bottom: 3px;
                    background-color: white;
                    transition: 0.4s;
                    border-radius: 50%;
                }

                input:checked+.slider {
                    background-color: #28a745;
                }

                input:checked+.slider:before {
                    transform: translateX(22px);
                }
            </style>
            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
        @endpush

        @push('scripts')
            <script>
                $(document).ready(function() {
                    $('#basic-datatables').DataTable({});

                    $('#multi-filter-select').DataTable({
                        "pageLength": 5,
                        initComplete: function() {
                            this.api().columns().every(function() {
                                var column = this;
                                var select = $(
                                        '<select class="form-control"><option value=""></option></select>'
                                    )
                                    .appendTo($(column.footer()).empty())
                                    .on('change', function() {
                                        var val = $.fn.dataTable.util.escapeRegex(
                                            $(this).val()
                                        );

                                        column
                                            .search(val ? '^' + val + '$' : '', true, false)
                                            .draw();
                                    });

                                column.data().unique().sort().each(function(d, j) {
                                    select.append('<option value="' + d + '">' + d +
                                        '</option>')
                                });
                            });
                        }
                    });

                    // Add Row
                    $('#add-row').DataTable({
                        "pageLength": 5,
                    });

                    var action =
                        '<td> <div class="form-button-action"> <button type="button" data-toggle="tooltip" title="" class="btn btn-link btn-primary btn-lg" data-original-title="Edit Task"> <i class="fa fa-edit"></i> </button> <button type="button" data-toggle="tooltip" title="" class="btn btn-link btn-danger" data-original-title="Remove"> <i class="fa fa-times"></i> </button> </div> </td>';

                    $('#addRowButton').click(function() {
                        $('#add-row').dataTable().fnAddData([
                            $("#addName").val(),
                            $("#addPosition").val(),
                            $("#addOffice").val(),
                            action
                        ]);
                        $('#addRowModal').modal('hide');

                    });
                });
            </script>
            <script>
                $(document).on('change', '.toggle-status', function() {
                    const userId = $(this).data('id');
                    const isChecked = $(this).is(':checked');
                    const $this = $(this);

                    // Gunakan route name yang benar
                    $.ajax({
                        url: "{{ route('karyawan.toggle-status', '') }}/" + userId,
                        type: 'PATCH',
                        data: {
                            _token: '{{ csrf_token() }}',
                        },
                        success: function(response) {
                            toastr.success('Status karyawan diubah menjadi: ' + response.status);
                        },
                        error: function(xhr) {
                            toastr.error('Gagal mengubah status karyawan: ' + (xhr.responseJSON?.message ||
                                'Terjadi kesalahan'));
                            // Rollback toggle
                            $this.prop('checked', !isChecked);
                        }
                    });
                });
            </script>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
        @endpush
    @endsection
