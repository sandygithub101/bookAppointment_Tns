@extends('admin-master')
@section('title','Admin | Edit Categories')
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
                        <li class="breadcrumb-item active">Edit Categories</li>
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
                    <h2>Edit Categories</h2><br>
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
        <form action="{{ url('manage/update-categories-details') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row">
                <div class="col-xs-2 col-sm-2 col-md-2"></div>
                <div class="col-xs-8 col-sm-8 col-md-8">
                    <div class="card p-3">
                        <div class="row mt-3">
                          <div class="col-md-6">
                            <div class="form-group">
                                <label for="service_name">Categories Name<span class="text-danger"> * </span></label>
                                <input type="text" name="categories_name" class="form-control" value="{{$CategoriesDetails->categories_name}}" />
                                {!!$errors->first("service_name", "<span class='text-danger'>:message</span>")!!}
                            </div>
                        </div>
                        <div class="col-sm-6">
                           <div class="form-group">
                            <label>Categories short desc</label>
                            <input type="text" name="categories_short_desc" class="form-control" value="{{$CategoriesDetails->categories_short_desc}}" />
                            {!!$errors->first("categories_short_desc", "<span class='text-danger'>:message</span>")!!}
                        </div>
                    </div>  
                    <input type="hidden" name="id"  value="{{$CategoriesDetails->id}}">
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