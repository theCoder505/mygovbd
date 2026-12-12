@php
$apostille = $apostille;
@endphp

@extends('layouts.app')

@section('main-content')
<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-transparent border-0 px-4 py-3 d-flex align-items-center">
                <a href="{{ route('apostille.index') }}" class="btn btn-primary btn-sm mr-3"><i
                        class="fa fa-arrow-left"></i> Back</a>
                <div>
                    <h4 class="mb-0 font-weight-bold">Edit Apostille Record</h4>
                </div>
            </div>

            <div class="card-body px-4 pb-4">
                <form action="{{ route('apostille.update', $apostille) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Reference No</label>
                            <input type="text" name="reference_no" class="form-control"
                                value="{{ old('reference_no', $apostille->reference_no) }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Certificate No <span class="text-danger">*</span></label>
                            <input type="text" name="certificate_no" class="form-control"
                                value="{{ old('certificate_no', $apostille->certificate_no) }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Certificate Date &amp; Time <span class="text-danger">*</span></label>
                            <input type="datetime-local" name="certificate_date" class="form-control"
                                value="{{ old('certificate_date', optional($apostille->certificate_date)->format('Y-m-d\TH:i')) }}"
                                required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>DSB Signature Name <span class="text-danger">*</span></label>
                            <input type="text" name="dsb_signature_name" class="form-control"
                                value="{{ old('dsb_signature_name', $apostille->dsb_signature_name) }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Acting In Capacity Of <span class="text-danger">*</span></label>
                            <input type="text" name="acting_in_capacity_of" class="form-control"
                                value="{{ old('acting_in_capacity_of', $apostille->acting_in_capacity_of) }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Bears The Seal/Stamp Of <span class="text-danger">*</span></label>
                            <input type="text" name="seal_or_stamp_location" class="form-control"
                                value="{{ old('seal_or_stamp_location', $apostille->seal_or_stamp_location) }}"
                                required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Certified At (Location)</label>
                            <input type="text" name="certified_location" class="form-control"
                                value="{{ old('certified_location', $apostille->certified_location) }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Ministry Signature Name</label>
                            <input type="text" name="ministry_signature_name" class="form-control"
                                value="{{ old('ministry_signature_name', $apostille->ministry_signature_name) }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Digitally Signed By</label>
                            <input type="text" name="digitally_signed_by" class="form-control"
                                value="{{ old('digitally_signed_by', $apostille->digitally_signed_by) }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Ministry Signature Image</label>
                            <input type="file" name="ministry_signature_image" class="form-control-file form-control"
                                accept="image/*">
                            @if($apostille->ministry_signature_image)
                            <img src="{{ asset('storage/'.$apostille->ministry_signature_image) }}"
                                class="mt-2 border rounded" style="max-height:80px;" alt="Current signature">
                            @endif
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Status</label>
                            <select name="status" class="form-control">
                                <option value="Active" {{ old('status', $apostille->status) == 'Active' ? 'selected' :
                                    '' }}>Active</option>
                                <option value="Inactive" {{ old('status', $apostille->status) == 'Inactive' ? 'selected'
                                    : '' }}>Inactive</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3 d-flex align-items-center">
                            <label class="mb-0 mr-3">Generate QR</label>
                            <input type="checkbox" name="is_generate_qr" value="1" {{ old('is_generate_qr',
                                $apostille->is_generate_qr) ? 'checked' : '' }}>
                        </div>
                    </div>

                    @php $documents = $apostille->documents()->with('sections')->get(); @endphp
                    <div class="card mt-4">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <strong>Documents</strong>
                            <button type="button" class="btn btn-sm btn-outline-primary" id="add-document-btn">+ Add
                                Document</button>
                        </div>
                        <div class="card-body" id="document-container">
                            @forelse($documents as $index => $document)
                            @include('apostille.partials.document-fields', ['docIndex' => $index, 'document' =>
                            $document])
                            @empty
                            @include('apostille.partials.document-fields', ['docIndex' => 0])
                            @endforelse
                        </div>
                    </div>

                    <p class="text-muted small mt-2 mb-0">Note: leave an image field empty to keep the existing
                        upload; choose a new file only to replace it. Removing a document/section card and saving
                        will delete it.</p>

                    <div class="mt-4 text-right">
                        <a href="{{ route('apostille.index') }}" class="btn btn-primary  mr-2">Cancel</a>
                        <button type="submit" class="btn btn-danger">Update Apostille</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('javascript')
