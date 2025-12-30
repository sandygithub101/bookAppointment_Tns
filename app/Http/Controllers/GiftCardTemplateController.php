<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\occasion;
use App\Models\template;
use App\Models\gift_card_template;
use App\Models\GiftCardTransaction;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use Response;
use Session;

class GiftCardTemplateController extends Controller
{


    public function create_gift_card(Request $request)
    {
        $form_occasion_id         =$request->form_occasion_id;
        $form_template_id         =$request->form_template_id;
        $form_recipient_name      =$request->form_recipient_name;
        $form_recipient_massage   =$request->form_recipient_massage;
        $form_gift_amount         =$request->form_gift_amount;
        $after_coupon_amt         =$request->after_coupon_amt;
        $form_payer_name          =$request->form_payer_name;
        $form_send_via_email      =strtolower($request->form_send_via_email);
        $form_payer_email         =strtolower($request->form_payer_email);
        $form_date                =$request->form_date;
        $form_print_upon_purchase =$request->form_print_upon_purchase;
        $form_gift_card_couppon =  env('GIFT_PREFIX')."temp-".$request->form_gift_card_couppon;

        session(['occasion_id'=> $form_occasion_id,
            'template_id'=> $form_template_id,
            'recipient_name'=> $form_recipient_name,
            'recipient_message'=> $form_recipient_massage,
            'gift_amount'=> $form_gift_amount,
            'after_coupon_amt'=> $after_coupon_amt,
            'user_name'=> $form_payer_name,
            'phone_number'=> $form_payer_name,
            'Send_via_email'=> $form_send_via_email,
            'user_email_address'=> $form_payer_email,
            'date'=> $form_date,
            'print_upon_purchase'=> $form_print_upon_purchase,
            'gift_card_number'=> $form_gift_card_couppon
        ]);

        if(Auth::check()){
            if(!empty($after_coupon_amt)){
                $toBeaddedAmt = $after_coupon_amt;
            }else{
                $toBeaddedAmt = $form_gift_amount;
            }
            $data=array('user_id'=> auth()->user()->id,
                'occasion_id'=> $form_occasion_id,
                'template_id'=> $form_template_id,
                'recipient_name'=> $form_recipient_name,
                'recipient_message'=> $form_recipient_massage,
                'gift_amount'=> $toBeaddedAmt, 
                'user_name'=> $form_payer_name,
                'Send_via_email'=> $form_send_via_email,
                'user_email_address'=> $form_payer_email,
                'date'=> $form_date,
                'print_upon_purchase'=> $form_print_upon_purchase,
                'gift_card_number'=> $form_gift_card_couppon
            ); 


                //dd($affected);
            session(['phone_number'=>  auth()->user()->phone_number]);

            if(!empty(auth()->user()->address)){
                $templateDataInsert = gift_card_template::insert($data);
                // session(['inserted_template_id'=>  $templateDataInsert->id]);
                   /* $affected = DB::table('gift_card_templates')
                    ->where('user_id', auth()->user()->id)
                    ->where('gift_card_number', session('gift_card_number'))
                    ->update(['gift_card_status' => 1]);
                    */
                    return redirect('user/payment');
                }else{
                    return redirect('user/update')->with('warning', 'Please add your address details for payment');
                }
            }
            return redirect('user/registration')->with('warning', 'Please register or if you are already registered with us then login for payment.');
        }
        
        public function get_template(Request $request){
            if(isset($request->occasion_id) && !empty($request->occasion_id)){
                $resp=template::where('occasion_id',$request->occasion_id)->get();
            }else{
                $resp=template::all();
            }
            $count=sizeof($resp);
            $slider='';
            for($i = 0; $i < $count ; $i++){
                $slider.='<div class="item mx-1">';
                $slider.='<div class="card rounded-0 h-100">';
                $slider.='<div class="card-title w-100">';
                $slider.='<h6 class="m-0 d-block text-center text-black">'.$resp[$i]->template_name.'</h6>';
                $slider.='</div>';
                $slider.='<div class="item-image w-100 h-100">';
                $slider.='<img class="w-100 h-100 d-block template_img" data-template_id="'.$resp[$i]->id.'" src=https://book-tns.tzisolutions.com/'.$resp[$i]->template_image.'>';  
                $slider.='</div>';
                $slider.='</div>';
                $slider.='</div>';
            }
            return Response::json($slider);
            
        }
        
        
        public function get_gift_card_number(Request $request){

            //$gift_card_number = gift_card_template::orderBy('id', 'desc')->take(1)->get('gift_card_number');
            $gift_card_number = GiftCardTransaction::where('status','succeeded')->orderBy('id', 'desc')->take(1)->get('gift_card_number');
            return Response::json($gift_card_number);
            
        }


