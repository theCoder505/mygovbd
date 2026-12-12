<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Apostille Verification - {{ $apostille->certificate_no }}</title>
    <style>
        *, *::before, *::after {
            box-sizing: border-box;
        }

        html, body {
            max-width: 100%;
            overflow-x: hidden;
        }

        body {
            color: #1e293b;
            background-color: #fff;
            margin: 0;
            padding: 0;
            font-family: Inter, Nikosh, sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .page-content {
            flex: 1 0 auto;
            width: 100%;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 18px;
            padding: 16px;
        }

        .brand img {
            width: 200px;
            max-width: 100%;
            height: auto;
        }

        h2 {
            font-weight: bold;
            margin: 32px 0 14px;
            font-size: clamp(1.15rem, 2.5vw, 1.5rem);
        }

        .main-wrapper {
            flex-direction: column;
            gap: 32px;
            width: 100%;
            max-width: 1600px;
            margin: 20px auto;
            padding: 0 20px;
            display: flex;
        }

        .apostille-container {
            flex-direction: column;
            
            width: 100%;
            max-width: 630px;
            margin: 0 auto;
            display: flex;
        }

        /* Scaled wrapper: height JS দিয়ে scaled height অনুযায়ী সেট হবে */
        .apostille-scale-viewport {
            width: 100%;
           
            position: relative;
        }

        .apostille-scale-stage {
            width: 630px;
            transform-origin: top left;
        }

        .document-parent {
            border-radius: 7px;
            margin-top: 3px;
            padding: 13px 44px;
          border:2px solid #e6e3e3;
            width: 630px;
            background: #fff;
            padding-top:44px
        }

        .document-card {
            border-radius: 0;
            width: 527px;
            min-height: 736px;
            padding: 18px;
            box-shadow: 1px 1px 6px 2px #0000001a;
            background-color: #fff;
        }

        .inner-card {
            border: .052rem solid #6f6f74;
            min-height: 730px;
            position: relative;
            padding: 15px 10px;
            font-size: 10px;
        }

        /* Standard Header Title-er jonno */
        .header h1,
        .header h3,
        .section-title,
        .certified-label {
            font-family: 'Times New Roman', Times, serif !important;
        }

        .header {
            text-align: center;
            margin-bottom: 25px;
        }

        .header h1 {
            font-family: 'Times New Roman', Times, serif !important;
            font-size: 18pt;
            font-weight: bold;
            margin: 0 0 5px 0;
            letter-spacing: 0.5px;
        }

        .header h3 {
            font-family: 'Times New Roman', Times, serif !important;
            font-size: 11pt;
            font-weight: bold;
            margin: 0 0 10px 0;
        }

        .header p.subtitle {
            margin: 6px 0 0;
            font-size: 11px;
            line-height: 1;
            color: #323232 !important;
        }

        .section-title {
            text-align: center;
            font-family: 'Times New Roman', Times, serif !important;
            font-size: 18pt;
            font-weight: bold;
            margin: 46px 0 20px 0;
        }

        .field-list {
            margin-bottom: 10px;
        }

        .field-item {
            margin-bottom: 2px;
            font-size: 9pt;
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

        .certified-label {
            text-align: center;
            font-family: 'Times New Roman', Times, serif !important;
            font-size: 13pt;
            font-weight: bold;
            margin: 15px 0;
        }

        .footer-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        .footer-table td {
            vertical-align: top;
            padding: 0;
        }

        .digital-sign-box {
            font-size: 7.5pt;
            line-height: 1.2;
            color: #111111;
            margin-top: 15px;
            width: 150px !important;
        }

        .digital-sign-box .title {
            font-weight: bold;
        }

        .disclaimer {
            font-size: 6px;
            color: #333333;
            margin-top: 25px;
            line-height: 1.3;
        }

        .disclaimer a {
            color: #0000ee;
            text-decoration: underline;
        }

        .download-btn {
            color: #fff;
            cursor: pointer;
            background: #333c4d;
            border: 1px solid #4a5568;
            border-radius: 8px;
            align-items: center;
            gap: 8px;
            padding: 8px 18px;
            font-size: 16px;
            font-weight: 500;
            display: flex;
            box-shadow: 0 2px 4px #0000001a;
        }

        .download-section {
            justify-content: flex-end;
            margin-top: 70px;
            display: flex;
        }

        .doc-card {
            background: #fff;
            border: 1px solid #e3e6ea;
            border-radius: 8px;
            padding: 14px;
            margin-bottom: 20px;
            color: #4c1d95;
            max-width: 100%;
        }

        .doc-card img.doc-image {
            width: 100%;
            height: auto;
            display: block;
            border-radius: 4px;
        }

        .doc-section {
            text-align: center;
            margin-top: 14px;
        }

        .doc-section img.sign-image {
            max-width: 110px;
            max-height: 50px;
            height: auto;
            display: block;
            margin: 2px auto 6px;
        }

        .sig-name {
            color: #4c1d95;
            margin-bottom: 1px;
            font-size: 17px;
            font-weight: 400;
            word-break: break-word;
        }

        .sig-date {
            color: #4c1d95;
            margin-bottom: 3px;
            font-size: 20px;
            font-weight: 400;
        }

        .sig-status {
            text-shadow: .5px 0, -.5px 0;
            margin-bottom: 6px;
            font-family: 'Brush Script MT', 'Segoe Script', cursive;
            font-size: 30px;
            font-weight: 400;
        }

        .sig-status img {
            max-width: 100%;
            height: auto;
        }

        .verification-loading {
            position: fixed;
            inset: 0;
            z-index: 9999;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #fff;
            color: #888;
            text-align: center;
            font-size: 14px;
            line-height: 1.3;
        }

        /* Main Footer */
        .footer {
            background-color: #f3f3f9;
            border-top: 1px solid #dfdfe2;
            width: 100%;
            margin-top: 48px;
            padding: 15px 0;
            flex-shrink: 0;
        }

        .footer-content {
            box-sizing: border-box;
            justify-content: space-between;
            align-items: center;
            width: 100%;
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 20px;
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
        }

        .footer-left {
            align-items: center;
            gap: 15px;
            display: flex;
        }

        .footer-img {
            object-fit: contain;
            height: 35px;
            max-width: 100%;
        }

        .footer-info {
            color: #000;
            text-align: left;
            font-size: 12px;
            line-height: 1.4;
        }

        .footer-right {
            align-items: center;
            gap: 15px;
            display: flex;
        }

        .footer-text {
            color: #4b5563;
            font-size: 12px;
            font-weight: 600;
        }

        @media (max-width: 767px) {
            .main-wrapper {
                padding: 0 12px;
                margin: 12px auto;
                gap: 24px;
            }

         

            .doc-card {
                padding: 10px;
            }

            .sig-date {
                font-size: 16px;
            }

            .sig-name {
                font-size: 15px;
            }

            .footer-content {
                flex-direction: column;
                align-items: center;
                text-align: center;
                gap: 12px;
            }

            .footer-left,
            .footer-right {
                width: 100%;
                justify-content: center;
                text-align: center;
                flex-wrap: wrap;
            }

            .footer-info {
                text-align: center;
            }
        }
        hr {
    border: none;
    border-top: 2px solid #e2e8f0;
    width: 100%;
    margin:0   
}
    </style>
</head>

<body>
    <div class="verification-loading" role="status" aria-live="polite">
        <div>
            <strong>যাচাই করা হচ্ছে...</strong>
            <div>আপনার তথ্য নিরাপদভাবে যাচাই করা হচ্ছে</div>
        </div>
    </div>

    <div class="page-content">
        <div class="brand">
            @if(file_exists(public_path('assets/myGov-Apostille-Logo-version-5.0-01-lBppngK5.png')))
            <img src="{{ asset('assets/myGov-Apostille-Logo-version-5.0-01-lBppngK5.png') }}" alt="Government Seal">
            @endif
        </div>

        <div class="main-wrapper">
            <div class="apostille-container">
                <h2 class="card-title newp p-3 mb-3">অ্যাপোস্টিল</h2>

                <div class="apostille-scale-viewport" id="apostilleViewport">
                    <div class="apostille-scale-stage" id="apostilleStage">
                        <div class="document-parent">
                            <div class="document-card" style="
                                background-image: url('{{ asset('assets/gbs.png') }}');
                                background-repeat: no-repeat;
                                background-position: center center;
                                background-size: 200px 200px;
                            ">
                                <div class="inner-card">
                                    <!-- Header -->
                                    <div class="header">
                                        <h1 style="letter-spacing: 0; margin-top: 2px; font-size: 16.5px;">e-APOSTILLE</h1>
                                        <h3 style="margin: 6px 0 0; font-size: 11px; line-height: 1; color: #323232 !important;">
                                            (Convention de La Haye du 5 octobre 1961)
                                        </h3>
                                        <p class="subtitle">
                                            (Also valid for the countries that are not in reciprocal arrangement with
                                            Bangladesh under the Apostille Convention of 1961, subject to proper legalisation)
                                        </p>
                                    </div>

                                    <!-- Section Title -->
                                    <div class="section-title">Issuing Authority</div>

                                    <!-- Details List -->
                                    <div class="field-list">
                                        <div class="field-item">
                                            <span class="bold">Country: BANGLADESH</span>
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
                                            <span class="bold">5. </span><span>at</span>
                                            <span class="bold underline">Dhaka, Bangladesh</span>
                                        </div>

                                        <div class="field-item">
                                            <span class="bold">6. </span>
                                            <span>the</span>
                                            <span class="bold underline">{{ optional($apostille->certificate_date)->format('d-M-Y') ?: '28-Sep-2026' }}</span>
                                        </div>

                                        <div class="field-item">
                                            <span class="bold">7. </span>
                                            @php
                                                $signatureName = $apostille->ministry_signature_name ?: 'N/A';
                                                $parts = explode(',', $signatureName, 2);
                                            @endphp
                                            <span>by</span>
                                            <span class="bold underline">
                                                {{ trim($parts[0]) }},<p class="bold underline" style="padding:0px; margin:0px; margin-left:12px">
                                                    @if(isset($parts[1])){{ trim($parts[1]) }}@endif
                                                </p>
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
                                            <td width="60%">
                                                <div class="field-item bold">9. Seal/stamp</div>
                                            </td>
                                            <td width="40%" style="text-align: center;">
                                                <div style="text-align: left; display: inline-block;">
                                                    <div class="field-item bold">10. Signature</div>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                @if(file_exists(public_path('assets/mofa_stamp.png')))
                                                <img src="{{ asset('assets/mofa_stamp.png') }}"
                                                    style="width: 100px; margin-top: 15px;" alt="MoFA Seal">
                                                @endif
                                            </td>
                                            <td style="text-align: center;">
                                                @if(file_exists(public_path('storage/'.$apostille->ministry_signature_image)))
                                                <img src="{{ asset('storage/'.$apostille->ministry_signature_image) }}"
                                                    style="width: 110px; height: auto; margin-top: 15px;" alt="Signature">
                                                @else
                                                <div style="height: 60px;"></div>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="height: 135px; vertical-align: middle; padding-left:50px;">
                                                <div class="digital-sign-box">
                                                    <span class="title">Digitally signed by</span><br>
                                                    {{ $apostille->digitally_signed_by ?: 'N/A' }}<br>
                                                    Date: {{ optional($apostille->certificate_date)->format('Y.m.d H:i:s') ?: '2026.09.28 21:19:10' }} +06:00<br>
                                                    Reason: Document Signing<br>
                                                    Location: Ministry Of Foreign Affairs, Dhaka, BD
                                                </div>
                                            </td>
                                            <td rowspan="2" style="text-align: right; margin-top: 55px; vertical-align: bottom;">
                                                <div style="margin-top: 15px;">
                                                    @if(isset($qrCodeBase64))
                                                    <img src="data:image/png;base64,{{ $qrCodeBase64 }}"
                                                        style="width: 100px; height: 100px;" alt="QR Code">
                                                    @elseif(file_exists(public_path('assets/sample_qr.png')))
                                                    <img src="{{ asset('assets/sample_qr.png') }}"
                                                        style="width: 100px; height: 100px;" alt="QR Code">
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div class="disclaimer">
                                                    <p style="margin: 0 0 2px 0;"><span style="color: red;">*</span> To see the
                                                        Apostille documents, please scan the QR code</p>
                                                    <p style="margin: 0;"><span style="color: red;">*</span> For verification of
                                                        the e-Apostille, please visit:
                                                        <a href="https://mofa-servicedirectory.stage.mygov.bd/">https://mofa-servicedirectory.stage.mygov.bd/</a>
                                                    </p>
                                                </div>
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                              <div class="download-section">
                    <a class="download-btn tt bg-gray-800" style="text-decoration: none" target="_blank"
                        href="{{ route('apostille.pdf', $apostille) }}">&#8681; অ্যাপোস্টিল ডাউনলোড</a>
                </div>
                        </div>
                    </div>

                </div>

              
            </div>
            <hr/>

            <h2>সনদপত্র/নম্বরপত্র/একাডেমিক ট্রান্সক্রিপ্ট/ডকুমেন্টস</h2>

            @forelse($apostille->documents as $document)
            <div class="doc-card">
                @if($document->front_page)
                <img class="doc-image" src="{{ asset('storage/'.$document->front_page) }}" alt="Document">
                @endif

                @foreach($document->sections as $section)
                <div class="doc-section">
                    <div class="sig-status">
                        <img src="{{ asset('assets/attasted.png') }}" alt="Attested">
                    </div>

                    @if($section->dsb_sign_image)
                    <img class="sign-image" src="{{ asset('storage/'.$section->dsb_sign_image) }}" alt="Signature">
                    @endif

                    @if($section->date)
                    <div class="sig-date">{{ optional($section->date)->format('d M Y') }}</div>
                    @endif

                    @if($section->name)
                    <div class="sig-name">{{ $section->name }}</div>
                    @endif

                    @if($section->designation)
                    <div class="sig-name">{{ $section->designation }}</div>
                    @endif

                    @if($section->location)
                    <div class="sig-name">{{ $section->location }}</div>
                    @endif
                </div>
                @endforeach
            </div>
            @empty
            <p>No documents available.</p>
            @endforelse
        </div>
    </div>

    <footer class="footer">
        <div class="footer-content">
            <div class="footer-left">
                <div>
                    <img src="{{ asset('assets/left-footer-image.png') }}" alt="Government Logo" class="footer-img">
                </div>
                <div class="footer-info">
                    <div>কপিরাইট © ২০২৬ সর্বস্বত্ব সংরক্ষিত</div>
                    <div>গণপ্রজাতন্ত্রী বাংলাদেশ সরকার</div>
                </div>
            </div>
            <div class="footer-right">
                <div class="footer-text">পরিকল্পনা বাস্তবায়নে:</div>
                <img src="{{ asset('assets/right-footer-image.png') }}" alt="Partner Logos" class="footer-img">
            </div>
        </div>
    </footer>

    <script>
        function fitApostilleScale() {
            const viewport = document.getElementById('apostilleViewport');
            const stage = document.getElementById('apostilleStage');
            if (!viewport || !stage) return;

            const baseWidth = 630;
            const availableWidth = viewport.clientWidth;
            const scale = availableWidth < baseWidth ? availableWidth / baseWidth : 1;

            stage.style.transform = `scale(${scale})`;
            const rawHeight = stage.getBoundingClientRect().height;
            viewport.style.height = `${rawHeight}px`;
        }

        window.addEventListener('load', fitApostilleScale);
        window.addEventListener('resize', fitApostilleScale);

        window.setTimeout(function () {
            const loader = document.querySelector('.verification-loading');
            if (loader) {
                loader.remove();
            }
            fitApostilleScale();
        }, 4000);
    </script>
</body>

</html>