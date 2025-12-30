@extends('admin-master')
@section('title','Admin | Client Details')
@extends('admin-navbar')
@extends('admin-sidebar')
@extends('admin-footer')
@section('content')
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <div id="loder" class="d-none"><img src="https://book-tns.tzisolutions.com/loader.gif" style="position: absolute;left: 50%;top: 50%;z-index: 99;width: 80px;"></div>
  <!-- Modal -->
  <div class="modal fade" id="GiftCardModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
      <div class="modal-content">
        <div class="modal-header">
          <h1 class="modal-title fs-5" id="exampleModalLabel">Gift Card Details</h1>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body" id="gift_card_modal">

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
          <h1>{{ __('Client Details') }}</h1>
          <p>Client Details</p>
        </div><!-- /.col -->
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="">Home</a></li>
            <li class="breadcrumb-item active">Client Details</li>
          </ol>
        </div><!-- /.col -->
      </div><!-- /.row -->
    </div><!-- /.container-fluid -->
  </div>
  <!-- /.content-header -->

  <!-- Main content -->
  <section class="content">

    <div class="container">
      <div class="row">
        <div class="col-sm-6">

          <div class="card">
            <div class="card-header">
              <h3>Client Details</h3>
            </div>
            <div class="card-body" id="data_for_update">
              <h4 class="card-title">Name :- {{$User_Details->name}}</h4>
              <h5 class="card-text">Email :- {{$User_Details->email}}</h5>
              <p class="card-text">Address :- {{$User_Details->address. '-'.$User_Details->city . '-'.$User_Details->state . '-'.$User_Details->postal_code . '-'.$User_Details->country}}</p>
            </div>
            <div class="card-footer text-right"  style="cursor: pointer;color: #2d933d;"><button class="d-none btn btn-warning" id="cancel">Cancel</button>&nbsp;&nbsp;&nbsp;<button id="getUserDetail" class="btn btn-success" data-id="{{$User_Details->id}}" >Edit..</button></div>
          </div>

        </div>

        <div class="col-sm-6">

         <div class="card">
          <div class="card-header">
            <h3>Client Gift Card Detail</h3>
            <div> <label>Search by Gift Card Number</label> <input type="text" name="" value="" id="search-gift" class="form-control"><button class="btn btn-warning mt-3" id="filter" data-id="{{$User_Details->id}}">Search</button> </div>
          </div>
          <div class="row px-2 my-2" >
            <table class="table table-bordered">
             <thead>
              <tr>
                <th>Gift Code</th>
                <th>Amount</th>
              </tr>
            </thead>
            <tbody id="all-gift-card"> 
              @foreach($Gift_card_Details as $data)
              <tr><td class="single-card" data-id="{{$data->id}}" style="cursor: pointer;color: #0389d9;">{{$data->gift_card_number}}</td>
                <td>{{$data->gift_amount}}</td></tr>
                @endforeach
              </tbody> 
            </table>
          </div>
          <div class="card-footer text-right"><button id="view-all" class="btn btn-success" data-id="{{$User_Details->id}}">View All</button></div>
        </div>

      </div>

    </div>
  </div>  


</div>
</section>
</div>

