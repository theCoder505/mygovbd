@extends('layouts.app')

@section('main-content')
<div class="card shadow-sm border-0">
    <div class="card-body p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h3 class="mb-1">Police Clearance Manage</h3>
                <p class="text-muted mb-0">Manage all generated certificates</p>
            </div>
            <a href="{{ route('police-clearance.create') }}" class="btn btn-danger">+ Create</a>
        </div>

        @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <form method="GET" action="{{ route('police-clearance.index') }}" class="row align-items-end mb-3">
            <div class="col-md-6 mb-2">
                <label class="form-label">Search</label>
                <input type="text" name="search" value="{{ request('search') }}" class="form-control"
                    placeholder="Search by name, ref, passport...">
            </div>
            <div class="col-md-2 mb-2">
                <label class="form-label">Status</label>
                <select name="status" class="form-control">
                    <option value="">All Status</option>
                    <option value="Active" @selected(request('status')==='Active' )>Active</option>
                    <option value="Inactive" @selected(request('status')==='Inactive' )>Inactive</option>
                </select>
            </div>
            <div class="col-md-4 mb-2">
                <button type="submit" class="btn btn-danger btn-block">Filter</button>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>SL No</th>
                        <th>Ref No</th>
                        <th>Name</th>
                        <th>Pass No / NID No</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($clearances as $item)
                    <tr>
                        <td>{{ $clearances->firstItem() + $loop->index }}</td>
                        <td>{{ $item->ref_no }}</td>
                        <td>
                            {{ $item->title }} {{ $item->full_name }}
                            <div class="small text-muted">{{ $item->relation }} {{ $item->father_name }}</div>
                        </td>
                        <td>{{ $item->pass_no }}</td>
                        <td>
                            <span class="badge {{ $item->status === 'Active' ? 'badge-success' : 'badge-secondary' }}">
                                {{ $item->status }}
                            </span>
                        </td>
                        <td>{{ $item->publish_date->format('M d, Y') }}</td>
                        <td>
                            <div class="d-flex flex-wrap gap-1">
                                <a href="{{ route('police-clearance.show', $item->id) }}"
                                    class="btn btn-sm btn-outline-primary" title="View">View</a>
                                <a href="{{ route('police-clearance.create', ['copy' => $item->id]) }}"
                                    class="btn btn-sm btn-outline-secondary" title="Duplicate">Duplicate</a>
                                <button type="button" class="btn btn-sm btn-outline-info"
                                    data-copy-url="{{ route('police-clearance.verify', $item->certificate_id) }}">
                                    Copy link
                                </button>
                                <form action="{{ route('police-clearance.toggle-status', $item->id) }}" method="POST"
                                    class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm btn-outline-warning" title="Toggle status">
                                        {{ $item->status === 'Active' ? 'Deactivate' : 'Activate' }}
                                    </button>
                                </form>
                                <a href="{{ route('police-clearance.edit', $item->id) }}"
                                    class="btn btn-sm btn-outline-secondary" title="Edit">Edit</a>
                                {{-- <a href="{{ route('police-clearance.pdf', $item->id) }}"
                                    class="btn btn-sm btn-outline-info" title="Download PDF">PDF</a> --}}
                                @if(auth()->user()->role==1)
                                <form action="{{ route('police-clearance.destroy', $item->id) }}" method="POST"
                                    class="d-inline" onsubmit="return confirm('Delete this certificate?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" title="Delete">Delete</button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">No certificates found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-between align-items-center flex-wrap">
            <small class="text-muted">
                Showing {{ $clearances->firstItem() ?? 0 }} to {{ $clearances->lastItem() ?? 0 }} of {{
                $clearances->total() }} records
            </small>
            {{ $clearances->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>

<script>
    document.querySelectorAll('[data-copy-url]').forEach((button) => {
        button.addEventListener('click', async () => {
            const url = button.dataset.copyUrl;

            try {
                if (navigator.clipboard && window.isSecureContext) {
                    await navigator.clipboard.writeText(url);
                } else {
                    const input = document.createElement('textarea');
                    input.value = url;
                    input.setAttribute('readonly', '');
                    input.style.position = 'fixed';
                    input.style.opacity = '0';
                    document.body.appendChild(input);
                    input.select();
                    const copied = document.execCommand('copy');
                    input.remove();

                    if (!copied) {
                        throw new Error('Clipboard copy was unsuccessful.');
                    }
                }

                const originalText = button.textContent;
                button.textContent = 'Copied!';
                window.setTimeout(() => {
                    button.textContent = originalText;
                }, 2000);
            } catch (error) {
                window.alert(`Could not copy the link. Please copy it manually:\n${url}`);
            }
        });
    });
</script>
@endsection