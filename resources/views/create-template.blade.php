@extends('admin-master')
@section('title','Admin | Create Template')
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
                    <h1>{{ __('Template') }}</h1>
                    <p>Create Template</p>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{'dashboard'}}">Home</a></li>
                        <li class="breadcrumb-item active">Create Template</li>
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
                    <h2>Create Template</h2><br>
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
        <form action="{{ route('create.template') }}" method="POST" enctype="multipart/form-data" id="form-service">
            @csrf
            <div class="row">
                <div class="col-xs-2 col-sm-2 col-md-2"></div>
                <div class="col-xs-8 col-sm-8 col-md-8">
                    <div class="card p-3"> 
                      <div class="row mt-3">

                         <div class="col-sm-6">
                             <div class="form-group">
                                <div id="occasion_label"><label>Occasion</label></div>
                                <select  name="occasion" class="form-control" id="occasion_list"></select>
                                {!!$errors->first("occasion", "<span class='text-danger'>:message</span>")!!}
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <div id="template_name_label"><label>Template Name</label></div>
                                <input type="text" name="template_name" class="form-control" id="template_name" value="" />
                                {!!$errors->first("template_name", "<span class='text-danger'>:message</span>")!!}
                            </div>
                        </div>
                        <div class="col-sm-6">
                         <div class="form-group">
                            <div id="template_amount_label"><label>Template Amount</label></div>
                            <input type="text" name="template_amount" id="template_amount" class="form-control" value="" />
                            {!!$errors->first("template_amount", "<span class='text-danger'>:message</span>")!!}
                        </div>
                    </div> 

                    <div class="col-sm-6">
                     <div class="form-group">
                         <div id="template_short_desc_label"><label>Template short desc</label></div>
                         <input type="text" name="template_short_desc" id="template_short_desc" class="form-control" value="" />
                         {!!$errors->first("template_short_desc", "<span class='text-danger'>:message</span>")!!}
                     </div>
                 </div> 

                 <div class="col-sm-6">
                     <div class="form-group">
                         <div id="template_Image_label"><label>Template Image</label></div>
                         <input type="file" name="template_img" id="template_img" class="form-control" value="" />
                         {!!$errors->first("template_img", "<span class='text-danger'>:message</span>")!!}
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
@section('Service_And_Tag_js')
<script type="text/javascript">
    $(document).ready(function() {

        $.ajaxSetup({
          headers:{
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
        get_occasion_list();

        $('.js-example-basic-single').select2();

        
    });

    function get_occasion_list(){  
        let i = 0;
        var categories_list=`<option value=''>Select Occasion</option>`;
        $.ajax({
            url:"{{URL::to('manage/get_occasion_list')}}",
            type:"GET",
            success:function(resp){
                var count = resp.length
                for (; i < count; i++){
                    categories_list+=`<option value='${resp[i].id}'>${resp[i].occasion_name}</option>`;
                }
                $('#occasion_list').html(categories_list);
            }
        });
    }

    $(document).on('click','#submit-form',function(event){
        event.preventDefault();

        $('#occasion_label').html('<label>Occasion</label>');
        $('#template_name_label').html('<label>Template Name</label>');
        $('#template_amount_label').html('<label>Template Amount</label>');
        $('#template_short_desc_label').html('<label>Template short desc</label>');
        $('#template_Image_label').html('<label>Template Image</label>');

        var occasion = $('#occasion_list option:selected').val();
        var template_name = $('#template_name').val();
        var template_amount = $('#template_amount').val();
        var template_short_desc = $('#template_short_desc').val();
        var template_img = $('#template_img').val();
        
        if(occasion==""){ empty_error('occasion_label','Occasion');} 
        if(template_name==""){ empty_error('template_name_label','Template Name');}
        if(template_amount==""){empty_error('template_amount_label','Template Amount');}
        if(template_short_desc==""){ empty_error('template_short_desc_label','Template short desc');}
        if(template_img==""){ empty_error('template_Image_label','Template Image');}

        if(occasion!="" && template_short_desc!="" && template_name!=""){ $('#form-service').submit();}
    });

    function empty_error(id,text){
     return $(`#${id}`).html(`<label style="color: red;">${text} *</label>`);
 }

</script>
@stop
@endsection 