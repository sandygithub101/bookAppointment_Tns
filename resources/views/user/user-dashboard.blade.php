@extends('user.user-master')
@section('title','Dashboard')
@extends('user.user-navbar')
@extends('user.user-footer')
@section('content')
<div class="container my-4">
  <main class="text-center">
    <div class="row">
      <div class="col-md-12 my-4">
        <center><h1>Welcome {{ucfirst(auth()->user()->name)}}</h1></center>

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
      </div>
    </div>
  </div> 

<div class="container my-4">
  <main class="text-center">
    <div class="row">
      <div class="col-md-4 my-3 mx-auto">
        <div class="card text-center">
          <div class="card-header bg-white text-start">
            <h4 class="card-title text-secondary">
              Manage Gift Card
            </h4>
          </div>
          <div class="card-body p-5"> 
          <div class=""> 
            <a href="{{ url('user/gift-certificate') }}" class="h4 text-decoration-none text-secondary ">Purchase  New Gift Card &nbsp;<i class="fa fa-arrow-right"></i></a>
          </div>
          </div>
          <div class="card-footer bg-white border-0 text-muted">
            <a href="previous-Gift-Card" class="btn btn-sm float-end btn-outline-secondary">View Previous Gift Card &nbsp;&nbsp;<i class="fa fa-angle-right"></i></a>
          </div>
        </div>
      </div>
 <div class="col-md-4 my-3 mx-auto">
        <div class="card text-center">
          <div class="card-header bg-white text-start">
            <h4 class="card-title text-secondary">
              Manage Appointments
            </h4>
          </div>
          <div class="card-body p-5"> 
          <div class=""> 
            <a href="{{route('user.appointment')}}" class="h4 text-decoration-none text-secondary ">Make New Appointment &nbsp;<i class="fa fa-arrow-right"></i></a>
          </div>
          </div>
          <div class="card-footer bg-white border-0 text-muted">
            <a href="{{route('user.previous-appointment')}}" class="btn btn-sm float-end btn-outline-secondary">View Previous Bookings &nbsp;&nbsp;<i class="fa fa-angle-right"></i></a>
          </div>
        </div>
      </div>

    </div> 
  </main>
</div>
@endsection