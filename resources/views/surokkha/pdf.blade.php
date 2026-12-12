@php
    function get_dosename($id)
    {
        $vaccine = DB::table('vaccines')
            ->where('id', $id)
            ->first('v_name');
        if ($vaccine) {
            return $vaccine->v_name;
        } else {
            return 'Mordana';
        }
    }
@endphp

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Document</title>
    <link rel="stylesheet" href="{{ asset('assets/style.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/style2.css') }}" />
    <link href="https://fonts.googleapis.com/css2?family=Arimo:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        table {
            border-collapse: collapse;
        }

        table tr th {
            padding: 10px 0;
        }

        table tr span {
            text-align: left;
        }

        /* table tr td {
            border: dashed 3px #ede6e5;
        } */
        tr td:nth-child(1),
        tr td:nth-child(3) {
            text-align: right;
        }

        table tr td {
            border-right: dashed 2px #ede6e5;
            border-bottom: dashed 2px #ede6e5;
        }

        .bottom-text-content {
            padding-top: 30px;
            padding-bottom: 7px;
            text-align: center;
        }

        .bottom-section-2 {
            padding: 7px 0;
            text-align: center;
        }

        td {
            padding: 5px;
        }

        .text-middle {
            padding: 7px 0;
        }
        .middle_section_2{
            border-bottom: dashed 2px #ede6e5;
        }
        .d-flex{
            display: flex;
        }
    </style>

    <style>
        @font-face {
            font-family: 'Kalpurush';
            src: url(assets/Kalpurush.ttf) format("truetype");
        }

        /* @font-face {
            font-family: 'Arial';
            src: url(assets/Arialn.ttf);
        } */
        /* body {
            font-family: 'Kalpurush';
        } */

        .main-1 {
            padding-top: 58px;
            padding-right: 66px;
            padding-left: 50px;
        }

        @media print {
            body {
                -webkit-print-color-adjust: exact;
            }

            main {
                page-break-after: always;
            }

            .no-print,
            .no-print * {
                display: none !important;
            }
        }
    </style>
</head>

