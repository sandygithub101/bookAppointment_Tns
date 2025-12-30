<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\mapping;
use App\Models\Service;
use App\Models\addonservice;
use Illuminate\Support\Facades\DB;
use Response;

class MappingController extends Controller
{
       public function get_srvice_list(){
        $data=Service::all();
        return Response::json($data);
 }

 public function get_addon_srvice_list(){
        $data=addonservice::all();
        return Response::json($data);
 }

 public function set_mapping(Request $request){
  $service_id = $request->service_id;
  $addon_id = implode(',',$request->addon_service_id);
  $data=array('service_id'=> $service_id,'addon_service_id'=> $addon_id);
  $resp=mapping::insert($data); 
  if($resp){
       echo 200;
}else{
       echo 400;
}
}

public function get_mapp_list(){
       $data=DB::table('mappings')->get();
       $total=sizeof($data);
       $addon_service_name=[];
       $service_name=[];
       for($i = 0; $i < $total; $i++){
              $addonId = explode(',',$data[$i]->addon_service_id);
              $total_id=sizeof($addonId);
              $addon_service_name1=[];
              for($j = 0; $j < $total_id; $j++){
                     $addon_service = DB::table('addonservices')->where('id', $addonId[$j])->value('addon_service_name');
                     array_push($addon_service_name1, $addon_service);
              }
              array_push($addon_service_name, $addon_service_name1);
       }
       for($k = 0; $k < $total; $k++){
              $service = DB::table('services')->where('id', $data[$k]->service_id)->value('service_name');
              array_push($service_name, $service);
       }
       $total_service=sizeof($service_name);
       $table="<table class='table table-bordered'><thead><tr>";
       $table.="<th>S-no</th>";
       $table.="<th>Service</th>";
       $table.="<th>addon Service</th>";
       $table.="<th>Action</th>";
       $table.="</tr></thead><tbody>";
       for($i = 0; $i < $total_service; $i++){
              $sno=1;
              $table.="<tr><td>".$sno+$i."</td>";
              $table.="<td>".$service_name[$i]."</td>";
              $total_addon_service=implode(',',$addon_service_name[$i]);
              $table.="<td>".$total_addon_service."</td>";
              $table.="<td><button class='btn btn-warning update_mapp' data-id=".$data[$i]->id.">Edit</button> <button class='btn btn-danger delete_mapp' data-id=".$data[$i]->id.">Delete</button></td></tr>";
       }
       $table.="</tbody></table>";
       return Response::json($table);

}

public function delete_mapp(Request $request){
      $data= mapping::where('id', $request->id)->delete();
      if($data){
        return Response(200);
 }else{
       return Response(400);
}
}

public function edite_mapp(Request $request){
       $data= mapping::where('id', $request->id)->get();
       $service_id=$data[0]->service_id;
       $addon_service_id=explode(',',$data[0]->addon_service_id);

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
       $all_data=[$service_list,$addonservice_list];
       // dd($all_data);
       return Response($all_data);
}

public function update_mapping(Request $request){
  $service_id = $request->service_id;
  $addon_id = implode(',',$request->addon_service_id);
  
  $resp = DB::table('mappings')->where('id', $request->id)->update(['service_id'=> $service_id,'addon_service_id'=> $addon_id]);
  if($resp){
        return Response(200);
 }else{
        return Response(400);
 }
}

}//=====//
