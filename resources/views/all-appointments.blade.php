@extends('admin-master')
@section('title','Admin | All Appointments')
@extends('admin-navbar')
@extends('admin-sidebar')
@extends('admin-footer')
@section('content')
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <div id="loder" class="d-none"><img src="https://book-tns.tzisolutions.com/loader.gif" style="position: absolute;left: 50%;top: 50%;z-index: 99;width: 80px;"></div>
  <!-- Modal -->
  <div class="modal fade" id="detailModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog "><!--modal-dialog-centered modal-dialog-scrollable-->
      <div class="modal-content">
        <div class="modal-header">
          <h1 class="modal-title fs-5" id="exampleModalLabel">Gift Card Details</h1>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body" id="detail_modal">

        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>
  <!-- modal -->
  <div class="content-header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-6">
          <h1>{{ __('All Appointments') }}</h1>
          <p>All Appointments</p>
        </div><!-- /.col -->
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="">Home</a></li>
            <li class="breadcrumb-item active">All Appointments</li>
          </ol>
        </div><!-- /.col -->
      </div><!-- /.row -->
    </div><!-- /.container-fluid -->
  </div>
  <!-- /.content-header -->
  <!-- Main content -->
  <section class="content">
    <div id="data-table"></div>
  </section>
</div>

<!-- /.content-wrapper -->
@section('appointment_js_file')
<script>
  $(document).ready(function(){
 
   $.ajaxSetup({
    headers:{
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
  });
   $('#loder').removeClass('d-none');
   Get_all_appointments();

 });

  $(document).on('click','.user-details',function(){
    var id = $(this).data('id');
    view_user_detail(id);
  });

  $(document).on('click','.edit-details',function(){
    var id = $(this).data('id');

    var div="<div class='form-group'><label for='service'>Service</label><select class='form-control' id='service_list'></select></div> <div class='form-group'><div class='w-100'><label>Addon Service</label><select class='form-control js-example-basic-single' id='addon_service_list' multiple style='width: 100%;'></select><input type='hidden' name='' value='' id='mapp_id'></div></div>";
    $('#detail_modal').html(div);
$('.js-example-basic-single').select2();
    appointment_edit_details(id);
  });


  function Get_all_appointments(){
   var table=``;
   var i=0;
   $.ajax({
    url:"{{ URL::to('manage/ajax/Get_all_appointments') }}",
    type:"GET",
    success:function(resp){
      // console.log(resp);
      var count=resp[0].length;
      table+=`<table class="table table-responsive"><thead><tr> <th>User ID</th> <th>Service Categorie</th> <th>Service</th> <th>Add On Service</th> <th>Appointment Date</th> <th>Appointment Time</th> <th>Booking Date</th> <th>Booking Time</th> <th colspan="2" class="text-center">Action</th> </tr></thead><tbody>`;
      if(count==''){
        table+=`<tr><td colspan="2"><h3 style="text-align: center;">Data Not Found!</h3></td></tr>`;
      }else{
        for(; i < count; i++){
          table+=`<tr>`;
          table+=`<td>${resp[0][i].user_id}</td>`;
          table+=`<td>${resp[1][i].categories_name}</td>`;
          table+=`<td>${resp[2][i].service_name}</td>`;
          table+=`<td>${resp[3][i]}</td>`;
          table+=`<td>${resp[0][i].appointment_date}</td>`;
          table+=`<td>${resp[0][i].appointment_time}</td>`;
          table+=`<td>${resp[0][i].date}</td>`;
          table+=`<td>${resp[0][i].time}</td>`;
          table+=`<td colspan="2"><button class="btn btn-info user-details" data-id="${resp[0][i].user_id}">View User</button>&nbsp;&nbsp;<button class="btn btn-success edit-details" data-id="${resp[0][i].id}">View</button></td>`;
          table+=`</tr>`;
        }
      }
      table+=`</tbody></table>`;
      $('#loder').addClass('d-none');
      $('#data-table').html(table);


    }
  });
 }

 function view_user_detail(id){
  var table=``;
  $.ajax({
    url:"{{ URL::to('manage/ajax/get_user_details') }}",
    type:"GET",
    data:{id:id},
    success:function(resp){
      table+=`<form id="user-detail-form" data-parsley-validate=""><table class="table table-bordered"><tbody>`;
      table+=`<tr><th>Name</th><td>        <input type="text" class="form-control" required disabled id="name"        value="${resp.name}"></td></tr>`;
      table+=`<tr><th>Email</th><td>       <input type="text" class="form-control" required disabled id="email"       value="${resp.email}"></td></tr>`;
      table+=`<tr><th>Address</th><td>     <input type="text" class="form-control" required disabled id="address"     value="${resp.address}"></td></tr>`;
      table+=`<tr><th>City</th><td>        <input type="text" class="form-control" required disabled id="city"        value="${resp.city}"></td></tr>`;
      table+=`<tr><th>State</th><td>       <input type="text" class="form-control" required disabled id="state"       value="${resp.state}"></td></tr>`;
      table+=`<tr><th>Postal Code</th><td> <input type="text" class="form-control" required disabled id="postal_code" value="${resp.postal_code}"></td></tr>`;
      table+=`</tbody></table><form>`;
      $('#detail_modal').html(table);
      $('#loder').addClass('d-none');
      $('#detailModal').modal('show');
    }
  });
}


 function appointment_edit_details(id){
  $.ajax({
      url:"{{ URL::to('manage/ajax/appointment_edit_details') }}",
      type:"POST",
      data:{id:id},
      success:function(resp){
       // console.log(resp[0]);
       $('#service_list').html(resp[0]);
       $('#addon_service_list').html(resp[1]);
       $('#detailModal').modal('show');
     }
   });
}
</script>
@stop
@endsection