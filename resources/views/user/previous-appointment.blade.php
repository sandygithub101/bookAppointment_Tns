@extends('user.user-master')
@extends('user.user-navbar')
@extends('user.user-footer')
@section('title','USER | Previous Appointment')
@section('content') 
<div class="container">
  <div id="loder" class="d-none"><img src="https://book-tns.tzisolutions.com/loader.gif" style="position: absolute;left: 50%;top: 25%;z-index: 99;width: 100px;"></div>
  <div class="row">

    <div class="col-12 d-flex justify-content-center">
      <h2 class="text-center mt-5">Previous Appointment</h2>
    </div>

    <div class="row">
     <div class="col-md-12"> 
      <div class="card p-4"> 
        <div class="overflow-x-scroll">
          <table class="table table-striped" id="myTable2">
            <thead>
              <tr>
                <th>Id</th>
                <th>Service Category</th>
                <th>Service Name</th>
                <th>Add On Services</th>
                <th>Appointment Date</th>
                <th>Appointment Time</th>
              </tr>
            </thead>
            <tbody id="all-user-data">

            </tbody>
          </table> 
        </div>
      </div>
    </div>
  </div>

</div>
</div>
@section('appointmentJsFile')
<script type="text/javascript">
  $(document).ready(function(){
    $.ajaxSetup({
      headers:{ 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')}
    });

    get_user_gift_card();
    $('#loder').removeClass('d-none');
  });


  function get_user_gift_card(){

    var tbody2=``;
    var i=0;
    $.ajax({
      url:"{{URL::to('user/ajax/get_user_appointment')}}",
      type:"GET",
      success:function(resp){
        // console.log(resp);
        // console.log(resp.length);
        var count = resp.length;
        for(i=0; i < count; i++){
          // alert(resp[i].categories_name);
         tbody2+=`<tr>`;
         tbody2+=`<td>${resp[i].id}</td>`;
         tbody2+=`<td>${resp[i].categories_name}</td>`;
         tbody2+=`<td>${resp[i].service_name}</td>`;
         tbody2+=`<td>${resp[i].add_on_service}</td>`;
         tbody2+=`<td>${resp[i].appointment_date}</td>`;
         tbody2+=`<td>${resp[i].appointment_time}</td>`;
         tbody2+=`</tr>`;
       }
       $('#all-user-data').html(tbody2);
      $('#myTable2').DataTable();
       $('#loder').addClass('d-none');
     }
   });
  }
</script>
@stop
@endsection