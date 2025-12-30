<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\template;
use Illuminate\Support\Facades\DB;
use Response;

class TemplateController extends Controller
{
  public function createTemplate(Request $request)
  {

    $occasion_id = $request->occasion;
    $template_name = $request->template_name; 
    $template_amount = $request->template_amount;
    $template_short_desc = $request->template_short_desc; 

    if (!empty($request->file('template_img'))) {

     $image =  time() .'_'. $request->file('template_img')->getClientOriginalName();   
     $path = public_path();
     $request->file('template_img')->move($path, $image);

     $template_img = $image;

   }else{
    $template_img = $request->old_img;
  }

  $data=array('occasion_id'=> $occasion_id,'template_name'=> $template_name,'template_amount'=> $template_amount,'template_short_desc'=> $template_short_desc,'template_image'=> $template_img);
  template::insert($data); 
  return redirect('manage/create-template')->with('success', 'Service added succesfuly');
}

public function allTemplateList(Request $request)
{
  $services = DB::table('templates')->select('id','occasion_id', 'template_name', 'template_amount', 'template_short_desc','template_image');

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

      if(!empty($_POST['template_name']))
      {
        $keyword = $_POST['template_name'];
        $services->where('template_name', 'LIKE', '%'.$keyword.'%');
      }

      if(!empty($_POST['template_amount']))
      {
        $keyword = $_POST['template_amount'];
        $services->where('template_amount', '=', $keyword);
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
      array_push($temp, $dataTemp->occasion_id); 
      array_push($temp, $dataTemp->template_name); 
      array_push($temp, $dataTemp->template_amount); 
      array_push($temp, $dataTemp->template_short_desc); 
      array_push($temp, $dataTemp->template_image); 
      array_push($data_array, $temp); 
    }
  }

  $data_array_result['data'] = $data_array;
  return Response::json($data_array_result);

} 

public function editTemplate(Request $request)
{ 
  $serviceDetails = template::find($request->service_id); 
  return view('edit-template-detail')->with(compact('serviceDetails'));
} 

public function updateTemplate(Request $request)
{ 
  $request->validate(
    [
      'id'                  => 'required',
      'template_name'       => 'required',
      'template_amount'     => 'required',
      'template_short_desc' => 'required',
    ]
  );

  $template_name = $request->template_name;
  $template_amount = $request->template_amount;
  $template_short_desc = $request->template_short_desc;
  
  if (!empty($request->file('template_image'))) {

   $image =  time() .'_'. $request->file('template_image')->getClientOriginalName();   
   $path = public_path();
   $request->file('template_image')->move($path, $image);
   $template_img = $image;

 }else{
  $template_img = $request->old_template_image;
}

$serviceUpdate = DB::table('templates')->where('id', $request->id)
->update(['template_name'=> $template_name,'template_amount'=> $template_amount,'template_short_desc'=> $template_short_desc,'template_image'=> $template_img]);

if(!is_null($serviceUpdate)) {
  return redirect('manage/all-template')->with('success', 'Service added succesfuly');
}
else {
  return redirect('manage/edit-ajax-template')->with("failed", "Alert! Service not added");
}
}

public function DeleteTemplate(Request $request)
{
  $service = template::find($request->service_id_dell);
  $template_name = $service->template_name;
  $service->delete();
  return redirect('manage/all-template')->with('success', 'Service : '.$template_name.' delete succesfully');
} 
}