<script>
    $(document).ready(function () {
        const container = $('#document-container');
        const addDocumentBtn = $('#add-document-btn');

        renumberDocuments();

        function renumberDocuments() {
            container.find('.document-item').each(function (docIndex) {
                $(this).attr('data-index', docIndex);
                $(this).find('> .card-header .document-title').text('Document #' + (docIndex + 1));

                $(this).find('[name^="documents["]').each(function () {
                    const name = $(this).attr('name');
                    $(this).attr('name', name.replace(/^documents\[\d+\]/, 'documents[' + docIndex + ']'));
                });

                $(this).find('.section-item').each(function (secIndex) {
                    $(this).attr('data-index', secIndex);
                    $(this).find('.section-title').text('Section #' + (secIndex + 1));
                    $(this).find('[name^="documents["]').each(function () {
                        const name = $(this).attr('name');
                        $(this).attr('name', name.replace(/\[sections\]\[\d+\]/, '[sections][' + secIndex + ']'));
                    });
                });
            });
        }

        function renumberSections($docItem) {
            $docItem.find('.section-item').each(function (secIndex) {
                $(this).attr('data-index', secIndex);
                $(this).find('.section-title').text('Section #' + (secIndex + 1));
            });
        }

        addDocumentBtn.on('click', function () {
            const docIndex = container.find('.document-item').length;
            const html = $(@json(view('apostille.partials.document-fields', ['docIndex' => '__DOC__'])->render()).replace(/__DOC__/g, docIndex));
            container.append(html);
            renumberDocuments();
        });

        $(document).on('click', '.remove-document-btn', function () {
            const item = $(this).closest('.document-item');
            if (container.find('.document-item').length > 1) {
                item.remove();
                renumberDocuments();
            }
        });

        $(document).on('click', '.add-section-btn', function () {
            const docItem = $(this).closest('.document-item');
            const docIndex = docItem.data('index');
            const secIndex = docItem.find('.section-item').length;
            const sectionsContainer = docItem.find('.sections-container');

            const html = `
                <div class="section-item border rounded p-3 mb-3" data-index="${secIndex}">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <strong class="section-title">Section #${secIndex + 1}</strong>
                        <button type="button" class="btn btn-sm btn-outline-danger remove-section-btn">Remove</button>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Section Type</label>
                            <select name="documents[${docIndex}][sections][${secIndex}][section_type]" class="form-control">
                                <option value="Attested">Attested</option>
                                <option value="Certified">Certified</option>
                                <option value="Verified">Verified</option>
                                <option value="Notarized">Notarized</option>
                                <option value="Witnessed">Witnessed</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>DSB Sign Image</label>
                            <input type="file" name="documents[${docIndex}][sections][${secIndex}][dsb_sign_image]" class="form-control-file form-control" accept="image/*">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Date</label>
                            <input type="date" name="documents[${docIndex}][sections][${secIndex}][date]" class="form-control">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Name</label>
                            <input type="text" name="documents[${docIndex}][sections][${secIndex}][name]" class="form-control">
                        </div>
                        <div class="col-md-12 mb-1">
                            <label>Designation</label>
                            <input type="text" name="documents[${docIndex}][sections][${secIndex}][designation]" class="form-control">
                        </div>
                        <div class="col-md-12 mb-1">
                            <label>Location</label>
                            <input type="text" name="documents[${docIndex}][sections][${secIndex}][location]" class="form-control">
                        </div>
                    </div>
                </div>
            `;

            sectionsContainer.append(html);
        });

        $(document).on('click', '.remove-section-btn', function () {
            const item = $(this).closest('.section-item');
            const docItem = $(this).closest('.document-item');
            item.remove();
            renumberSections(docItem);
        });
    });
</script>
@endsection