@extends('admin-master')
@section('title','Admin | Create Addon Service')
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
                    <p>Create Addon Service</p>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{'dashboard'}}">Home</a></li>
                        <li class="breadcrumb-item active">Create Addon Service</li>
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
                    <h2>Create Addon Service</h2><br>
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
        <form action="{{ route('create-addon-service') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row">
                <div class="col-xs-2 col-sm-2 col-md-2"></div>
                <div class="col-xs-8 col-sm-8 col-md-8">
                    <div class="card p-3"> 
                      <div class="row mt-3">
                          <div class="col-md-6">
                            <div class="form-group">
                                <label for="service_name">Service Name<span class="text-danger"> * </span></label>
                                <input type="text" name="service_name" class="form-control" value="" />
                                {!!$errors->first("service_name", "<span class='text-danger'>:message</span>")!!}
                            </div>
                        </div>
                        <div class="col-sm-6">
                           <div class="form-group">
                            <label>Service Amount</label>
                            <input type="text" name="service_amount" class="form-control" value="" />
                            {!!$errors->first("service_amount", "<span class='text-danger'>:message</span>")!!}
                        </div>
                    </div> 

                    <div class="col-sm-6">
                       <div class="form-group">
                        <label>Service short desc</label>
                        <input type="text" name="service_short_desc" class="form-control" value="" />
                        {!!$errors->first("service_short_desc", "<span class='text-danger'>:message</span>")!!}
                    </div>
                </div> 

                <div class="col-sm-6">
                   <div class="form-group">
                    <label>Service desc</label>
                    <input type="text" name="service_desc" class="form-control" value="" />
                    {!!$errors->first("service_desc", "<span class='text-danger'>:message</span>")!!}
                </div>
            </div>

            <div class="col-sm-6">
               <div class="form-group">
                <label>Service tag</label>
                <select name="service_tag" class="form-control" id="tag_list"></select>
                {!!$errors->first("service_tag", "<span class='text-danger'>:message</span>")!!}
            </div>
        </div> 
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
@section('Service_And_Tag_js')
<script type="text/javascript">
$(document).ready(function() {
get_tag_list();
$.ajaxSetup({
  headers:{
    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
}
});


$('.js-example-basic-single').select2();

// get_categories_list();

});

// function get_categories_list(){
// let i = 0;
// var categories_list=`<option value=''>Select Categories</option>`;
// $.ajax({
//     url:"{{URL::to('manage/get_categories_list')}}",
//     type:"GET",
//     success:function(resp){
//         // console.log(resp);
//         var count = resp.length

//         for (; i < count; i++) {
//             categories_list+=`<option value='${resp[i].id}'>${resp[i].categories_name}</option>`;
//         }
//         $('#categories_list').html(categories_list);
//     }
// });
// }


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


// $(document).on('click','#submit-btn',()=>{
//     var service_id = $("#service_list option:selected").val();
//     var addon_service_id = $("#addon_service_list :selected").map(function(i, el) {
//         return $(el).val();
//     }).get();

//     $.ajax({
//         url:"{{URL::to('manage/set_mapping')}}",
//         type:"POST",
//         data:{
//             'service_id':service_id,
//             'addon_service_id':addon_service_id
//         },
//         success:function(resp){
//             if(resp==200){
//                Swal.fire({
//                   position: 'center',
//                   icon: 'success',
//                   title: 'Create Mapping successfully',
//                   showConfirmButton: true
//               })
//            }

//            if(resp==400){
//                Swal.fire({
//                   position: 'center',
//                   icon: 'success',
//                   title: 'something went wrong',
//                   showConfirmButton: true
//               })
//            }
       
//        }
//    });

// });

</script>
@stop
@endsection