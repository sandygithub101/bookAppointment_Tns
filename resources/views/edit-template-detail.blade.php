@extends('admin-master')
@section('title','Admin | Edit Template')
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
                    <li class="breadcrumb-item active">Edit Template</li>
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
                <h2>Edit Template</h2><br>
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
    <form action="{{ url('manage/update-template') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="row">
            <div class="col-xs-2 col-sm-2 col-md-2">

            </div>
            <div class="col-xs-8 col-sm-8 col-md-8">

                <div class="card p-3">
                   
                   <div class="row mt-3">

                    <div class="col-md-12 mb-5" style="text-align: center;">
                        <img src="https://book-tns.tzisolutions.com/{{$serviceDetails->template_image}}" style="height: 100px;border-radius: 50px;width: 100px;">
                    </div>

                      <div class="col-md-6">
                        <div class="form-group">
                            <label for="template_name">Template Name<span class="text-danger"> * </span></label>
                            <input type="text" name="template_name" class="form-control" value="{{$serviceDetails->template_name}}" />
                            {!!$errors->first("template_name", "<span class='text-danger'>:message</span>")!!}
                        </div>
                    </div>
                    <div class="col-sm-6">
                     <div class="form-group">
                        <label>Template Amount</label>
                        <input type="text" name="template_amount" class="form-control" value="{{$serviceDetails->template_amount}}" />
                        {!!$errors->first("template_amount", "<span class='text-danger'>:message</span>")!!}
                    </div>
                </div> 

                <div class="col-sm-6">
                 <div class="form-group">
                    <label>Template short desc</label>
                    <input type="text" name="template_short_desc" class="form-control" value="{{$serviceDetails->template_short_desc}}" />
                    {!!$errors->first("template_short_desc", "<span class='text-danger'>:message</span>")!!}
                </div>
            </div> 

            <div class="col-sm-6">
             <div class="form-group">
                <label>Template Img</label>
                <input type="file" name="template_image" class="form-control" value="" />
                <input type="hidden" value="{{$serviceDetails->template_image}}" name="old_template_image">
                {!!$errors->first("template_image", "<span class='text-danger'>:message</span>")!!}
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