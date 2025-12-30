@extends('user.user-master')
@section('title','Appointment Booking')
@extends('user.user-navbar')
@extends('user.user-footer')
@section('content')

<style>
/* .calendar-dropdown {
  display: block;
  width: 300px;
  height: 300px;
  position: relative;
  top: 100%;
  left: 50%;
  transform: translate(-50%, 8px);
  padding: 20px;
  background: #fff;
  border-radius: 5px;
  box-shadow: 0 0 8px rgba(0,0,0,0.2);
} */

.appointment_time_picker_container{
  height:100%;
  max-height:300px;
}

</style>
<div class="container my-4">
  <main>
    <div class="row">
      <div class="col-md-12 my-4">
        <center><h1>Appointment Booking</h1></center>

        @if(session()->has('message'))
        <div class="alert alert-success">
          {{ session()->get('message') }}
        </div>
        @endif 
      </div>
    </div>
  </div>

  <div class="container my-4">
    <div class="row">
      <div class="sidebar">
        <div class="sticky-top">

          <div class="card rounded-0">
            <ul class="list-group list-group-flush rounded-0 text-uppercase" id="category_li">
              <li class="text-center">
                <div class="loader6 mt-5 mb-2"></div>
                <h6 class="text-warning text-lowercase"> Loading Categories... </h6>
              </li>
            </ul>
          </div>
  
        </div>
      </div>
    
      <div class="main-content">

        <div class="card rounded-0 w-100">
          <div class="services-loader">
              <div class="loader7 mt-5 mb-2"></div>
              <h6 class="text-warning"> Loading Packages... </h6>
          </div>
          <ul class="list-group list-group-flush rounded-0" id="services">

         

          </ul>
        </div>

        <div class="select_date_time">
            <h5 class=" text-dark"> <span id="service_selected_counter" class="fw-bolder text-center services-counter">0</span> Selected Service(s) </h5>
            
            <a href="javascript:;" id="service_selected_btn" style="font-size: 14px;" data-bs-toggle="modal" data-bs-target="#appointmentCheckModal" class=" m-0 d-none text-decoration-none text-dark" >Click Here To Choose Date &amp; Time</a>
          <!-- <form class="mt-2" action="{{ route('user.add-appointment') }}" method="POST" enctype="multipart/form-data" id="BookAppointmentId">

            <div class="mb-3">
              <label>Appointment Date</label> 
              <input type="date" name="appointment_date[]" class="form-control">
            </div>
            <div class="mb-3">
              <label>Appointment Time</label> 
              <input type="time" name="appointment_time[]" class="form-control">
            </div>
          
          </form> -->

        </div>

      </div>

    </div>

  </div>

 <!-- Button trigger modal -->
<!-- <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#appointmentCheckModal">
  Launch demo modal
</button> -->

<!-- Modal -->
<div class="modal appointment-modal fade" id="appointmentCheckModal" tabindex="-1" aria-labelledby="appointmentCheckModal" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="appointmentCheckModal"> Appointment </h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form action="{{ route('user.add-appointment') }}" method="POST" enctype="multipart/form-data" id="BookAppointmentId">
        @csrf 

           <div class="mb-3">
            <input type="hidden" id="appointment-date" name="appointment_date[]" class="form-control">
          </div> 

           <div class="mb-3">
            <input type="hidden" id="appointment-time" name="appointment_time[]" value="" class="form-control">
          </div>  

          <div class="row">

            <div class="col-md-6">

              <date-picker format="DD/MM/YYYY" style="display: flex;"></date-picker>

            </div>

            <div class="col-md-6">
              <div class="text-center m-0">
                <button type="button" class="btn btn-dark btn-md w-100 rounded-0" id="appointment_time_picker_display">Please Choose Date</button>
              </div>
              <div class="overflow-auto appointment_time_picker_container">
                <div class="text-center spa_time mt-5">
                 
                  <div class="text-center spa_time_loader"></div>
                  
                </div>

                <ul id="appointment_time_picker" class="list-group rounded-0">

                </ul>

              </div>
            </div>

          </div>

          <input type="hidden" name="services_data" id="services_data" class="form-control">

          <!-- <h3>Inline DateTimePicker</h3>
	        <input type="text" id="datetimepicker" value="" /> -->
 
        </form>
      </div>

      <div class="modal-footer">
        
        <button type="button" class="btn btn-outline-dark rounded-0 close_modal" data-bs-dismiss="modal"> Go Back </button> 
        <button type="button" id="bookAppoitment" class="btn btn-success rounded-0" disabled> Check Availability </button>
        
      </div>
    </div>
  </div>
