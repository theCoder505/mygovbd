
<html lang="en" class="perfect-scrollbar-on no-touch" data-arp-injected="true">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Vaccine Certificate</title>
    
    <link rel="stylesheet" href="{{asset('css/mpdf.css')}}">

    <style>
    .el-f{
        font-family:arial;
        font-size:13px;
        letter-spacing: -0.5px;
        
    }
p{
    margin:0px;
}
    </style>
</head>
<body>

<div class="container">
    <div style="border: 1px solid #dddddd;" class="">
        <div class="upper-section ">
            <table style="border: none">
                <tbody style="border: none">
                <tr style="border: none">
                    <td style="border: none;"><img style="margin-left:86px;padding-top:2px" width="68px" src="{{asset('logo')}}/bangladesh.png" alt=""></td>
                    <td style="border: none;text-align:center;font-size:13px"><p style="width:100%;margin:auto">Government of the People's Republic of Bangladesh Ministry of Health and Family Welfare</p></td>
                    <td style="border: none;text-align:left"><img style="margin-right:50px" width="117px" src="{{asset('logo')}}/logo.png" alt=""></td>

                </tr>
                </tbody>
            </table>
            <div class="qr-code" style="text-align:center; padding-top:0.3rem;">
                <?php

               $qr=QrCode::size(164)->generate(\request()->getSchemeAndHttpHost().'/verify/online/'.$data->url);
                // $qr=QrCode::size(164)->generate($url);
                $qrcode=str_replace('<?xml version="1.0" encoding="UTF-8"?>','',$qr);
                echo $qrcode;
                ?>

            </div>
        </div>
        <div class="down-section" style="border-top:1px solid #dddddd ;">
             <div style="background: url('https://surokha-online.info/logo/shurokha-logo.png');background-position: 57% 45%;  background-repeat: no-repeat;background-size: 90% 152%;margin-top:4px">
                <div class="covid-19">
                    <p style="font-size:15px;font-weight:bold;margin:0">COVID-19 Vaccination Certificate</p>
                    <p style="margin:0;font-size:15px;margin-bottom:4px"> (কোভিড-১৯ ভ্যাকসিন গ্রহনের সার্টিফিকেট)</p>
                </div>
                <table class="information-table" style="font-size:13px">
                    <thead>
                         <tr style="background:#E6E6E6;width:100%;">
                      <th colspan="2" style="width:46%;font-size:14px;font-weight:bold;color:black;border-left:none;border-top-style:solid;border-bottom-style:dashed">Beneficiary Details (টিকা গ্রহণকারীর  বিবরণ) </th>
                        <th style="width:54%;font-size:14px;font-weight:bold;color:black;border-right:none;border-top-style:solid;border-bottom-style:dashed" colspan="2">Vaccination Details (টিকা প্রদানের  বিবরণ)</th>

                    </tr>
                    </thead>
                    <tbody>
                    <tr>
                        <td style="text-align:right;border-left:none"><p>Certificate No:</p>
                            <p> সার্টিফিকেট নং- </p></td>
                        <td>{{$data->certificate_no}} </td>
                        <td style="text-align:right;display: contents;padding:4px 2px"><p style="padding:0px;margin:0px">Date of Vaccination (Dose 1):</p>
                            <p style="padding:0px;margin:0px">টিকা প্রদানের তারিখ (ডোজ ১):</p>
                        </td>
                        <td style="border-right:none">{{$data->date_of_dose1}}</td>
                    </tr>
                    <tr>
                        @if($data->nid || !$data->birth_certificate)
                        <td style="text-align:right;border-left:none"><p>NID Number:</p>
                            <p> জাতীয় পরিচয়পত্র নং- </p></td>
                        <td>{{$data->nid?$data->nid:'N/A'}}</td>
                        @else
                            <td style="text-align:right;border-left:none"><p>Passport No:</p>
                                <p> পাসপোর্ট নং-  </p></td>
                            <td>{{$data->passport?$data->passport:'N/A'}}</td>
                        @endif
                        <td style="text-align:right;;display: contents;padding:4px 2px"><p>Name of Vaccine (Dose 1):</p>
                            <p>টিকার নাম (ডোজ ১):</p>
                        </td>
                        <td style="border-right:none">{{@$data->nameofdose1->v_name}}</td>
                    </tr>
                    <tr>
                        @if(!$data->nid && $data->birth_certificate)
                        <td style="text-align:right;border-left:none"><p>Birth Reg. Cert. No:</p>
                            <p>জন্মনিবন্ধন সনদপত্র নম্বর:  </p></td>
                        <td>{{$data->birth_certificate?$data->birth_certificate:'N/A'}} </td>
                        @else
                            <td style="text-align:right;border-left:none"><p>Passport No:</p>
                                <p>পাসপোর্ট নং- </p></td>
                            <td>{{$data->passport?$data->passport:'N/A'}} </td>
                        @endif

                        <td style="text-align:right;display: contents;padding:4px 2px"><p>Date of Vaccination (Dose 2):</p>
                            <p>টিকা প্রদানের তারিখ (ডোজ ২):</p>
                        </td>
                        <td style="border-right:none">{{$data->date_of_dose2}}</td>
                    </tr>
                    <tr>
                        <td style="text-align:right;border-left:none"><p>Nationality:</p>
                            <p>জাতীয়তাঃ</p></td>
                        <td>{{$data->nationality}} </td>
                        <td style="text-align:right"><p>Name of Vaccine (Dose 2):</p>
                            <p>টিকার নাম (ডোজ ২):</p>
                        </td>
                        <td style="border-right:none">{{@$data->nameofdose2->v_name}}</td>
                    </tr>

                    <tr>
                        <td style="text-align:right;border-left:none"><p>Name:</p>
                            <p>নামঃ</p></td>
                        <td>{{$data->name}}</td>
                        <td style="text-align:right" rowspan="2" ><p>Vaccination Center</p>
                            <p>টিকা প্রদানের কেন্দ্রঃ</p>
                        </td>
                        <td style="border-right:none" rowspan="2"><p>{{@$data->hospital->hospital_name}}</p></td>
                    </tr>
                    <tr>
                        <td style="text-align:right;border-left:none"><p>Date of Birth:</p>
                            <p>জন্ম তারিখঃ</p></td>
                        <td>{{$data->dob}} </td>
                    </tr>

                    <tr>
                        <td style="text-align:right"><p>Gender:</p>
                            <p>লিঙ্গঃ</p></td>
                        <td>{{@$data->gender->gender}}</td>
                        <td style="text-align:right" rowspan="2"><p>Vaccinated By:</p>
                            <p>টিকা প্রদানকারীঃ</p>
                        </td>
                        <td style="border-right:none;font-size:14px" rowspan="2">Directorate General of Health Services (DGHS)</td>
                    </tr>

                    </tbody>
                </table>
            </div>
            <div class="down-table">
                @if(!is_null(@$data->nameofdose3->v_name) && !is_null($data->date_of_dose3))
                    <table style="width:90%;margin:auto;border:1px solid #dddddd;margin:5px">
                        <thead>
                            <tr>
                                <th style="text-align: center;font-weight:bold;font-size:11px;color:#101010;padding:0px" colspan="3"><span style="font-weight:bold;color:#101010;">Other Doses</span> (অন্যান্য ডোজসমূহ):</td>                            </tr>
                                <tr>
                                     <th style="font-weight:bold;font-size:10px;color:black;text-align:cente;padding:0pxr"> Dose: </th>
                            <th style="font-weight:bold;font-size:10px;color:black;text-align:center;padding:0px"><span style="font-weight:bold;color:black;font-size:10px;">Vaccine Name</span>(টিকার নাম):</th>
                            <th style="font-weight:bold;font-size:10px;color:black;text-align:center;padding:0px"><span style="font-weight:bold;color:black;font-size:10px;">Date</span>(তারিখ):</th>
                                </tr>
                        </thead>
                        <tbody>
                        <!--<tr> <td style="text-align: center;font-weight:bold;font-size:9px;color:#101010" colspan="3"><span style="font-weight:bold;color:#101010">Other Doses</span> (অন্যান্য ডোজসমূহ):</td></tr>-->
                        <!--<tr style="text-align: center;">-->
                        <!--    <td style="font-weight:bold;font-size:9px;color:#101010;text-align:center">Dose:</td>-->
                        <!--    <td style="font-weight:bold;font-size:9px;color:#101010;text-align:center"><span style="font-weight:bold;color:#101010">Vaccine Name</span>(টিকার নাম):</td>-->
                        <!--    <td style="font-weight:bold;font-size:9px;color:#101010;text-align:center"><span style="font-weight:bold;color:#101010">Date</span>(তারিখ):</td>-->
                        <!--</tr>-->
                        <tr>
                            <td style="font-size: 9px">Dose-3</td>
                            <td style="font-size: 9px">{{@$data->nameofdose3->v_name}}</td>
                            <td style="font-size: 9px">{{$data->date_of_dose3}}</td>
                        </tr>
                        </tbody>
                    </table>
                @endif
            </div>
         <p style="border-top:0.5px solid #dddddd;border-style:dashed; text-align: center;padding: 2px 7px;margin: 0;padding-top:25px;font-size:14px">To verify this certificate please visit www.surokkha.gov.bd/verify or scan the QR code.</p>
         <p style="margin:0;font-size:14px;text-align:center">(এই সার্টিফিকেট যাচাই করার জন্য  www.surokkha.gov.bd/verif ভিজিট করুন অথবা QR কোডটি স্ক্যান করুন)</p>
            
