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

        /* Table responsive improvements */
        .table-responsive {
            border-radius: 0.375rem;
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        .table {
            min-width: 800px; /* Ensure table has minimum width for proper scrolling */
            margin-bottom: 0;
        }

        /* Mobile improvements */
        @media (max-width: 768px) {
            .container {
                padding-left: 10px;
                padding-right: 10px;
            }

            .btn-sm {
                padding: 0.25rem 0.5rem;
                font-size: 0.75rem;
            }

            .small {
                font-size: 0.75rem !important;
            }

            .table {
                min-width: 900px; /* Wider minimum on mobile for better scrolling */
            }
        }

        @media (max-width: 576px) {
            h2 {
                font-size: 1.5rem !important;
            }

            .btn {
                font-size: 0.875rem;
            }
        }
    </style>    <div class="container mt-4" style="position: relative; z-index: 1;">
        <div class="bg-blur-fixed m-0 p-0" style="background-image: url('{{ asset('assets/img/bg/addLink-bg.jpeg') }}'); ">
        </div>

        <h2 style="font-weight: 700; font-size: 24px;"><a class="text-dark" href="{{ route('addlink') }}">Links</a></h2>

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

        <div class="my-4">
            <div class="row g-2">
                <div class="col-12 col-md-4">
                    <form method="GET" action="{{ route('addlink') }}" class="d-flex" role="search">
                        <input type="text" name="search" value="{{ $search ?? '' }}" class="form-control me-2"
                            placeholder="Search links..." autocomplete="off">
                        <button type="submit" class="btn btn-primary">Search</button>
                    </form>
                </div>
                <div class="col-12 col-md-8 d-flex justify-content-end">
                    <div class="d-flex gap-2 flex-wrap">
                        <a href="{{ route('links.export') }}" class="btn btn-success">
                            <i class="bi bi-download"></i> Download Excel
                        </a>
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addLinkModal">
                            + Add
                        </button>
                    </div>
                </div>
            </div>
        </div>

        {{-- Links Table --}}
        <div class="table-responsive">
            <table class="table table-bordered table-sm align-middle">
                <thead class="table-light text-center">
                    <tr>
                        <th class="small">No</th>
                        <th class="small">
                            @php
                                $currentSort = request('sort');
                                $nextSort = $currentSort === 'department' ? '-department' : 'department';
                            @endphp
                            <a href="{{ route('addlink', array_merge(request()->all(), ['sort' => $nextSort])) }}"
                                class="text-decoration-none text-dark ms-2" title="Toggle Sort">
                                Departemen <i class="bi bi-arrow-down-up"></i>
                            </a>
                        </th>
                        <th class="small">
                            @php
                                $currentSortName = request('sort');
                                $nextSortName = $currentSortName === 'name' ? '-name' : 'name';
                            @endphp
                            <a href="{{ route('addlink', array_merge(request()->all(), ['sort' => $nextSortName])) }}"
                                class="text-decoration-none text-dark ms-2" title="Toggle Sort">
                                Nama Link <i class="bi bi-arrow-down-up"></i>
                            </a>
                        </th>
                        <th class="small">URL</th>
                        <th class="small">Created At</th>
                        <th class="small">Created By</th>
                        <th class="small">Updated At</th>
                        <th class="small">Updated By</th>
                        <th class="small">Action</th>
                    </tr>
                </thead>
                <tbody class="text-center">
                    {{-- Looping through links --}}
                    @forelse($links as $index => $link)
                        <tr>
                            <td class="small">{{ $index + 1 }}</td>
                            <td class="small">
                                @if ($link->department)
                                    {{ $link->department->name }}
                                @else
                                    <span class="text-muted">No Department</span>
                                @endif
                            </td>
                            <td class="small">{{ ucwords($link->name) }}</td>
                            <td class="small">
                                <a href="{{ $link->url }}" class="text-dark text-decoration-underline" target="_blank"
                                   style="word-break: break-all; max-width: 200px; display: inline-block;">
                                    {{ Str::limit($link->url, 30) }}
                                </a>
                            </td>
                            <td class="small">{{ $link->created_at->format('Y-m-d H:i') }}</td>
                            <td class="small">{{ $link->user ? $link->user->username : $link->users_id }}</td>
                            <td class="small">{{ $link->updated_at->format('Y-m-d H:i') }}</td>
                            <td class="small">
                                {{ $link->user_update ? $link->user_update->username : $link->users_id }}
                            </td>
                            <td class="small">
                                <div class="d-flex gap-1 justify-content-center flex-wrap">
                                    {{-- Edit Button --}}
                                    <button type="button" class="btn btn-warning btn-sm" data-bs-toggle="modal"
                                        data-bs-target="#editLinkModal-{{ $link->id }}">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>
                                    {{-- Delete Button --}}
                                    <form id="deleteForm-{{ $link->id }}" action="{{ route('links.destroy', $link->id) }}"
                                        method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" class="btn btn-danger btn-sm delete-btn"
                                            data-link-id="{{ $link->id }}"><i class="bi bi-trash3-fill"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center small">Belum ada link.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div> {{-- End Links Table --}}

        {{-- Pagination --}}
        <div class="mt-4">
            <x-pagination :paginator="$links" />
        </div>
    </div>

    <!-- Modal Add Link -->
    <div class="modal fade" id="addLinkModal" tabindex="-1" aria-labelledby="addLinkModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <form action="{{ route('links.store') }}" method="POST">
                @csrf
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="addLinkModalLabel">Tambah Link</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="department_id" class="form-label">Select Department</label>
                            <select name="department_id" id="department_id" class="form-select" required autocomplete="organization">
                                <option value="">-- Select Department --</option>
                                @foreach ($departments as $department)
                                    <option value="{{ $department->id }}">{{ $department->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="linkName" class="form-label">Nama Link</label>
                            <input type="text" class="form-control" id="linkName" name="name" required autocomplete="off">
                        </div>
                        <div class="mb-3">
                            <label for="linkUrl" class="form-label">Masukkan Link/URL</label>
                            <input type="url" class="form-control" id="linkUrl" name="url" required autocomplete="url">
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


    @foreach ($links as $link)
        <!-- Modal Edit Link -->
        <div class="modal fade" id="editLinkModal-{{ $link->id }}" tabindex="-1"
            aria-labelledby="editLinkModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <form action="{{ route('links.update', $link->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="editLinkModalLabel">Edit Link</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>

                        <div class="modal-body">
                            <div class="mb-3">
                                <label for="department_id_{{ $link->id }}" class="form-label">Select
                                    Department</label>
                                <select name="department_id" id="department_id_{{ $link->id }}" class="form-select"
                                    required autocomplete="organization">
                                    <option value="">-- Select Department --</option>
                                    @foreach ($departments as $department)
                                        <option value="{{ $department->id }}"
                                            {{ $link->department_id == $department->id ? 'selected' : '' }}>
                                            {{ $department->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="linkName_{{ $link->id }}" class="form-label">Nama Link</label>
                                <input type="text" class="form-control" id="linkName_{{ $link->id }}"
                                    name="name" value="{{ $link->name }}" required autocomplete="off">
                            </div>

                            <div class="mb-3">
                                <label for="linkUrl_{{ $link->id }}" class="form-label">Link URL</label>
                                <input type="url" class="form-control" id="linkUrl_{{ $link->id }}"
                                    name="url" value="{{ $link->url }}" required autocomplete="url">
                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary">Update</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    @endforeach

    @section('scripts')
        <script>
            $(document).ready(function() {
                console.log("Document ready - initializing select2 and delete button handlers");

                // Auto-hide success and error alerts after 3 seconds
                setTimeout(function() {
                    $('.alert').fadeOut('slow');
                }, 3000);

                $('select[id^="department_id_"]').each(function() {
                    $(this).select2({
                        dropdownParent: $(this).closest(
                            '.modal'), // ensures dropdown shows inside modal
                        placeholder: "Select or type to search",
                        allowClear: true
                    });
                });

                // Delete confirmation modal handling
                let deleteLinkId = null;
                const deleteModal = new bootstrap.Modal(document.getElementById('confirmDeleteModal'));

                $('.delete-btn').on('click', function() {
                    console.log("Delete button clicked", this);
                    deleteLinkId = $(this).data('link-id');
                    deleteModal.show();
                });

                $('#confirmDeleteBtn').on('click', function() {
                    console.log("Confirm delete button clicked");
                    if (deleteLinkId) {
                        $('#deleteForm-' + deleteLinkId).submit();
                    }
                });
            });

            document.addEventListener('DOMContentLoaded', function() {
                const searchInput = document.getElementById('searchInput');
                if (searchInput) {
                    searchInput.addEventListener('input', function() {
                        const filter = searchInput.value.toLowerCase();
                        const table = document.querySelector('table tbody');
                        const rows = table.getElementsByTagName('tr');

                        for (let i = 0; i < rows.length; i++) {
                            const nameCell = rows[i].getElementsByTagName('td')[2]; // Nama Link column
                            const urlCell = rows[i].getElementsByTagName('td')[3]; // URL column
                            if (nameCell && urlCell) {
                                const nameText = nameCell.textContent || nameCell.innerText;
                                const urlText = urlCell.textContent || urlCell.innerText;
                                if (nameText.toLowerCase().indexOf(filter) > -1 || urlText.toLowerCase()
                                    .indexOf(
                                        filter) > -1) {
                                    rows[i].style.display = '';
                                } else {
                                    rows[i].style.display = 'none';
                                }
                            }
                        }
                    });
                }
            });
        </script>
    @endsection

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-labelledby="confirmDeleteModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="confirmDeleteModalLabel">Confirm Delete</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Are you sure you want to delete this link?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-danger" id="confirmDeleteBtn">Yes, Delete</button>
                </div>
            </div>
        </div>
    </div>
@endsection
