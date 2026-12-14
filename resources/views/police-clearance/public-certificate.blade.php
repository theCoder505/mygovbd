<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Certificate</title>
    <style>
        *,
        *::before,
        *::after {
            box-sizing: border-box;
        }

        html {
            overflow-x: auto;
        }

        body {
            margin: 0 auto;
            max-width: 1170px;
            min-width: 665px;
            color: #282828;
            background-color: #e8fff3;
            background-image: url("{{ asset('assets/body_bg.png') }}");
            background-repeat: repeat;
            font-family: Arial, Helvetica, sans-serif;
            overflow-x: visible;
        }

        .site-header {
            width: 100%;
            min-width: 665px;
            background: #fff;
            padding: 8px 15px;
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            color: #142c59;
            font-size: 22px;
            font-weight: 700;
            letter-spacing: .2px;
            text-decoration: none;
        }

        .brand img {
            display: block;
            width: 270px;
            height: auto;
            object-fit: contain;
        }

        .site-nav {
            display: flex;
            align-items: center;
            width: 100%;
            min-width: 665px;
            min-height: 40px;
            padding: 0 24px;
            background: #194878;
        }

        .site-nav span {
            display: inline-block;
            padding: 12px 14px;
            color: #fff;
            font-size: 14px;
            white-space: nowrap;
        }

        .page-content {
            width: 100%;
            min-width: 665px;
            padding: 0 16px 34px;
            background: #e4e1e1;
        }

        .certificate {
            position: relative;
            width: 633px;
            min-width: 633px;
            margin: 0 auto;
            padding: 15px 28px 14px;
            background: #e4e1e1;
        }

        .actions {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin: 0 auto 20px;
        }

        .actions a,
        .actions button {
            display: inline-block;
            padding: 10px 16px;
            border: 0;
            border-radius: 4px;
            color: #fff;
            font-size: 14px;
            line-height: 1.4;
            text-decoration: none;
            cursor: pointer;
        }

        .btn-back {
            background: #596574;
        }

        .btn-print {
            background: #194878;
        }

        .certificate-heading {
            text-align: center;
        }

        .government-seal {
            display: block;
            width: 100px;
            height: 100px;
            margin: 0 auto 10px;
            object-fit: contain;
        }

        .government-title {
            margin: 0;
            font-size: 22px;
            line-height: 1.25;
            font-weight: 700;
        }

        /* QR বামে ও থানা/জেলা ঠিক মাঝখানে রাখার জন্য 3-column table */
        .station-row {
            width: 100%;
            table-layout: fixed;
            margin-top: 6px;
            border-collapse: collapse;
        }

        .station-row td {
            vertical-align: top;
        }

        .station-qr-cell {
            width: 100px;
        }

        .qr-code {
            display: block;
            width: 92px;
            height: 92px;
            object-fit: contain;
        }

        .station-details {
            text-align: center;
            font-size: 15px;
            line-height: 1.5;
            padding-top: 2px;
        }

        .station-spacer-cell {
            width: 100px;
        }

        .station-details p {
            margin: 4px 0;
        }

        .reference-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            padding: 8px 0;
            font-size: 12px;
        }

        .certificate-title {
            margin: 20px 0 26px;
            text-align: center;
            font-size: 19px;
            line-height: 1.3;
            font-weight: 700;
        }

        .certificate-copy p {
            margin: 1.1rem 0;
            font-size: 15px;
            line-height: 1.45;
            text-align: justify;
            -webkit-font-smoothing: antialiased;
        }

        .signature-row {
            width: 100%;
            table-layout: fixed;
            margin: 90px 0 14px;
            font-size: 13px;
            line-height: 1.45;
            border-collapse: collapse;
        }

        .signature-row td {
            width: 41%;
            vertical-align: bottom;
        }

        .signature-row .signature-center {
            width: 18%;
            text-align: center;
        }

        .signature-right {
            text-align: right;
        }

        .digital-copy-note {
            margin: 0;
            color: #ff0000;
            font-size: 11px;
            font-style: italic;
            line-height: 1.6;
        }

        .site-footer {
            width: 100%;
            min-width: 665px;
            padding: 13px 16px;
            color: #fff;
            font-size: 13px;
            line-height: 1.5;
            text-align: center;
        }

        .site-footer p {
            margin: 0;
        }

        /* ডান পাশের ফ্লোটিং Accessibility আইকন */
        .accessibility-float-btn {
            position: fixed;
            right: 0;
            top: 50%;
            transform: translateY(-50%);
            z-index: 9999;
            width: 34px;
            height: 36px;
            background: #0b8a42;
            color: #fff;
            border: 0;
            border-radius: 50% 0 0 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            padding-left: 3px;
            box-shadow: -2px 2px 6px rgba(0, 0, 0, 0.25);
            cursor: pointer;
            transition: background 0.2s ease, width 0.2s ease;
        }

        .accessibility-float-btn:hover {
            background: #097236;
            width: 38px;
        }

        .accessibility-float-btn svg {
            width: 18px;
            height: 18px;
            fill: currentColor;
        }

        @page {
            size: 210mm 300mm;
            margin: 12mm;
        }

        @media print {

            html,
            body {
                min-width: 0;
                overflow: visible;
            }

            body {
                background: #fff;
                max-width: none;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .site-header,
            .site-nav,
            .site-footer,
            .accessibility-float-btn,
            .no-print {
                display: none !important;
            }

            .page-content {
                min-width: 0;
                padding: 0;
                background: #fff;
            }

            .certificate {
                max-width: none;
                min-width: 0;
                width: 100%;
                margin: 0;
                padding: 8mm 7mm 0;
                background: #fff;
            }
        }
    </style>
</head>

<body>
    <header class="site-header">
        <a class="brand" href="{{ route('police-clearance.index') }}">
            <img src="{{ asset('assets/PCMS_app_logo.png') }}" alt="Police Clearance">
        </a>
    </header>

    <nav class="site-nav" aria-label="Main navigation">
        <span>Home</span>
        <span>Apply</span>
        <span>My Account</span>
        <span>Contact us</span>
    </nav>

    <main class="page-content">
        <article class="certificate">
            <div class="certificate-heading">
                <img class="government-seal" src="{{ asset('assets/bangladesh_govt_logo.png') }}"
                    alt="Bangladesh Government seal">
                <h1 class="government-title">GOVERNMENT OF THE PEOPLE'S REPUBLIC OF<br>BANGLADESH</h1>
            </div>

            <table class="station-row">
                <tr>
                    <td class="station-qr-cell">
                        <img class="qr-code" src="data:image/png;base64,{{ $qrCodeBase64 }}"
                            alt="Scan to verify this certificate">
                    </td>
                    <td class="station-details">
                        <p>{{ $record->police_station ?: '—' }} Police Station</p>
                        <p>{{ $record->district ?: '—' }}</p>
                    </td>
                    <td class="station-spacer-cell" aria-hidden="true"></td>
                </tr>
            </table>

            <div class="reference-row">
                <span>Ref No. {{ $record->ref_no }}</span>
                <span>Dated: {{ $record->publish_date->format('d-M-Y') }}</span>
            </div>

            <h2 class="certificate-title">POLICE CLEARANCE CERTIFICATE</h2>

            <div class="certificate-copy">
                <p>
                    The character and antecedents of {{ $record->title }}
                    <strong>{{ strtoupper($record->full_name) }}</strong>
                    {{ $record->relation }} <strong>{{ strtoupper($record->father_name ?? '') }}</strong>
                    Village/ Area: <strong>{{ strtoupper($record->village_area ?? '') }}</strong>,
                    P/O: <strong>{{ strtoupper($record->post_office ?? '') }}</strong>,
                    Post Code: <strong>{{ $record->post_code }}</strong>,
                    P/S: <strong>{{ strtoupper($record->police_station ?? '') }}</strong>,
                    District: <strong>{{ strtoupper($record->district ?? '') }}</strong>
                    holder of {{ $record->country }} International Passport No.
                    <strong>{{ strtoupper($record->pass_no) }}</strong>
                    Issued at <strong>{{ strtoupper($record->issued_at ?? '') }}</strong>
                    on <strong>{{ $record->issue_date?->format('d-M-Y') }}</strong>
                    have been verified and there is no adverse information against him/her on record.
                </p>

                <p>
                    This certificate is issued in pursuance of Ministry of Home Affairs Memo No.
                    Nirdesh-2/75-Pt. 2152-Bohi(1), dated the 19th May, 1977.
                </p>
            </div>

            <table class="signature-row">
                <tr>
                    <td>Superintendent of Police<br>District Special Branch {{ $record->district }}</td>
                    <td class="signature-center">Seal.</td>
                    <td class="signature-right">Officer-in-Charge.<br>{{ $record->police_station }} Police Station.
                    </td>
                </tr>
            </table>

            <p class="digital-copy-note">
                This is a digital copy of the unsigned certificate issued by Bangladesh Police Online Police
                Clearance Management System. The printed original must contain seal and signature of the designated
                officials.
            </p>
        </article>
    </main>

    <!-- ডান পাশের ফ্লোটিং Accessibility বাটন -->
    <button type="button" class="accessibility-float-btn" title="Accessibility Options"
        aria-label="Accessibility Options">
        <svg viewBox="0 0 24 24" aria-hidden="true">
            <path d="M12 2a2 2 0 1 1 0 4 2 2 0 0 1 0-4zm9 7h-6v13h-2v-6h-2v6H9V9H3V7h18v2z" style="display:none" />
            <path
                d="M10.5 4.5a1.75 1.75 0 1 1 3.5 0 1.75 1.75 0 0 1-3.5 0zM9 8.5c0-.83.67-1.5 1.5-1.5h2c.83 0 1.5.67 1.5 1.5v4h3.25a1 1 0 0 1 .93.63l1.5 3.75a1 1 0 1 1-1.86.74L16.57 14.5H11.5a2.5 2.5 0 0 1-2.5-2.5V8.5zm-1.15 4.35a4.5 4.5 0 1 0 7.5 3.65h2.02a6.5 6.5 0 1 1-9.52-5.73v2.08z" />
        </svg>
    </button>

    <footer class="site-footer">
        <p>Copyright © 2016-{{ now()->format('y') }} all rights reserved by <a style="color:#2370c2"
                href="https://www.police.gov.bd" target="_blank"
                aria-label="All rights reserved by Bangladesh Police">Bangladesh
                Police</a> &amp; <a style="color:#2370c2" href="https://www.a2i.pmo.gov.bd" target="_blank">a2i</a>.
            Maintained by <a style="color:#2370c2" href="https://www.perkyrabbit.com" target="_blank"
                aria-label="Maintained by Perky Rabbit Corporation Ltd">Perky Rabbit
                Corporation
                Ltd.</a></p>
    </footer>
</body>

</html>
