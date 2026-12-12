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
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Covid-19 Vaccination Certificate</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
</head>
<style>
    * {
        font-size: 13px;
        color: #1d1c1c;
    }

    @font-face {
        font-family: 'Roboto', sans-serif;
        font-style: normal;
        font-weight: normal;
        src: url(https://fonts.googleapis.com/css2?family=Roboto:wght@100;300;400;500;700&display=swap) format('truetype');
    }

    .page-1 {
        position: relative;
    }

    .left {
        /* border: 1px solid red; */
        position: absolute;
        left: 193px;
        z-index: 999;
        width: 148px;
        overflow: hidden;
    }


    .right {
        position: absolute;
        left: 508px;
        z-index: 999;
        width: 145px;
        overflow: hidden;
    }



    .page-1-bg {
        width: 100%;
        position: absolute;
        top: 0;
        left: 0;
        z-index: -999;
    }

    .qr-code img {
        position: absolute;
        top: 140px;
        left: 50%;
        z-index: 999;
        transform: translateX(-50%)
    }

    .col-one {

        height: 36px;
        top: 380px;
    }

    .col-two {

        height: 36px;
        top: 419px;
    }

    .col-three {

        height: 36px;
        top: 458px;
    }

    .col-four {

        height: 36px;
        top: 497px;
    }

    .name {

        height: 36px;
        top: 536px;
    }

    .dob {

        height: 36px;
        top: 574px;
    }

    .col-six {

        height: 36px;
        top: 613px;
    }

    .vaccine-center {
        height: 75px;
        top: 536px;
    }

    .other-dose {
        position: absolute;
        top: 696px;
        display: flex;
        left: 50%;
        transform: translateX(-50%);
        width: 186px;
        height: 14px;
        align-items: center;
    }

    .bg-white {
        position: absolute;
        top: 655px;
        width: 300px;
        height: 60px;
        left: 50%;
        transform: translateX(-50%);
        background: #fff;

        z-index: 999;
    }

    .dose {
        position: absolute;
        left: 0;
        top: 0;
        width: 30px;
        margin-left: 5px;
        margin-top: 3px;
    }

    .vaccine-name {
        position: absolute;
        left: 35px;
        top: 0;
        width: 97px;
        margin-left: 5px;
        margin-top: 3px;
    }

    .vaccine-date {
        position: absolute;
        right: 0;
        top: 0;
        width: 47px;
        margin-left: 5px;
        margin-top: 3px;
    }

    .page-2 {
        page-break-before: always;
    }

    /* page 2 start */
    .qr-code2 {
        position: relative;
    }

    #watermark {
        position: fixed;
        top: 0;
        left: 0;
        z-index: -1000;
    }

    #watermark2 {
        position: fixed;
    }

    .qr-code2 {
        position: absolute;
        top: 210px;
        left: 215px;
    }

    .certificte_no2 {
        position: absolute;
        top: 175px;
        left: 245px;
    }

    .name2 {
        position: absolute;
        top: 287px;
        left: 138px;
        width: 210px;
        text-align: center;
        height: 30px;
    }

    .v-align-center {
        position: absolute;
        top: 50%;
        transform:
            translateY(-50%);
        left: 5;
    }
</style>

<body>
    <div class="page-1">
        <div id="watermark">
            <img src="{{ public_path('assets/images/bg.png') }}" height="100%" width="100%" />
        </div>
        <div class="qr-code">
            <img src="data:image/png;base64, {{ base64_encode(QrCode::size(150)->generate($url)) }} ">
        </div>
        <div class="left col-one">
            <div class="v-align-center">{{ $information->certificate_no }}</div>
        </div>
        <div class="left col-two">
            <div class="v-align-center">{{ $information->nid ? $information->nid : 'N/A' }}</div>
        </div>
        <div class="left col-three">
            <div class="v-align-center">{{ $information->passport ? $information->passport : 'N/A' }}</div>
        </div>
        <div class="left col-four">
            <div class="v-align-center">{{ $information->nationality }}</div>
        </div>
        <div class="left name">
            <div class="v-align-center">{{ $information->name }}</div>
        </div>
        <div class="left dob">
            <div class="v-align-center">{{ $information->dob }}</div>
        </div>
        <div class="left col-six">
            <div class="v-align-center">{{ $information->gender }}</div>
        </div>
        <div class="right col-one">
            <div class="v-align-center">{{ $information->date_of_dose1 }}</div>
        </div>
        <div class="right col-two">
            <div class="v-align-center">{{ $v1 = get_dosename($information->name_of_dose1) }}</div>
        </div>
        <div class="right col-three">
            <div class="v-align-center">{{ $information->date_of_dose2 }}</div>
        </div>
        <div class="right col-four">
            <div class="v-align-center">{{ get_dosename($information->name_of_dose2) }}</div>
        </div>
        <div class="right vaccine-center">
            <div class="v-align-center">{{ $information->hospital_name }}</div>
        </div>
        <div class="right col-six">
            <div class="v-align-center">Directorate General of Health Services (DGHS)</div>
        </div>
        @if ($information->name_of_dose3 && $information->date_of_dose3)
            <div class="other-dose">
                <div class="dose" style="font-size: 9px; line-height:11px">
                    Dose-3
                </div>
                <div class="vaccine-name" style="font-size: 9px; line-height:11px">
                    {{ get_dosename($information->name_of_dose3) }}
                </div>
                <div class="vaccine-date" style="font-size: 9px; line-height:11px">
                    {{ $information->date_of_dose3 }}
                </div>
            </div>
        @else
            <div class="bg-white"></div>
        @endif
    </div>
    <div class="page-2">
        <div id="watermark2">
            <img src="{{ public_path('assets/images/page2.png') }}" height="100%" width="100%" />
        </div>
        <div class="qr-code2">
            <img src="data:image/png;base64, {{ base64_encode(QrCode::size(65)->generate($url)) }} ">
        </div>
        <div class="certificte_no2">
            <p>{{ $information->certificate_no }}</p>
        </div>
        <div class="name2" style="text-align: center" style="font-size: 11px; font-weight :200;">
            {{ $information->name }}
        </div>
        <div style="position: absolute;top:303px;left:242px; height:14px; width:100px;  overflow:hidden">
            <div
                style="position: absolute;top:50%;transform: translateY(-50%);left:3px;  color:#fff;font-size:11px ;display:flex;">
                {{ $information->nid ? $information->nid : 'N/A' }} </div>
        </div>
        <div style="position: absolute;top:318px;left:242px; height:14px; width:100px;">
            <div
                style="position: absolute;top:50%;transform: translateY(-50%);left:3px;  color:#eae6e6;font-size:11px ;display:flex;">
                {{ $information->passport ? $information->passport : 'N/A' }} </div>
        </div>
        <div style="position: absolute;top:333px;left:242px; height:14px; width:100px;">
            <div
                style="position: absolute;top:50%;transform: translateY(-50%);left:3px;  color:#eae6e6;font-size:11px ;display:flex;">
                {{ $information->nationality }} </div>
        </div>
        <div style="position: absolute;top:350px;left:242px; height:25px; width:100px; ">
            <div
                style="position: absolute;top:50%;transform: translateY(-50%);left:3px;  color:#eae6e6;font-size:11px ;display:flex;">
                {{ $v1 }} </div>
        </div>
        <div style="position: absolute;top:378px;left:242px; height:12px;">
            <div
                style="position: absolute;top:50%;transform: translateY(-50%);left:3px;  color:#eae6e6;font-size:11px ;display:flex;">
                {{ $information->total_dose }} </div>
        </div>
    </div>
</body>

</html>
