<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\tag;
use Illuminate\Support\Facades\DB;
use Response;

class TagController extends Controller
{
     public function create_tag(Request $request)
    {
        $tag_name = $request->tag_name;
        $tag_desc = $request->tag_desc; 
         

        $data=array('tag_name'=> $tag_name,"tag_desc"=>$tag_desc);
        tag::insert($data); 
        return redirect('manage/create-tag')->with('success', 'Service added succesfuly');
    }


     public function all_Tag(Request $request)
    {
        $services = DB::table('tags')->select('id','tag_name', 'tag_desc');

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

                if(!empty($_POST['tag_name']))
                {
                    $keyword = $_POST['tag_name'];
                    $services->where('tag_name', 'LIKE', '%'.$keyword.'%');
                }

                if(!empty($_POST['tag_desc']))
                {
                    $keyword = $_POST['tag_desc'];
                    $services->where('tag_desc', '=', $keyword);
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
                array_push($temp, $dataTemp->tag_name); 
                array_push($temp, $dataTemp->tag_desc); 
                array_push($data_array, $temp); 
            }
        }

        $data_array_result['data'] = $data_array;
        // dd( $data_array_result);
        return Response::json($data_array_result);

    } 

     public function editTag(Request $request)
    { 
        $serviceDetails = tag::find($request->service_id); 
        return view('edit-tag-detail')->with(compact('serviceDetails'));
    } 

    public function updateTag(Request $request)
    { 
        $request->validate(
            [
                'id'=>'required',
                'tag_name'=>'required',
                'tag_desc' =>'required',
            ]
        );

        $tag_name = $request->tag_name;
        $tag_desc = $request->tag_desc;
        
        $serviceUpdate = DB::table('tags')->where('id', $request->id)
        ->update(['tag_name'=> $tag_name,'tag_desc'=> $tag_desc]);

        if(!is_null($serviceUpdate)) {
            return redirect('manage/all-tag')->with('success', 'Service added succesfuly');
        }
        else {
            return redirect('manage/edit-tag')->with("failed", "Alert! Service not added");
        }
    }


     public function deleteTag(Request $request)
    {
                   
        $service = tag::find($request->service_id_dell);
        $addon_service_name = $service->addon_service_name;
        $service->delete();
        return redirect('manage/all-tag')->with('success', 'Service : '.$addon_service_name.' delete succesfully');
    } 

    public function get_tag_list(){

             $data=tag::all();
             return Response::json($data);
      }
}
