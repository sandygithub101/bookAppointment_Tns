@extends('user.user-master')
@section('title','Payment')
@extends('user.user-navbar')
@extends('user.user-footer')
@section('content')
<style type="text/css"> 
    .container .form-row {
    display: flex;
    flex-direction: row;
    flex-wrap: wrap;
    justify-content: space-between;
    }
    
    .container .form-row.top-row {
    margin-top: 16px;
    }
    
    .input-errors {
    font-size: 12px;
    position: absolute;
    margin-left: 5px;
    margin-top: 54px;
    color: red;
    }
    
    .container .form-row .field {
    box-sizing: border-box;
    border: 1px solid #DEE0E1;
    border-radius: 3px;
    height: 55px;
    margin-bottom: 30px;
    padding: 14px;
    width: 100%;
    }
    
    .container .button-container {
    display: flex;
    flex-direction: row;
    justify-content: center;
    }
    
    .container .button-container button {
    background-color: #228800;
    border: none;
    border-radius: 3px;
    color: #FFFFFF;
    display: block;
    height: 47px;
    width: 300px;
    }
    
    #payment-request-button {
    width: 160px;
    height: 40px;
    margin: 0 auto;
    }
    
    
    .hr {
    width: 100%; 
    height: 10px; 
    border-bottom: 1px solid black; 
    text-align: center;
    margin: 20px 0;
    }
    
    .hr span {
    font-size: 10px; 
    background-color: #FFF; 
    padding: 0 10px;
    }
    
</style>
<div class="container">
    <main>
        <div class="row">
            <div class="col-md-12 my-4">
                @if(session()->has('message'))
                <div class="alert alert-success">
                    {{ session()->get('message') }}
                </div>
                @endif  
            </div>
            <center><h1>Make Payment</h1></center>
            <div class="col-md-12 my-4">
                @if($errors->any())
                <div class="alert alert-warning" role="alert">
                    {{$errors->first()}}
                </div> 
                @endif
            </div>
            <div class="row my-4"> 
                <div class="col-md-6 mx-auto">
                    <table class="table table-bordered">
                        <tr>
                            <th>Payable Amount</th>
                            <td><i class="fa fa-dollar-sign"></i> {{session('service_total_amount')}}</td>
                        </tr>
                        <tr>
                            <th>Payment Detail</th>
                            <td><i class="fa fa-gifts"></i> Payment for appointment</td>
                        </tr>
                        <tr>
                            <th>Enter Amount you want to pay min amount $1</th>
                            <td><input type="text" value= "{{session('service_total_amount')}}" name="minAmt" id="minAmt" class="form-control"></td>
                        </tr>
                    </table>
                </div> 
            </div>
            <div class="col-md-3"></div>
            <div class="col-md-6">
                @if(!empty(auth()->user()->customer_id))         
                <form action="{{ url('user/chargeWithCustomerId') }}" method="post" id="direct-payment-form">
                    @csrf 
                    <input type="hidden" name="customerId" value="{{auth()->user()->customer_id}}">
                    <div class="button-container">
                        <button>Submit Payment</button>
                    </div>
                </form> 
                @else
                <form action="{{ url('user/charge') }}" method="post" id="payment-form">
                    @csrf
                    <div class="form-row top-row">
                        <div id="card-number" class="field full-width"></div>
                        <div class="input-errors" id="card-number-errors" role="alert"></div>
                    </div>
                    
                    <div class="form-row">
                        <div id="card-date" class="field third-width"></div>
                        <div class="input-errors" id="card-date-errors" role="alert"></div>
                    </div>
                    
                    <div class="form-row">
                        <div id="card-cvv" class="field third-width"></div>
                        <div class="input-errors" id="card-cvv-errors" role="alert"></div>
                    </div>
                    
                    <div class="form-row">
                        <div id="card-postal-code" class="field third-width"></div>
                        <div class="input-errors" id="card-postal-code-errors" role="alert"></div>
                    </div>
                    
                    <!-- Used to display form errors. -->
                    <div id="card-errors" role="alert"></div>
                    
                    <!-- Testing -->
                    <div id="card-response" role="alert"></div>
                    <div class="form-check float-left">
                        <input class="form-check-input" type="checkbox" value="" id="flexCheckDefault">
                        <label class="form-check-label" for="flexCheckDefault">You want to save your card for future transactions.
                        </label>
                    </div>
                    
                    <div class="button-container">
                        <div class="d-flex justify-content-center">
                            <div class="spinner-border" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                        </div>
                        <button id="payButton">Submit Payment</button>
                    </div>
                </form>       
                @endif 
            </div>
            <div class="col-md-3"></div>
            <form action="{{ url('user/chargeWithCustomerId') }}" method="post" id="customer-id-payment-form">
                @csrf 
            </form>
        </div> 
    </main>
