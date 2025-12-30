@extends('user.user-master')
@extends('user.user-navbar')
@extends('user.user-footer')
@section('title','USER | Transaction-History')
@section('content') 
<div class="container-fluid">
<div class="row">
<main>
  <h2 class="text-center mt-5">Transaction-History</h2>
    <table class="table table-responsive table-bordered hover mt-5">
    <thead>
      <tr>
        <th>id</th>
        <th>Clover Transaction Id</th>
        <th>Clover Ref Num</th>
        <th>Gclover Transaction Created</th>
        <th>Date</th>
        <th>Time</th>
      </tr>
    </thead>
    <tbody>
      @foreach($transaction_history as $data)
      <tr>
        <td>{{$data->id}}</td>
        <td>{{$data->clover_transaction_id}}</td>
        <td>{{$data->clover_ref_num}}</td>
        <td>{{$data->clover_transaction_created}}</td>
        <td>{{$data->date}}</td>
        <td>{{$data->time}}</td>
      </tr>
      @endforeach
    </tbody>
  </table>
</main>
</div>
</div>
@endsection