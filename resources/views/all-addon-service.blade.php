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
            <li class="breadcrumb-item active">All Service</li>
          </ol>
        </div><!-- /.col -->
      </div><!-- /.row -->
    </div><!-- /.container-fluid -->
  </div>
  <!-- /.content-header -->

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
      <!-- <br><br><br><br><br><br><br> -->
      <form id="applyFilter">
        <div class="row"> 
          <div class="col-md-3"></div>
          <div class="col-md-3"> 
            <div class="form-group">
              <label>Search By Service Name</label>
                <input type="text" class="form-control" name="service_name" id="service_name" >
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label>Search By Service Amount</label>
              <input type="number" class="form-control" name="service_amount" id="service_amount" >
            </div>
          </div> 
        <div class="col-md-3"></div>
          <div class="col-md-12 mt-4">
            <center>
              <div class="form-group">
                <button type="submit" name="applyFilters" class="btn btn-warning btn-sm applyFilters" id="submit" value="Apply Filters"><i class='fas fa-sign-in-alt'></i>&nbsp;&nbsp;Apply Filters</button>
              </div>
            </center>
          </div>

        </div>
      </form>
      <div class="col-md-12 text-right table-responsive">

        <table id="search_table" class="table data-table" style="width:100%">
          <thead>
            <tr>
              <th style="width: 10%">Id</th>
              <th style="width: 10%">Service Name</th>
              <th style="width: 20%">Service Amount</th> 
              <th style="width: 20%">Service Short Desc</th> 
              <th style="width: 10%">Service Tags</th> 
              <th style="width: 20%">Action</th>
            </tr>
          </thead>
          <thead>
            <tr class="searchTable">
              <th>Id</th>
              <th>Service Name</th>
              <th>Service Amount</th> 
              <th>Service Short Desc</th> 
              <th>Service Tags</th> 
              <th>Action</th> 
            </tr>
          </thead>
          <tfoot>
            <tr>
               <th>Id</th>
              <th>Service Name</th>
              <th>Service Amount</th> 
              <th>Service Short Desc</th> 
              <th>Service Tags</th> 
              <th>Action</th> 
            </tr> 
          </tfoot>
        </table>  
      </div>
    </div>  
  </div>

</section>
</div>

<form id="postID" method="post" action="{{url('manage/edit-ajax-addon-service')}}">
  @csrf
  <input type="hidden" value="" id="service_id" name="service_id">
</form>
<form id="deleteServiceForm" method="post" action="{{url('manage/delete-ajax-addon-service')}}">
  @csrf
  <input type="hidden" value="" id="service_id_dell" name="service_id_dell">
</form>
<!-- /.content-wrapper -->
@section('serviceJsFile')
<script>

  $(document).ready(function() { 
    var filterFlag = 0;
    $.ajaxSetup({
      headers:{
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      }
    });
    var table = $('.data-table').DataTable( {
      "processing": true,
      "serverSide": true,
      "autoWidth": false,
      language: {
         processing: "<center><img src='https://evcharging-admin.powerlogixtech.com/uploads/Iphone-spinner-2.gif'><br>Loading...</center>",
      },
      
      "ajax": {
        "url": "{{ URL::to('manage/ajax/all-addon-service-list') }}",
        "method": "POST",
        "data": function ( d ) {
          if(filterFlag == 1){
            d.applyFilters = "applyFilters";
            //alert($('#searchByUserName').val());
            if($('#searchAll').val() != ''){
              d.searchAll = $('#searchAll').val(); 
            }
            if($('#service_name').val() != ''){
              d.service_name = $('#service_name').val(); 
            }
            if($('#service_amount').val() != ''){
              d.service_amount = $('#service_amount').val(); 
            }
            if($('#power').val() != ''){
              d.power = $('#power').val(); 
            }
            if($('#connector_status').val() != ''){
              d.connector_status = $('#connector_status').val(); 
            }

            if($('#evcs_id').val() != ''){
              d.evcs_id = $('#evcs_id').val(); 
            }

            if($('#location_id_filter').val() != ''){
              d.location_id_filter = $('#location_id_filter').val(); 
            }
          }
        }
      },
      "dom": '<"text-center"<"btn-group"B>><"clear"><"row"<"col-md-6"l><"col-md-6 pr0"p>r>t<"row"<"col-md-6"i><"col-md-6"p>><"clear">',
      "lengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
      "order": [[ 0, "asc" ]],
      "pageLength": 20,
      
      
      "searching": true,
      
      
      
      "columnDefs": [
      { "width": "15px", "targets": [0,1] },       
      { "width": "40px", "targets": [4] },
      {
        "targets": -1,
        "data": null,
        "defaultContent":'<a class="btn btn-warning btn-sm" id="click" href="#" style="font-size:12px;"><i class="fa fa-edit"></i>Update</a><a class="btn btn-danger btn-sm mt-2" id="delete" data-confirm="Are you sure you want to delete" href="javascript:;" style="font-size:13px;"><i class="fas fa-trash-alt"></i>&nbsp;Delete</a>'
      }
      ],
      "buttons": [
      'copyHtml5', 'excelHtml5', 'csvHtml5', 'pdfHtml5','colvis'
      ] ,
      
      
      
    });
    
    $('#search_table tfoot th:not(:last-child)').each(function () {
      var title = $(this).text();
      $(this).html( '<input type="text"  placeholder="'+title+'" />' );
    });
    
    $('#search_table thead tr.searchTable th:not(:last-child)').each( function () {
      var title = $('#search_table thead th').eq( $(this).index() ).text();
      $(this).html( '<input type="text"  placeholder="'+title+'" />' );
    } );
    
    
    
    $('#applyFilter').on("submit",function(e){ 
      e.preventDefault();
      filterFlag = 1;
      table.draw() ;
    });
    
    
    
    table.columns().every(function () {
      var self = this;
      filterFlag = 0;
      $( 'input', this.footer() ).on( 'keyup change', function (e) {
        var code = (e.keyCode ? e.keyCode : e.which);
        if (((code == 13 && self.search() !== this.value) || (self.search() !== '' && this.value === ''))) {
          self.search( this.value ).draw();
        }
      });  
    });
    
    $("#search_table thead input").on( 'keyup change', function () {
      filterFlag = 0;
      table
      .column( $(this).parent().index()+':visible' )
      .search( this.value )
      .draw();
    } );  
    
    $('#search_table tbody').on( 'click', '#click', function () {
      var data = table.row( $(this).parents('tr') ).data();
      $('#service_id').attr('value', data[0]);
      //alert( data[0] );
      $('#postID').trigger('submit');
    } );
    
    
    $('#search_table tbody').on( 'click', '#delete', function () {
      var data = table.row( $(this).parents('tr') ).data();
      $('#service_id_dell').attr('value', data[0]);
      //alert( data[0] );
      $('#deleteServiceForm').trigger('submit');
    });
    var card='';
    var i=0;
    var jsonObj={};
    $('#search_table tbody').on( 'click', '#status', function () {
      var data = table.row( $(this).parents('tr') ).data();
      $('#statusChangeModal').modal('show');
    });   
  } );
</script>
@stop
@endsection