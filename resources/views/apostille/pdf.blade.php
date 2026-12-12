<!doctype html>
<html lang="en">

    <head>
        <meta charset="utf-8">
        <title>Apostille-Bangladesh</title>
        <style>
            @page {
                margin: 10mm;
            }

            body {
                color: #000000;
                font-family: 'timesnewroman', serif !important;
                font-size: 10.5pt;
                line-height: 1.4;
                box-sizing: border-box;
            }

            /* Standard Header Title-er jonno */
            .header h1,
            .header h3,
            .section-title,
            .certified-label {
                font-family: 'timesnewroman', serif !important;

            }

            .border-box {
                border: 1.5pt solid #4b4a4a;
                padding: 12mm 8mm 8mm 8mm;
                min-height: 255mm;
                position: relative;
            }

            /* Centered Watermark Background (Centered vertically and horizontally) */
            .watermark {
                position: absolute;
                top: 50%;
                left: 50%;
                transform: translate(-50%, -50%);
                width: 380px;
                height: 380px;
                opacity: 0.12;
                z-index: -100;
                text-align: center;
            }

            .watermark img {
                width: 100%;
                height: auto;
            }

            /* Header Section */
            .header {
                text-align: center;
                margin-bottom: 25px;
            }

            .header h1 {
                font-family: 'timesnewroman', serif !important;
                font-size: 18pt;
                font-weight: bold;
                margin: 0 0 5px 0;

                letter-spacing: 0.5px;
            }

            .header h3 {
                font-family: 'timesnewroman', serif !important;
                font-size: 11pt;
                font-weight: bold;
                margin: 0 0 10px 0;
            }

            .header p.subtitle {
                font-size: 12pt;
                font-weight: bold;
                margin: 0;
                line-height: 1.3;
                margin-top: 15px;

            }

            .section-title {
                text-align: center;
                font-family: 'timesnewroman', serif !important;
                font-size: 18pt;
                font-weight: bold;
                margin: 30px 0 20px 0;
                margin-top: 80px;
            }

            /* Content Items */
            .field-list {
                margin-bottom: 10px;
            }

            .field-item {
                margin-bottom: 2px;
                font-size: 12.5pt;
            }

            .bold {
                font-weight: bold;
            }

            .underline {
                text-decoration: underline;
            }

            .sub-text {
                margin-top: 12px;
                margin-bottom: 2px;
                font-size: 10pt;
            }

            /* Centered Certified Label */
            .certified-label {
                text-align: center;
                font-family: 'timesnewroman', serif !important;
                font-size: 13pt;
                font-weight: bold;
                margin: 15px 0;
            }

            /* Bottom Grid for Stamp, Signature, Digital Sign & QR Code */
            .footer-table {
                width: 100%;
                border-collapse: collapse;
                margin-top: 15px;
            }

            .footer-table td {
                vertical-align: top;
                padding: 0;
            }

            .seal-title {
                font-size: 10.5pt;
                font-weight: bold;
                margin-bottom: 10px;

            }

            .digital-sign-box {
                font-size: 7.5pt;
                line-height: 1.2;
                color: #111111;
                margin-top: 15px;
                width: 100px !important;
                height: 300px !important;
            }

            .digital-sign-box .title {
                font-weight: bold;
            }

            /* Bottom Disclaimer */
            .disclaimer {
                font-size: 6.5pt;
                color: #333333;
                margin-top: 25px;
                line-height: 1.3;
            }

            .disclaimer a {
                color: #0000ee;
                text-decoration: underline;

            }
        </style>
    </head>

    <body>

        <div class="border-box" style="
                background-image: url('{{ public_path('assets/bangladesh_government_seal_watermark.png') }}');
                background-repeat: no-repeat;
                background-position: center center;
                background-size: 800px 800px;
            ">



            <!-- Header -->
            <div class="header">
                <h1>e-APOSTILLE</h1>
                <h3 style="font-size:12pt">(Convention de La Haye du 5 octobre 1961)</h3>
                <p class="subtitle">
                    (Also valid for the countries that are not in reciprocal arrangement with Bangladesh under the
                    Apostille Convention of 1961, subject to proper legalisation)
                </p>
            </div>

            <!-- Section Title -->
            <div class="section-title">Issuing Authority</div>

            <!-- Details List -->
            <div class="field-list">
                <div class="field-item">
                    <span class="bold">1. Country: BANGLADESH</span>
                </div>

                <div class="sub-text">The public document</div>

                <div class="field-item">
                    <span class="bold">2. has been signed by:</span>
                    <span class="bold">{{ $apostille->dsb_signature_name ?: 'Md. Mizanur Rahman' }}</span>
                </div>

                <div class="field-item">
                    <span class="bold">3. acting in the capacity of:</span>
                    <span>{{ $apostille->acting_in_capacity_of ?: 'Superintendent of Police' }}</span>
                </div>

                <div class="field-item">
                    <span class="bold">4. bears the seal/stamp of:</span>
                    <span>{{ $apostille->seal_or_stamp_location ?: 'Chattogram' }}</span>
                </div>
            </div>

            <!-- Certified Label -->
            <div class="certified-label">Certified</div>

            <!-- Remaining Fields -->
            <div class="field-list">
                <div class="field-item">
                    <span class="bold">5. </span><span> at</span>
                    <span class="bold underline">{{ $apostille->certificate_location ?: 'Dhaka, Bangladesh' }}</span>
                </div>

                <div class="field-item">
                    <span class="bold">6. </span>

                    <span>the</span>
                    <span class="bold underline">{{ optional($apostille->certificate_date)->format('d-M-Y') ?:
                        '28-Sep-2026' }}</span>
                </div>

                <div class="field-item">
                    <span class="bold">7. </span>
                    @php
                    $signatureName = $apostille->ministry_signature_name ?: 'N/A';
                    $parts = explode(',', $signatureName, 2);
                    @endphp

                    <span>by</span>
                    <span class="bold underline">
                        {{ trim($parts[0]) }},<p class="bold underline"
                            style="padding:0px;  margin:0px;margin-left:15px">
                            @if(isset($parts[1])){{ trim($parts[1]) }}@endif</p>
                    </span>
                    </span>
                </div>

                <div class="field-item">
                    <span class="bold">8. </span>
                    <span>N°</span>
                    <span>{{ $apostille->certificate_no ?: '855469519830' }}</span>
                </div>
            </div>

            <!-- Footer Table: Stamps, Signature, Digital Sign & QR Code -->
            <table class="footer-table">
                <tr>
                    <!-- Left Side: Seal/Stamp & Digital Signature -->
                    <td width="40%">
                        <div class="field-item bold">9. Seal/stamp</div>
                    </td>

                    <!-- Right Side: Signature & QR Code -->
                    <td width="60%" style="text-align: center;">
                        <div style="text-align: left; display: inline-block;">
                            <div class="field-item bold">10. Signature</div>


                        </div>

                    </td>
                </tr>
                <tr>
                    <td> @if(file_exists(public_path('assets/mofa_stamp.png')))

                        <img src="{{ public_path('assets/mofa_stamp.png') }}"
                            style="width: 130px; height: 130px; margin-top: 15px;" alt="MoFA Seal">

                        @endif
                    </td>
                    <td style="text-align: center;">
                        @if(file_exists(public_path('storage/'.$apostille->ministry_signature_image)))


                        <img src="{{ public_path('storage/'.$apostille->ministry_signature_image) }}"
                            style="width: 120px; height: auto; margin-top: 15px;" alt="Signature">

                        @else
                        <div style="height: 60px;"></div>
                        @endif
                    </td>
                </tr>
                <tr>
                    <td style=" vertical-align: middle; padding-left: 50px;padding-top: 90px;  padding-bottom: 100px; ">

                        <div class="digital-sign-box">
                            <span class="title">Digitally signed by</span><br>
                            {{ $apostille->digitally_signed_by ?: 'N/A' }}<br>
                            Assistant Secretary<br>
                            Date: {{ optional($apostille->certificate_date)->format('Y.m.d H:i:s') ?: 'N/A' }}
                            +06:00<br>
                            Reason: Document Signing<br>
                            Location: Ministry Of Foreign <br> Affairs, Dhaka, BD
                        </div>
                    </td>
                    <td rowspan="2" style="text-align: right;  vertical-align: bottom; ">
                        <!-- QR Code -->
                        <div>
                            @if(isset($qrCodeBase64))
                            <img src="data:image/png;base64,{{ $qrCodeBase64 }}" style="width: 150px; height: 150px;"
                                alt="QR Code">
                            @elseif(file_exists(public_path('assets/sample_qr.png')))
                            <img src="{{ public_path('assets/sample_qr.png') }}" style="width: 150px; height: 150px;"
                                alt="QR Code">
                            @endif
                        </div>
                    </td>


                </tr>

                <tr>
                    <td width="60%">
                        <div class="disclaimer">
                            <p style="margin: 0 0 2px 0;"><span style="color: red;">*</span> To see the Apostille
                                documents, please
                                scan the QR code</p>
                            <br>
                            <p style="margin: 0;"><span style="color: red;">*</span> For verification of the
                                e-Apostille, please
                                visit: <a style="text-decoration:none"
                             href="https://mofa-servicedirectory.stage.mygov.bd">https://mofa-servicedirectory.stage.mygov.bd/</a>
                            </p>
                        </div>
                    </td>
                </tr>

            </table>



        </div>

    </body>

</html>