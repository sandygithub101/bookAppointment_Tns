@extends('user.user-master')
@extends('user.user-navbar')
@extends('user.user-footer')
@section('title','User Registration')
@section('content')
<div class="container-fluid">
    <!-- Main content -->
    <section class="content my-4">
        <div class="row">
            <div class="col-lg-12 margin-tb">
                <div class="text-center">
                    <h2>Change Your Password Here</h2>
                </div>
            </div>
        </div>
        <form action="{{ url('user/password-update') }}" method="POST" enctype="multipart/form-data">
            @csrf 
            @method('PUT')

            <div class="row">
                <div class="col-xs-2 col-sm-2 col-md-2"></div>
                <div class="col-xs-8 col-sm-8 col-md-8">
                    <div class="card p-3">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="password"> Password <span class="text-danger"> * </span></label>
                                <input type="password" name="password" class="form-control" value="" />
                                {!!$errors->first("password", "<span class='text-danger'>:message</span>")!!}
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="confirm_password"> Confirm Password <span class="text-danger"> * </span></label>
                                <input type="password" name="confirm_password" class="form-control" value="" />
                                {!!$errors->first("confirm_password", "<span class='text-danger'>:message</span>")!!}
                            </div>
                        </div>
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
@endsection