@extends('admin-master')
@section('title','Admin | Create Service')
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
                    <h1>{{ __('Service') }}</h1>
                    <p>Create Service</p>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{'dashboard'}}">Home</a></li>
                        <li class="breadcrumb-item active">Create Service</li>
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
                    <h2>Create Service</h2><br>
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
        <form action="{{ route('create.service') }}" method="POST" enctype="multipart/form-data" id="form-service">
            @csrf
            <div class="row">
                <div class="col-xs-2 col-sm-2 col-md-2"></div>
                <div class="col-xs-8 col-sm-8 col-md-8">
                    <div class="card p-3"> 
                      <div class="row mt-3">

                       <div class="col-sm-6">
                           <div class="form-group">
                            <div id="categories_label"><label>Categories</label></div>
                            <select  name="categories" class="form-control" id="categories_list"></select>
                            {!!$errors->first("categories_list", "<span class='text-danger'>:message</span>")!!}
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <div id="Service_label"><label>Service Name</label></div>
                            <input type="text" name="service_name" class="form-control" id="service_name" value="" />
                            {!!$errors->first("service_name", "<span class='text-danger'>:message</span>")!!}
                        </div>
                    </div>
                    <div class="col-sm-6">
                       <div class="form-group">
                        <div id="amount_label"><label>Service Amount</label></div>
                        <input type="text" name="service_amount" id="service_amount" class="form-control" value="" />
                        {!!$errors->first("service_amount", "<span class='text-danger'>:message</span>")!!}
                    </div>
                </div> 

                <div class="col-sm-6">
                   <div class="form-group">
                       <div id="short_desc_label"><label>Service short desc</label></div>
                       <input type="text" name="service_short_desc" id="service_short_desc" class="form-control" value="" />
                       {!!$errors->first("service_short_desc", "<span class='text-danger'>:message</span>")!!}
                   </div>
               </div> 

               <div class="col-sm-6">
                   <div class="form-group">
                    <div id="Service_desc_label"><label>Service desc</label></div>
                    <input type="text" name="service_desc" id="service_desc" class="form-control" value="" />
                    {!!$errors->first("service_desc", "<span class='text-danger'>:message</span>")!!}
                </div>
            </div>

            <div class="col-sm-6">
               <div class="form-group">
                <div id="tag_label"><label>Service tag</label></div>
                <select  name="service_tag" class="form-control" id="tag_list"></select>
                {!!$errors->first("service_tag", "<span class='text-danger'>:message</span>")!!}
            </div>
        </div> 
    </div> 
    <div class="col-xs-12 col-sm-12 col-md-12 text-center">
        <button type="submit" class="btn btn-primary" id="submit-form">Submit</button>
    </div>


</div> 
</div>
</div>
</form>
</section>
</div>
@section('Service_And_Tag_js_1')
<script type="text/javascript">
    $(document).ready(function() {
     get_categories_list();
     get_tag_list();
     $.ajaxSetup({
      headers:{
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});


     $('.js-example-basic-single').select2();

     
 });

    function get_categories_list(){
        let i = 0;
        var categories_list=`<option value=''>Select Categories</option>`;
        $.ajax({
            url:"{{URL::to('manage/get_categories_list')}}",
            type:"GET",
            success:function(resp){
                var count = resp.length
                for (; i < count; i++){
                    categories_list+=`<option value='${resp[i].id}'>${resp[i].categories_name}</option>`;
                }
                $('#categories_list').html(categories_list);
            }
        });
    }


    function get_tag_list(){
        let i = 0;
        var tag_list=`<option value=''>Select Tag</option>`;
        $.ajax({
            url:"{{URL::to('manage/get_tag_list')}}",
            type:"GET",
            success:function(resp){
                var count = resp.length
                for (; i < count; i++) {
                    tag_list+=`<option value='${resp[i].id}'>${resp[i].tag_name}</option>`;
                }
                $('#tag_list').html(tag_list);
            }
        });
    }


    $(document).on('click','#submit-form',function(event){
        event.preventDefault();

        $('#categories_label').html('<label>Categories</label>');
        $('#tag_label').html('<label>Service tag</label>');
        $('#Service_label').html('<label>Service Name</label>');
        $('#amount_label').html('<label>Service Amount</label>');
        $('#short_desc_label').html('<label>Service short desc</label>');
        $('#Service_desc_label').html('<label>Service desc</label>');

        var categories = $('#categories_list option:selected').val();
        var tag = $('#tag_list option:selected').val();
        var service_name = $('#service_name').val();
        var service_amount = $('#service_amount').val();
        var service_short_desc = $('#service_short_desc').val();
        var service_desc = $('#service_desc').val();

        if(categories==""){ empty_error('categories_label','Categories');} 
        if(tag==""){empty_error('tag_label','Service tag');}
        if(service_name==""){ empty_error('Service_label','Service Name');}
        if(service_amount==""){empty_error('amount_label','Service Amount');}
        if(service_short_desc==""){ empty_error('short_desc_label','Service short desc');}
        if(service_desc==""){empty_error('Service_desc_label','Service desc');}

        if(categories!="" && tag!="" && service_name!=""){ $('#form-service').submit();}
    });

    function empty_error(id,text){
       return $(`#${id}`).html(`<label style="color: red;">${text} *</label>`);
   }

</script>
@stop
@endsection 