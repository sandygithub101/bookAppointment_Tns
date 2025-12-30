@extends('admin-master')
@section('title','Admin | All Service')
@extends('admin-navbar')
@extends('admin-sidebar')
@extends('admin-footer')
@section('content')
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <div class="content-header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-6">
          <h1>{{ __('All Service') }}</h1>
          <p>All Service</p>
        </div><!-- /.col -->
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="">Home</a></li>
            <li class="breadcrumb-item active">All Tag</li>
          </ol>
        </div><!-- /.col -->
      </div><!-- /.row -->
    </div><!-- /.container-fluid -->
  </div>
  <!-- /.content-header -->
  <!-- modal -->
  <div class="modal fade" id="mapp_updae_Modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h1 class="modal-title fs-5" id="exampleModalLabel">Modal title</h1>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">

         <div class="card p-3"> 
          <div class="row mt-3">
            <div class="col-12 ">
              <div class="form-group">
                <label for="service">Service</label>
                <select class="form-control" id="service_list"></select>
              </div>
              <div class="form-group">
                <label>Addon Service</label>
                <div class="w-100">
                 <select class="form-control js-example-basic-single" id="addon_service_list" multiple style="width: 100%;"></select>
                 <input type="hidden" name="" value="" id="mapp_id">
               </div>
             </div>
           </div>
            <!-- <div class="col-sm-6">
             
            </div>  -->
          </div> 
          <div class="col-xs-12 col-sm-12 col-md-12 text-center">
            <button type="submit" class="btn btn-primary" id="submit-btn">Submit</button>
          </div>
        </div> 

      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <!-- <button type="button" class="btn btn-primary">Save changes</button> -->
      </div>
    </div>
  </div>
</div>
<!-- modal -->

<!-- Main content -->
<section class="content">
  <div class="d-map-card">
    @if(Session::has('success'))
    <div class="alert alert-success alert-dismissible">
      <button type="button" class="close" data-dismiss="alert">×</button>
      {{Session::get('success')}}
    </div>
    @elseif(Session::has('failed'))
    <div class="alert alert-danger alert-dismissible">
      <button type="button" class="close" data-dismiss="alert">×</button>
      {{Session::get('failed')}}
    </div>
    @endif
  </div>
  <div class="container">
    <div class="col-md-12  table-responsive">
      <table id="search_table" class="table data-table" style="width:100%"></tbody>
      </table>  
    </div>
  </div>  
</div>

</section>
</div>


<!-- /.content-wrapper -->
@section('serviceJsFile')
<script>

  $(document).ready(function() { 
   $('.js-example-basic-single').select2();
   var filterFlag = 0;
   $.ajaxSetup({
    headers:{
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
  }); 

   get_table(); 
 });

  $(document).on('click','.delete_mapp',function(){
    var id = $(this).data('id');
    delete_mapping(id);
  });

  $(document).on('click','.update_mapp',function(){
    var id = $(this).data('id');
    $('#mapp_id').val(id);
    edite_mapp(id);
  });

  function get_table(){
    $.ajax({
      url:"{{ URL::to('manage/ajax/mapping-table') }}",
      type:"GET",
      success:function(resp){
        $('#search_table').html(resp);
      }
    });
  }

  function edite_mapp(id){

    $.ajax({
      url:"{{ URL::to('manage/ajax/edite_mapp') }}",
      type:"POST",
      data:{id:id},
      success:function(resp){
       // console.log(resp[0]);
       $('#service_list').html(resp[0]);
       $('#addon_service_list').html(resp[1]);
       $('#mapp_updae_Modal').modal('show');
     }
   });

  }

  function delete_mapping(id){
   Swal.fire({
    title: 'Are you sure?',
    text: "You won't be able to revert this!",
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#3085d6',
    cancelButtonColor: '#d33',
    confirmButtonText: 'Yes, delete it!'
  }).then((result) => {
    if (result.isConfirmed) {
      $.ajax({
        url:"{{ URL::to('manage/ajax/delete_mapping') }}",
        type:"GET",
        data:{id:id},
        success:function(resp){
          if(resp==200){
           Swal.fire(
            'Deleted!',
            'Your file has been deleted.',
            'success'
            )
         }
         if(resp==400){
          Swal.fire(
            'Error!',
            'something went wrong.',
            'error'
            )
        }
        get_table();
      }
    });

    }
  })

}

$(document).on('click','#submit-btn',()=>{
  var id = $("#mapp_id").val();
  var service_id = $("#service_list option:selected").val();
  var addon_service_id = $("#addon_service_list :selected").map(function(i, el) {
    return $(el).val();
  }).get();

  $.ajax({
    url:"{{URL::to('manage/update_mapping')}}",
    type:"POST",
    data:{
      'service_id':service_id,
      'addon_service_id':addon_service_id,
      'id':id
    },
    success:function(resp){
      if(resp==200){
       Swal.fire({
        position: 'center',
        icon: 'success',
        title: 'Create Mapping successfully',
        showConfirmButton: true
      })
     }

     if(resp==400){
       Swal.fire({
        position: 'center',
        icon: 'success',
        title: 'something went wrong',
        showConfirmButton: true
      })
     }
     $('#mapp_updae_Modal').modal('hide');
     get_table();   
   }
 });

});
</script>
@stop
@endsection