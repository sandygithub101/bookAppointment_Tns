@extends('admin-master')
@section('title','Admin | Edit Addon Service')
@extends('admin-navbar')
@extends('admin-sidebar')
@extends('admin-footer')
@section('content')
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0"></h1>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{'dashboard'}}">Home</a></li>
                        <li class="breadcrumb-item active">Edit Addon Service</li>
                    </ol>
                </div><!-- /.col -->
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">
        <div class="row mt-5">
            <div class="col-lg-12 margin-tb">
                <div class="text-center">
                    <h2>Edit Addon Service</h2><br>
                </div>
                <div class="pull-right d-none">
                    <a class="btn btn-primary" href="{{ url('user-display') }}"> Back</a>
                </div>
            </div>
        </div>

        @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Whoops!</strong> There were some problems with your input.<br><br>
            <ul>
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif 
        @if ($message = Session::get('success'))
        <div class="alert alert-success">
            <p>{{ $message }}</p>
        </div>
        @endif 
        <form action="{{ url('manage/update-addon-service-details') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row">
                <div class="col-xs-2 col-sm-2 col-md-2"></div>
                <div class="col-xs-8 col-sm-8 col-md-8">
                    <div class="card p-3">
    <div class="row mt-3">
                          <div class="col-md-6">
                            <div class="form-group">
                                <label for="service_name">Service Name<span class="text-danger"> * </span></label>
                                <input type="text" name="service_name" class="form-control" value="{{$serviceDetails->addon_service_name}}" />
                                {!!$errors->first("service_name", "<span class='text-danger'>:message</span>")!!}
                            </div>
                        </div>
                        <div class="col-sm-6">
                         <div class="form-group">
                            <label>Service Amount</label>
                            <input type="text" name="service_amount" class="form-control" value="{{$serviceDetails->addon_service_amount}}" />
                                {!!$errors->first("service_amount", "<span class='text-danger'>:message</span>")!!}
                        </div>
                    </div> 

                     <div class="col-sm-6">
                         <div class="form-group">
                            <label>Service short desc</label>
                            <input type="text" name="service_short_desc" class="form-control" value="{{$serviceDetails->addon_service_short_desc}}" />
                                {!!$errors->first("service_short_desc", "<span class='text-danger'>:message</span>")!!}
                        </div>
                    </div> 

                    <div class="col-sm-6">
                         <div class="form-group">
                            <label>Service desc</label>
                            <input type="text" name="service_desc" class="form-control" value="{{$serviceDetails->addon_service_desc}}" />
                                {!!$errors->first("service_desc", "<span class='text-danger'>:message</span>")!!}
                        </div>
                    </div>

                     <div class="col-sm-6">
                         <div class="form-group">
                            <label>Service tag</label>
                            <input type="text" name="service_tag" class="form-control" value="{{$serviceDetails->addon_service_tag}}" />
                                {!!$errors->first("service_tag", "<span class='text-danger'>:message</span>")!!}
                        </div>
                    </div> 
                    <input type="hidden" name="id"  value="{{$serviceDetails->id}}">
                </div> 
</div>
</div> 
<div class="col-xs-2 col-sm-2 col-md-2"></div>
<div class="col-xs-12 col-sm-12 col-md-12 text-center">
    <button type="submit" class="btn btn-primary">Submit</button>
</div>
</div>

</form>
</section>
</div>
@section('createEvcsJs')
<script>
  $(document).ready(function() {
    $('select').select2();
    getLocation();
});
</script>
@stop
@endsection