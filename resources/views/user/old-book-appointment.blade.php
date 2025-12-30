@extends('user.user-master')
@section('title','Appointment Booking')
@extends('user.user-navbar')
@extends('user.user-footer')
@section('content')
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
  <div class="container mt-2">
    <div class="row">
      <div class="col-md-6 mx-auto">
        @include('user.flash-message')

        <!-- <div class="input-group flex-nowrap">
          <span class="input-group-text" id="addon-wrapping"><i class="fa-solid fa-magnifying-glass"></i></span>
          <input type="text" class="form-control" placeholder="Username" aria-label="Username" aria-describedby="addon-wrapping">
        </div> -->

      </div>
    </div>
  </div> 

  <div class="container my-4">

    <div class="row">
      <div class="col-lg-12">

        <main>     
          <form action="{{ route('user.add-appointment') }}" method="POST" enctype="multipart/form-data" id="BookAppointmentId">
            @csrf 
            <div class="row">  
              <div class="col-md-3"></div>
              <div class="col-md-6">
                <button class="btn btn-sm btn-primary addFieldButton pull-right">Add Services  <span style="font-size:16px; font-weight:bold;">+ </span></button>
                <div class="mb-3">
                  <label for="category_service" class="form-label">Service Category</label>
                  <select class="form-select servCat" aria-label="category_service" name="service_categorie[]" id="service_categorie">
                    <option value="">--select--</option>
                    @foreach ($serviceCat as $service_cat)
                    <option value="{{ $service_cat->id }}" >{{$service_cat->categories_name}}</option>
                    @endforeach
                  </select>
                </div>
                <div class="mb-3">
                  <label>Services</label>
                  <select class="form-control js-example-basic-single serv" name="services[]" id="services">
                    <option value="">--select--</option>
                  </select>
                  @if ($errors->has('services'))
                  <p class="help is-danger" >{{ $errors->first('services') }}</p>
                  @endif
                </div>

                <div class="mb-3">
                  <p>Added Service -</p>
                  <div id="addOnService"></div> 
                </div>

                <div class="mb-3">
                  <label>Appointment Date</label> 
                  <input type="date" name="appointment_date[]" class="form-control">
                </div>
                <div class="mb-3">
                  <label>Appointment Time</label> 
                  <input type="time" name="appointment_time[]" class="form-control">
                </div> 
                <div class="formBoxArea">
                  <hr>
                </div> 
                <input type="hidden" name="services_data" id="services_data" class="form-control">
              </div>
              <div class="col-md-3"></div>  
            </div>
          </form>
          <div class="col-md-12 mb-3 text-center">
                  <input type="submit" name="submit" id="bookApp" class="btn btn-md btn-primary" value="Book Appointment">
                </div>
        </main>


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
        <a type="button" id="proceedPay" class="btn btn-primary">Proceed to payment</a>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel payment</button> 
      </div>
    </div>
  </div>
</div>

