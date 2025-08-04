@extends('layouts.app')

@section('content')
    <style>
        .bg-blur-fixed {
            min-height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            filter: blur(8px);
            z-index: -1;
        }
    </style>

    <div class="container mt-4">
        <div class="bg-blur-fixed m-0 p-0" style="background-image: url('{{ asset('assets/img/bg/addDepart-bg.jpeg') }}');">
        </div>

        <h2 style="font-weight: 700; font-size: 24px;">Departments</h2>

        {{-- Success Message --}}
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        {{-- Error Message --}}
        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        <div class="my-3 d-flex justify-content-end">
            <!-- Tombol untuk membuka modal -->
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addDepartmentModal">
                + Add
            </button>
        </div>
        {{-- Department Table --}}
        <div class="table-responsive">
            <table class="table table-bordered table-sm align-middle">
                <thead class="table-light text-center">
                    <tr>
                        <th class="small">No</th>
                        <th class="small">
                            Nama Departemen
                            @php
                                $newSort = ($sort ?? 'asc') === 'asc' ? 'desc' : 'asc';
                                $query = request()->query();
                                $query['sort'] = $newSort;
                                $url = url()->current() . '?' . http_build_query($query);
                            @endphp
                            <a href="{{ $url }}" style="text-decoration:none; color:inherit;" title="Sort">
                                <i class="bi bi-arrow-down-up"></i>
                            </a>
                        </th>
                        <th class="small">Created At</th>
                        <th class="small">Created By</th>
                    </tr>
                </thead>
                <tbody class="text-center">
                    @forelse($departments as $index => $department)
                        <tr>
                            <td class="small">{{ $index + 1 }}</td>
                            <td class="small">{{ $department->name }}</td>
                            <td class="small">{{ $department->created_at }}</td>
                            <td class="small">
                                {{ $department->creator ? $department->creator->username : $department->created_by }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center small">Belum ada departemen.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div> {{-- End Department Table --}}

        {{-- Pagination --}}
        <div class="mt-4">
            <x-pagination :paginator="$departments" />
        </div>
    </div>

    <!-- Modal Add Department -->
    <div class="modal fade" id="addDepartmentModal" tabindex="-1" aria-labelledby="addDepartmentModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <form action="{{ route('departments.store') }}" method="POST">
                @csrf
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="addDepartmentModalLabel">Tambah Department</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="departmentName" class="form-label">Nama Departemen</label>
                            <input type="text" class="form-control" id="departmentName" name="name" required>
                        </div>
                        <div class="mb-3">
                            <label for="departmentIcon" class="form-label">Icon (contoh: bi bi-laptop)</label>
                            <input type="text" class="form-control" id="departmentIcon" name="icon" required
                                oninput="document.getElementById('iconPreview').className = this.value + ' fs-4';">
                            <div class="mt-2">
                                <span>Preview: </span>
                                <i id="iconPreview" class="fs-4"></i>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Script untuk live preview icon -->
    <script>
        document.getElementById('departmentIcon').addEventListener('input', function() {
            document.getElementById('iconPreview').className = this.value + ' fs-4';
        });

        // Auto-hide success and error alerts after 3 seconds
        setTimeout(function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(function(alert) {
                alert.style.transition = 'opacity 0.5s';
                alert.style.opacity = '0';
                setTimeout(function() {
                    alert.style.display = 'none';
                }, 500);
            });
        }, 3000);
    </script>
@endsection
