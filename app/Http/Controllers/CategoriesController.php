<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\categorie;
use Illuminate\Support\Facades\DB;
use Response;

class CategoriesController extends Controller
{
   public function createCategories(Request $request)
   {

    $categories_name = $request->categories_name;
    $categories_short_desc = $request->categories_short_desc; 

    $data=array('categories_name'=> $categories_name,'categories_short_desc'=> $categories_short_desc);
    categorie::insert($data); 
    return redirect('manage/create-categories')->with('success', 'Service added succesfuly');
}

public function get_categories_list(Request $request)
{
    $services = DB::table('categories')->select('id','categories_name', 'categories_short_desc');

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
                    //dd($dataTemp->connector_type, $con_type[0]->connector_type);
            $temp =array();
            array_push($temp, $dataTemp->id); 
            array_push($temp, $dataTemp->categories_name); 
            array_push($temp, $dataTemp->categories_short_desc); 
            array_push($data_array, $temp); 
        }
    }

    $data_array_result['data'] = $data_array;
    // dd($data_array_result);
    return Response::json($data_array_result);

} 

public function editCategories(Request $request)
{ 
    $CategoriesDetails = categorie::find($request->service_id); 
    return view('edit-categories-detail')->with(compact('CategoriesDetails'));
} 

public function updateCategories(Request $request)
{ 
    $request->validate(
        [
            'id'                       =>      'required',
            'categories_name'          =>      'required',
            'categories_short_desc'    =>      'required',
        ]
    );

    $categories_name = $request->categories_name;
    $categories_short_desc = $request->categories_short_desc;
    
    $CategoriesUpdate = DB::table('categories')->where('id', $request->id)
    ->update(['categories_name'=> $categories_name,'categories_short_desc'=> $categories_short_desc]);

    if(!is_null($CategoriesUpdate)) {
        return redirect('manage/all-categories')->with('success', 'Service added succesfuly');
    }
    else {
        return redirect('manage/edit-ajax-categories')->with("failed", "Alert! Service not added");
    }
}




public function deleteCategories(Request $request)
{
                    // dd($request);
    $categorie = categorie::find($request->service_id_dell);
    $categories_name = $categorie->categories_name;
    $categorie->delete();
    return redirect('manage/all-categories')->with('success', 'Service : '.$categories_name.' delete succesfully');
}

// ========================= GET ALL CATEGORIES ============================ //

public function get_category_list_ajax(){

   // $data=categorie::all();
   // dd($data);
    $url = env('PHOREST_BASE_URL').env('PHOREST_BUSINESS_ID').'/branch/'.env('PHOREST_BRANCH').'/service-category';

    $username = env('PHOREST_USERNAME');  

    $password = env('PHOREST_PASSWORD'); 

    $ch = curl_init();

    curl_setopt($ch, CURLOPT_URL, $url);

    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    curl_setopt($ch, CURLOPT_USERPWD, "$username:$password");

    curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);


    $server_output = curl_exec($ch);
                //  dd($server_output);
    $info = curl_getinfo($ch);
    curl_close($ch);

    $data = json_decode($server_output, true);
    $category_data = $data['_embedded']['serviceCategories'];
    // dd($category_data['_embedded']['services'][0]['name']);
    return Response::json($category_data);
}

// ========================= GET ALL CATEGORIES ENDS ============================ //

}