</div>
@section('cloverJsFile')
<script type="text/javascript">  
    $.ajaxSetup({
        headers:{
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
    $('.spinner-border').hide();
    const clover = new Clover('{{env("CLOVER_PUBLIC_TOKEN")}}');
    const elements = clover.elements();
    const styles = {
        body: {
            fontFamily: 'Roboto, Open Sans, sans-serif',
            fontSize: '16px',
        },
        input: {
            fontSize: '16px',
        },
    };
    const cardNumber = elements.create('CARD_NUMBER', styles);
    const cardDate = elements.create('CARD_DATE', styles);
    const cardCvv = elements.create('CARD_CVV', styles);
    const cardPostalCode = elements.create('CARD_POSTAL_CODE', styles);
    
    cardNumber.mount('#card-number');
    cardDate.mount('#card-date');
    cardCvv.mount('#card-cvv');
    cardPostalCode.mount('#card-postal-code');  
    
    const cardResponse = document.getElementById('card-response');
    
    const displayCardNumberError = document.getElementById('card-number-errors');
    const displayCardDateError = document.getElementById('card-date-errors');
    const displayCardCvvError = document.getElementById('card-cvv-errors');
    const displayCardPostalCodeError = document.getElementById('card-postal-code-errors');
    
    // Handle real-time validation errors from the card Element.
    cardNumber.addEventListener('change', function(event) {
        console.log(`cardNumber changed ${JSON.stringify(event)}`);
        displayCardNumberError.innerHTML = event.CARD_NUMBER.error || '';
    });
    
    cardNumber.addEventListener('blur', function(event) {
        console.log(`cardNumber blur ${JSON.stringify(event)}`);
        displayCardNumberError.innerHTML = event.CARD_NUMBER.error || '';
    });
    
    cardDate.addEventListener('change', function(event) {
        console.log(`cardDate changed ${JSON.stringify(event)}`);
        displayCardDateError.innerHTML = event.CARD_DATE.error || '';
    });
    
    cardDate.addEventListener('blur', function(event) {
        console.log(`cardDate blur ${JSON.stringify(event)}`);
        displayCardDateError.innerHTML = event.CARD_DATE.error || '';
    });
    
    cardCvv.addEventListener('change', function(event) {
        console.log(`cardCvv changed ${JSON.stringify(event)}`);
        displayCardCvvError.innerHTML = event.CARD_CVV.error || '';
    });
    
    cardCvv.addEventListener('blur', function(event) {
        console.log(`cardCvv blur ${JSON.stringify(event)}`);
        displayCardCvvError.innerHTML = event.CARD_CVV.error || '';
    });
    
    cardPostalCode.addEventListener('change', function(event) {
        console.log(`cardPostalCode changed ${JSON.stringify(event)}`);
        displayCardPostalCodeError.innerHTML = event.CARD_POSTAL_CODE.error || '';
    });
    
    cardPostalCode.addEventListener('blur', function(event) {
        console.log(`cardPostalCode blur ${JSON.stringify(event)}`);
        displayCardPostalCodeError.innerHTML = event.CARD_POSTAL_CODE.error || '';
    });
    
    // TODO: Register event handlers
    const form = document.getElementById('payment-form');
    form.addEventListener('submit', function(event) {
        event.preventDefault();
        $(".spinner-border").show();
        $("#payButton").hide();
        clover.createToken()
        .then(function(result) {
            if (result.errors) {
                Object.values(result.errors).forEach(function (value) {
                    console.log(value);
                });
                } else {
                // alert(result.token);
                var tokenData = result.token;
                const swalWithBootstrapButtons = Swal.mixin({
                    customClass: {
                        confirmButton: 'btn btn-success',
                        cancelButton: 'btn btn-danger'
                    },
                    buttonsStyling: false
                })
                
                //  swalWithBootstrapButtons.fire({
                //    title: 'Are you sure?',
                //    text: "You won't be able to revert this!",
                //    icon: 'warning',
                //    showCancelButton: true,
                //    confirmButtonText: 'Yes, save it!',
                //    cancelButtonText: 'No, cancel!',
                //    reverseButtons: true
                //  }).then((result) => {
                //    if (result.isConfirmed) {
                //      $.ajax({
                //        type: "POST",
                //        url: "ajax/createCustomerId",
                //        data: { 
                //          token: tokenData,
                //        },
                //        success: function(resultData) {
                //          if(resultData != ''){
                //            cloverCustomerIdHandler(resultData);
                //          }else{ 
                //            toastr["success"]("something went wrong")
                //          }
                //        },
                //      });
                //    } else if (
                //      /* Read more about handling dismissals below */
                //      result.dismiss === Swal.DismissReason.cancel
                //      ) { 
                //     cloverTokenHandler(tokenData);
                //   }
                // }) 
                if($("#flexCheckDefault").prop('checked') == true){
                    $.ajax({
                        type: "POST",
                        url: "ajax/createCustomerId",
                        data: { 
                            token: tokenData,
                        },
                        success: function(resultData) {
                            if(resultData != ''){
                                cloverCustomerIdHandler(resultData);
                                }else{ 
                                toastr["success"]("something went wrong")
                            }
                        },
                    });
                    }else{
                    cloverTokenHandler(tokenData);
                } 
                // cloverTokenHandler(result.token);
            }
            }).catch(function(data){
            console.log(data);
        });
    });
    
    
    // Submit the form with the token ID.
    function cloverTokenHandler(token) {
        // Insert the token ID into the form so it gets submitted to the server
        var form = document.getElementById('payment-form');
        var hiddenInput = document.createElement('input');
        hiddenInput.setAttribute('type', 'hidden');
        hiddenInput.setAttribute('name', 'cloverToken');
        hiddenInput.setAttribute('value', token);
        form.appendChild(hiddenInput);
        
        var hiddenInput_payment_type = document.createElement('input');
        hiddenInput_payment_type.setAttribute('type', 'hidden');
        hiddenInput_payment_type.setAttribute('name', 'payment_type');
        hiddenInput_payment_type.setAttribute('value', 'appointment_details');
        form.appendChild(hiddenInput_payment_type);
        
        var hiddenInput_minAmt = document.createElement('input');
        hiddenInput_minAmt.setAttribute('type', 'hidden');
        hiddenInput_minAmt.setAttribute('name', 'appointment_amount');
        hiddenInput_minAmt.setAttribute('value',document.getElementById('minAmt').value );
        form.appendChild(hiddenInput_minAmt);
        
        //alert("token - "+document.getElementById('minAmt').value);
        form.submit();
    }
    
    
    // Submit the form with the Customer ID.
    function cloverCustomerIdHandler(customerId) {
        // Insert the Customer ID into the form so it gets submitted to the server
        var form = document.getElementById('customer-id-payment-form');
        var hiddenInput = document.createElement('input');
        hiddenInput.setAttribute('type', 'hidden');
        hiddenInput.setAttribute('name', 'customerId');
        hiddenInput.setAttribute('value', customerId);
        
        hiddenInput.setAttribute('payment_type', 'appointment_details');
        form.appendChild(hiddenInput);
        // alert("Customer Id - "+customerId);
        form.submit();
    }
</script>
@stop
@endsection