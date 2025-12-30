@extends('user.user-master')
@extends('user.user-navbar')
@extends('user.user-footer')
@section('title','Home')
@section('content') 
<!-- Modal -->
<style type="text/css">
    .imageCard{
        width: 100%;
        height: auto;
    }
</style>
<div class="modal fade " id="previewModal" tabindex="-1" aria-labelledby="previewModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
          <div class="modal-header">
            <h1 class="modal-title fs-5" id="previewModalLabel">Preview Gift-Card</h1>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body mx-auto" id="modal-body">

        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal"><i class="fa fa-arrow-left"></i> Edit Details</button>
            <button type="button" id="form-submit" class="btn btn-sm btn-outline-success">Make Payment <i class="fa fa-arrow-right"></i></button>
        </div>
    </div>
</div>
</div>

<div class="content-wrapper">
    <h2 class="text-capitalize text-center my-4"  >Purchase A Gift Card</h4>
    <!-- Main content -->
    <div class="container mb-3">
    <div class="row">
    <!-- <div class="col-md-6 mx-auto">
        <div class="text-center alert alert-warning fade show" role="alert">
          
  <h4><strong>Black Friday Sale</strong></h4>
   <hr>
  On purchase of minimum $100 gift card, get a flat $20 bonus.  
 
</div>
    </div> -->
    </div>
    </div>
    <div class="container">
        <div class="bs-callout bs-callout-warning d-none">
          <h4>Oh snap!</h4>
          <p>This form seems to be invalid :(</p>
      </div>

      <div class="bs-callout bs-callout-info d-none">
          <h4>Yay!</h4>
          <p>Everything seems to be ok :)</p>
      </div>
      <div class="col-sm-6">
       <div class="form-group">
        <div id="occasion_label"><label>Select Occasion</label></div>
        <select  name="occasion" class="form-control" id="occasion_list"> 
        </select>
        {!!$errors->first("occasion", "<span class='text-danger'>:message</span>")!!}
    </div>
</div>

