<?php

namespace App\Http\Controllers;

namespace App\Http\Controllers;
    
    use Illuminate\Http\Request;
    use Illuminate\Support\Str;
    use App\Models\User;
    use App\Models\GiftCardTransaction;
    use App\Models\gift_card_template;
    use Session;
    use Illuminate\Support\Facades\Mail;
    use App\Models\template;
    use Illuminate\Support\Facades\DB; 
    use App\Mail\GiftCardPurchaseMail;
    use App\Mail\GiftCardPurchaseAdminMail;
    use Illuminate\Support\Facades\Redirect;
    use Response;

class CloverController extends Controller
{
    public function chargeOrder(Request $request) {
        $uuid = Str::uuid()->toString();
        $userDetail = User::where('id', auth()->user()->id)->first();
        $accesstoken = env('CLOVER_ACCESS_TOKEN');
            $ch = curl_init();// Initiate cURL
            $headr = array();
            $data = array();
            // dd($uuid);
            if(isset($request->payment_type) || !empty($request->payment_type) ){
                $payment_type = $request->payment_type; 
                if($payment_type == "appointment_details")
                {
                    if(isset($request->appointment_amount) && !empty($request->appointment_amount) ){
                        $data['amount'] =  ($request->appointment_amount * 100);//5000;
                    }
                    else{
                        $data['amount'] = session('service_total_amount');//5000;
                    }
                }
                else if($payment_type == "gift_card"){
                    $data['amount'] = session('gift_amount');//5000;                        
                }
            }
            else{
                $payment_type = "gift_card";
                $data['amount'] = session('gift_amount');//5000;
            }
            
            
            $headr[] = 'accept: application/json';
            $headr[] = 'Content-type: application/json';
            $headr[] = 'Authorization: Bearer '.$accesstoken;
            $headr[] = 'idempotency-key '.$uuid;
            
           // $data['amount'] = session('gift_amount');//5000;
            $data['currency'] = env('CLVOER_CURRENCY');
            $data['source'] = $request->cloverToken;
            //dd($data);
            $url = env('CLOVER_API_URL'); // Where you want to post data
            curl_setopt($ch, CURLOPT_HTTPHEADER,$headr);
            curl_setopt($ch, CURLOPT_URL,$url);
            curl_setopt($ch, CURLOPT_POST, true);  // Tell cURL you want to post something
            curl_setopt($ch, CURLOPT_POSTFIELDS,  json_encode($data)); // Define what you want to post
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true); // Return the output in string format
            $output = curl_exec ($ch); // Execute
            
            curl_close ($ch); // Close cURL handle
            
            
            //dd($request);
            // dd($request,$headr,$data,  $output); // Show output 
            $allTransactionData = json_decode($output);
            // dd($allTransactionData->error->code);
            if(isset($allTransactionData->error)){
                $errorMsg = $this->cloverErrorHandle($request,$allTransactionData); 
                return redirect::back()->withErrors(['msg' => $errorMsg]);
            }
            $dumpTran = base64_encode(serialize($allTransactionData));
            
            if($payment_type == "gift_card"){

                $message = "Thank you ".auth()->user()->name." for purchasing Gift from us. The gift card shall be shared with ".session('recipient_name')." very soon.";
                $resp=template::all()->where('id',session('template_id'))->first();
                // dd($resp);
                
                if(!empty(session('after_coupon_amt'))){
                    $mailAmount = session('after_coupon_amt');
                }else{
                    $mailAmount = session('gift_amount');
                }
                
                
                $mailData=array('user_id'=> auth()->user()->id, 
                    'template_id'=> session('template_id'),
                    'recipient_name'=> session('recipient_name'),
                    'recipient_email'=> session('user_email_address'),
                    'recipient_message'=> session('recipient_message'),
                    'gift_amount'=> $mailAmount,
                    'user_name'=>  session('user_name'),
                    'image_url' => "https://book-tns.tzisolutions.com/".$resp->template_image,
                    'gift_card_number' => session('gift_card_number'),
                    'clover_transaction_id' => $allTransactionData->id,
                    'clover_ref_num' => $allTransactionData->ref_num,
                    'clover_transaction_created' => $allTransactionData->created,
                    'sender_name' => auth()->user()->name,
                    'sender_email' => auth()->user()->email,
                );

                $giftCardNumberNew = env('GIFT_PREFIX').$this->get_gift_card_number_unique();
                $affected = DB::table('gift_card_templates')
                ->where('user_id', auth()->user()->id)
                ->where('gift_card_number', session('gift_card_number'))
                ->update(['gift_card_status' => 1,'gift_card_number' => $giftCardNumberNew]);
                session(['gift_card_number'=> $giftCardNumberNew]);

                $addTransaction= GiftCardTransaction::create(['user_id' => auth()->user()->id,'template_id' => session('template_id'),'clover_transaction_id' => $allTransactionData->id,'clover_ref_num' => $allTransactionData->ref_num,'clover_token_id' => $allTransactionData->source->id,'clover_transaction_dump' => $dumpTran,'clover_transaction_created' => $allTransactionData->created,'date' => date('y-m-d'),'time' => date('h-i-s a'),'gift_card_number'=>session('gift_card_number'),'status' => $allTransactionData->status
            ]);
                Mail::to(session('user_email_address'))->send(new GiftCardPurchaseMail($mailData));
                Mail::to(env('MAIL_ADMIN'))->send(new GiftCardPurchaseAdminMail($mailData));
                session()->forget('template_id');
                session()->forget('recipient_name');
                session()->forget('recipient_message');
                session()->forget('gift_amount');
                session()->forget('user_name');
                session()->forget('Send_via_email');
                session()->forget('user_email_address');
                session()->forget('date');
                session()->forget('print_upon_purchase');
                session()->forget('gift_card_number');
                session()->forget('after_coupon_amt');
            }
            else if($payment_type == "appointment_details"){
               $message = "Thank you ".auth()->user()->name." for booking appointment with us. We look forward to serving you.";
           }

