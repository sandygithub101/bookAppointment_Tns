<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\addonservice;
use App\Models\mapping;
use Illuminate\Support\Facades\DB;
use Response;

class AddonserviceController extends Controller
{
    public function create_addon_Service(Request $request)
    {
        $service_name = $request->service_name;
        $service_amount = $request->service_amount; 
        $service_short_desc = $request->service_short_desc; 
        $service_desc = $request->service_desc; 
        $service_tag = $request->service_tag; 

        $data=array('addon_service_name'=> $service_name,'addon_service_amount'=> $service_amount,'addon_service_short_desc'=> $service_short_desc,"addon_service_desc"=>$service_desc,"addon_service_tag"=>$service_tag);
        addonservice::insert($data); 
        return redirect('manage/create-addon-service')->with('success', 'Service added succesfuly');
    }


    public function allAddonServiceList(Request $request)
    {
        $services = DB::table('addonservices')->select('id','addon_service_name', 'addon_service_amount', 'addon_service_short_desc', 'addon_service_desc','addon_service_tag');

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
                    //dd($sizeOfCity);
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

                if(!empty($_POST['addon_service_name']))
                {
                    $keyword = $_POST['addon_service_name'];
                    $services->where('addon_service_name', 'LIKE', '%'.$keyword.'%');
                }

                if(!empty($_POST['addon_service_amount']))
                {
                    $keyword = $_POST['addon_service_amount'];
                    $services->where('addon_service_amount', '=', $keyword);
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
                    //dd($dataTemp->connector_type, $con_type[0]->connector_type);
                $temp =array();
                array_push($temp, $dataTemp->id); 
                array_push($temp, $dataTemp->addon_service_name); 
                array_push($temp, $dataTemp->addon_service_amount); 
                array_push($temp, $dataTemp->addon_service_short_desc); 
                array_push($temp, $dataTemp->addon_service_tag); 
                array_push($data_array, $temp); 
            }
        }

        $data_array_result['data'] = $data_array;
        return Response::json($data_array_result);

    } 

     public function editAddonService(Request $request)
    { 
        $serviceDetails = addonservice::find($request->service_id); 
        return view('edit-addon-service-detail')->with(compact('serviceDetails'));
    } 

    public function updateAddonService(Request $request)
    { 
        $request->validate(
            [
                'id'                       =>      'required',
                'service_name'              =>      'required',
                'service_amount'              =>      'required',
            ]
        );

        $service_name = $request->service_name;
        $service_amount = $request->service_amount;
        $service_short_desc = $request->service_short_desc;
        $service_desc = $request->service_desc;
        $service_tag = $request->service_tag;
        $serviceUpdate = DB::table('addonservices')->where('id', $request->id)
        ->update(['addon_service_name'=> $service_name,'addon_service_amount'=> $service_amount,'addon_service_short_desc'=> $service_short_desc,"addon_service_desc"=>$service_desc,"addon_service_tag"=>$service_tag]);

        if(!is_null($serviceUpdate)) {
            return redirect('manage/all-addon-service')->with('success', 'Service added succesfuly');
        }
        else {
            return redirect('manage/edit-ajax-service')->with("failed", "Alert! Service not added");
        }
    }


     public function deleteAddonService(Request $request)
    {
                   
        $service = addonservice::find($request->service_id_dell);
        $addon_service_name = $service->addon_service_name;
        $service->delete();
        return redirect('manage/all-addon-service')->with('success', 'Service : '.$addon_service_name.' delete succesfully');
    }

    public function userAddonServiceList(Request $request)
    {
                   
        $addonId = mapping::select('*')->where('service_id', $request->services)->first();
        $addonServiceArry = explode(',', $addonId->addon_service_id);
        // dd($addonId->addon_service_id);
        $addonData = addonservice::whereIn('id', $addonServiceArry)->pluck('id','addon_service_name');
        // dd($addonData);
        return response()->json($addonData);
    } 


    // ========================= ADDON SERVICES ========================== //

    public function get_addonservice_appointment_page(Request $request)
    {
                   
        $addonId1 = mapping::select('*')->where('service_id', $request->id)->first();
        $addonServiceArry1 = explode(',', $addonId1->addon_service_id);
    
        $addonDataServices_id = addonservice::whereIn('id', $addonServiceArry1)->pluck('id');
        $addonDataServices_name = addonservice::whereIn('id', $addonServiceArry1)->pluck('addon_service_name');
        $addonDataServices_amount = addonservice::whereIn('id', $addonServiceArry1)->pluck('addon_service_amount');

        $addonDataServices_amount = [$addonDataServices_id, $addonDataServices_name, $addonDataServices_amount];
         
            // dd($addonDataServices_amount);
        // dd($addonId->addon_service_id);
        // $addonData = addonservice::all();
        // dd($addonDataServices);
        return response()->json($addonDataServices_amount);

    } 

    // ========================= ADDON SERVICES ENDS ========================== //
}