<div class="row"> 
    <div class="col-md-7">
        <div class="carousel-wrap">
            <div class="owl-carousel" id="slider">
            </div>
        </div>  
        <div class="d-flex justify-content-center">
            <div class="text-center mb-5" style="border: 1px solid #d0d0d0;background-color: #ebebeb;height: auto;width: 100%;">
                <img id="box-img" data-template_id="" src="https://book-tns.tzisolutions.com/uploads/dummy.png" style="height: auto;width: 100%;z-index: 10;position: relative;"> 
            </div>
        </div>
    </div>

    <?php $count= 1;?>
    <div class="col-md-4">
        <form action="{{ route('create.gift_card') }}" method="POST" enctype="multipart/form-data" id="giftCardForm">
            <?php $errorElm = "erromElement".$count++;?>

            <div class="container-fluid"> 
                <div class="row"> 
                    <div class="col-md-12 mb-3">


                        <label for="" class="form-label">To (Recipient's name)</label>
                        <div class="input-group">
                           <span class="input-group-text"><i class="fa fa-user fa-fw" aria-hidden="true"></i></span>
                           <input data-parsley-class-handler="#<?php echo $errorElm; ?>" data-parsley-errors-container="#<?php echo $errorElm; ?>" type="text" name="recipient_name" class="form-control" value="{{session('recipient_name')}}" id="recipient_name" placeholder="Recipient's name" required="true">
                       </div>
                       <div id="<?php echo $errorElm; ?>" class="error-group "></div>
                   </div>
                   <?php $errorElm = "erromElement".$count++;?>
                   <div class="col-md-12 mb-3">
                    <label for="" class="form-label">Recipient's Email address</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fa fa-email fa-fw" aria-hidden="true"></i></span>
                        <input  data-parsley-class-handler="#<?php echo $errorElm; ?>" data-parsley-errors-container="#<?php echo $errorElm; ?>"  type="text" name="payer_email" class="form-control" id="payer_email" value="{{session('user_email_address')}}" placeholder="Email address" required="true">
                    </div>
                    <div id="<?php echo $errorElm; ?>" class="error-group "></div>
                </div>
                <?php $errorElm = "erromElement".$count++;?>
                <div class="col-md-12 mb-3">
                    <label for="" class="form-label">Your Special Message</label>

                    <div class="input-group">
                        <span class="input-group-text"><i class="fa fa-comment fa-fw" aria-hidden="true"></i></span>
                        <textarea data-parsley-class-handler="#<?php echo $errorElm; ?>" data-parsley-errors-container="#<?php echo $errorElm; ?>"  class="form-control" name="recipient_massage"  rows="4" cols="50" id="recipient_massage" placeholder="type your message..." required="true">{{session('recipient_message')}}</textarea>
                    </div>
                    <div id="<?php echo $errorElm; ?>" class="error-group "></div>
                </div>
                <?php $errorElm = "erromElement".$count++;?>
                <div class="col-md-12 mb-3">
                 <label for="" class="form-label">Gift Card Amount</label>
                 <div class="input-group">
                   <span class="input-group-text"><i class="fa fa-dollar-sign"></i></span>
                   <input data-parsley-class-handler="#<?php echo $errorElm; ?>" data-parsley-errors-container="#<?php echo $errorElm; ?>"  type="text" name="gift_amount" class="form-control" value="{{session('gift_amount')}}" id="gift_amount" placeholder="CAD 0.00" required="true"> 
               </div>
               <div id="<?php echo $errorElm; ?>" class="error-group "></div>
               @if(!empty(session('after_coupon_amt')))
               <span style="font-size:15px;color:green;" class="" id="hurrey">Great! Discount offer applied successfully. New applicable discount after offer is <span style="color:green;" id="afterCoupon">{{session('after_coupon_amt')}}</span></span>
               <input type="hidden" id="after_coupon_amt" name="after_coupon_amt" value="{{session('after_coupon_amt')}}">
               @else
               <span style="font-size:15px;color:green;" class="d-none" id="hurrey">Great! Discount offer applied successfully. New applicable discount after offer is <span style="color:green;" id="afterCoupon"></span></span>
               <input type="hidden" id="after_coupon_amt" name="after_coupon_amt" value="">
               @endif
           </div>
           <?php $errorElm = "erromElement".$count++;?>
           <div class="col-md-12 mb-3">
               <label for="" class="form-label">From (your name)</label>
               <div class="input-group">
                <span class="input-group-text"><i class="fa fa-user"></i></span>
                <input data-parsley-class-handler="#<?php echo $errorElm; ?>" data-parsley-errors-container="#<?php echo $errorElm; ?>"  type="text" name="payer_name" id="payer_name" class="form-control" value="{{session('user_name')}}" placeholder="Your name" required="true">

            </div>
            <div id="<?php echo $errorElm; ?>" class="error-group "></div>
        </div>
        <?php $errorElm = "erromElement".$count++;?>
        <div class="col-md-12 mb-3">
            <!-- <div class="form-group">
                 <span><b>How would you prefer to give your gift?</b></span>
                <input type="radio" checked="" name="send_via_email" id="send_via_email"><span>Send via email</span><br>
                <span>You can send directly to the recipient or to yourself for printing at home later.</span>
            </div> -->
            <!-- <br> 
            <div class="form-group">
                <label for="" class="form-label">Send date</label>
                <input type="date" name="date" value="{{session('date')}}" id="date" class="form-control">
            </div> -->
            <!-- <div class="form-group">
                <label for=""></label>
                <input type="radio" name="" name="print_upon_purchase" id="print_upon_purchase"><span>Print upon purchase</span><br>
            </div> -->
            <hr>
            <button class="btn btn-sm float-end btn-outline-secondary" id="preview-details" >Preview Gift Card <i class="fa fa-arrow-right"></i> </button>

            <!-- <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#previewModal">  Launch demo modal</button> -->
        </div>

        @csrf
        <div class="col-md-12 mb-3">
            <input type="hidden" name="form_occasion_id"         id="form_occasion_id">
            <input type="hidden" name="form_template_id"         id="form_template_id">
            <input type="hidden" name="form_recipient_name"      id="form_recipient_name">
            <input type="hidden" name="form_recipient_massage"   id="form_recipient_massage">
            <input type="hidden" name="form_gift_amount"         id="form_gift_amount">
            <input type="hidden" name="form_payer_name"          id="form_payer_name">
            <input type="hidden" name="form_send_via_email"      id="form_send_via_email">
            <input type="hidden" name="form_payer_email"         id="form_payer_email">
            <input type="hidden" name="form_date"                id="form_date">
            <input type="hidden" name="form_print_upon_purchase" id="form_print_upon_purchase">
            <input type="hidden" name="form_gift_card_couppon" id="form_gift_card_couppon">
        </div>
    </div>
</div>
</form>
<!-- <input type="hidden" value="{{env('GIFT_PREFIX')}}" id="GIFT_PREFIX"> -->
</div>
</div>

</div>

@section('gift_js')

<script type="text/javascript"> 
    toastr.options = {
      "closeButton": false,
      "debug": false,
      "newestOnTop": false,
      "progressBar": false,
      "positionClass": "toast-top-right",
      "preventDuplicates": false,
      "onclick": null,
      "showDuration": "300",
      "hideDuration": "1000",
      "timeOut": "5000",
      "extendedTimeOut": "1000",
      "showEasing": "swing",
      "hideEasing": "linear",
      "showMethod": "fadeIn",
      "hideMethod": "fadeOut"
    }

  $('#giftCardForm').parsley( );
  $(document).ready(function(){

    $.ajaxSetup({  headers:{ 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')  }});
    get_occasion_list();
    get_template();
    get_gift_card_number();
}); 

  $(document).on('change','#occasion_list',function(){
    $('.owl-carousel').owlCarousel('destroy');
    var occasion_id = $('#occasion_list option:selected').val();
    get_template(occasion_id);

});
//suraj comt
// $("#gift_amount").keyup (function (e) {
//     var giftAmount = parseInt($(this).val()); 
//     if(giftAmount > 99){
//         var giftAmountAfterCoupon = giftAmount+20;
//         $('#hurrey').removeClass('d-none');
//         $('#afterCoupon').html('CAD '+giftAmountAfterCoupon);
//         $('#after_coupon_amt').val(giftAmountAfterCoupon);
//         toastr["success"]("Great! Discount coupon applied successfully.")
//         // alert (giftAmount);
//     }else if(giftAmount < 99){
//         $('#hurrey').addClass('d-none');
//         $('#afterCoupon').html('');
//         $('#after_coupon_amt').val('');
//     }
// });
  function get_occasion_list(){  
    let i = 0;
    var selected='';
    var categories_list=`<option value=''>Select Occasion</option>`;
    $.ajax({
        url:"{{URL::to('manage/get_occasion_list')}}",
        type:"GET",
        success:function(resp){
            var count = resp.length
            for (; i < count; i++){
                if(i==0){
                    selected="selected";
                }
                categories_list+=`<option value='${resp[i].id}'>${resp[i].occasion_name}</option>`;
            }
            $('#occasion_list').html(categories_list);
        }
    });
}

$(document).on('click','.template_img',function(){
    $('#box-img').attr('data-template_id', '');
    var src = $(this).attr('src');
    var template_id = $(this).data('template_id');
    $('#box-img').attr('src', src);
    $('#box-img').attr('data-template_id', template_id);


});

$(document).on('click','#preview-details',function(event){
    event.preventDefault();


    $('#giftCardForm').parsley().validate();



});

$('#giftCardForm').parsley().on('form:success', function() { 
        // $('#form-service').parsley();
    var showAmount ='';
    var occasion_id         = $('#occasion_list option:selected').val();
    var template_id         = $('#box-img').attr('data-template_id');
    var recipient_name      = $('#recipient_name').val();
    var recipient_massage   = $('#recipient_massage').val();
    var gift_amount         = $('#gift_amount').val();
    var gift_amount_new         = $('#after_coupon_amt').val();
    var payer_name          = $('#payer_name').val();
    var send_via_email      = $('#send_via_email').val();
    var payer_email         = $('#payer_email').val();
    var date                = $('#date').val();
    var print_upon_purchase = $('#print_upon_purchase').val();
    var form_gift_card_couppon = $('#form_gift_card_couppon').val();

    if(gift_amount_new != ''){
        showAmount = gift_amount_new;
    }else{
        showAmount = gift_amount;
    }
    if(template_id == ''){
        toastr["warning"]("Alert! Please choose selected occasion template.")
        return false;
    }
        // if(recipient_name!='' && recipient_massage!='' && gift_amount!='' && payer_name!='' && payer_email!='' && date!=''){
    $('#form_occasion_id').val(occasion_id);
    $('#form_template_id').val(template_id);
    $('#form_recipient_name').val(recipient_name);
    $('#form_recipient_massage').val(recipient_massage);
    $('#form_gift_amount').val(gift_amount);
    $('#form_payer_name').val(payer_name);
    $('#form_send_via_email').val(send_via_email);
    $('#form_payer_email').val(payer_email);
    $('#form_date').val(date);
    $('#form_print_upon_purchase').val(print_upon_purchase);
            // $('#form_gift_card_couppon').val();

    var src = $('#box-img').attr('src');

    var table=`<div class="gift-card">`;
    table+=`<div class="gift-card__image">`;
    table+=`<img src="" class="imageCard">`;
    table+=`</div>`;
    table+=`<section class="gift-card__content">`;

    table+=`<div class="gift-card__msg">Hello ${recipient_name},</div>`;
    table+=`<div class="gift-card__amount-remaining"> ${recipient_massage}</div>`;  
    table+=`<div class="gift-card__amount">Gift Card Amount - $${showAmount}</div>`; 
    table+=`<div class="gift-card__code">XXX XXX XXX</div>`; 
    table+=`<div class="gift-card__msg">From<br>${payer_name}</div>`;
    table+=`</section>`;
    table+=`</div>`;
    $('#modal-body').html(table);

    $(".imageCard").attr("src",""+src+"");

    $("#previewModal").modal('show');
});

$(document).on('click','#form-submit',function(){
    $('#giftCardForm').submit();
});


function get_template(occasion_id=''){  
    let i = 0;
    var slider=``;
    $.ajax({
        url:'{{route("get-data-via-occasion_id")}}',
        type:'POST',
        data:{'occasion_id':occasion_id},
        success:function(resp){
            if(occasion_id !=''){
                $('#slider').html(resp);
            }
            $('.owl-carousel').owlCarousel('refresh');
            MyowlCarousel();

            // setTimeout(MyowlCarousel,80);
            
        }

    });
}


function MyowlCarousel(){
    $('.owl-carousel').owlCarousel({
      loop: true,
      margin: 10,
      nav: true,
      navText: [
          "<i class='fa fa-chevron-left'></i>",
          "<i class='fa fa-chevron-right'></i>"
          ],
      autoplay: true,
      autoplayHoverPause: true,
      responsive: {
        0: {
          items: 1
      },
      600: {
          items: 3
      },
      1000: {
          items: 5
      }
  }
});
}

function get_gift_card_number(){
        var GIFT_PREFIX = $('#GIFT_PREFIX').val();
        $.ajax({
        url:"{{URL::to('manage/get_gift_card_number')}}",
        type:"GET",
        success:function(resp){
        var result=resp[0].gift_card_number.split('-');
        var n1 = parseInt(result[2]);
        var new_num=n1+1;
       // alert(new_num);
       console.log('temp gift card number - '+new_num);
        $('#form_gift_card_couppon').val(new_num);
        // console.log(result);
        }
        });
        }
</script>



@stop
@endsection 
