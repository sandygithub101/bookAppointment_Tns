<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\addonservice;
use App\Models\Service;
use App\Models\gift_card_template;
use App\Models\GiftCardTransaction;
use Hash;
use Session;
use Response;

class ClientController extends Controller
{
 public function allClientList(Request $request)
 {
    $services = DB::table('users')->select('id','name', 'email');

    $data_array = array();
    $data_array_result= array();
    $data_array_result['draw'] = intval($request->draw);

    $services->where('id', '>', '0');

    $count = $services->count();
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
            $services->where('id', 'LIKE', '%'.$keyword.'%');
        }

        if(!empty($request->columns[1]['search']['value']) )
        {
            $keyword = $request->columns[1]['search']['value'];
            $services->where('evcs_id', 'LIKE', '%'.$keyword.'%');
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
            $services->whereIn('location_id', $locationArray); 
        } 

        if(!empty($request->columns[3]['search']['value']) )
        {
            $cityArray = array();
            $locationArray = array();
            $keyword = $request->columns[3]['search']['value'];
            $citySearch = DB::table('city_masters')->where('name','LIKE','%'.$keyword.'%')->get();
            $sizeOfCity = sizeof($citySearch);

            for ($x = 0; $x < $sizeOfCity; $x++) {
                array_push($cityArray, $citySearch[$x]->id);
            }
            $locationSearch = DB::table('locations')->whereIn('city',$cityArray)->get();
            $sizeOfLocation = sizeof($locationSearch);
            for ($x = 0; $x < $sizeOfLocation; $x++) {
                array_push($locationArray, $locationSearch[$x]->id);
            }
            $services->whereIn('location_id', $locationArray); 
        }


        if(!empty($request->columns[4]['search']['value']) )
        {
            $keyword = $request->columns[4]['search']['value'];
            $services->where('evcs_device_pricing', 'LIKE', '%'.$keyword.'%');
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
            $services->whereIn('addressline2', $stateArray); 
        }

        if(!empty($request->columns[4]['search']['value']) )
        {
            $keyword = $request->columns[4]['search']['value'];
            $services->where('current_active_status_evcs', 'LIKE', '%'.$keyword.'%');
        }
        $search = 1;
    }
    else{
        if(!empty($request->applyFilters))
        {

            if(!empty($_POST['service_name']))
            {
                $keyword = $_POST['categories_name'];
                $services->where('service_name', 'LIKE', '%'.$keyword.'%');
            }

            if(!empty($_POST['service_amount']))
            {
                $keyword = $_POST['service_amount'];
                $services->where('service_amount', '=', $keyword);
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
    $services->orderBy('id', 'desc');
    $count2 = $services->count();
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
        $services_result = $services
        ->offset($start)
        ->limit($limit)
        ->get();
    }
    if($services_result->count() > 0 )
    {
        $tempSecond =array(); 
        foreach($services_result as $dataTemp)
        { 
            $temp =array();
            array_push($temp, $dataTemp->id); 
            array_push($temp, $dataTemp->name); 
            array_push($temp, $dataTemp->email); 
            array_push($data_array, $temp); 
        }
    }

    $data_array_result['data'] = $data_array;
    return Response::json($data_array_result);

} 

public function view_single_Client(Request $request)
{ 
    $Gift_card_Details = gift_card_template::orderBy("id", "desc")->where('user_id', $request->service_id)->take(6)->get(); 
    $User_Details = User::where('id', $request->service_id)->first(); 
    return view('user-detail')->with(compact('User_Details','Gift_card_Details'));
} 

public function update_user_details(Request $request)
{  
 $request->validate(
    [
        'id'          =>'required',
        'name'        =>'required',
        'email'       =>'required',
        'address'     =>'required',
        'city'        =>'required',
        'state'       =>'required',
        'postal_code' =>'required',
    ]
);

 $name        = $request->name;
 $email       = $request->email;
 $address     = $request->address;
 $city        = $request->city;
 $state       = $request->state;
 $postal_code = $request->postal_code;


 $UserUpdate = DB::table('users')->where('id', $request->id)
 ->update(['name'=> $name,'email'=> $email,'address'=>$address,'city'=>$city,'state'=>$state,'postal_code'=>$postal_code]); 
// dd($UserUpdate);
 if($UserUpdate){
    $User_Details = User::where('id', $request->id)->first(); 
    $result=[200,$User_Details];
    return Response::json($result);
    // update successfull...
}else{
    return Response(400);// Error...
}

} 
public function Show_All_Gift_Card(Request $request)
{  
    $all_Gift_card = gift_card_template::orderBy("id", "desc")->where('user_id', $request->id)->get(); 
    if(isset($request->gift_code) AND !empty($request->gift_code)){
        $all_Gift_card = gift_card_template::orderBy("id", "desc")->where('user_id', $request->id)->where('gift_card_number', $request->gift_code)->get(); 
    }
    
    return Response::json($all_Gift_card);
} 

public function Show_Gift_Card_detail(Request $request)
{  
    $Gift_card_Details = gift_card_template::where('id', $request->id)->get(); 
    $gift_card_transaction = GiftCardTransaction::where('gift_card_number', $Gift_card_Details[0]->gift_card_number)->get(); 
    $all_data=[$Gift_card_Details,$gift_card_transaction];
    return Response::json($all_data);
} 

public function get_user_details(Request $request)
{  
    $User_Details = User::where('id', $request->id)->first(); 
    return Response::json($User_Details);
} 


}