<!-- /.content-wrapper -->
@section('serviceJsFile')
<script>

  $(document).ready(function() { 
    $('#search-gift').val('');
    var text = $('#data_for_update').html();
    var filterFlag = 0;
    $.ajaxSetup({
      headers:{
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      }
    });

    $(document).on('click','#filter',function(){
      var gift_code = $('#search-gift').val();
      var id = $('#filter').data('id');
      $('#loder').removeClass('d-none');
      $('#view-all').attr('disabled','ture');
      Show_All_Gift_Card(id,gift_code);
    });

    $(document).on('click','#view-all',function(){
     var id = $(this).data('id');
     $('#loder').removeClass('d-none');
     $('#view-all').attr('disabled','ture');
     Show_All_Gift_Card(id);

   });

    $(document).on('click','#cancel',function(){
     $('#getUserDetail').text('Edit..');
     $('#cancel').addClass('d-none');
     $('#getUserDetail').removeClass('update_user_details');
     old_html(text);

   });

    $(document).on('click','#getUserDetail',function(){
      $('#loder').removeClass('d-none');
      var id = $('#getUserDetail').data('id');
      $('#getUserDetail').attr('disabled','ture');
      $('#getUserDetail').text('Submit..');
      $('#cancel').removeClass('d-none');
      $('#getUserDetail').addClass('update_user_details');
      get_details(id);
    });

    $(document).on('click','.update_user_details',function(){
      var id         = $(this).data('id');
      var name        =$('#name').val();
      var email       =$('#email').val();
      var address     =$('#address').val();
      var city        =$('#city').val();
      var state       =$('#state').val();
      var postal_code =$('#postal_code').val();
      edit_user_details(id,name,email,address,city,state,postal_code);
    });


    function get_details(id){
      var table=``;
      $.ajax({
        url:"{{ URL::to('manage/ajax/get_user_details') }}",
        type:"GET",
        data:{id:id},
        success:function(resp){
          table+=`<form id="user-detail-form" data-parsley-validate=""><table class="table table-bordered"><tbody>`;
          table+=`<tr><th>Name</th><td>        <input type="text" class="form-control" required id="name"        value="${resp.name}"></td></tr>`;
          table+=`<tr><th>Email</th><td>       <input type="text" class="form-control" required id="email"       value="${resp.email}"></td></tr>`;
          table+=`<tr><th>Address</th><td>     <input type="text" class="form-control" required id="address"     value="${resp.address}"></td></tr>`;
          table+=`<tr><th>City</th><td>        <input type="text" class="form-control" required id="city"        value="${resp.city}"></td></tr>`;
          table+=`<tr><th>State</th><td>       <input type="text" class="form-control" required id="state"       value="${resp.state}"></td></tr>`;
          table+=`<tr><th>Postal Code</th><td> <input type="text" class="form-control" required id="postal_code" value="${resp.postal_code}"></td></tr>`;
          table+=`</tbody></table><form>`;
          $('#data_for_update').html(table);
          $('#loder').addClass('d-none');
          $('#getUserDetail').prop('disabled',false);
        }
      });
    }

    function edit_user_details(id,name,email,address,city,state,postal_code){
      var table=``;
      $.ajax({
        url:"{{ URL::to('manage/ajax/update_user_details') }}",
        type:"POST",
        data:{
          'id':id,
          'name':name,
          'email':email,
          'address':address,
          'city':city,
          'state':state,
          'postal_code':postal_code
        },
        success:function(resp){
          if(resp[0]==200){
            table+=`<h4 class="card-title">Name :- ${resp[1].name}</h4>`;
            table+=`<h5 class="card-text">Email :- ${resp[1].email}</h5>`;
            table+=`<p class="card-text">Address :- ${resp[1].address}-${resp[1].city}-${resp[1].state}-${resp[1].country}-${resp[1].postal_code}-${resp[1].country}</p>`;
            Swal.fire(
              'Updated!',
              'User Details update successfully!',
              'success'
              )
            $('#data_for_update').html(table);
            $('#cancel').addClass('d-none');
            $('#getUserDetail').removeClass('update_user_details');
            $('#getUserDetail').text('Edit..');
            
          }
          if(resp==400){
            Swal.fire(
              'Not Change!',
              'User Details not Change!',
              'info'
              )
            $('#getUserDetail').removeClass('update_user_details');
            $('#getUserDetail').text('Edit..');
            $('#loder').addClass('d-none');
            $('#cancel').addClass('d-none');
            old_html(text);
          }

        }
      });
    }

    function old_html(text){
      $('#data_for_update').html(text);
    }

    function Show_All_Gift_Card(id,gift_code=''){
      var table=``;
      var i=0;
      $.ajax({
        url:"{{ URL::to('manage/ajax/Show_All_Gift_Card') }}",
        type:"GET",
        data:{'id':id,'gift_code':gift_code},
        success:function(resp){
          var count=resp.length;
          if(count==''){
            table+=`<tr><td colspan="2"><h3 style="text-align: center;">Data Not Found!</h3></td></tr>`;
          }else{
            for(; i < count; i++){
             table+=`<tr><td class="single-card" data-id="${resp[i].id}" style="cursor: pointer;color: #0389d9;">${resp[i].gift_card_number}</td>`;
             table+=` <td>${resp[i].gift_amount}</td></tr>`;
           }
         }

         $('#loder').addClass('d-none');
         $('#all-gift-card').html(table);


       }
     });

    }

    $(document).on('click','.single-card',function(){
      var card_id = $(this).data('id');
      var table=``;
      var i=0;
      $.ajax({
        url:"{{ URL::to('manage/ajax/Show_Gift_Card_detail') }}",
        type:"GET",
        data:{'id':card_id},
        success:function(resp){
          table+=`<table class="table table-bordered">`;
          table+=`<tr><th>Recipient name</th>    <td>${resp[0][0].recipient_name}</td></tr>`;
          table+=`<tr><th>Recipient message</th> <td>${resp[0][0].recipient_message}</td></tr>`;
          table+=`<tr><th>Gift amount</th>       <td>${resp[0][0].gift_amount}</td></tr>`;
          table+=`<tr><th>Buyer Name</th>        <td>${resp[0][0].user_name}</td></tr>`;
          table+=`<tr><th>Email</th>             <td>${resp[0][0].user_email_address}</td></tr>`;
          table+=`<tr><th>Gift card number</th>  <td>${resp[0][0].gift_card_number}</td></tr>`;
          table+=`<table>`;
          var count=resp[1].length;
          table+=`<h3>Transaction Details</h3>`;
          table+=`<table class="table table-bordered">`;
          table+=`<thead><tr> <th>Gift Code</th> <th>Status</th> <th>Date</th> <th>Time</th> </tr></thead><tbody>`;
          for(; i < count; i++){
            table+=`<tr> <td>${resp[1][i].gift_card_number}</td> <td>${resp[1][i].status}</td> <td>${resp[1][i].date}</td> <td>${resp[1][i].time}</td> </tr>`;
          }
          table+=`</tbody></table>`;
          $('#gift_card_modal').html(table);
          $('#GiftCardModal').modal('show');
        }
      });
    });

    $(function () {
      $('#user-detail-form').parsley().on('field:validated', function() {
        var ok = $('.parsley-error').length === 0;
        $('.bs-callout-info').toggleClass('hidden', !ok);
        $('.bs-callout-warning').toggleClass('hidden', ok);
      })
      .on('form:submit', function() {
    return false; // Don't submit form for this demo
  });
    });

  });

</script>
@stop
@endsection