@extends('layouts.app')

@section('main-content')
<div class="apostille-show">

    <div class="d-flex justify-content-between align-items-start flex-wrap mb-4">
        <div class="d-flex align-items-center">
            <a href="{{ route('apostille.index') }}" class="btn btn-primary btn-sm  mr-3"><i
                    class="fa fa-arrow-left"></i> Back</a>
            <div>
                <h4 class="mb-0 font-weight-bold">Apostille Record</h4>
                <p class="text-muted mb-0 small">Read-only summary of the certificate details and uploaded documents.
                </p>
            </div>
        </div>
        <div class="mt-2 mt-md-0">
            <span
                class="badge {{ ($apostille->status ?? 'Active') === 'Inactive' ? 'badge-secondary' : 'badge-success' }} px-3 py-2">{{
                $apostille->status ?? 'Active' }}</span>
            <a href="{{ route('apostille.edit', $apostille) }}" class="btn btn-danger btn-sm ml-2"><i
                    class="fa fa-edit"></i> Edit Record</a>
        </div>
    </div>

    {{-- Top info strip --}}
    <div class="row">
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="info-card text-center h-100">
                @if($qrCodeBase64)
                <img src="data:image/png;base64,{{ $qrCodeBase64 }}" alt="QR Code" class="mb-2"
                    style="width:110px;height:110px;">
                @endif
                <div class="info-label">Public Verification URL</div>
                <a href="{{ $publicVerificationUrl }}" target="_blank" class="small d-block word-break">
                    {{ $publicVerificationUrl }}
                </a>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="info-card h-100">
                <div class="info-label">Certified No</div>
                <div class="info-value">{{ $apostille->certificate_no ?? 'N/A' }}</div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="info-card h-100">
                <div class="info-label">Certified Date</div>
                <div class="info-value">{{ optional($apostille->certificate_date)->format('d M, Y h:i A') ?? 'N/A' }}</div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="info-card h-100">
                <div class="info-label">Generate QR code</div>
                <div class="info-value {{ $apostille->is_generate_qr ? 'text-success' : 'text-muted' }}">
                    {{ $apostille->is_generate_qr ? 'Enabled' : 'Disabled' }}</div>
            </div>
        </div>
    </div>

    {{-- Record information + signature --}}
    <div class="row">
        <div class="col-lg-7 mb-3">
            <div class="info-card h-100">
                <h6 class="font-weight-bold mb-3">Record Information</h6>
                <hr class="mt-0">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <div class="info-label">DSB Signature Name</div>
                        <div class="info-value-sm">{{ $apostille->dsb_signature_name ?? 'N/A' }}</div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="info-label">Acting Capacity</div>
                        <div class="info-value-sm">{{ $apostille->acting_in_capacity_of ?? 'N/A' }}</div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="info-label">Seal / Stamp Of</div>
                        <div class="info-value-sm">{{ $apostille->seal_or_stamp_location ?? 'N/A' }}</div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="info-label">Certified Location</div>
                        <div class="info-value-sm">{{ $apostille->certified_location ?? 'N/A' }}</div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="info-label">Ministry Signature Name</div>
                        <div class="info-value-sm">{{ $apostille->ministry_signature_name ?? 'N/A' }}</div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="info-label">Digitally Signed By</div>
                        <div class="info-value-sm">{{ $apostille->digitally_signed_by ?? 'N/A' }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-5 mb-3">
            <div class="info-card h-100">
                <h6 class="font-weight-bold mb-1">Ministry Signature Image</h6>
                <p class="text-muted small mb-3">Current uploaded signature image for the record.</p>
                <div class="signature-box d-flex align-items-center justify-content-center">
                    @if($apostille->ministry_signature_image)
                    <img src="{{ asset('storage/'.$apostille->ministry_signature_image) }}" alt="Signature"
                        style="max-width:100%; max-height:180px;">
                    @else
                    <span class="text-muted">No signature image uploaded</span>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Documents --}}
    <h5 class="font-weight-bold mt-3 mb-1">Documents</h5>
    <p class="text-muted small mb-3">Uploaded document images and nested section rows.</p>

    @forelse($apostille->documents as $docIndex => $document)
    <div class="row mb-4">
        <div class="col-lg-6 mb-3">
            <div class="info-card h-100">
                <div class="info-label mb-2">Document #{{ $docIndex + 1 }}</div>
                <div class="document-image-box d-flex align-items-center justify-content-center">
                    @if($document->front_page)
                    <img src="{{ asset('storage/'.$document->front_page) }}" alt="Document image" class="img-fluid">
                    @else
                    <span class="text-muted">No document image uploaded</span>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            @forelse($document->sections as $secIndex => $section)
            <div class="info-card mb-3">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <div>
                        <div class="info-label mb-1">Section #{{ $secIndex + 1 }}</div>
                        <div class="text-warning font-weight-bold small">{{ $section->section_type ?? 'Attested' }}
                        </div>
                    </div>
                    <span class="badge section-badge">{{ $section->section_type ?? 'Attested' }}</span>
                </div>

                <div class="info-label mb-1">DSB Sign Image</div>
                <div class="signature-box d-flex align-items-center justify-content-center mb-3">
                    @if($section->dsb_sign_image)
                    <img src="{{ asset('storage/'.$section->dsb_sign_image) }}" alt="DSB sign"
                        style="max-width:100%; max-height:120px;">
                    @else
                    <span class="text-muted small">No image uploaded</span>
                    @endif
                </div>

                <div class="row">
                    <div class="col-6 mb-2">
                        <div class="info-label">Date</div>
                        <div class="info-value-sm">{{ optional($section->date)->format('d M, Y') ?? 'N/A' }}</div>
                    </div>
                    <div class="col-6 mb-2">
                        <div class="info-label">Name</div>
                        <div class="info-value-sm">{{ $section->name ?? 'N/A' }}</div>
                    </div>
                    <div class="col-12">
                        <div class="info-label">Designation</div>
                        <div class="info-value-sm">{{ $section->designation ?? 'N/A' }}</div>
                    </div>
                    <div class="col-12">
                        <div class="info-label">Location</div>
                        <div class="info-value-sm">{{ $section->location ?? 'N/A' }}</div>
                    </div>
                </div>
            </div>
            @empty
            <div class="info-card text-muted small">No sections added for this document.</div>
            @endforelse
        </div>
    </div>
    @empty
    <div class="info-card text-muted">No documents uploaded for this record.</div>
    @endforelse
</div>

<style>
    .apostille-show .info-card {
        background: #fff;
        border: 1px solid #edf0f3;
        border-radius: 10px;
        padding: 18px 20px;
        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.03);
    }

    .apostille-show .info-label {
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: .03em;
        color: #8a8f98;
        font-weight: 600;
    }

    .apostille-show .info-value {
        font-size: 18px;
        font-weight: 700;
        margin-top: 4px;
    }

    .apostille-show .info-value-sm {
        font-size: 14px;
        font-weight: 600;
        margin-top: 2px;
    }

    .apostille-show .signature-box,
    .apostille-show .document-image-box {
        background: #f8f9fb;
        border: 1px dashed #dfe3e8;
        border-radius: 8px;
        min-height: 140px;
        padding: 10px;
    }

    .apostille-show .document-image-box img {
        max-width: 100%;
        max-height: 420px;
    }

    .apostille-show .section-badge {
        background: #fff4e5;
        color: #b26a00;
        font-weight: 600;
        padding: 5px 10px;
        border-radius: 20px;
    }

    .apostille-show .word-break {
        word-break: break-all;
    }
</style>
@endsection