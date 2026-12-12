<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Information;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Crypt;

class PdfController extends Controller
{
    public function olddownload($id)
    {

        $information_id = $id ;
        $id = Crypt::decrypt($id);
        $information = Information::where('information.id', $id)
            ->leftjoin('hospitals', 'information.hospital_id', '=', 'hospitals.id')
            ->leftjoin('genders', 'information.gender_id', '=', 'genders.id')
            ->select('information.certificate_no', 'information.nid', 'information.passport', 'information.nationality', 'information.name', 'information.dob', 'genders.gender', 'information.name_of_dose1', 'information.name_of_dose2', 'information.name_of_dose3', 'information.date_of_dose1', 'information.date_of_dose2', 'information.date_of_dose3', 'hospitals.hospital_name', 'information.total_dose', 'information.birth_certificate', 'genders.gender')
            ->first();
        $url = route('verify_online', $information_id);
        // return  $pdf = Pdf::loadView('surokkha.pdf', compact(['information','url']));
        return view('surokkha.pdf', compact(['information', 'url']));
    }



    public function download($id){
        $information_id = $id ;
    
        $data = Information::where('id', $id)->first();
      
        // $url = route('verify_online', $information_id);

        // dd($url);
        $pdf=new \Mpdf\Mpdf(['mode' => 'utf-8','default_font'=>'solaimanlipi', 'format' =>[210,300]]);
        $html=\View::make('surokkha.pdf-generated')->with(['data'=>$data]);
        $html->render();

        $pdf->WriteHTML($html);


    //     $user=User::find(auth()->user()->id);
    //   if($user->credits<1){
    //         return back()->withSuccess('Your credit is zero, Please renew, !');
    //   }
    //     $total_c=$user->credits-1;

    //     $user->credits=$total_c;
    //     $user->save();
        
         $pdf->Output($data->name.'.pdf','D');
        return back()->withSuccess('Information downloaded successfully !');
    }


    // public function print($id)
    // {
    //     $pdf = $this->generate_pdf($id);
    //     $name = date('Y_m_d_h-i-s_A') . '.pdf';
    //     return $pdf->stream($name);
    // }
    // public function download($id)
    // {
    //     $pdf = $this->generate_pdf($id);
    //     $name = date('Y_m_d_h-i-s_A') . '.pdf';
    //     return $pdf->download($name);
    // }
}
