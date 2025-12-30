<?php
    
    namespace App\Http\Controllers;
    
    use Illuminate\Http\Request;
    use App\Models\addonservice;
    use App\Models\appointment;
    use App\Models\MasterAppointment;
    use App\Models\categorie;
    use App\Models\Service;
    use App\Models\mapping;
    use Response;
    
    class AppointmentController extends Controller
    {
        public function appointmentBook() { 
            $serviceCat = categorie::orderby('id','desc')->select('*')->get(); 
            return view('user.book-appointment')->with(compact('serviceCat')); 
        }
        
        public function addAppointment(Request $request){
           
            $master_appointment = MasterAppointment::create([
            'user_id' => auth()->user()->id,
            'amount' => session('service_total_amount'),
            'date' => date('y-m-d'),
            'time' => date('h-i-s a')
            ]);
            $master_appointment_id = $master_appointment->id;
            /*
                $request->validate([
                //'service_categorie'=> 'required',
                'services'         => 'required',
                'appointment_date' => 'required',
                'appointment_time' => 'required',
                ]);
             */
            $data = $request->all();
            //dd(session('service_total_amount'));
            // dd($data['service_categorie'][0]);
             // dd( $data); 
            $data['services_data'] = explode(",",$data['services_data']);
            $size = count($data['services_data']);
            
            for ($i = 0; $i < $size; $i++)
            {
                if(isset($data['add_on_service_'.$i])){
                    $addOnServicedata = implode(',', $data['add_on_service_'.$i]);
                    }
                else{
                    $addOnServicedata = "";
                } 
                $addService = appointment::create([
                'user_id' => auth()->user()->id,
                'master_appointment_id' => $master_appointment_id,
                'service_categorie' => "",//$data['service_categorie'][$i],
                'service' => $data['services_data'][$i],
                'add_on_service' => $addOnServicedata,
                'appointment_date' => $data['appointment_date'][0],
                'appointment_time' => $data['appointment_time'][0],
                'date' 
                => date('y-m-d'),
                'time' => date('h-i-s a')
                ]);
            }
            // $check = $this->create($data);
            return redirect("user/payment-appointment")->withSuccess('You appointment information is saved. Please make payment to confirm the payment');
        }
        
        // public function create(array $data) { 
        //     return appointment::create([
        //         'user_id' => auth()->user()->id,
        //         'service_categorie' => $data['service_categorie'],
        //         'service' => $data['services'],
        //         'appointment_date' => $data['appointment_date'],
        //         'appointment_time' => $data['appointment_time'],
        //         'date' => date('y-m-d'),
        //         'time' => date('h-i-s a')
        //     ]);
        // } 
        
        public function Get_all_appointments(Request $request){
            
            $appointment=appointment::all();
            
            $count=sizeof($appointment);
            $categories_name=[];
            for ($i=0; $i < $count; $i++) { 
                $categories=categorie::where('id',$appointment[$i]->service_categorie)->get('categories_name'); 
                if(count($categories) > 0){
                    array_push($categories_name,$categories[0]);
                }else{
                    array_push($categories_name,"N/a");
                }
            }

            $service_name=[];
            for ($i=0; $i < $count; $i++) { 
                $service=Service::where('id',$appointment[$i]->service)->get('service_name');
                if(count($service) > 0){
                array_push($service_name,$service[0]);
            }else{
                    array_push($service_name,"N/a");
                }
            }
            
            $addon_service_name=[];
            for ($i=0; $i < $count; $i++) { 
                if(!empty($appointment[$i]->add_on_service) AND $appointment[$i]->add_on_service!=null){
                    $addon_service_name1=[];
                    $addon_service_id = explode(',', $appointment[$i]->add_on_service);
                    $addon_count =sizeof($addon_service_id);
                    
                    for($j=0; $j < $addon_count; $j++){
                        $addon_service=addonservice::where('id',$addon_service_id[$j])->get('addon_service_name');
                         if(count($addon_service) > 0){
                        array_push($addon_service_name1,$addon_service[0]->addon_service_name);
                    }else{
                    array_push($addon_service_name1,"N/a");
                }
                    }
                    array_push($addon_service_name,$addon_service_name1);
                    }else{
                    array_push($addon_service_name,['N/A']);
                }
            }
            
            $addon_name=[];
            $testcount=sizeof($addon_service_name);
            for($i = 0; $i < $testcount; $i++){
                $total_addon_service=implode(',',$addon_service_name[$i]);
                array_push($addon_name,$total_addon_service);
            }
            
            $allData=[$appointment,$categories_name,$service_name,$addon_name];
            return Response::json($allData);
        }
        
        public function appointment_edit_details(Request $request){
            $data= appointment::where('id', $request->id)->get();
            // dd($data);
            $service_id=$data[0]->service;
            $addon_service_id=explode(',',$data[0]->add_on_service);
            
            $service_list='';
            
            $service=Service::all();
            $total_service=sizeof($service);
            
            for($i = 0; $i < $total_service; $i++){
                if($service[$i]->id==$service_id){
                    $selected="selected";
                    }else{
                    $selected="";
                }
                $service_list.="<option value='".$service[$i]->id."'  ".$selected.">".$service[$i]->service_name."</option>";
            }
            $addonservice_list='';
            $addonservice=addonservice::all();
            $total_addonservice=sizeof($addonservice);
            
            for($i = 0; $i < $total_addonservice; $i++){
                
                if(in_array($addonservice[$i]->id, $addon_service_id)){
                    $selected="selected";
                    }else{
                    $selected="";
                }
                $addonservice_list.='<option value="'.$addonservice[$i]->id.'" '.$selected.'>'.$addonservice[$i]->addon_service_name.'</option>';
            }
            $all_data=[$service_list,$addonservice_list,$data];
            // dd($all_data);
            return Response($all_data);
        }
        
        public function appointmentBook_old() { 
            $serviceCat = categorie::orderby('id','desc')->select('*')->get(); 
            return view('user.old-book-appointment')->with(compact('serviceCat')); 
        }
        
        public function totalApointmentAmount(Request $request) { 
            // dd($request->addon_service_form);
            $service_categorie = explode(',', $request->service_categorie_form);
            $service = explode(',', $request->service_form);
            
            if(isset($request->addon_service_form) && !empty($request->addon_service_form)){
                $addon_service = explode(',', $request->addon_service_form);
            }
            else{
                $addon_service = '';
            }
            // dd($addon_service);
            session()->forget('service_total_amount');
            $serviceAmtArray = array();
            $addonServiceAmtArray = array();
            $size = count($service);
            for ($i = 0; $i < $size; $i++)
            {
                $varAddon = 'add_on_service_'.$i;
                $service_amount = Service::where('id',$service[$i])->select('service_amount')->get();
                array_push($serviceAmtArray, $service_amount[0]->service_amount); 
            }
            
            if($addon_service != ''){
                $sizeAddon = count($addon_service);
                for ($a = 0; $a < $sizeAddon; $a++)
                { 
                    // dd($request->$varAddon[$a]);
                    $addon_service_amount = addonservice::where('id',$addon_service[$a])->select('addon_service_amount')->get();
                    array_push($addonServiceAmtArray, $addon_service_amount[0]->addon_service_amount);
                }
            } 
            $serviceTotalAmt = array_sum($serviceAmtArray);
            $addonServiceTotalAmt = array_sum($addonServiceAmtArray);
            $tatalServiceAmt = $serviceTotalAmt + $addonServiceTotalAmt; 
            session(['service_total_amount'=> $tatalServiceAmt
            ]);
            // dd(session('service_total_amount'));
            return Response::json($tatalServiceAmt);
        }
        
    }