<p style="border-top:1px solid #dddddd;text-align: center;padding: 2px 7px;margin: 0;font-size:14px">For any further assistance, please visit www.dghs.gov.bd or e-mail: info@dghs.gov.bd</p>
            <p style="margin:0;font-size:14px;text-align:center"> (প্রয়োজনে www.dghs.gov.bd ওয়েব সাইটে ভিজিট করুন অথবা ইমেইল করুন info@dghs.gov.bd)</p>
        </div>
        <div style="text-align:center">
            <h3 style="background: #E6E6E6;padding: 0px;padding-top:0;border-bottom: 1px solid white;border-bottom-style: dashed;font-size:15px;width:100%;margin:0;padding:5px">In cooperation with</h3>
            <img style="margin:auto;width:57%;padding-bottom:5px" src="{{asset('logo')}}/all-logo.png" alt="">
        </div>
    </div>

    <table style="width: 78%;margin:auto;border:1px solid green">
        <tbody>
        <tr >
            <td style="width: 50%;border:none;padding:0;margin:0">
                <table style="border: none;text-align: center;">
                    <tbody style="border: none">
                    <tr style="border: none">
                        <td style="text-align: center;border: none;padding:0;margin:0">

                            <img style="margin-top:4px" width="40px" src="{{asset('logo')}}/bangladesh.png" alt="">
                        </td>
                    </tr>

                    <tr style="border: none">
                        <td style="border: none;text-align: center;padding:0;margin:0">
                            <div style="font-size:12px">
                                <p>Government of the People's Republic of
                                    Bangladesh
                                </p>
                                <p> Ministry of Health and Family Welfare</p>
                            </div>
                        </td>

                    </tr>

                    <tr>
                        <td style="text-align: center;background: green;color: white;border:1px solid #dddddd;padding:0;">
                            <div style="font-weight: bold;">
                                <h3 style="font-size:17px;padding:0;margin:0;">COVID-19</h3>

                            </div>
                            <h4 style="margin-top:3px;font-size:16px;font-weight:normal">Vaccination Certificate</h4>
                        </td>
                    </tr>

                    <tr style="border: none">
                        <td style="border: none;text-align: center;padding:0">
                            <div style="margin: 0px">
                                <p style="font-size:12px">Certificate No: <span>{{$data->certificate_no}}</span></p>
                            </div>
                        </td>
                    </tr>

                    <tr style="border: none">
                        <td style="border: none;text-align: center">
                            <div class="qr-code">
                                <div id="qrcode2">

                                    <?php

                                   $qr2=QrCode::size(70)->generate(\request()->getSchemeAndHttpHost().'/verify/online/'.$data->url);
                                    // $qr2=QrCode::size(70)->generate($url);
                                    $qrcode2=str_replace('<?xml version="1.0" encoding="UTF-8"?>','',$qr2);
                                    echo $qrcode2;
                                    ?>
                                </div>

                            </div>
                        </td>
                    </tr>
                    <tr style="border: none">
                        <td style="border: none;text-align: center;padding:0;padding-top:10px">
                            <h3 style="font-weight: bold;margin:0;padding:0;font-size:12px">{{$data->name}}</h3>
                        </td>
                    </tr>
                    <tr style="border: none">
                        <td style="border: none;padding:0;margin:0;">
                            <table class="footer-table" style="background: green;border-collapse: collapse;font-size:12px">
                                @if($data->nid || !$data->birth_certificate)
                                <tr style="width:100%">
                                    <td style="background-color: green; padding: 1px;padding-right:4px;border-right:2px solid wihte;border-color:white;text-align: right;border-style:solid;width:50%">NID Number </td>
                                    <td style="background-color: green; padding: 0px;padding-left:2px;text-align: left;border-style:solid;border-color:white;width:50%;border-left:2px solid white"> {{ $data->nid?$data->nid:'N/A'}}</td>
                                </tr>
                                @endif
                                <tr style="width:100%">
                                    <td style="border-right:2px solid wihte;background-color: green; padding: 1px;padding-right:4px;margin-right:1px;text-align: right;border-style:solid;border-color:white;width:50%">Passport No </td>
                                    <td style="background-color: green; padding: 1px;padding-left:2px;text-align: left;border-style:solid;width:50%;border-left:2px solid white;border-color:white;">{{$data->passport?$data->passport:'N/A'}}</td>
                                </tr>
                                 @if(!$data->nid && $data->birth_certificate)
                                    <tr style="width:100%">
                                        <td style="background-color: green; padding: 1px;padding-right:4px;border-right:2px solid wihte;border-color:white;text-align: right;border-style:solid;width:50%">Birth Reg. Cert. No</td>
                                        <td style="background-color: green; padding: 0px;padding-left:2px;text-align: left;border-style:solid;border-color:white;width:50%;border-left:2px solid white"> {{ $data->birth_certificate?$data->birth_certificate:'N/A'}}</td>
                                    </tr>
                                @endif
                                <tr style="width:100%">
                                    <td style="border-right:2px solid wihte;background-color: green; padding: 1px;padding-right:4px;margin-right:2px;text-align: right;border-style:solid;border-color:white;width:50%">Nationality </td>
                                    <td style="background-color: green; padding: 1px;padding-left:2px;text-align: left;border-style:solid;border-color:white;width:50%;border-left:2px solid white">{{$data->nationality}}</td>
                                </tr>
                                
                                 <tr style="width:100%">
                                    <td style="border-right:2px solid wihte;background-color: green; padding: 1px;padding-right:4px;margin-right:2px;text-align: right;border-style:solid;border-color:white;width:50%">Vaccine Name </td>
                                    <td style="background-color: green; padding: 1px;padding-left:2px;text-align: left;border-style:solid;border-color:white;width:50%;border-left:2px solid white">{{@$data->nameofdose1->v_name}}</td>
                                </tr>
                                
                                 <tr style="width:100%">
                                    <td style="border-right:2px solid wihte;background-color: green; padding: 1px;padding-right:4px;margin-right:2px;text-align: right;border-style:solid;border-color:white;width:50%">Total Doses </td>

                                    <td style="background-color: green; padding: 1px;padding-left:2px;text-align: left;border-style:solid;border-color:white;width:50%;border-left:2px solid white"> {{ $data->total_dose}}</td>
                                </tr>
                            </table>
                        </td>
                    </tr>


                    </tr>
                    </tbody>
                </table>
            </td>
            <td style="border:none;border-right:1px solid green;border-left:1px solid green"></td>
            <td style="width: 46%;border:none;padding:0;margine:0">
                <table style="width:100%">
                    <tbody>
                        
                        <tr>
                            <td style="border:none;height:0px"></td>
                        </tr>
                    <tr>
                        <td style="height:25px;border: none;border-top:1px solid green;padding:0;margin:0"></td>
                    </tr>
                    <tr>
                        <td style="text-align: center;border: none;padding:0;margin:0">

                            <di v>
                                <p style="font-size:15px">To verify this certificate please
                                    
                                </p>
                                <p style="font-size:15px">visit <span style="font-weight:bold;font-size:15px">www.surokkha.gov.bd/verify</span></p>
                                <p>or</p>
                                <h4 style="font-size:15px">scan the QR code.</h4>
                                   
                            </div>
                            <table style="margin-top:10px;margin-bottom:10px">
                                <tbody>
                                    <tr>
                                        <td style="padding:0;border:none;border-bottom:1px solid black;background:black;width:50px;"></td>
                                    </tr>
                                </tbody>
                            </table>
                        </td>
                    </tr>
                    
                    <tr>
                        <td style="border:none;margin-top:1rem;text-align:center"> <p style="font-size:15px;">
                                    For any further assistance, please
                                    <br>visit www.dghs.gov.bd or<br>
                                    e-mail: info@dghs.gov.bd
                                </p></td>
                    </tr>
                    <tr>
                        <td style="height:20px;border: none;border-bottom:1px solid green;padding:0;margin:0"></td>
                    </tr>
                    <tr>
                        <td style="text-align: center;border: none;padding-top: 1rem;">
                            <img style="margin:auto;width:17%;margin-bottom:5px" src="{{asset('logo')}}/3-logo.png">
                        </td>
                    </tr>
                    </tbody>
                </table>
            </td>
        </tr>
        </tbody>
    </table>


</div>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>

<script type="text/javascript">
    window.addEventListener('load',function(){
        var qrc = new QRCode(document.getElementById("qrcode"), "{{\request()->getSchemeAndHttpHost()}}/{{$data->url}}");

        var qrc2 = new QRCode(document.getElementById("qrcode2"), "{{\request()->getSchemeAndHttpHost()}}/{{$data->url}}");

    })
</script>
</body>
</html>