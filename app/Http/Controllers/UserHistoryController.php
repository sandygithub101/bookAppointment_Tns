<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\occasion;
use App\Models\template;
use App\Models\gift_card_template;
use App\Models\GiftCardTransaction;
use App\Models\appointment;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use Response;
use Session;

class UserHistoryController extends Controller
{
    public function get_gift_card_history(Request $request){ 
        $Gift_card_Details = gift_card_template::where('user_id', auth()->user()->id)->get(); 
        return view('user.previous-Gift-Card')->with(compact('Gift_card_Details'));
    } 

    public function get_transaction_history(Request $request){ 
        $transaction_history = GiftCardTransaction::where('user_id', auth()->user()->id)->get(); 
        return view('user.transaction-history')->with(compact('transaction_history'));
    } 

    public function Show_All_Gift_Card(Request $request)
    {  
        $all_Gift_card = gift_card_template::orderBy("id", "desc")->where('user_id', auth()->user()->id)->get(); 

        $count=sizeof($all_Gift_card);
        $template_image_img=[];

        for($i = 0 ; $i < $count ; $i++){
            $template_image = template::where('id', $all_Gift_card[$i]->template_id)->get('template_image'); 
            array_push($template_image_img, $template_image);
        }

        $card_payment_status=[];
        for($i = 0 ; $i < $count ; $i++){
            $card_payment = GiftCardTransaction::where('gift_card_number', $all_Gift_card[$i]->gift_card_number)->get('status'); 
            array_push($card_payment_status, $card_payment);
        }

        $all_data=[$all_Gift_card,$template_image_img,$card_payment_status];
       // dd($all_Gift_card);
        return Response::json($all_data);
    } 

    public function getUserAppointment(Request $request)
    {   
        $allAppointment = DB::table('appointments')->where('user_id', auth()->user()->id)
            ->join('categories', 'appointments.service_categorie', '=', 'categories.id')
            ->join('services', 'appointments.service', '=', 'services.id') 
            ->select('appointments.id', 'user_id', 'add_on_service','appointment_date', 'appointment_time', 'appointments.date', 'appointments.time','categories_name','service_name')
            ->get();
            // dd($allAppointment);
            $addonServicesArray = array();
            $allAppointmentDataArray = array();
            if(count($allAppointment) > 0){
                for($i = 0 ; $i < count($allAppointment) ; $i++){
                if(!empty($allAppointment[$i]->add_on_service)){
                    $addonServices = DB::table('addonservices')->whereIn('id', [$allAppointment[$i]->add_on_service])->get();
                    if(count($allAppointment) > 0){
                        for($j = 0 ; $j < count($addonServices) ; $j++){
                            array_push($addonServicesArray, $addonServices[$j]->addon_service_name);
                        }
                        $addonServiceData = implode(',', $addonServicesArray);
                    }else{
                        $addonServiceData = "";
                    }
                    $allAppointmentDataArray[] = array(
                        "id" => $allAppointment[$i]->id,
                        "user_id" => $allAppointment[$i]->user_id,
                        "add_on_service" => $addonServiceData,
                        "appointment_date" => $allAppointment[$i]->appointment_date,
                        "appointment_time" => $allAppointment[$i]->appointment_time,
                        "date" => $allAppointment[$i]->date,
                        "time" => $allAppointment[$i]->time,
                        "categories_name" => $allAppointment[$i]->categories_name,
                        "service_name" => $allAppointment[$i]->service_name,
                    );
                }
            }
            } 
        // $all_data=[$all_Gift_card,$template_image_img,$card_payment_status];
       // dd($allAppointmentDataArray);
        return Response::json($allAppointmentDataArray);
    } 

}
