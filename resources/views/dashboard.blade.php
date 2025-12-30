@extends('admin-master')
@section('title','Admin | Dashboard')
@extends('admin-navbar')
@extends('admin-sidebar')
@extends('admin-footer')
@section('content')
<!-- Content Wrapper. Contains page content -->
<style type="text/css">
  .transbox {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%,-50%);
    background-color: ##C03D39;
    opacity: 1;
    font-size: 14px;
    width: 100%;
    padding: 10px;
    text-align: center;
  }
</style>
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0">Appointment Management System</h1>
        </div><!-- /.col -->
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="https://evcharging-admin.powerlogixtech.com/dashboard">Home</a></li>
            <li class="breadcrumb-item active">Dashboard</li>
          </ol>
        </div><!-- /.col -->
      </div><!-- /.row -->
    </div><!-- /.container-fluid -->
  </div>
  <!-- /.content-header -->

  <!-- Main content -->
  <div class="container mt-5">
    <div class="row">

      <div class="col-sm-4">
        <div class="card border-secondary mb-3" style="max-width: 18rem;">
          <div class="card-header">Total Service</div>
          <div class="card-body text-secondary">
            <!-- <h5 class="card-title">Secondary card title</h5> -->
            <h2 class="card-text">{{$count_data[0]}}</h2>
          </div>
        </div>
      </div>

      <div class="col-sm-4">
        <div class="card border-secondary mb-3" style="max-width: 18rem;">
          <div class="card-header">Total Addon Service</div>
          <div class="card-body text-secondary">
            <!-- <h5 class="card-title">Secondary card title</h5> -->
            <h2 class="card-text">{{$count_data[1]}}</h2>
          </div>
        </div>
      </div>

      <div class="col-sm-4">
        <div class="card border-secondary mb-3" style="max-width: 18rem;">
          <div class="card-header">Total Tag</div>
          <div class="card-body text-secondary">
            <!-- <h5 class="card-title">Secondary card title</h5> -->
           <h2 class="card-text">{{$count_data[2]}}</h2>
          </div>
        </div>
      </div>

     <!--  <div class="col-sm-3">
        <div class="card border-secondary mb-3" style="max-width: 18rem;">
          <div class="card-header">Total Map</div>
          <div class="card-body text-secondary">
            <h5 class="card-title">Secondary card title</h5>
            <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card's content.</p>
          </div>
        </div>
      </div> -->

    </div>
  </div>
  <!-- /.content -->
</div>
@endsection