</div>


<!-- Modal -->
<div class="modal fade" id="servicePaymentModal" tabindex="-1" aria-labelledby="servicePaymentModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="servicePaymentModalLabel">Total service amount</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="alert alert-info text-center" role="alert">
         Total amount of services chosen by you is <b>CAD <span id='tAmt'></span></b>
        </div>

      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel payment</button> 
        <a type="button" id="proceedPay" class="btn btn-primary">Proceed to payment</a>
      </div>
    </div>
  </div>
</div>


  </div>
  
  @section('userAppointJs')
  <script src="{{ asset('assets/js/DateAndTime.js?ver=1.edsvhfgh') }}"></script>  
  <script type="text/javascript">

   
  $(document).ready(function(){

    // var services_array = [];

    $('.spa_time, .spa_time_loader').hide(1000);

    $('.services-loader').hide(2000);

    $.ajaxSetup({
        headers:{
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
      });

      get_category();

    });


  // ========================== CATEGORY AND SERVICES LIST =========================== //

  function get_category(){

    $('.services-loader').show();

    var i=0, li=``, count='',newClass=''; 

    $.ajax({
      url:"{{URL::to('user/ajax/get_category_list')}}",
      type:"GET",

      beforeSend: function(){
        $('.loader6').show();
      },
      success:function(resp){
        // console.log(resp);
        count = resp.length;
        // console.log(count);
       for(; i < count; i++){
        newClass = (i == 0) ? "category_li_active" : "";
        li+=`<li class="list-group-item search_via_category_id border-bottom d-active ${newClass}" data-id="${resp[i].categoryId}" style="cursor: pointer;">${resp[i].name}</li>`;
       }

       $('#category_li').html(li);
       get_class();
      },

      complete: function(){
        $('.loader6').hide();
      }

    });
    
  }


  function get_all_service_via_category_id(id){

   // var i=0;
    var li=``;

    $.ajax({
      url:"{{URL::to('user/ajax/get_all_service_via_category_id')}}",
      type:"GET",
      data:{'category_id':id},

      success:function(resp){
       var count = resp.length;
       var activeClass = '';
       var isChecked = '';
       var checkBg = 'style="background-color: rgb(255, 194, 12);"';
       var activated_div = '';
        if(count!=0){
          for(i=0; i < count; i++){ 

              if(services_array.includes(resp[i].serviceId) == true){
              activeClass = 'icon-checked';
              isChecked = 'checked';
              checkBg = 'style="background-color: rgb(255, 194, 12);"';
              activated_div = 'activated_div';
              }
              else{
              activeClass = '';
              isChecked = '';
              checkBg = '';
              activated_div = '';
            }

          li+=`<li class="list-group-item search__addon_service ${activated_div}" data-id="${resp[i].serviceId}" style="cursor: pointer;">`; 
            li+=`<a class="text-decoration-none text-dark w-100" href="javascript:;">`; 

              li+=`<div class="text-capitalize m-0 "> <span class="fw-bold">${resp[i].name}</span>`; 
                li+=`<p class="d-flex justify-content-end m-0 fw-semibold float-end"> {{env('CURRENCY_ICON')}}${resp[i].price}`; 
                li+=`<span class="m-0 me-3">`;
                li+=`<input type="checkbox" role="checkbox" class="checked_for_select ${activeClass}" ${isChecked} name="checkbox_services[]"  id="checkbox_services-A${resp[i].serviceId}" />`;
                li+=`<i class="service-checkbox ${activeClass}" ${checkBg} id="service-checkbox${resp[i].serviceId}"></i>`;
                li+=`</span>`; 
                li+=`</p>`;
              li+=`</div>`;

              li+=`<div class="service_short_desc row w-100">`; 
                li+=`<div class="col-md-10">`;
                li+=`<p class="text-break m-0">Repairing of New Gen extensions</p>`; 
                li+=`</div>`;
                li+=`<div class="col-md-2 p-0">`;
               
                li+=`</div>`;
              li+=`</div>`;

            li+=`</a>`;
          li+=`</li>`;

          li+=`<li><ul class="row border border-start-0 border-end-0 rounded-0 mt-2 p-0" id="addon${resp[i].serviceId}"></ul></li>`;
        
        // services_array.push(resp[i].id);

        // console.log(services_array.push(resp[i].id));
        $( ".search__addon_service.activated_div" ).trigger( "click" );
       }

       $('#services').html(li);

        }else{
          $('#services').html('<li><h3 style="text-align: center;width: 100%;height: 100vh;margin-top: 120px;position: relative;">Services Not Found!</h3></li>');
        }
        $('.services-loader').hide(2000);
      }
    });
  }
 
      
  // ========================== CATEGORY AND SERVICES LIST ENDS =========================== //

$(document).on('click', '.d-active',function(){
  $('.services-loader').show();

  $(".category_li_active").removeClass("category_li_active");
  $(this).addClass('category_li_active');

  get_class();

});

function get_class(){
  var text = $( "#category_li li" ).hasClass( "category_li_active");

  if(text==true){
    var id = $( ".category_li_active" ).attr('data-id');
    console.log(id);
    get_all_service_via_category_id(id);
    
  }
}



$(document).on('click', '.appointment_time_picker_val', function(){

 $('.appointment_time_picker_val.bg-light').removeClass('disabled bg-light  border-dark selected');
 $(this).addClass('disabled bg-light border border-dark selected');

 //alert($(this).data('time-val'));
 $('#appointment-time').val( $(this).data('time-val')); //ACTUAL DATA STORED FOR APPOINTMENT HERE

});


  $(document).on('click','#appointment_time_picker > li.appointment_time_picker_val',function(){
    if($('li.appointment_time_picker_val').hasClass("selected")) {

        // alert('selected');
        $('#bookAppoitment').prop('disabled', false);

    }
  });


  $(document).on('click','.close_modal', function() {

    $('#BookAppointmentId')[0].reset();

    $('#appointment-date').val('');
    $('#appointment-time').val('');

    $('#bookAppoitment').prop('disabled', true);

    $('.appointment_time_picker_val.bg-light').removeClass('disabled bg-light  border-dark selected');

  }); 

    // $(document).on('click','.close_modal', function () {

    //   $('#BookAppointmentId')[0].reset();

    // });  

var services_array= [];

$(document).on('click', '.search__addon_service', function(){

 var id = $(this).data('id');
 var text = "addon";
 var div_id = text+id;

//  services_array.push(id);

//  console.log(services_array);

    var result=$(`#service-checkbox${id}`).hasClass('icon-checked');
    
    if (typeof result == 'undefined' || result == false) {
      //addon_services_array[id+"_ses"] = [];
          $(`#checkbox_services-A${id}`).prop("checked", true);
          $(`#service-checkbox${id}`).addClass('icon-checked');
          $(`#service-checkbox${id}`).css('background-color', '#ffc20c');

          services_array.push(id);
          $(this).addClass('activated_div');
          $(`#${div_id}`).show(800);  

          // console.log(services_array);

        // console.log(services_array.push(resp[i].id));
          // $('.checkboxes').prop("checked", true); 
         
    }else{
     
      var index = services_array.indexOf(id);

        var id = $(this).data('id');
            // alert(id);
        var text = "addon";
        var div_id = text+id;

      if (index > -1) { // only splice array when item is found
        services_array.splice(index, 1); // 2nd parameter means remove one item only
      }
          $(`#checkbox_services-A${id}`).prop("checked", false);
          $(`#service-checkbox${id}`).removeClass('icon-checked');
          $(`#service-checkbox${id}`).css('background-color', '#fff');

          $(`#${div_id}`).hide(800);  

         
    }
      showServicesCounter();

      get_addonservice_appointment_page(id, div_id);

});


get_addonservice_appointment_page = (id='', div_id)=>{
  
  var li=``;
  var i=0;
  var activated_div = '';
  $.ajax({
      url:"{{URL::to('user/ajax/get_addonservice_appointment_page')}}",
      type:"GET",   
      data: {'id':id},

      success:function(resp){
        
        // console.log(resp[0]);

        var count = resp[0].length;

        if(count!=0){
          for(i=0; i < count; i++){
    
            if(addon_services_array.includes(resp[0][i]) == true){
              activeClass = 'addon-icon-checked';
              isChecked = 'checked';
              checkBg = 'style="background-color: rgb(255, 194, 12);"';
              activated_div = 'activated_div';
              }
              else{
              activeClass = '';
              isChecked = '';
              checkBg = '';
              activated_div = '';
            }

              li+=`<li class="col-12 col-sm-12 col-md-6 border border-start-0 border-top-0 rounded-0 p-2 services_addons " data-ssid="${id}" data-id="${resp[0][i]}">`;
                li+=`<div class="px-1 m-0 d-flex justify-content-between align-items-center">`;
                li+=`<span class="m-0 text-start"> ${resp[1][i]} </span>`; 
                li+=`<div class="float-end"><div class="d-flex align-items-center ms-2">`;
                li+=`<span class="m-0 text-end"> {{env('CURRENCY_ICON')}}${resp[2][i]} </span>`; 
                li+=`<span class="m-0 ms-2">`;
                li+=`<input type="checkbox" role="checkbox" ${isChecked}  class="${activeClass} select_addon" name="select_addon[]"
                id="checkbox_addon-s-${id}ad${resp[0][i]}" />`;
                // li+=`<input style="position: absolute;" type="checkbox" name="checkbox_addon" id="checkbox_addon${i}">`;
                // li+=`<label for="checkbox_addon${i}"></label>`;
                li+=`<i class="service-addon ${activeClass}" ${checkBg} id="service-addon-s${id}${resp[0][i]}"></i>`;
                li+=`</span>`;
                li+=`</div>`;
                li+=`</div>`;
                li+=`</div>`;
              li+=`</li>`;

          }
          
          // li+=`<div id="loadMore" class="text-center">Load more</div>`;
          // li+=`<div id="showLess" class="text-center">Show less</div>`;

      }
      else{
        li = '';
      }

      $(`#${div_id}`).html(li); 
    },
   
  });

}



 // var services_array = [];
  // console.log(services_array);

  var addon_services_array = [];
  // console.log(addon_services_array);


$(document).on('click', '.services_addons',function(){ 
    var id = $(this).data('id');
    var ssid = $(this).data('ssid');

    //alert("Service Id = "+ssid+" Addon id  = "+id);

  
    var result=$(`#service-addon-s${ssid}${id}`).hasClass('addon-icon-checked');
    if (typeof result == 'undefined' || result == false) {

          $(`#checkbox_addon-s-${ssid}ad${id}`).prop("checked", true);
          $(`#service-addon-s${ssid}${id}`).addClass('addon-icon-checked');
          $(`#service-addon-s${ssid}${id}`).css('background-color', '#ffc20c');
          // $('.checkboxes').prop("checked", true); 
        //  addon_services_array[ssid].push(id);

        // if(addon_services_array.includes(id) == false){
          addon_services_array.push(id);
          console.log(addon_services_array);
        // }     
       
              
              // console.log(addon_services_array.toString());

    }else{

      var index = addon_services_array.indexOf(id);

      if (index > -1) { // only splice array when item is found
        addon_services_array.splice(index, 1); // 2nd parameter means remove one item only
      }
          $(`#checkbox_addon-s-${ssid}ad${id}`).prop("checked", false);
          $(`#service-addon-s${ssid}${id}`).removeClass('addon-icon-checked');
          $(`#service-addon-s${ssid}${id}`).css('background-color', '#fff');
    }
    
    // showAddonServicesValues();

});



$('.select_date_time').hide();

function showServicesCounter(){

var service_count = services_array.length;
    
    $(`#service_selected_counter`).html(service_count);


    // if(service_count == 0){
     
    // }

    
    if(service_count > 0){

      $(`#service_selected_btn`).removeClass('d-none');

      $('.select_date_time').show(1000);

    }
    else{

      $(`#service_selected_btn`).addClass('d-none');

      $('.select_date_time').hide();

    }

  console.log("Services count = "+service_count);
  
}

function showServicesValues(){

  $.each(services_array, function(key, value) {
    console.log( " Services Value = " +services_array[key]);
  });

}

function showAddonServicesValues(){
  $.each(addon_services_array, function(key, value) {
    console.log( "Addon Services Value = " +addon_services_array[key]);
  });
}


// ================================ BOOK APPOINTMENT AND TOTAL AMOUNT =================================== //

$(document).on("click", "#bookAppoitment", function(e){  
    e.preventDefault();
    var formData = new FormData;
    var service_categorie_form = "";
    var service_form = services_array;
    var addon_service_form = addon_services_array;

    // alert(service_form);

    formData.append("service_categorie_form", service_categorie_form);
    formData.append("service_form", service_form);
    formData.append("addon_service_form", addon_service_form);

    $.ajax({
      type:'POST',
      url:"{{env('APP_URL')}}user/ajax/total-service-amount",
      data:formData,
      cache:false,
      contentType: false,
      processData: false,
      success:function(data){
        console.log("success");
        console.log(data);
        $('#appointmentCheckModal').modal('hide');
        setTimeout(function(){$('#servicePaymentModal').modal('show');$('#tAmt').html(data); }, 100);
      },
      error: function(data){
        console.log("error");
        console.log(data); 
      }
    });  
  }); 
  $('#proceedPay').on('click',function(){ 
    // alert('submit');
    $("#services_data").val(services_array);
    $('#BookAppointmentId').submit();
  });


// ================================ BOOK APPOINTMENT AND TOTAL AMOUNT ENDS =================================== //

// document.getElementById("appointment-date").setAttribute('value','');

</script>

<script>

  // ============================ simple time picker =====================// 

// $(document).ready(function(){  
//     $('#time').timepicker({  
//         timeFormat: 'h:mm p',  
//         interval: 15,  
//         minTime: '10',  
//         maxTime: '6:00pm',  
//         startTime: '10:00',  
//         defaultTime: '11'  
//     });  
// }); 


// $('#datetimepicker').datetimepicker();


 //=============== simple time picker ends ============================//


//  $('#datetimepicker_mask').datetimepicker({
//     mask:'9999/19/39 29:59',
//   });
  // $('#datetimepicker').datetimepicker();
//   $('#datetimepicker').datetimepicker({value:'2015/04/15 05:06'});
//   $('#datetimepicker1').datetimepicker({
//     datepicker:false,
//     format:'H:i',
//     step:5
//   });
//   $('#datetimepicker2').datetimepicker({
//     timepicker:false,
//     format:'d/m/Y',
//     formatDate:'Y/m/d',
//     minDate:'-1970/01/02', // yesterday is minimum date
//     maxDate:'+1970/01/02' // and tommorow is maximum date calendar
//   });

  // $('#datetimepicker3').datetimepicker({
  //   inline:true
  // });

  // $('#datetimepicker4').datetimepicker();
  // $('#open').click(function(){
  //   $('#datetimepicker4').datetimepicker('show');
  // });
  // $('#close').click(function(){
  //   $('#datetimepicker4').datetimepicker('hide');
  // });
  // $('#datetimepicker5').datetimepicker({
  //   datepicker:false,
  //   allowTimes:['12:00','13:00','15:00','17:00','17:05','17:20','19:00','20:00']
  // });
  // $('#datetimepicker6').datetimepicker();
  // $('#destroy').click(function(){
  //   if( $('#datetimepicker6').data('xdsoft_datetimepicker') ){
  //     $('#datetimepicker6').datetimepicker('destroy');
  //     this.value = 'create';
  //   }else{
  //     $('#datetimepicker6').datetimepicker();
  //     this.value = 'destroy';
  //   }
  // });


</script>


@stop
@endsection