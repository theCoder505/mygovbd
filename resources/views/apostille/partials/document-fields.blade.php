@php
$document = $document ?? null;
$sections = $document?->sections ?? collect();
@endphp
<div class="document-item card mb-3" data-index="{{ $docIndex }}">
    <div class="card-header d-flex justify-content-between align-items-center">
        <strong class="document-title">Document</strong>
        <button type="button" class="btn btn-sm btn-outline-danger remove-document-btn">Remove</button>
    </div>
    <div class="card-body">
        @if($document)
        <input type="hidden" name="documents[{{ $docIndex }}][id]" value="{{ $document->id }}">
        @endif
        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Document Image @if(!$document) <span class="text-danger">*</span> @endif</label>
                <input type="file" name="documents[{{ $docIndex }}][document_image]"
                    class="form-control-file form-control" accept="image/*,.pdf" {{ $document ? '' : 'required' }}>
                @if($document && $document->front_page)
                <div class="small text-muted mt-1">Current: <a
                        href="{{ asset('storage/'.$document->front_page) }}" target="_blank">view file</a> (leave
                    empty to keep)</div>
                @endif
            </div>
            <div class="col-md-6 mb-3">
                <label>Date</label>
                <input type="date" name="documents[{{ $docIndex }}][date]" class="form-control"
                    value="{{ optional($document?->date)->format('Y-m-d') }}">
            </div>
        </div>

        <div class="d-flex justify-content-between align-items-center mt-2 mb-2">
            <strong class="small text-uppercase text-muted">Sections</strong>
            <button type="button" class="btn btn-sm btn-outline-primary add-section-btn">+ Add Section</button>
        </div>

        <div class="sections-container">
            @forelse($sections as $secIndex => $section)
            <div class="section-item border rounded p-3 mb-3" data-index="{{ $secIndex }}">
                <input type="hidden" name="documents[{{ $docIndex }}][sections][{{ $secIndex }}][id]"
                    value="{{ $section->id }}">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <strong class="section-title">Section #{{ $secIndex + 1 }}</strong>
                    <button type="button" class="btn btn-sm btn-outline-danger remove-section-btn">Remove</button>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label>Section Type</label>
                        <select name="documents[{{ $docIndex }}][sections][{{ $secIndex }}][section_type]"
                            class="form-control">
                            @foreach(['Attested', 'Certified', 'Verified', 'Notarized', 'Witnessed'] as $type)
                            <option value="{{ $type }}" {{ $section->section_type === $type ? 'selected' : '' }}>
                                {{ $type }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>DSB Sign Image</label>
                        <input type="file" name="documents[{{ $docIndex }}][sections][{{ $secIndex }}][dsb_sign_image]"
                            class="form-control-file form-control" accept="image/*">
                        @if($section->dsb_sign_image)
                        <div class="small text-muted mt-1">Current: <a
                                href="{{ asset('storage/'.$section->dsb_sign_image) }}" target="_blank">view
                                file</a> (leave empty to keep)</div>
                        @endif
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Date</label>
                        <input type="date" name="documents[{{ $docIndex }}][sections][{{ $secIndex }}][date]"
                            class="form-control" value="{{ optional($section->date)->format('Y-m-d') }}">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Name</label>
                        <input type="text" name="documents[{{ $docIndex }}][sections][{{ $secIndex }}][name]"
                            class="form-control" value="{{ $section->name }}">
                    </div>
                    <div class="col-md-12 mb-1">
                        <label>Designation</label>
                        <input type="text" name="documents[{{ $docIndex }}][sections][{{ $secIndex }}][designation]"
                            class="form-control" value="{{ $section->designation }}">
                    </div>
                    <div class="col-md-12 mb-1">
                        <label>Location</label>
                        <input type="text" name="documents[{{ $docIndex }}][sections][{{ $secIndex }}][location]"
                            class="form-control" value="{{ $section->location }}">
                    </div>
                </div>
            </div>
            @empty
            <div class="section-item border rounded p-3 mb-3" data-index="0">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <strong class="section-title">Section #1</strong>
                    <button type="button" class="btn btn-sm btn-outline-danger remove-section-btn">Remove</button>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label>Section Type</label>
                        <select name="documents[{{ $docIndex }}][sections][0][section_type]" class="form-control">
                            <option value="Attested">Attested</option>
                            <option value="Certified">Certified</option>
                            <option value="Verified">Verified</option>
                            <option value="Notarized">Notarized</option>
                            <option value="Witnessed">Witnessed</option>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>DSB Sign Image</label>
                        <input type="file" name="documents[{{ $docIndex }}][sections][0][dsb_sign_image]"
                            class="form-control-file form-control" accept="image/*">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Date</label>
                        <input type="date" name="documents[{{ $docIndex }}][sections][0][date]" class="form-control">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Name</label>
                        <input type="text" name="documents[{{ $docIndex }}][sections][0][name]" class="form-control">
                    </div>
                    <div class="col-md-12 mb-1">
                        <label>Designation</label>
                        <input type="text" name="documents[{{ $docIndex }}][sections][0][designation]"
                            class="form-control">
                    </div>
                    <div class="col-md-12 mb-1">
                        <label>Location</label>
                        <input type="text" name="documents[{{ $docIndex }}][sections][0][location]"
                            class="form-control">
                    </div>
                </div>
            </div>
            @endforelse
        </div>
    </div>
</div>
