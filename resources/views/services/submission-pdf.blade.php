<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $service->name }} - Submission #{{ $submission->id }}</title>
    <style>
        body {
            font-family: dejavusans, sans-serif;
            font-size: 11px;
            color: #0f172a;
            line-height: 1.5;
        }
        .header-box {
            border-bottom: 2px solid #1e40af;
            padding-bottom: 10px;
            margin-bottom: 14px;
        }
        .header-title {
            font-size: 17px;
            font-weight: bold;
            color: #0f172a;
            margin: 0 0 4px 0;
        }
        .header-meta {
            font-size: 10px;
            color: #475569;
        }
        .status-badge {
            display: inline-block;
            padding: 2px 8px;
            font-size: 9px;
            font-weight: bold;
            border-radius: 3px;
            color: #ffffff;
            background-color: #64748b;
        }
        .status-completed { background-color: #16a34a; }
        .status-review { background-color: #0284c7; }
        .status-danger { background-color: #dc2626; }
        .status-pending { background-color: #d97706; }

        .section-title {
            font-size: 12px;
            font-weight: bold;
            color: #1e3a8a;
            background-color: #eff6ff;
            border-left: 3px solid #2563eb;
            padding: 6px 10px;
            margin: 14px 0 10px 0;
        }
        .summary-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }
        .summary-table td {
            padding: 5px 8px;
            border: 1px solid #e2e8f0;
            vertical-align: top;
            font-size: 10.5px;
        }
        .summary-label {
            width: 22%;
            background-color: #f8fafc;
            font-weight: bold;
            color: #334155;
        }
        .summary-value {
            width: 28%;
            color: #0f172a;
        }
        .field-card {
            border: 1px solid #e2e8f0;
            background-color: #f8fafc;
            border-radius: 4px;
            padding: 8px 10px;
            margin-bottom: 8px;
            page-break-inside: avoid;
        }
        .field-label {
            font-size: 9.5px;
            color: #475569;
            margin-bottom: 4px;
            font-weight: bold;
        }
        .type-tag {
            font-size: 8px;
            color: #475569;
            background-color: #e2e8f0;
            padding: 1px 5px;
            border-radius: 2px;
            font-weight: normal;
        }
        .field-value {
            font-size: 11px;
            color: #0f172a;
        }
        .muted {
            color: #64748b;
            font-style: italic;
        }
        .file-link-box {
            background-color: #ffffff;
            border: 1px solid #cbd5e1;
            padding: 6px 9px;
            border-radius: 3px;
            margin-top: 3px;
        }
        .file-link {
            color: #1d4ed8;
            text-decoration: underline;
            font-weight: bold;
            word-break: break-all;
        }
        .file-url-sub {
            font-size: 9px;
            color: #2563eb;
            margin-top: 2px;
            word-break: break-all;
        }
        .image-wrap {
            margin-top: 4px;
        }
        .image-preview {
            max-width: 100%;
            max-height: 240px;
            border: 1px solid #cbd5e1;
        }
        .image-link-note {
            font-size: 9px;
            margin-top: 4px;
            color: #1d4ed8;
        }
        .result-box {
            border: 1px solid #a7f3d0;
            background-color: #ecfdf5;
            border-radius: 4px;
            padding: 10px 12px;
            page-break-inside: avoid;
        }
        .footer-note {
            margin-top: 16px;
            border-top: 1px solid #e2e8f0;
            padding-top: 6px;
            font-size: 9px;
            color: #64748b;
            text-align: right;
        }
    </style>
</head>
<body>
    @php
        $statusClass = match ($submission->status) {
            'Completed' => 'status-completed',
            'In Review' => 'status-review',
            'Rejected', 'Cancelled' => 'status-danger',
            default => 'status-pending',
        };
    @endphp

    <div class="header-box">
        <div class="header-title">{{ $service->name }}</div>
        <div class="header-meta">
            Submission #{{ $submission->id }} &nbsp;|&nbsp;
            Submitted: {{ $submission->created_at->format('d M, Y h:i A') }} &nbsp;|&nbsp;
            Status: <span class="status-badge {{ $statusClass }}">{{ $submission->status }}</span>
            @if ($submission->refunded_at)
                &nbsp;<span class="status-badge status-review">Refunded</span>
            @endif
        </div>
    </div>

    <div class="section-title">Applicant &amp; Application Summary</div>
    <table class="summary-table">
        <tr>
            <td class="summary-label">Applicant Name</td>
            <td class="summary-value">{{ $submission->user->name ?? 'Deleted User' }}</td>
            <td class="summary-label">Fee Paid</td>
            <td class="summary-value">{{ number_format((float) $submission->amount_charged, 2) }} TK</td>
        </tr>
        <tr>
            <td class="summary-label">Email</td>
            <td class="summary-value">{{ $submission->user->email ?? '-' }}</td>
            <td class="summary-label">Mobile</td>
            <td class="summary-value">{{ $submission->user->mobile ?? '-' }}</td>
        </tr>
        <tr>
            <td class="summary-label">Submitted At</td>
            <td class="summary-value">{{ $submission->created_at->format('d M, Y h:i A') }}</td>
            <td class="summary-label">Reviewed At</td>
            <td class="summary-value">{{ $submission->reviewed_at ? $submission->reviewed_at->format('d M, Y h:i A') : '-' }}</td>
        </tr>
    </table>

    <div class="section-title">Submitted Form Data</div>

    @forelse ($entries as $entry)
        <div class="field-card">
            <div class="field-label">
                {{ $entry['label'] }}
                &nbsp;<span class="type-tag">{{ strtoupper($entry['type']) }}</span>
            </div>

            @if ($entry['kind'] === 'image' && $entry['media'])
                @php $media = $entry['media']; @endphp
                <div class="image-wrap">
                    @if ($media['embed_src'])
                        <a href="{{ $media['live_url'] }}">
                            <img src="{{ $media['embed_src'] }}" alt="{{ $entry['label'] }}" class="image-preview">
                        </a>
                        <div class="image-link-note">
                            <a href="{{ $media['live_url'] }}" class="file-link">Click image or here to view live image online</a>
                        </div>
                    @else
                        <div class="file-link-box">
                            <a href="{{ $media['live_url'] }}" class="file-link">{{ $media['name'] }} (Open Image Online)</a>
                            <div class="file-url-sub"><a href="{{ $media['live_url'] }}" style="color: #2563eb;">{{ $media['live_url'] }}</a></div>
                        </div>
                    @endif
                </div>
            @elseif ($entry['kind'] === 'file' && $entry['media'])
                @php $media = $entry['media']; @endphp
                <div class="file-link-box">
                    <a href="{{ $media['live_url'] }}" class="file-link">[{{ $media['ext'] }}] {{ $media['name'] }} — Open File Online</a>
                    <div class="file-url-sub">
                        <a href="{{ $media['live_url'] }}" style="color: #2563eb;">{{ $media['live_url'] }}</a>
                    </div>
                </div>
            @elseif ($entry['kind'] === 'empty_file')
                <div class="field-value muted">No file uploaded</div>
            @elseif ($entry['kind'] === 'list')
                @if (is_array($entry['value']) && count($entry['value']))
                    <div class="field-value">{{ implode(', ', $entry['value']) }}</div>
                @else
                    <div class="field-value muted">None selected</div>
                @endif
            @else
                <div class="field-value">{!! ($entry['value'] !== null && $entry['value'] !== '') ? nl2br(e((string) $entry['value'])) : '<span class="muted">-</span>' !!}</div>
            @endif
        </div>
    @empty
        <div class="field-card">
            <span class="muted">No form fields stored.</span>
        </div>
    @endforelse

    @if ($submission->admin_note || $resultFile)
        <div class="section-title">Admin Result &amp; Remarks</div>
        <div class="result-box">
            @if ($submission->admin_note)
                <div class="field-value" style="margin-bottom: {{ $resultFile ? '8px' : '0' }};">
                    {!! nl2br(e($submission->admin_note)) !!}
                </div>
            @endif

            @if ($resultFile)
                @if ($resultFile['is_image'] && $resultFile['embed_src'])
                    <div class="image-wrap">
                        <a href="{{ $resultFile['live_url'] }}">
                            <img src="{{ $resultFile['embed_src'] }}" alt="Result Image" class="image-preview">
                        </a>
                        <div class="image-link-note">
                            <a href="{{ $resultFile['live_url'] }}" class="file-link">Click image or here to view live image online</a>
                        </div>
                    </div>
                @else
                    <div class="file-link-box">
                        <a href="{{ $resultFile['live_url'] }}" class="file-link">[{{ $resultFile['ext'] }}] {{ $resultFile['name'] }} — Open Result File Online</a>
                        <div class="file-url-sub">
                            <a href="{{ $resultFile['live_url'] }}" style="color: #2563eb;">{{ $resultFile['live_url'] }}</a>
                        </div>
                    </div>
                @endif
            @endif
        </div>
    @endif

    <div class="footer-note">
        Generated on {{ now()->format('d M, Y h:i A') }}
    </div>
</body>
</html>
