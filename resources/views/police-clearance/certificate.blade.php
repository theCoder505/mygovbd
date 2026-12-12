<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Police Clearance {{ $record->ref_no }}</title>
        <style>
            body {
                margin: 0;
                font-family: Arial, sans-serif;
                color: #1f2937;
                background: #f8fafc;
            }

            .wrap {
                background-color: white;
                margin: 20px auto;
                max-width: 800px;
                box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
                border-radius: 10px;
                overflow: hidden;
            }

            .actions {
                padding: 16px;
                text-align: center;
                border-bottom: 2px solid #6b7fe0;
            }

            .actions a,
            .actions button {
                display: inline-block;
                margin: 0 4px;
                padding: 15px 18px;
                border: 0;
                border-radius: 6px;
                color: #fff;
                text-decoration: none;
                font-size: 16px;
                cursor: pointer;
            }

            .btn-back {
                background: #6b7280;
            }

            .btn-print,
            .btn-pdf {
                background: #dc2626;
                font-size: 18px
            }

            .meta {
                display: flex;
                justify-content: space-between;
                padding: 14px 24px;
                background: #f3f4f6;
                font-size: 16px;
            }

            .status {
                position: absolute;
                top: 20px;
                right: 20px;
                background: #dcfce7;
                color: #166534;
                padding: 4px 12px;
                border-radius: 999px;
                font-size: 12px;
            }

            .body {
                padding: 40px 20px;
                text-align: center;
                width: 525px;
                justify-content: center;
                margin: auto
            }

            .body h2 {
                font-size: 20px;
                margin: 8px 0;
            }

            .head-row {
                display: flex;

                justify-content: space-between;
                margin-top: 24px;
                text-align: left;
            }

            .head-row .center {
                text-align: center;
            }

            .ref-row {
                display: flex;
                justify-content: space-between;
                margin-top: 24px;
                font-size: 14px;
                margin-bottom: 15px;
            }

            .cert-title {
                font-weight: bold;
                margin: 24px 0 16px;
                font-size: 22px
            }

            .para {
                text-align: justify;
                line-height: 1.7;
                font-size: 16px;
            }

            .sign {
                display: flex;
                justify-content: space-between;
                margin-top: 90px;
                font-size: 16px;
                text-align: left;
                margin-bottom: 25px;
            }

            .sign .right {
                text-align: right;
            }

            .footnote {
                font-style: italic;
                font-size: 11px;
                color: red;
                text-align: center;
                padding: 15px;
                border: 1px solid #ddd;
                background-color: #f9f9f9;
                margin-top: 30px;
                border-radius: 5px;
                padding-bottom: 30px;
            }

            @media print {
                body {
                    background: #fff;
                }

                .wrap {
                    box-shadow: none;
                    margin: 0;
                    max-width: none;
                }

                .no-print,
                .status {
                    display: none !important;
                }
            }
        </style>
    </head>

    <body>
        <div class="wrap" style="position: relative;">
            @unless ($pdf)
            <div class="actions no-print">
                <a href="javascript:history.back()" class="btn-back">&larr; Go Back</a>
                <button type="button" class="btn-print" onclick="window.print()">Print Certificate</button>
                <button type="button" class="btn-print" onclick="window.print()">Download PDF</button>
                {{-- <a href="{{ route('police-clearance.pdf', $record->id) }}" class="btn-pdf">Download PDF</a> --}}
            </div>
            <span class="status no-print">{{ strtolower($record->status) }}</span>
            @endunless

            <div class="meta no-print">
                <div><strong>Certificate ID:</strong><br>{{ $record->certificate_id }}</div>
                <div><strong>Generated:</strong> {{ $record->created_at->format('d-m-Y H:i:s') }}</div>
            </div>

            <div class="body">
                <div>
                    <img src="{{ asset('assets/bangladesh_govt_logo.png') }}" alt="Logo" width="100"
                        style="margin-bottom: 10px;;">
                </div>


                <p style="font-size: 22px; margin: 10px 0;">
                    <b>GOVERNMENT OF THE PEOPLE'S REPUBLIC OF <br>BANGLADESH</b>
                </p>
                <div class="head-row">
                    <img src="{{ $qrCodeBase64 ? 'data:image/png;base64,' . $qrCodeBase64 : '' }}" alt="QR" width="90"
                        height="90">
                    <div class="center" style="font-size:16px">
                        <div>{{ $record->police_station ?: '—' }} Police Station</div>
                        <div style="margin-top: 20px;">{{ $record->district ?: '—' }}</div>
                    </div>
                    <div style="width: 110px;"></div>
                </div>

                <div class="ref-row" style="font-size:16px">
                    <span>Ref No. {{ $record->ref_no }}</span>
                    <span>Dated: {{ $record->publish_date->format('d-M-Y') }}</span>
                </div>

                <h2 class="cert-title" style="margin:20px 0px; font-size:18px; margin-bottom:30px">POLICE CLEARANCE
                    CERTIFICATE</h2>

                <p class="para">
                    The character and antecedents of {{ $record->title }} <strong>{{ strtoupper($record->full_name)
                        }}</strong>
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

                <p class="para" style="margin-top: 16px;">
                    This certificate is issued in pursuance of Ministry of Home Affairs Memo No.
                    Nirdesh-2/75-Pt. 2152-Bohi(1), dated the 19th May, 1977.
                </p>

                <div class="sign">
                    <div>Superintendent of Police<br>District Special Branch {{ $record->district }}</div>
                    <div>Seal.</div>
                    <div class="right">Officer-in-Charge.<br>{{ $record->police_station }} Police Station.</div>
                </div>
            </div>

            <div class="footnote">
                This is a digital copy of the unsigned certificate issued by Bangladesh Police Online Police Clearance
                Management System. The printed original must contain seal and signature of the designated officials.
            </div>
        </div>
    </body>

</html>