        public function giftCardAllDetails(Request $request)
        {
            $giftCardData = gift_card_template::where('gift_card_number' , $request->gift_card_number)->first();
            $GiftCardTransaction = GiftCardTransaction::where('gift_card_number',$request->gift_card_number)->first();

            $allGiftCardDetail = array( 
             "recipient_name" => $giftCardData->recipient_name, 
             "sender_name" => $giftCardData->user_name, 
             "gift_amount" => $giftCardData->gift_amount, 
             "gift_card_number" => $giftCardData->gift_card_number, 
             "transaction_status" => $GiftCardTransaction->status, 
             "created_at" => $GiftCardTransaction->created_at, 
             "transaction_amount" => $GiftCardTransaction->transaction_amount, 
             "purchase_time" => $GiftCardTransaction->time, 
         ); 
            return Response::json($allGiftCardDetail);
        }

        public function prevGiftCardList(Request $request)
        {
            $prevGiftCard = DB::table('gift_card_transactions as gc')
            ->join('users as user_tb', function($q){
                $q->on('gc.user_id', '=', 'user_tb.id');
                 // ->on('gc.status', '=', 'succeeded'); //second join condition
            }) 
            ->select('gc.id','gc.user_id as Buyer_System_Id', 'user_tb.name as GC_Buyer_Name','user_tb.email as GC_Buyer_Email','gc.date as Purchase_Date','gc.time as Purchase_Time','gc.transaction_amount', 'gc.gift_card_number' ,'gc.clover_ref_num', 'gc.clover_token_id', 'gc.clover_transaction_id', 'gc.clover_transaction_created')
            ->where('gc.status', '=','succeeded')
            ->where('gc.gift_card_number', '!=','');
            // ->get();
            // dd($all_update);
            // $prevGiftCard = DB::table('gift_card_templates')->select('id','recipient_name', 'user_name', 'template_id');

            $data_array = array();
            $data_array_result= array();
            $data_array_result['draw'] = intval($request->draw);

            // $prevGiftCard->where('id', '>', '0');

            $count = $prevGiftCard->count();
            if($count > 0 )
            { 
                $recordsTotal = $count;
                $data_array_result['recordsTotal'] = $recordsTotal;
            }
            $start = 0;
            $limit = 20;  
            $search = 0;
            if(empty($request->applyFilters) )
            {
                if(!empty($request->columns[0]['search']['value']) )
                {
                    $keyword = $request->columns[0]['search']['value'];
                    $prevGiftCard->where('id', 'LIKE', '%'.$keyword.'%');
                }

                if(!empty($request->columns[1]['search']['value']) )
                {
                    $keyword = $request->columns[1]['search']['value'];
                    $prevGiftCard->where('evcs_id', 'LIKE', '%'.$keyword.'%');
                }

                if(!empty($request->columns[2]['search']['value']) )
                {
                    $stateArray = array();
                    $locationArray = array();
                    $keyword = $request->columns[2]['search']['value'];
                    $stateSearch = DB::table('state_masters')->where('state_name','LIKE','%'.$keyword.'%')->get();
                    $sizeOfState = sizeof($stateSearch);
                    for ($x = 0; $x < $sizeOfState; $x++) {
                        array_push($stateArray, $stateSearch[$x]->id);
                    }
                    $locationSearch = DB::table('locations')->whereIn('addressline2',$stateArray)->get();
                    $sizeOfLocation = sizeof($locationSearch);
                    for ($x = 0; $x < $sizeOfLocation; $x++) {
                        array_push($locationArray, $locationSearch[$x]->id);
                    }
                    $prevGiftCard->whereIn('location_id', $locationArray); 
                } 

                if(!empty($request->columns[3]['search']['value']) )
                {
                    $cityArray = array();
                    $locationArray = array();
                    $keyword = $request->columns[3]['search']['value'];
                    $citySearch = DB::table('city_masters')->where('name','LIKE','%'.$keyword.'%')->get();
                    $sizeOfCity = sizeof($citySearch);
                    //dd($sizeOfCity);
                    for ($x = 0; $x < $sizeOfCity; $x++) {
                        array_push($cityArray, $citySearch[$x]->id);
                    }
                    $locationSearch = DB::table('locations')->whereIn('city',$cityArray)->get();
                    $sizeOfLocation = sizeof($locationSearch);
                    for ($x = 0; $x < $sizeOfLocation; $x++) {
                        array_push($locationArray, $locationSearch[$x]->id);
                    }
                    $prevGiftCard->whereIn('location_id', $locationArray); 
                }


                if(!empty($request->columns[4]['search']['value']) )
                {
                    $keyword = $request->columns[4]['search']['value'];
                    $prevGiftCard->where('evcs_device_pricing', 'LIKE', '%'.$keyword.'%');
                }

                if(!empty($request->columns[5]['search']['value']) )
                {
                    $stateArray = array();
                    $keyword = $request->columns[5]['search']['value'];
                    $stateSearch = DB::table('state_masters')->where('state_name','LIKE','%'.$keyword.'%')->get();
                    $sizeOfState = sizeof($stateSearch);
                    for ($x = 0; $x < $sizeOfState; $x++) {
                        array_push($stateArray, $stateSearch[$x]->id);
                    }
                    $prevGiftCard->whereIn('addressline2', $stateArray); 
                }

                if(!empty($request->columns[4]['search']['value']) )
                {
                    $keyword = $request->columns[4]['search']['value'];
                    $prevGiftCard->where('current_active_status_evcs', 'LIKE', '%'.$keyword.'%');
                }
                $search = 1;
            }
            else{
                if(!empty($request->applyFilters))
                {

                    if(!empty($_POST['buyers_email']))
                    {
                    $buyersEmailArray = array();
                    $keyword = $_POST['buyers_email'];
                    $buyersEmail = DB::table('users')->where('email','=',$keyword)->get();
                    // dd($buyersEmail);
                    $prevGiftCard->where('gc.user_id', '=', $buyersEmail[0]->id);
                    }

                    if(!empty($_POST['gift_card_number']))
                    {
                        $keyword = $_POST['gift_card_number'];
                        $prevGiftCard->where('gc.gift_card_number', '=', $keyword);
                    }

                }
                $search = 1;
            }

            if(isset($request->order[0]['column']) && isset($request->order[0]['column']) && !empty($request->order[0]['column']) && !empty($request->order[0]['column']) )
            {
                $colId = $request->order[0]['column'];
                $orderState = $request->order[0]['dir'];
                if($orderState == 'desc' || $orderState == 'asc' )
                {
                    if($colId == 1){
                        $columnName = 'id';
                    }
                    else if($colId == 2)
                    {
                        $columnName = 'evcs_name';
                    }
                    else if($colId == 3)
                    {
                        $columnName = 'state';
                    }
                    else if($colId == 4)
                    {
                        $columnName = 'city';
                    }else if($colId == 5)
                    {
                        $columnName = 'evcs_device_pricing';
                    }
                    else if($colId == 6)
                    {
                        $columnName = 'current_active_status_evcs';
                    }
                    else{

                    }

                    $orderBy = $columnName." ".$orderState." , " ; 
                } 
            }
            else{
                $orderBy = '';
            }
            $prevGiftCard->orderBy('id', 'desc');
            $count2 = $prevGiftCard->count();
            if(!empty($search))
            {
                if($count2 > 0 )
                {
                    $recordsFiltered = $count2;
                    $data_array_result['recordsFiltered'] = $recordsFiltered;
                }
            }
            else{
                $data_array_result['recordsFiltered'] = $recordsTotal;
            }

            if(isset($request->start)  )
            {
                $start = $request->start;  
                $prev_gift_card_result = $prevGiftCard
                ->offset($start)
                ->limit($limit)
                ->get();
            }
            if($prev_gift_card_result->count() > 0 )
            {
                $tempSecond =array(); 
                foreach($prev_gift_card_result as $dataTemp)
                { 
                    //dd($dataTemp->connector_type, $con_type[0]->connector_type);
                    $gcTemplateId = DB::table('gift_card_templates')->where('gift_card_number','=',$dataTemp->gift_card_number)->first();
                    if(!empty($gcTemplateId->template_id)){
                        $templateName = DB::table('templates')->where('id', $gcTemplateId->template_id)->first();
                        $templateNameTemp=$templateName->template_name;
                    }else{
                        $templateNameTemp="N/a";
                    }
                    $temp =array();
                    array_push($temp, $dataTemp->gift_card_number); 
                    array_push($temp, $dataTemp->GC_Buyer_Name); 
                    array_push($temp, $dataTemp->GC_Buyer_Email); 
                    array_push($temp, $templateNameTemp); 
                    array_push($data_array, $temp); 
                }
            }

            $data_array_result['data'] = $data_array;
            return Response::json($data_array_result);

        } 
    }