           return redirect("user/dashboard")->withSuccess($message); 
       }


       public function chargeOrderWithCustomerId(Request $request) {
        $uuid = Str::uuid()->toString();
                // dd($uuid);
        $accesstoken = env('CLOVER_ACCESS_TOKEN');
                $ch = curl_init();// Initiate cURL
                $headr = array();
                $data = array();
                $headr[] = 'accept: application/json';
                $headr[] = 'Content-type: application/json';
                $headr[] = 'Authorization: Bearer '.$accesstoken;
                $headr[] = 'idempotency-key '.$uuid;
                
                $data['amount'] = session('gift_amount');//2000;
                $data['currency'] = env('CLVOER_CURRENCY');
                $data['source'] = $request->customerId;
                
                $url = env('CLOVER_API_URL'); // Where you want to post data
                curl_setopt($ch, CURLOPT_HTTPHEADER,$headr);
                curl_setopt($ch, CURLOPT_URL,$url);
                curl_setopt($ch, CURLOPT_POST, true);  // Tell cURL you want to post something
                curl_setopt($ch, CURLOPT_POSTFIELDS,  json_encode($data)); // Define what you want to post
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true); // Return the output in string format
                $output = curl_exec ($ch); // Execute
                
                curl_close ($ch); // Close cURL handle
                // dd($request,$headr,$data,  $output); // Show output
                $allTransactionData = json_decode($output);
                // dd($allTransactionData->source->id);
                if(isset($allTransactionData->error->code) && !empty($allTransactionData->error->code)){
                    $errorMsg = $this->cloverErrorHandle($request,$allTransactionData); 
                    return redirect::back()->withErrors(['msg' => $errorMsg]);
                }
                $giftCardNumberNew = env('GIFT_PREFIX').$this->get_gift_card_number_unique();

            $affected = DB::table('gift_card_templates')
            ->where('user_id', auth()->user()->id)
            ->where('gift_card_number', session('gift_card_number'))
            ->update(['gift_card_status' => 1,'gift_card_number' => $giftCardNumberNew]);

            session(['gift_card_number'=> $giftCardNumberNew]);
                $dumpTran = base64_encode(serialize($allTransactionData));
                if(isset($request->payment_type) || !empty($request->payment_type) ){
                    $payment_type = $request->payment_type;
                }
                else{
                    $payment_type = "gift_card";
                }
                
                if($payment_type == "gift_card"){



                    $addTransaction= GiftCardTransaction::create(['user_id' => auth()->user()->id,'template_id' => session('template_id'),'clover_transaction_id' => $allTransactionData->id,'clover_ref_num' => $allTransactionData->ref_num,'clover_token_id' => $allTransactionData->source->id,'clover_transaction_dump' => $dumpTran,'clover_transaction_created' => $allTransactionData->created,'date' => date('y-m-d'),'time' => date('h-i-s a'),'time' => date('h-i-s a'),'gift_card_number'=>session('gift_card_number'),'status' => $allTransactionData->status
                ]);
                    
                    $message = "Thank you ".auth()->user()->name." for purchasing Gift from us. <br> The gift card shall be shared with ".session('recipient_name')." very soon.";
                    $resp=template::all()->where('id',session('template_id'))->first();
                    if(!empty(session('after_coupon_amt'))){
                        $mailAmount = session('after_coupon_amt');
                    }else{
                        $mailAmount = session('gift_amount');
                    }
                    $mailData=array('user_id'=> auth()->user()->id, 
                        'template_id'=> session('template_id'),
                        'recipient_name'=> session('recipient_name'),
                        'recipient_email'=> session('user_email_address'),
                        'recipient_message'=> session('recipient_message'),
                        'gift_amount'=> $mailAmount,
                        'user_name'=>  session('user_name'),
                        'image_url' => "https://book-tns.tzisolutions.com/".$resp->template_image,
                        'gift_card_number' => session('gift_card_number'),
                        'clover_transaction_id' => $allTransactionData->id,
                        'clover_ref_num' => $allTransactionData->ref_num,
                        'clover_transaction_created' => $allTransactionData->created,
                        'sender_name' => auth()->user()->name,
                        'sender_email' => auth()->user()->email,
                    );
                    Mail::to(session('user_email_address'))->send(new GiftCardPurchaseMail($mailData));
                    Mail::to(env('MAIL_ADMIN'))->send(new GiftCardPurchaseAdminMail($mailData));
                    session()->forget('template_id');
                    session()->forget('recipient_name');
                    session()->forget('recipient_message');
                    session()->forget('gift_amount');
                    session()->forget('user_name');
                    session()->forget('Send_via_email');
                    session()->forget('user_email_address');
                    session()->forget('date');
                    session()->forget('print_upon_purchase');
                    session()->forget('gift_card_number');
                    session()->forget('after_coupon_amt');
                    
                }
                else if($payment_type == "appointment_details"){

                }
                
                return redirect("user/dashboard")->withSuccess($message);
            }
            
            public function createCustomerId(Request $request){
                // dd($request->token);
                $user_id = auth()->user()->id;
                $userDetail = User::where('id', auth()->user()->id)->first();
                // dd($userDetail->email);
                $accesstoken =  env('CLOVER_ACCESS_TOKEN');
                $ch = curl_init();// Initiate cURL
                $headr = array();
                $data = array();
                $headr[] = 'accept: application/json';
                $headr[] = 'Content-type: application/json';
                $headr[] = 'Authorization: Bearer '.$accesstoken;
                
                $data['email'] = $userDetail->email;
                $data['firstName'] = $userDetail->name;
                $data['lastName'] = $userDetail->lastName;
                $data['source'] = $request->token;
                $data['shipping'] = array(
                    "address" => array(
                        "city" =>$userDetail->city,
                        "country" =>$userDetail->country,
                        "line1" =>$userDetail->address,
                        "postal_code" =>$userDetail->postal_code,
                        "state" =>$userDetail->state,
                    ),
                );
                // dd(json_encode($data));
                $url = env('CLOVER_SAVE_CARD_URL'); // Where you want to post data
                curl_setopt($ch, CURLOPT_HTTPHEADER,$headr);
                curl_setopt($ch, CURLOPT_URL,$url);
                curl_setopt($ch, CURLOPT_POST, true);  // Tell cURL you want to post something
                curl_setopt($ch, CURLOPT_POSTFIELDS,  json_encode($data)); // Define what you want to post
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true); // Return the output in string format
                $output = curl_exec ($ch); // Execute
                
                curl_close ($ch); // Close cURL handle
                
                // dd($request,$headr,$data,  $output); // Show output 
                $customerData = json_decode($output); 
                if(isset($customerData->error->code) && !empty($customerData->error->code)){ 
                    $errorMsg = $this->cloverErrorHandle($request,$customerData); 
                    return redirect::back()->withErrors(['msg' => $errorMsg]);
                }
                $customer_id = $customerData->id;
                // dd($customer_id);
                $this->saveCard($user_id,$request->token,$customer_id);
                $userDetail->update(['customer_id' => $customer_id]);
                return $customer_id;
            }
            
            
            
            
            public function saveCard($user_id, $token, $customer_id){
                // dd($request->token);
                $userDetail = User::where('id', auth()->user()->id)->first();
                // dd($userDetail->email);
                
                $accesstoken =  env('CLOVER_ACCESS_TOKEN');
                $ch = curl_init();// Initiate cURL
                $headr = array();
                $data = array();
                $headr[] = 'accept: application/json';
                $headr[] = 'Content-type: application/json';
                $headr[] = 'Authorization: Bearer '.$accesstoken;
                
                $data['email'] = $userDetail->email;
                $data['source'] = $token;
                // dd(json_encode($data));
                $url = env('CLOVER_SAVE_CARD_URL').$customer_id; // Where you want to post data
                curl_setopt($ch, CURLOPT_HTTPHEADER,$headr);
                curl_setopt($ch, CURLOPT_URL,$url);
                curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "PUT");
                // curl_setopt($ch, CURLOPT_POST, true);  // Tell cURL you want to post something
                curl_setopt($ch, CURLOPT_POSTFIELDS,  json_encode($data)); // Define what you want to post
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true); // Return the output in string format
                $output = curl_exec ($ch); // Execute
                
                curl_close ($ch); // Close cURL handle
                // dd($headr,$data,  $output);
            }
            
            public function cloverErrorHandle($request, $curl_decoded_output){
           // dd($request);
                $dumpTran = base64_encode(serialize($curl_decoded_output));
                $customerData = $curl_decoded_output;
                if(isset($request->payment_type) && !empty($request->payment_type) ){
                    $payment_type = $request->payment_type;
                }
                else{
                    $payment_type = "gift_card";
                }
                
                if($payment_type == "gift_card"){

                    $addTransaction= GiftCardTransaction::create(['user_id' => auth()->user()->id,'template_id' => session('template_id'),'clover_transaction_id' => "",'clover_ref_num' => "",'clover_token_id' => "",'clover_transaction_dump' => $dumpTran,'clover_transaction_created' => "",'date' => date('y-m-d'),'time' => date('h-i-s a'),'gift_card_number'=>session('gift_card_number'),'status' => $customerData->error->code
                ]);
                }
                else if($payment_type == "appointment_details"){

                }
                if($customerData->error->code == 'amount_too_large'){
                    $msg = 'Enterd amount is too large. Please rectify it.';
                }else if($customerData->error->code == 'card_declined'){
                    $msg = 'Your card has been declined. Please enter a different card and retry the purchase'; 
                }else if($customerData->error->code == 'card_on_file_missing'){
                    $msg = 'Direct the customer to enter their card information and update the customers record with the new source. Then, retry the original charge request.';
                }else if($customerData->error->code == 'charge_already_captured'){
                    $msg = 'Your payment has accepted. Do not retry the request.';
                }else if($customerData->error->code == 'charge_already_refunded'){
                    $msg = 'The charge provided has already been refunded. Do not retry the request.';
                }else if($customerData->error->code == 'email_invalid'){
                    $msg = 'The email provided is not valid. enter a new email address';
                }else if($customerData->error->code == 'expired_card'){
                    $msg = 'The expiration date (the combination of card.exp_month and card.exp_year) provided is in the past';
                }else if($customerData->error->code == 'incorrect_cvc'){
                    $msg = 'The card.cvv provided is not a three- or four-digit value';
                }else if($customerData->error->code == 'incorrect_number'){
                    $msg = 'The value provided in card.number is not valid';
                }else if($customerData->error->code == 'invalid_card_type'){
                    $msg = 'The card.brand provided is not a recognized value';
                }else if($customerData->error->code == 'invalid_charge_amount'){
                    $msg = 'The amount provided exceeds the amount allowed by Clover';
                }else if($customerData->error->code == 'invalid_request'){
                    $msg = 'The value provided in card.number is not a valid raw or encrypted PAN';
                }else if($customerData->error->code == 'invalid_tip_amount'){
                    $msg = 'The tip_amount provided is not a valid amount';
                }else if($customerData->error->code == 'invalid_tax_amount'){
                    $msg = 'The tax_amount provided is not a valid amount';
                }else if($customerData->error->code == 'missing'){
                    $msg = 'The token request failed upstream and the upstream message could not be processed';
                }else if($customerData->error->code == 'order_already_paid'){
                    $msg = 'The order identified by the ID in the request URL has already been paid';
                }else if($customerData->error->code == 'processing_error'){
                    $msg = 'A generic error indicating that the request could not be processed as submitted';
                }else if($customerData->error->code == 'rate_limit'){
                    $msg = 'Your application has made too many requests and additional requests will not be processed until the rate limit expires';
                }else if($customerData->error->code == 'resource_missing'){
                    $msg = 'The data item (charge, order, or refund) provided in the request does not exist';
                }else if($customerData->error->code == "token_already_used"){
                    $msg = 'The source value is not a multipay token and was already used for a different payment'; 
                } 
                return $msg;
            }
            
            public function get_gift_card_number_unique(){

            //$gift_card_number = gift_card_template::orderBy('id', 'desc')->take(1)->get('gift_card_number');
                $gift_card_number = GiftCardTransaction::where('status','succeeded')->orderBy('id', 'desc')->take(1)->first('gift_card_number');
            //dd( );
                $temp_gc = explode("-",$gift_card_number['gift_card_number']);
                $gc_number_unique = ($temp_gc[sizeof($temp_gc)-1] + 1);
                return $gc_number_unique;
            //return $gift_card_number;
            //return Response::json($gift_card_number);
            }

        }                                                                                            