@extends('layouts.app')

@section('content')
    <style>
        .bdr {
            border-radius: 10px;
            overflow: hidden;
        }
    </style>

    {{-- <div
        style="min-height: 100vh; margin: 0; padding: 0; background-image: url('{{ asset('assets/img/bg/blog-post-1.webp') }}'); background-size: cover; background-position: center; background-repeat: no-repeat; background-attachment: fixed; filter: blur(8px); position: fixed; width: 100%; height: 100%; z-index: -1;">
    </div> --}}
    <div style="margin: 0; padding: 0;">
        <div class="container mt-4 bg-transparent" style="position: relative; z-index: 1;">
            {{-- Judul Halaman --}}
            <h2 class="mb-4 text-center" style="font-weight: 700; font-size: 24px;">
                @if ($department)
                    <a  class="text-decoration-none text-dark font-weight-bold""
                        href="{{ route('links.byDepartment', ['slug' => $department->slug]) }}">{{ $department->name }}</a>
                @else
                    All Links
                @endif
            </h2>

            {{-- Table Links --}}
            <div class="row">
                <div class="my-4 d-flex justify-content-between align-items-center">
                    <form method="GET"
                        action="@if ($department) {{ route('links.byDepartment', ['slug' => $department->slug]) }}
                         @else{{ route('links.index') }} @endif"
                        class="d-flex" role="search" style="max-width: 300px;">
                        <input type="text" name="search" value="{{ $search ?? '' }}" class="form-control me-2"
                            placeholder="Search links...">
                        <button type="submit" class="btn btn-primary">Search</button>
                    </form>
                </div>
                <div class=" table-responsive">
                    <table class=" bdr table table-bordered table-striped table-md align-middle">
                        <thead class="table-light text-center">
                            <tr>
                                <th class="small">No</th>
                                <th class="small">Link Name</th>
                                <th class="small">URL</th>
                                <th class="small">Created At</th>
                            </tr>
                        </thead>
                        <tbody class="text-center table-group-divider">
                            @forelse ($links as $link)
                                <tr>
                                    <td class="small">{{ ($links->currentPage() - 1) * $links->perPage() + $loop->iteration }}</td>
                                    <td class="small">{{ ucwords($link->name) }}</td>
                                    <td class="small">
                                        <a href="{{ $link->url }}" class="text-dark text-decoration-underline"
                                            target="_blank">
                                            {{ $link->url }}
                                        </a>
                                    </td>
                                    <td class="small">{{ $link->created_at->format('d M Y') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center small">No links found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>{{-- End Table Links --}}

            {{-- Pagination --}}
            <div class="mt-4">
                <x-pagination :paginator="$links" />
            </div>
        </div>
    </div>
@endsection