<body>
    <div class="button no-print">
        <a class="print" href="Javascript:void(0)">Print</a>
        <a id="download-pdf" href="Javascript:void(0)" onclick="downloadPdf()">Download</a>
    </div>
    <div id="printable">
        <main id="page1" class="main-1">
            <div class="Certificate card">
                <div class="header_section">
                    <div class="top-bar flex-1" style="margin-top: 12px;">
                        <div class="logo">
                            <img src="{{ asset('assets/Government_Seal_of_Bangladesh.svg-removebg-preview.png') }}"
                                alt="">
                        </div>
                        <div class="top-text">
                            <h4>
                                Government of the People's Republic of Bangladesh <br />
                                Ministry of Health and Family Welfare
                            </h4>
                        </div>
                        <div class="logo2">
                            <img src="{{ asset('assets/Mujibb__iew.png') }}" alt="logo2" />
                        </div>
                    </div>
                    <div class="qr_code" style="margin-bottom: 20px;">
                        {{ QrCode::size(167)->generate($url) }}
                    </div>
                    <div class="text-middle">
                        <h4>COVID-19 Vaccination Certificate</h4>
                        <p class="bangla">(কোভিড ১৯ ভ্যাকসিন গ্রহণের সার্টিফিকেট)</p>
                    </div>
                </div>
                <div class="infomations">
                    <table>
                        <thead>
                            <tr style="background: #eeeeee; padding:7px 0;">
                                <th style="border-right: 3px solid #ede6e5" colspan="2"><span
                                        style="font-size:14px;font-weight:600;">Beneficiary Details <span
                                            class="bangla">(টিকা গ্রহণকারীর বিবরণ )</span></span></th>
                                <th colspan="2"><span
                                        style="paddint-left:0; font-size:14px;font-weight:600;">Vaccination Details
                                        <span class="bangla">(টিকা প্রদানের বিবরণ )</span></span></th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td style="width:23%" align="right">
                                    <p>Certificate No:</p>
                                    <span class="bangla">সার্টিফিকেট নং- </span>
                                </td>
                                <td style="width:23%">
                                    <p>{{ $information->certificate_no }}</p>
                                </td>
                                <td style="width:31%">
                                    <p>Date of Vaccination (Dose 1):</p>
                                    <span class="bangla">টিকা প্রদানের তারিখ (ডোজ ১): </span>
                                </td>
                                <td style="width:23%">
                                    <p>{{ $information->date_of_dose1 }}</p>
                                </td>
                            </tr>
                            <tr>
                                @if($information->nid || !$information->birth_certificate)
                                    <td> 
                                        <p>NID Number:</p>
                                        <span class="bangla">জাতীয় পরিচয়পত্র নং- </span 
                                    </td>
                                    <td> 
                                        <p>{{ $information->nid  ? $information->nid :'N/A' }}</p>
                                    </td>
                                 @else
                                    <td>   
                                        <p>Passport No:</p>
                                        <span class="bangla">পাসপোর্ট নং- </span>
                                    </td>
                                    <td>  
                                        <p>{{ $information->passport ? $information->passport : 'N/A' }}</p>
                                    </td>
                                 @endif
                                <td>
                                    <p>Name of Vaccine (Dose 1):</p>
                                    <span class="bangla">টিকার নাম (ডোজ ১): </span>
                                </td>
                                <td>
                                    <p>{{ $v1 = get_dosename($information->name_of_dose1) }}</p>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    @if(!$information->nid && $information->birth_certificate)
                                        <p>Birth Reg. Cert. No:</p>
                                        <span class="bangla">জন্মনিবন্ধন সনদপত্র নম্বর: </span>
                                    @else    
                                        <p>Passport No:</p>
                                        <span class="bangla">পাসপোর্ট নং- </span>
                                    @endif
                                </td>
                                <td>
                                    <p>{{ (!$information->nid && $information->birth_certificate) ? $information->birth_certificate :($information->passport ? $information->passport : 'N/A') }}</p>
                                    </p>
                                </td>

                                <td>
                                    <p>Date of Vaccination (Dose 2):</p>
                                    <span class="bangla">টিকা প্রদানের তারিখ (ডোজ ২): </span>
                                </td>
                                <td>
                                    <p>{{ $information->date_of_dose2 }}</p>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <p>Country/Nationality:</p>
                                    <span class="bangla">দেশ/জাতীয়তাঃ</span>
                                </td>
                                <td>
                                    <p>{{ $information->nationality }}</p>
                                </td>

                                <td>
                                    <p>Name of Vaccine (Dose 2):</p>
                                    <span class="bangla">টিকার নাম (ডোজ ২): </span>
                                </td>
                                <td>
                                    <p>{{ get_dosename($information->name_of_dose2) }}</p>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <p>Name:</p>
                                    <span class="bangla">নামঃ </span>
                                </td>
                                <td>
                                    <p>{{ $information->name }}</p>
                                </td>
                                <td rowspan="2">
                                    <p>Vaccination Center:</p>
                                    <span class="bangla">টিকা প্রদানের কেন্দ্রঃ</span>
                                </td>
                                <td rowspan="2">{{ $information->hospital_name }}</td>
                            </tr>
                            <tr>
                                <td>
                                    <p>Date of Birth:</p>
                                    <span class="bangla">জন্ম তারিখঃ </span>
                                </td>
                                <td>
                                    <p>{{ $information->dob }}</p>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <p>Gender:</p>
                                    <span class="bangla">লিঙ্গ : </span>
                                </td>
                                <td>
                                    <p>{{ $information->gender }}</p>
                                </td>
                                <td>
                                    <p>Vaccinated By:</p>
                                    <span class="bangla">টিকা প্ৰদানকারীঃ </span>
                                </td>
                                <td>
                                    <p>Directorate General of Health Services (DGHS)</p>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    <img class="back-img" src="{{ asset('assets/unnamed-removebg-preview.png') }}" alt="" />
                </div>
                @if ($information->name_of_dose3 && $information->date_of_dose3)
                    <!-- middel sections -->
                    <div class="middle_section_2">
                        <div class="Other-dose">
                            <div class="title">
                                <p style="font-size: 13px; font-weight:700;">Other Doses <span class="bangla " style="font-size: 13px; font-weight:700;">(অন্যান্য ডোজসমূহ)</span>:</p>
                            </div>
                            <div class="dose-date">
                                <div class="dose-info">
                                    <span  style="font-size: 10px; font-weight:700;">Dose:</span>
                                </div>
                                <div class="dose-info">
                                    <span  style="font-size: 10px; font-weight:700;">Vaccine Name <span  style="font-size: 10px; font-weight:700;"class="bangla">(টিকার নাম)</span>:</span>
                                </div>
                                <div class="dose-info">
                                    <span  style="font-size: 10px; font-weight:700;"> Date <span style="font-size: 10px; font-weight:700;" class="bangla">(তারিখ)</span>:</span>
                                </div>
                            </div>
                            <div class="dose-date thrd_dose">
                                <div class="dose-info">
                                    <span style="font-size: 10px;">Dose-3</span>
                                </div>
                                <div class="dose-info">
                                    <span style="font-size: 10px;">{{ get_dosename($information->name_of_dose3) }}</span>
                                </div>
                                <div class="dose-info">
                                    <span style="font-size: 10px;">{{ $information->date_of_dose3 }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
                <!-- bottom sections -->
                <div class="bottom_sections">
                    <div class=" bottom-text-content">
                        <h4>
                            To verify this certificate please visit www.surokkha.gov.bd/verify
                            or scan the QR code.
                        </h4>
                        <p>
                            <span class="bangla">(এই সার্টিফিকেটটি যাচাই করার জন্য</span> www.surokkha.gov.bd/verify
                            <span class="bangla">ভিজিট
                                অথবা QR কোডটি স্ক্যান করুন )</span>
                        </p>
                    </div>
                    <div class="text bottom-section-2">
                        <h4>
                            For any further assistance, please visit www.dghs.gov.bd or
                            e-mail: info@dghs.gov.bd
                        </h4>
                        <p>
                            <span class="bangla">(প্রয়োজনে</span> www.dghs.gov.bd <span class="bangla">ওয়েবসাইটে ভিজট
                                করুন
                                অথবা ইমেইল করুন</span>
                            info@dghs.gov.bd
                        </p>
                    </div>
                    <div class="text color">
                        <h4>In cooperation with</h4>
                    </div>
                    <div class="icet-log">
                        <img src="{{ asset('assets/govt.png') }}" alt="" />
                        <img src="{{ asset('assets/Child.jpg') }}" alt="" />
                        <img src="{{ asset('assets/Digital.png') }}" alt="" />
                        <img src="{{ asset('assets/ictD.png') }}" alt="" />
                        <img src="{{ asset('assets/_(DoICT).svg.png') }}" alt="" />
                    </div>
                </div>
            </div>
        </main>
        <div class="page-break"></div>
        <main id="page-2" class="app_pdf" style="padding-top:40px">
            <div class="wrapper ">
                <div class="grid-1">
                    <div class="inner-content contentLeft">
                        <!-- img content -->
                        <div class="flex img-content">
                            <img style="height: 40px;width:40px;"
                                src="{{ asset('assets/Government_Seal_of_Bangladesh.svg-removebg-preview.png') }}"
                                alt="" />
                        </div>
                        <!-- descriptions -->
                        <div class="text-content">
                            <p style="font-size: 10px; font-weight:400">
                                Government of the People's Republic of <br />
                                Bangladesh <br />
                                Ministry of Health and Family Welfare
                            </p>
                        </div>
                        <!-- middle title -->
                        <div class="middle_title" style="font-size: 16px:">
                            <p>COVID-19</p>
                            <p>Vaccination Certificate</p>
                        </div>
                        <!-- INFO -->
                        <div class="info_content">
                            <p style="font-size: 12px">Certificate No: {{ $information->certificate_no }}</p>
                            <div style="padding:9px 0 10px 0;">
                                {{ QrCode::size(70)->generate($url) }}
                            </div>
                        </div>

                        <!-- Info end -->
                        <div class="User_info">
                            <div class="user-title">
                                <p style="font-size: 12px; font-weight:800">{{ $information->name }}</p>
                            </div>
                            <div class="id-info">
                                @if($information->nid || !$information->birth_certificate)
                                    <div class="d-flex single-info">
                                        <div class="left">NID Number </div>
                                        <div>{{ $information->nid  ? $information->nid :'N/A' }}</div>
                                    </div>
                                @endif
                                <div class="d-flex single-info">
                                    <div class="left">Passport No </div>
                                    <div>{{ $information->passport ? $information->passport : 'N/A' }}</div>
                                </div>
                                @if(!$information->nid && $information->birth_certificate)
                                    <div class="d-flex single-info">
                                        <div class="left">Birth Reg. Cert. No </div>
                                        <div>{{ $information->birth_certificate}}</div>
                                    </div>                                
                                @endif
                                <div class="d-flex single-info">
                                    <div class="left">Nationality</div>
                                    <div>{{ $information->nationality }}</div>
                                </div>
                                <div class="d-flex single-info">
                                    <div class="left">Vaccine Name</div>
                                    <div>{{ $v1 }} </div>
                                </div>
                                <div class="d-flex single-info">
                                    <div class="left">Total Dosed</div>
                                    <div>{{ $information->total_dose }} </div>
                                </div>
                            </div>
                            {{-- <table class="id-card-table" style="color: #fffff">
                                <tr>
                                    <td>NID Number </td>
                                    <td>{{ $information->nid ? $information->nid : 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <td>Passport No </td>
                                    <td>{{ $information->passport ? $information->passport : 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <td>Nationality</td>
                                    <td>{{ $information->nationality }}</td>
                                </tr>
                                <tr>
                                    <td>Vaccine Name</td>
                                    <td>{{ $v1 }} </td>
                                </tr>
                                <tr>
                                    <td>Total Dosed</td>
                                    <td>{{ $information->total_dose }} </td>
                                </tr>
                            </table> --}}
                        </div>
                    </div>
                    <div class="inner-content contentRight back-font">
                        <div class="card-back">
                            <h4>
                                To Verify this certificate please <br />
                                visit <span style="font-weight: 800">www.surokkha.gov.bd/verify</span>
                                <br />
                                or
                                <p style="font-weight: 800">Scan the QR code.</p>
                            </h4>
                            <h4>
                                For any further assistance, please <br />
                                visit www.dghs.gov.bd or
                                <br />
                                email: info@dghs.gov.bd
                            </h4>
                        </div>
                        <div class="lct-log">
                            <img style="width: 30px;" src="{{ asset('assets/govt.png') }}" alt="" />
                            <img style="width: 60px;" src="{{ asset('assets/ictD.png') }}" alt="" />
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

    <script>
        document.querySelector('.print').addEventListener("click", function() {
            window.print();
        });

        function downloadPdf() {
            var element = document.getElementById('printable');
            var opt = {
                margin: 0,
                filename: '{{ $information->name }}',
                image: {
                    type: 'jpeg',
                    quality: 1
                },
                html2canvas: {
                    scale: 2
                },
                jsPDF: {
                    unit: 'mm',
                    format: 'a4',
                    orientation: 'portrait'
                },
                pagebreak: {
                    after: '.page-break',
                    avoid: 'img'
                },
            };
            // New Promise-based usage:
            html2pdf().set(opt).from(element).output('pdf');

            // Old monolithic-style usage:
            html2pdf(element, opt);
        }
    </script>
</body>

</html>
