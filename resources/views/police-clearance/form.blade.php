@extends('layouts.app')

@section('main-content')
@php
    $isEdit = $record && $record->exists;
    $action = $isEdit ? route('police-clearance.update', $record->id) : route('police-clearance.store');
    $rawRefNo = old('ref_no', $isEdit ? $record->ref_no : $refNo);
    $normalizedRefNo = $rawRefNo;
        
@endphp

<div class="card shadow-sm border-0">
    <div class="card-body p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h3 class="mb-1">Police Clearance Certificate Form</h3>
                <p class="text-muted mb-0">Enter the applicant details, address information, and passport data to generate the certificate record.</p>
            </div>
            <a href="{{ route('police-clearance.index') }}" class="btn btn-outline-secondary">&larr; Back</a>
        </div>

        <div class="alert alert-success d-flex justify-content-between">
            <span><strong>Police Clearance Service Charge</strong> &middot; Tk. {{ number_format($charge, 2) }} will be deducted on both create and update.</span>
            <span>Tk. {{ number_format($charge, 2) }}</span>
        </div>

        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ $action }}">
            @csrf
            @if ($isEdit)
                @method('PUT')
            @endif

            <h5 class="mt-3">General Details</h5>
            <p class="text-muted small">Basic certificate and applicant information.</p>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label">Ref. Number</label>
                    @if ($isEdit)
                        <input type="text" class="form-control" value="{{ $normalizedRefNo }}" >
                    @else
                        <input type="text" name="ref_no" class="form-control" value="{{ $normalizedRefNo }}" >
                    @endif
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Title</label>
                    <select name="title" class="form-control">
                        @foreach ($titles as $title)
                            <option value="{{ $title }}" @selected(old('title', $record?->title) === $title)>{{ $title }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Certificate Type</label>
                    <input type="hidden" name="certificate_type" value="Police Clearance">
                    <input type="text" class="form-control" value="Police Clearance" >
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Relation</label>
                    <select name="relation" class="form-control">
                        @foreach ($relations as $relation)
                            <option value="{{ $relation }}" @selected(old('relation', $record?->relation ?? 'Son of') === $relation)>{{ $relation }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Full Name</label>
                    <input type="text" name="full_name" class="form-control" placeholder="Enter full name"
                        value="{{ old('full_name', $record?->full_name) }}">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Father's Name</label>
                    <input type="text" name="father_name" class="form-control" placeholder="Enter father's name"
                        value="{{ old('father_name', $record?->father_name) }}">
                </div>
            </div>

            <h5 class="mt-4">Address Details</h5>
            <p class="text-muted small">Applicant address for the clearance certificate.</p>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label">Village / Area</label>
                    <input type="text" name="village_area" class="form-control" value="{{ old('village_area', $record?->village_area) }}">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Post Office</label>
                    <input type="text" name="post_office" class="form-control" value="{{ old('post_office', $record?->post_office) }}">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Post Code</label>
                    <input type="text" name="post_code" class="form-control" value="{{ old('post_code', $record?->post_code) }}">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">District</label>
                    <input type="text" name="district" class="form-control" value="{{ old('district', $record?->district) }}">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Police Station / Thana</label>
                    <input type="text" name="police_station" class="form-control" value="{{ old('police_station', $record?->police_station) }}">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Country</label>
                    <input type="text" name="country" class="form-control" value="{{ old('country', $record?->country ?? 'Bangladesh') }}">
                </div>
            </div>

            <h5 class="mt-4">Passport Details</h5>
            <p class="text-muted small">Identity and issuance information.</p>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Pass No / NID No</label>
                    <input type="text" name="pass_no" class="form-control" placeholder="Passport / NID number"
                        value="{{ old('pass_no', $record?->pass_no) }}">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Issue Date</label>
                    <input type="date" name="issue_date" class="form-control"
                        value="{{ old('issue_date', $record?->issue_date?->format('Y-m-d')) }}">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Publish Date</label>
                    <input type="date" name="publish_date" class="form-control"
                        value="{{ old('publish_date', $record?->publish_date?->format('Y-m-d') ?? now()->format('Y-m-d')) }}">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Issued At</label>
                    <input type="text" name="issued_at" class="form-control" placeholder="Issuing place"
                        value="{{ old('issued_at', $record?->issued_at) }}">
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2 mt-3">
                <a href="{{ route('police-clearance.index') }}" class="btn btn-outline-secondary">Cancel</a>
                <button type="submit" class="btn btn-danger">Generate Certificate</button>
            </div>
        </form>
    </div>
</div>
@endsection
