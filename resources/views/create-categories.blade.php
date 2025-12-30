@extends('admin-master')
@section('title','Admin | Create Categories')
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
                    <h1>{{ __('Categories') }}</h1>
        <p>Create Categories</p>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{'dashboard'}}">Home</a></li>
                        <li class="breadcrumb-item active">Create Categories</li>
                    </ol>
                </div><!-- /.col -->
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->
    <!-- Main content -->
    <section class="content">
        <div class="row">
            <div class="col-lg-12 margin-tb">
                <div class="text-center">
                    <h2>Create Categories</h2><br>
                </div>
                <div class="pull-right d-none">
                    <a class="btn btn-primary" href=""> Back</a>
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
        <div class="row">
        <div class="col-md-3"></div>
        <div class="col-md-6">
            @if ($message = Session::get('success'))
            <div class="alert alert-success">
                <p>{{ $message }}</p>
            </div>
            @endif
        </div>
        <div class="col-md-3"></div>
    </div>
        <form action="{{ route('create.categories') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row">
                <div class="col-xs-2 col-sm-2 col-md-2"></div>
                <div class="col-xs-8 col-sm-8 col-md-8">
                    <div class="card p-3"> 
                          <div class="row mt-3">
                          <div class="col-md-6">
                            <div class="form-group">
                                <label for="service_name">Categories Name<span class="text-danger"> * </span></label>
                                <input type="text" name="categories_name" class="form-control" value="" />
                                {!!$errors->first("categories_name", "<span class='text-danger'>:message</span>")!!}
                            </div>
                        </div>
                       <!--  <div class="col-sm-6">
                         <div class="form-group">
                            <label>Service Amount</label>
                            <input type="text" name="service_amount" class="form-control" value="" />
                                {!!$errors->first("service_amount", "<span class='text-danger'>:message</span>")!!}
                        </div>
                    </div>  -->

                     <div class="col-sm-6">
                         <div class="form-group">
                            <label>Categories short desc</label>
                            <input type="text" name="categories_short_desc" class="form-control" value="" />
                                {!!$errors->first("categories_short_desc", "<span class='text-danger'>:message</span>")!!}
                        </div>
                    </div> 

                 <!--    <div class="col-sm-6">
                         <div class="form-group">
                            <label>Service desc</label>
                            <input type="text" name="service_desc" class="form-control" value="" />
                                {!!$errors->first("service_desc", "<span class='text-danger'>:message</span>")!!}
                        </div>
                    </div> -->

                     <!-- <div class="col-sm-6">
                         <div class="form-group">
                            <label>Service tag</label>
                            <input type="text" name="service_tag" class="form-control" value="" />
                                {!!$errors->first("service_tag", "<span class='text-danger'>:message</span>")!!}
                        </div>
                    </div>  -->
                </div> 
        <div class="col-xs-12 col-sm-12 col-md-12 text-center">
    <button type="submit" class="btn btn-primary">Submit</button>
</div>


</div> 
</div>
</div>
</form>
</section>
</div>
@endsection