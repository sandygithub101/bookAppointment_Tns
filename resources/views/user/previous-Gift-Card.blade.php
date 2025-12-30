@extends('user.user-master')
@extends('user.user-navbar')
@extends('user.user-footer')
@section('title','USER | Previous-Gift-Card')
@section('content') 
<div class="container">
  <div id="loder" class="d-none"><img src="https://book-tns.tzisolutions.com/loader.gif" style="position: absolute;left: 50%;top: 25%;z-index: 99;width: 100px;"></div>
  <div class="row">

    <div class="col-12 d-flex justify-content-center">
      <h2 class="text-center mt-5">Previous-Gift-Card</h2>
    </div>

    <div class="row" id="card">

    </div>

  </div>
</div>
<script type="text/javascript">
  $(document).ready(function(){
    $.ajaxSetup({
      headers:{ 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')}
    });

    get_user_gift_card();
    $('#loder').removeClass('d-none');
  });


  function get_user_gift_card(){

    var table=``;
    var i=0;
    $.ajax({
      url:"{{URL::to('user/ajax/get_user_gift_card')}}",
      type:"GET",
      success:function(resp){
        console.log(resp);
        var count = resp[0].length;
        for(; i < count; i++){
          table+=`<div class="col-12 col-sm-6 col-md-4 col-lg-3 col-xl-3 col-xxl-3">`;
          table+=`<div class="card">`;
          
          if(typeof(resp[1][i][0]) != "undefined" && resp[1][i][0] !== null)
          {
            table+=`<img class="card-image-top" src="https://book-tns.tzisolutions.com/${resp[1][i][0].template_image}"style="height: 150px;">`;
          }else{
            table+=`<img class="card-image-top" src="https://causeofaction.org/wp-content/uploads/2013/09/Not-available.gif" style="height: 150px;">`;
          }
          //table+=`</div>`;
          table+=`<div class="card-body">`;
          table+=`<div class="card-title">Hello ${resp[0][i].recipient_name},</div>`;
          //table+=`<div class="card-text"> ${resp[0][i].recipient_message}</div>`;  
          table+=`<div class="gift-card__amount">Gift Card Amount - $${resp[0][i].gift_amount}</div>`; 
          table+=`<div class="gift-card__code">${resp[0][i].gift_card_number}</div>`; 

          if(typeof(resp[2][i][0]) != "undefined" && resp[1][i][0] !== null)
          {
            table+=`<div class="gift-card__msg">Payment Status<br>${resp[2][i][0].status}</div>`;
          }else{
            table+=`<div class="gift-card__msg">Payment Status<br>N/A</div>`;
          }

          table+=`</div>`;
          table+=`</div>`;
          table+=`</div>`;
        }
        $('#card').html(table);
        $('#loder').addClass('d-none');

      }
    });
  }
</script>
@endsection