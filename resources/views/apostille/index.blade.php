@php
    $apostille = true;
@endphp

@extends('layouts.app')

@section('main-content')
    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h3 class="mb-1">Apostille Records</h3>
                    <p class="text-muted mb-0">Search records, manage apostilles, and review uploaded documents.</p>
                </div>
                <a href="{{ route('apostille.create') }}" class="btn btn-danger">+ Create New</a>
            </div>

            <form method="GET" action="{{ route('apostille.index') }}" class="row align-items-end mb-3">
                <div class="col-md-6 mb-2">
                    <label class="form-label">Search</label>
                    <input type="text" name="search" value="{{ $search ?? request('search') }}" class="form-control"
                        placeholder="Search by reference, certificate, signed by...">
                </div>
                <div class="col-md-2 mb-2">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-control">
                        <option value="">All Status</option>
                        <option value="Active" @selected(($status ?? request('status')) === 'Active')>Active</option>
                        <option value="Inactive" @selected(($status ?? request('status')) === 'Inactive')>Inactive</option>
                    </select>
                </div>
                <div class="col-md-4 mb-2">
                    <button type="submit" class="btn btn-danger btn-block">Filter</button>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table dataTable no-footer" id="myTable" aria-describedby="myTable_info">
                    <thead>
                        <tr>
                            <th>#SL</th>
                            <th>Reference No</th>
                            <th>Certificate No</th>
                            <th>Signed By</th>
                            <th>Seal/Stamp Location</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Docs</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($apostilles as $item)
                            <tr>
                                <td>{{ $apostilles->firstItem() + $loop->index }}</td>
                                <td>{{ $item->reference_no ?? 'N/A' }}</td>
                                <td>{{ $item->certificate_no }}</td>
                                <td>{{ $item->dsb_signature_name }}</td>
                                <td>{{ $item->seal_or_stamp_location }}</td>
                                <td>{{ $item->certificate_date ? $item->certificate_date->format('d M, Y h:i A') : '-' }}
                                </td>
                                <td>
                                    <span
                                        class="badge {{ $item->status === 'Inactive' ? 'badge-secondary' : 'badge-success' }}">
                                        {{ $item->status ?? 'Active' }}
                                    </span>
                                </td>
                                <td class="text-nowrap">
                                    @if ($item->documents->count())
                                        <div class="d-flex flex-wrap align-items-center" style="gap:4px; max-width:150px;">
                                            @foreach ($item->documents as $docIndex => $document)
                                                @if ($document->front_page)
                                                    <a href="{{ asset('storage/' . $document->front_page) }}" target="_blank"
                                                        title="Open document {{ $docIndex + 1 }}: {{ basename($document->front_page) }}">
                                                        <img src="{{ asset('storage/' . $document->front_page) }}"
                                                            alt="D{{ $docIndex + 1 }}"
                                                            style="width:32px;height:38px;object-fit:cover;border:1px solid #dee2e6;border-radius:3px;">
                                                    </a>
                                                @else
                                                    <span
                                                        class="badge badge-light border text-muted">D{{ $docIndex + 1 }}</span>
                                                @endif
                                            @endforeach
                                        </div>
                                        <small class="text-muted">{{ $item->documents->count() }} file(s)</small>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <a href="{{ route('apostille.show', $item->id) }}"
                                            class="btn btn-sm btn-outline-primary" title="View">View</a>
                                        <a href="{{ route('apostille.edit', $item->id) }}"
                                            class="btn btn-sm btn-outline-secondary" title="Edit">Edit</a>
                                        <a href="{{ route('apostille.pdf', $item->id) }}"
                                            class="btn btn-sm btn-outline-info" title="Download internal PDF">PDF</a>
                                        @if (auth()->user()->role == 1)
                                            <form action="{{ route('apostille.destroy', $item->id) }}" method="POST"
                                                onsubmit="return confirm('Delete this apostille record?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger"
                                                    title="Delete">Delete</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center text-muted py-4">No apostille records found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="d-flex justify-content-between align-items-center flex-wrap mt-3">
        <small class="text-muted">
            Showing {{ $apostilles->firstItem() ?? 0 }} to {{ $apostilles->lastItem() ?? 0 }} of
            {{ $apostilles->total() }} records
        </small>
        {{ $apostilles->links('pagination::bootstrap-5') }}
    </div>
@endsection
