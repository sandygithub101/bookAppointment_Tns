@extends('user.user-master')
@section('title','Address Update')
@extends('user.user-navbar')
@extends('user.user-footer')
@section('content')
<div class="container-fluid">
  <main>
    <div class="row">
      <div class="col-md-12 my-4">
  <center><h3>Update Billing Address Details</h3></center>

       @if(session()->has('message'))
       <div class="alert alert-success">
        {{ session()->get('message') }}
      </div>
      @endif 
    </div> 
   
    <div class="col-md-6 mx-auto">
    <div class="card">
    <div class="card-body">
      <form action="{{ route('update.user')}}" method="POST">
        @csrf
        <div class="mb-3 mt-3">
          <label for="city">City</label>
          <input type="text" class="form-control" id="city" placeholder="Enter city" name="city" value="{{auth()->user()->city}}">
        </div>
        <div class="mb-3">
          <label for="state">State</label>
          <input type="text" class="form-control" id="state" placeholder="Enter state" name="state" value="{{auth()->user()->state}}" >
        </div>
        <div class="mb-3">
          <label for="state">Address</label>
          <input type="text" class="form-control" id="address" placeholder="Enter address" name="address" value="{{auth()->user()->address}}">
        </div>
        <div class="mb-3">
          <label for="state">Postal Code</label>
          <input type="text" class="form-control" id="postal_code" placeholder="Enter postal code" name="postal_code" value="{{auth()->user()->postal_code}}">
        </div>
        <div class="mb-3">
          <label for="state">Country Code</label>
          <input type="text" class="form-control" id="country" placeholder="Enter country code" name="country" value="{{auth()->user()->country}}">
        </div>
        <button type="submit" class="btn btn-md float-end btn-outline-secondary">Submit Details</button>
      </form>
    </div>
    </div>
    </div>
     
  </div> 
</main>
</div>
@endsection