@section('userAppointJs')
<script type="text/javascript">


  $(document).ready(function(){

    $.ajaxSetup({
      headers:{
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      }
    });
      // get_category();
  });


  $(document).on("change","#service_categorie",function() { 
    var service_categorie = $('#service_categorie').val();
    $("#services").html('');
    $.ajax({
      type: 'POST',
      url: "{{URL::to('user/ajax/user-service-list-old')}}",
      data:{service_categorie:service_categorie},
      success: function(result) {
        $("#services").append('<option value="">--Select Service--</option>');
        $.each(result,function(key,value){
          $("#services").append('<option value="'+value+'">'+key+'</option>');
          // $("#services1").append(`<li data-id="${value}">${key}</li>`);
          // alert(key);
        });
      }
    });
  });
  // <li>
  //           <a href="#">Shortcuts</a>
  //         </li>


  $(document).on("change","#services",function() { 
    var services = $('#services').val();
    $("#addOnService").html('');
    $.ajax({
      type: 'POST',
      url: "{{URL::to('user/ajax/user-addOnService-list')}}",
      data:{services:services},
      success: function(result) {
        $.each(result,function(key,value){
          $("#addOnService").append('<div class="form-check form-check-inline"><input class="form-check-input" type="checkbox" value="'+value+'" id="flexCheckChecked" name="add_on_service_0[]"><label class="form-check-label" for="flexCheckChecked">'+key+'</label></div>&nbsp;&nbsp;');
        });
      }
    });
  });

  var add_button = $(".addFieldButton");
  var max_fields = 10;
  var inputs = 1; 

    $(document).on("click",".addFieldButton", function(e){ 
    e.preventDefault();
    var add;
    add = $('<div class="mb-3"><label for="category_service" class=" form-label">Service Category</label><select catNo="'+inputs+'" class="dynamicCat servCat form-select" aria-label="category_service" name="service_categorie[]" id="service_categorie'+inputs+'"><option value="">--select--</option>@foreach ($serviceCat as $service_cat)<option value="{{ $service_cat->id }}">{{$service_cat->categories_name}}</option>@endforeach</select></div><div class="mb-3"><label>Services</label><select serviceNo="'+inputs+'" class="dynamicService form-control js-example-basic-single serv" name="services[]" id="services'+inputs+'"><option value="">--select--</option></select>@if ($errors->has('services'))<p class="help is-danger">{{ $errors->first('services') }}</p>@endif</div><div class="mb-3"><p>Added Service -</p><div id="addOnService'+inputs+'"></div></div><div class="mb-3"><label>Appointment Date</label><input type="date" name="appointment_date[]" class="form-control"></div><div class="mb-3"><label>Appointment Time</label><input type="time" name="appointment_time[]" class="form-control"></div>');
    if(inputs < max_fields){
     inputs++;
         $(".formBoxArea").append(add); //add input box
       }
       else
       {
         alert('You Reached the limits')
       }
     }); 
  $(document).on("click",".deleteEdu", function(e){
        e.preventDefault();$(this).closest(".subAddConn").remove(); /*$(this).parent('div').remove(); */inputs--;
  });

  $(document).on("change",".dynamicCat",function() {  
    var catNo = $(this).attr('catNo');
    // alert("catNo-"+catNo);
    var service_categorie = $('#service_categorie'+catNo).val();
    $("#services"+catNo).html('');
    $.ajax({
      type: 'POST',
      url: "{{URL::to('user/ajax/user-service-list')}}",
      data:{service_categorie:service_categorie},
      success: function(result) {
        $("#services"+catNo).append('<option value="">--Select Service--</option>');
        $.each(result,function(key,value){
          $("#services"+catNo).append('<option value="'+value+'">'+key+'</option>');
        });
      }
    });
  });

  $(document).on("change",".dynamicService",function() { 
   var serviceNo = $(this).attr('serviceNo');
   // alert("serviceNo-"+serviceNo);
   var services = $('#services'+serviceNo).val();
   $("#addOnService"+serviceNo).html('');
   $.ajax({
    type: 'POST',
    url: "{{URL::to('user/ajax/user-addOnService-list')}}",
    data:{services:services},
    success: function(result) {
      $.each(result,function(key,value){
        $("#addOnService"+serviceNo).append('<div class="form-check form-check-inline"><input class="form-check-input" type="checkbox" value="'+value+'" id="flexCheckChecked" name="add_on_service_'+serviceNo+'[]"><label class="form-check-label" for="flexCheckChecked">'+key+'</label></div>&nbsp;&nbsp;');
      });
    }
  });
 });


  // ========================== CATEGORY AND SERVICES LIST =========================== //

  // function get_category(){

  //   var i=0, li=``, count='';

  //   $.ajax({
  //     url:"{{URL::to('user/ajax/get_category_list')}}",
  //     type:"GET",
  //     success:function(resp){
  //       // console.log(resp);
  //       count =resp.length;
  //      for(; i < count; i++){
  //       li+=`<li class="search_via_category_id" data-id="${resp[i].id}" style="cursor: pointer;">${resp[i].categories_name}</li>`;
  //      }
  //      $('#category_li').html(li);
  //     }
  //   });

  // }

  // $(document).on('click','.search_via_category_id',function(){
  //   var category_id = $(this).data('id');
  //   get_all_service_via_category_id(category_id);

  // });

  // function get_all_service_via_category_id(id){
  //   var i=0;
  //   var li=``;
  //   $.ajax({
  //     url:"{{URL::to('user/ajax/get_all_service_via_category_id')}}",
  //     type:"GET",
  //     data:{'category_id':id},
  //     success:function(resp){
  //       console.log(resp);
  //       var count=resp.length;
  //      for(; i < count; i++){
  //       li+=`<li class="search_via_category_id" data-id="${resp[i].id}" style="cursor: pointer;">${resp[i].categories_name}</li>`;
  //      }
  //      $('#category_li').html(li);
  //     }
  //   });
  // }

  // ========================== CATEGORY AND SERVICES LIST ENDS =========================== //
 
  $(document).on("click","#bookApp", function(e){  
    e.preventDefault();
    var formData = new FormData;
    var service_categorie_form = $('.servCat option:selected').map(function(){return this.value;}).get();
    var service_form = $('.serv option:selected').map(function(){return this.value;}).get();
    var addon_service_form = $("input[type=checkbox]:checked").map(function(){return $(this).val();}).get();

    // alert(service_form);
    console.log(service_form);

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
        $('#servicePaymentModal').modal('show');
        $('#tAmt').html(data); 
      },
      error: function(data){
        console.log("error");
        console.log(data); 
      }
    });  
  }); 

  $('#proceedPay').on('click',function(){ 
    // alert('submit');
    $('#BookAppointmentId').submit();
  });
</script>
@stop
@endsection