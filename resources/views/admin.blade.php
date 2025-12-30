@extends('admin-master')
@section('title','Admin | Dashboard')
@extends('admin-navbar')
@extends('admin-sidebar')
@extends('admin-footer')
@section('content')
<!-- Content Wrapper. Contains page content -->
<style type="text/css">
  .transbox {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%,-50%);
    background-color: ##C03D39;
    opacity: 1;
    font-size: 14px;
    width: 100%;
    padding: 10px;
    text-align: center;
  }
</style>
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0">Near By Charging Station Location Information</h1>
        </div><!-- /.col -->
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="https://evcharging-admin.powerlogixtech.com/dashboard">Home</a></li>
            <li class="breadcrumb-item active">Dashboard</li>
          </ol>
        </div><!-- /.col -->
      </div><!-- /.row -->
    </div><!-- /.container-fluid -->
  </div>
  <!-- /.content-header -->

  <!-- Main content -->
  <div class="container mt-5">
    <div class="row">

      <!-- <div class="col-md-3"> 
        <div class=" card bg-white"> 
          <div class="card-header">
            <h5 class="text-{{$colors[($i%7)]}} text-center">Total Active EVCS</h5>
          </div>
          <div class="card-body"> 
            <div class="text-center display-4 font-weight-bold text-{{$colors[($i%7)]}}"> 5</div>
          </div>
          <div class="card-footer">
            <a href="#" class="card-link btn btn-{{$colors[($i%7)]}} btn-block">Manage EVCS</a>
          </div>
        </div>
      </div>--->
      <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-bottom-secondary">
          <div class="row no-gutters">
            <div class="col-md-4  d-flex align-items-center">
              <div class="col-auto mx-auto">
               <i class="fa fa-3x fa-charging-station text-primary"></i>
             </div>
           </div>
           <div class="col-md-8">
            <div class="row" style="border-left: .13rem solid #4e73df !important;">
              <div class="col-md-12"> 
                <div class="card-body" style="border-bottom: .13rem solid #4e73df !important;margin-left: -8px;">
                  <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">CHARGING STATIONS</div>
                  <!-- <h5 class="card-title">STATIONS</h5> -->
                  <!-- <p class="card-text">30</p> -->
                  <div class="h5 mb-0 font-weight-bold text-gray-800">{{$countLocations}}</div>
                  <!-- <p class="card-text"><small class="text-muted">Last updated 3 mins ago</small></p> -->
                </div>
              </div>
              <div class="col-md-12"> 
                <div class="card-body" style="margin-left: -8px;">
                  <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">CHARGING SPOT</div>
                  <!-- <h5 class="card-title">CHARGING SPOT</h5> -->
                  <!-- <p class="card-text">130</p> -->
                  <div class="h5 mb-0 font-weight-bold text-gray-800">{{$countEvcs}}</div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-bottom-secondary">
          <div class="row no-gutters">
            <div class="col-md-4  d-flex align-items-center">
              <div class="col-auto mx-auto"> 
               <i class="fa fa-3x fa-plug text-primary"></i>
             </div>
           </div>
           <div class="col-md-8">
            <div class="row" style="border-left: .13rem solid #4e73df !important;">
              <div class="col-md-12"> 
                <div class="card-body" style="border-bottom: .13rem solid #4e73df !important;margin-left: -8px;">
                  <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">TOTAL CONNECTOR</div>
                  <!-- <h5 class="card-title">STATIONS</h5> -->
                  <!-- <p class="card-text">30</p> -->
                  <div class="h5 mb-0 font-weight-bold text-gray-800">{{$countConnectorInfo}}</div>
                  <!-- <p class="card-text"><small class="text-muted">Last updated 3 mins ago</small></p> -->
                </div>
              </div>
              <div class="col-md-12"> 
                <div class="card-body" style="margin-left: -8px;">
                  <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">AVAILABLE CONNECTOR</div>
                  <!-- <h5 class="card-title">CHARGING SPOT</h5> -->
                  <!-- <p class="card-text">130</p> -->
                  <div class="h5 mb-0 font-weight-bold text-gray-800">{{$countOfAvailableConnector}}</div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-bottom-secondary">
          <div class="row no-gutters">
            <div class="col-md-4  d-flex align-items-center">
              <div class="col-auto mx-auto"> 
               <i class="fa fa-3x fa-bolt text-primary"></i>
             </div>
           </div>
           <div class="col-md-8">
            <div class="row" style="border-left: .13rem solid #4e73df !important;">
              <div class="col-md-12"> 
                <div class="card-body" style="border-bottom: .13rem solid #4e73df !important;margin-left: -8px;">
                  <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">CHARGING INITIATED</div>
                  <!-- <h5 class="card-title">STATIONS</h5> -->
                  <!-- <p class="card-text">30</p> -->
                  <div class="h5 mb-0 font-weight-bold text-gray-800">{{$countChargingInitiated}}</div>
                  <!-- <p class="card-text"><small class="text-muted">Last updated 3 mins ago</small></p> -->
                </div>
              </div>
              <div class="col-md-12"> 
                <div class="card-body" style="margin-left: -8px;">
                  <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">CHARGING COMPLETED</div>
                  <!-- <h5 class="card-title">CHARGING SPOT</h5> -->
                  <!-- <p class="card-text">130</p> -->
                  <div class="h5 mb-0 font-weight-bold text-gray-800">{{$countChargingCompleted}}</div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4 ">
        <div class="card border-bottom-secondary">
          <div class="row no-gutters">
            <div class="col-md-4  d-flex align-items-center">
              <div class="col-auto mx-auto">
               <i class="fa fa-3x fa-cogs text-primary"></i>
             </div>
           </div>
           <div class="col-md-8">
            <div class="row" style="border-left: .13rem solid #4e73df !important;">
              <div class="col-md-12"> 
                <div class="card-body" style="border-bottom: .13rem solid #4e73df !important;margin-left: -8px;">
                  <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">OPERATIVE SPOT</div>
                  <!-- <h5 class="card-title">STATIONS</h5> -->
                  <!-- <p class="card-text">30</p> -->
                  <div class="h5 mb-0 font-weight-bold text-gray-800">{{$countOfOperativeEvcs}}</div>
                  <!-- <p class="card-text"><small class="text-muted">Last updated 3 mins ago</small></p> -->
                </div>
              </div>
              <div class="col-md-12"> 
                <div class="card-body" style="margin-left: -8px;">
                  <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">FAULTED SPOT</div>
                  <!-- <h5 class="card-title">CHARGING SPOT</h5> -->
                  <!-- <p class="card-text">130</p> -->
                  <div class="h5 mb-0 font-weight-bold text-gray-800">{{$countOfFaultedEvcs}}</div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- <div class="col-xl-3 col-md-6 mb-4"> 

<div class="card border-left-primary shadow py-2">
  <div class="card-body">
    <div class="row no-gutters align-items-center">
      <div class="col mr-2">
        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
        Total Active EVCS</div>
        <div class="h5 mb-0 font-weight-bold text-gray-800">6</div>
      </div>
      <div class="col-auto">
       <i class="fa fa-2x text-gray-300 fa-charging-station"></i>
     </div>
   </div>
 </div>
</div>
</div>
<div class="col-xl-3 col-md-6 mb-4">
  <div class="card border-left-primary shadow py-2">
    <div class="card-body">
      <div class="row no-gutters align-items-center">
        <div class="col mr-2">
          <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
          Total Charging EVCS</div>
          <div class="h5 mb-0 font-weight-bold text-gray-800">3</div>
        </div>
        <div class="col-auto">
         <i class="fa fa-2x text-gray-300 fa-charging-station"></i>
       </div>
     </div>
   </div>
 </div>
</div>
<div class="col-xl-3 col-md-6 mb-4">
  <div class="card border-left-primary shadow py-2">
    <div class="card-body">
      <div class="row no-gutters align-items-center">
        <div class="col mr-2">
          <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
          Total Available EVCS</div>
          <div class="h5 mb-0 font-weight-bold text-gray-800">3</div>
        </div>
        <div class="col-auto">
         <i class="fa fa-2x text-gray-300 fa-charging-station"></i>
       </div>
     </div>
   </div>
 </div>
</div>

<div class="col-xl-3 col-md-6 mb-4">
  <div class="card border-left-primary shadow py-2">
    <div class="card-body">
      <div class="row no-gutters align-items-center">
        <div class="col mr-2">
          <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
          Defaulted Available EVCS</div>
          <div class="h5 mb-0 font-weight-bold text-gray-800">2</div>
        </div>
        <div class="col-auto">
         <i class="fa fa-2x text-gray-300 fa-charging-station"></i>
       </div>
     </div>
   </div>
 </div>
</div> -->

<div class="col-md-12 text-center">
  <div class="btn-group mb-4" role="group" aria-label="Basic outlined example">
    <button type="button" class="btn btn-outline-primary" id="mapShow"><i class="fa fa-map-marked"></i> Show list in map</button>
    <button type="button" class="btn btn-outline-primary" id="card"><i class="fa fa-th-large"></i> Show list in Grid</button>
    <button type="button" class="btn btn-outline-primary" id="table"><i class="fa fa-table"></i> Show list in table</button>
  </div>
  <div id="map">
   <div id='loading' class="transbox"></div>
 </div>
</div>
<div class="col-md-12 text-right table-responsive" id="tabelDetails">
        <!-------<table style="width:100%" class="table table-striped text-left my-4">
          <thead>
            <tr>
              <th scope="col">Location Title</th>
              <th scope="col">Coords Lat</th>
              <th scope="col">Coords Lng</th>
              <th scope="col">Address Line-1</th>
              <th scope="col">Address Line-2</th>
              <th scope="col">City</th>
              <th scope="col">Country</th>
            </tr>
          </thead>
          @foreach($locations as $key => $location)
          <tr>
            <th>{{$location->location_title}}</th>
            <th>{{$location->coords_lat}}</th>
            <th>{{$location->coords_lng}}</th>
            <th>{{$location->addressline1}}</th>
            <th>{{$location->addressline2}}</th>
            <th>{{$location->city}}</th>
            <th>{{$location->country}}</th>
          </tr>
          @endforeach
        </table>
        <table class="table table-hover table-bordered data-table">
          <thead class="bg-secondary text-white">
            <tr>
             <th scope="col">Location Title</th>
             <th scope="col">Coords Lat</th>
             <th scope="col">Coords Lng</th>
             <th scope="col">Address Line-1</th>
             <th scope="col">Address Line-2</th>
             <th scope="col">City</th>
             <th scope="col">Country</th>
             <th scope="col">Action</th>
           </tr>
         </thead>
         <tbody>
         </tbody>
       </table>---->

       <div class="table-responsive">
        <table id="search_table" class="table data-table" style="width:100%">
          <thead>
            <tr>
              <th style="width: 10%">Id</th>
              <th style="width: 10%">Location Title</th>
              <th style="width: 20%">Coords Lat/Lng</th> 
              <th style="width: 10%">State</th> 
              <th style="width: 20%">City</th>
              <th style="width: 20%">Country</th>
              <th style="width: 20%">Action</th>
            </tr>
          </thead>
          <thead>
            <tr class="searchTable">
              <th>Id</th>
              <th>Location Title </th>
              <th>Coords Lat/Lng</th> 
              <th>State</th>  
              <th>City</th> 
              <th>Country</th> 
              <th>Action</th> 
            </tr>
          </thead>
          <tfoot>
            <tr>
              <th>Id</th>
              <th>Location Title </th>
              <th>Coords Lat/Lng</th> 
              <th>State</th> 
              <th>City</th>
              <th>Country</th>
              <th>Action</th>
            </tr> 
          </tfoot>
        </table>  
      </div>
    </div>  
  </div>
  <div class="row" id="cadDetailsRow">
    <div id='cadDetails'>

    </div>
  </div>
</div>
<!-- /.content -->
</div>

<!-- Modal -->
<div class="modal fade" id="qrModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Connectors Details</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="row" id="cadDetailsQr"> 
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<form id="postID" method="post" action="{{url('edit-ajax-location')}}">
  @csrf
  <input type="hidden" value="" id="location_id" name="location_id">
</form>
<form id="deleteLocatForm" method="post" action="{{url('delete-ajax-location')}}">
  @csrf
  <input type="hidden" value="" id="location_id_dell" name="location_id_dell">
</form>
<!-- /.content-wrapper -->
@section('mapJsFile')
<script src="https://maps.googleapis.com/maps/api/js?key={{env('GOOGLE_MAP_KEY')}}&callback=initMap" async defer></script>
<script src="https://unpkg.com/axios/dist/axios.min.js"></script>
<script type="text/javascript">
  /*This makes the timeout variable global so all functions can access it.*/
  var timeout;

/*This is an example function and can be disregarded
This function sets the loading div to a given string.*/
function loaded() {
  $('#loading').html('The Ajax Call Data');
}

function startLoad() {
  /*This is the loading gif, It will popup as soon as startLoad is called*/
  $('#loading').html('<img src="http://rpg.drivethrustuff.com/shared_images/ajax-loader.gif"/>');
    /*
    This is an example of the ajax get method, 
    You would retrieve the html then use the results
    to populate the container.
    
    $.get('example.php', function (results) {
        $('#loading').html(results);
    });
    */
    /*This is an example and can be disregarded
    The clearTimeout makes sure you don't overload the timeout variable
    with multiple timout sessions.*/
    clearTimeout(timeout);
    /*Set timeout delays a given function for given milliseconds*/
    timeout = setTimeout(loaded, 1500);
  }
  /*This binds a click event to the refresh button*/
  $('#start_call').click(startLoad);
  /*This starts the load on page load, so you don't have to click the button*/
  startLoad();
  function initMap() {

    var mapElement = document.getElementById('map');
    var url = `{{URL::to('/map/get/map-marker')}}`;

    async function markerscodes() {
      var data = await axios(url);
      var lacationData = data.data; 
      mapDisplay(lacationData);
    }
    markerscodes(); 

    function mapDisplay(datas) {

        //map options
        var options = {
            //center: { lat:6.9586, lng: 79.9662 }, //Heiyanthuduwa
            //center: { lat: 6.9333296, lng: 79.9833294 }, Biygama
            center: { lat:Number(datas[0].coords_lat), lng:  Number(datas[0].coords_lng) },
            zoom: 10
          } 
        // Create a map object and specify the DOM element for display.
        var map = new google.maps.Map(mapElement, options );


        var markers = new Array();

        for (let index = 0; index < datas.length; index++) {
          markers.push({ 
            coords: { lat: Number(datas[index].coords_lat), lng:  Number(datas[index].coords_lng) },
                    //iconImage:'https://maps.google.com/mapfiles/kml/shapes/',
                    content: `<div><h5>${datas[index].location_title}</h5><p><i class="icon address-icon"></i>${datas[index].addressline1}</p><p>${datas[index].addressline2}, ${datas[index].city}</p><small>${datas[index].location_email}</small><br><button type="button" class="my-3 btn btn-outline-info btn-sm">Book Slot</button></div>`
                  })
        }

            //loop through marker
            for ( var i = 0; i < markers.length; i++ ){
              addMarker(markers[i]);
            } 

        //addMarker();
        function addMarker(props){
          var marker = new google.maps.Marker({
            position: props.coords, 
            map:map
          });

          if(props.iconImage){
            marker.setIcon(props.iconImage);
          }

          if(props.content){

            var infowindow = new google.maps.InfoWindow({
              content: props.content
            });

            marker.addListener('click', function() {
              infowindow.open(map, marker);
            });
          }
        }
        

      };

} //initMap end
$( "#cadDetails" ).addClass( "d-none" );
$( "#tabelDetails" ).addClass( "d-none" );
$("#table").click(function() { 
  $( "#map" ).addClass( "d-none" );
  $( "#cadDetailsRow" ).addClass( "d-none" ); 
  $( "#tabelDetails" ).removeClass( "d-none" );
});
var jsonObj={},card ='';
$("#card").click(function() { 
  $( "#map" ).addClass( "d-none" );
  $( "#cadDetailsRow" ).removeClass( "d-none" ); 
  $( "#tabelDetails" ).addClass( "d-none" );
  $('#cadDetails').empty(); 
  $.ajax({
    method:"POST",
    url: "{{ URL::to('ajax/evcs/list') }}", 
    success: function(result){
      jsonObj = $.parseJSON(JSON.stringify(result));
      $.each(jsonObj, function() { 
        card += '<div class="col-md-4"><div class="card border-info mb-3 mx-auto" style="max-width: 18rem;"><div class="card-header">' + this['location_title'] + '</div><div class="card-body"><h3 class="card-title text-bold">' + this['name'] + ' ' + this['country'] + '</h3><p class="card-text">Lat -' + this['coords_lat'] + '</p><p class="card-text">Lng -' + this['coords_lng'] + '</p><p class="card-text">Address1 -' + this['addressline1'] + '</p><p class="card-text">Address1 -' + this['state_name'] + '</p></div></div></div>';
      });
          //document.getElementById("cadDetails").innerHTML = card;
          $("#cadDetails").replaceWith(card);
        }
      });
});

$("#mapShow").click(function() { 
  $( "#map" ).removeClass( "d-none" );
  $( "#cadDetailsRow" ).addClass( "d-none" ); 
  $( "#tabelDetails" ).addClass( "d-none" );
});
</script>
<script>
  /*$(function(){
    $.ajaxSetup({
      headers:{
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      }
    });
    var table = $('.data-table').DataTable({
      processing: true,
      serverSide: true,
      ajax: {
        "url": "{{ URL::to('ajax/evcs?type=jason&for=datatable') }}",
        "type": "GET"
      },
      columns : [
      {data:'location_title',name:'location_title'},
      {data:'coords_lat',name:'coords_lat'},
      {data:'coords_lng',name:'coords_lng'},
      {data:'addressline1',name:'addressline1'},
      {data:'addressline2',name:'addressline2'},
      {data:'city',name:'city'},
      {data:'country',name:'country'},
      {data: 'action', name: 'action', orderable: false, searchable: false}
      ]
    });
  });*/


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
        processing: "<img src='//loading.io/spinners/rolling/lg.curve-bars-loading-indicator.gif'> Loading...",
      },
      
      "ajax": {
        "url": "{{ URL::to('ajax/evcs?type=json&&for=datatable') }}",
        "method": "POST",
        "data": function ( d ) {
          if(filterFlag == 1){
            d.applyFilters = "applyFilters";
            //alert($('#searchByUserName').val());
            if($('#searchAll').val() != ''){
              d.searchAll = $('#searchAll').val(); 
            }
            if($('#searchByContentName').val() != ''){
              d.searchByContentName = $('#searchByContentName').val(); 
            }
            if($('#searchByContentTitle').val() != ''){
              d.searchByContentTitle = $('#searchByContentTitle').val(); 
            }
            if($('#searchByContentType').val() != ''){
              d.searchByContentType = $('#searchByContentType').val(); 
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
        "defaultContent":'<div class="input-group"><button type="button" class="btn btn-info qr_code" style="font-size: 9px;">View</button><button type="button" class="btn btn-sm btn-info dropdown-toggle dropdown-toggle-split" data-bs-toggle="dropdown" aria-expanded="false" style="font-size: 7px;"><span class="visually-hidden">Toggle Dropdown</span></button><ul class="dropdown-menu"><li><a class="dropdown-item" id="delete" data-confirm="Are you sure you want to delete" href="javascript:;"><i class="fas fa-trash-alt"></i>&nbsp;Delete</a></a></li><li><a class="dropdown-item" id="click" href="#"><i class="fa fa-edit"></i>update</a></li></ul></div>'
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
      $('#location_id').attr('value', data[0]);
      //alert( data[0] );
      $('#postID').trigger('submit');
    } );
    
    
    $('#search_table tbody').on( 'click', '#delete', function () {
      var data = table.row( $(this).parents('tr') ).data();
      $('#location_id_dell').attr('value', data[0]);
      //alert( data[0] );
      $('#deleteLocatForm').trigger('submit');
    });

    var cardQr='', jsonObjQr={};
  //   $('#search_table tbody').on( 'click', '.qr_code', function () {  
  //     var evcs_id = table.row( $(this).parents('tr') ).data(); 
  //     //alert( evcs_id[0] );
  //      $.ajax({
  //   method:"POST",
  //   url: "{{ URL::to('ajax/evcs/qr_code') }}",
  //   data:{evcs_id:evcs_id[0]}, 
  //   cache: false,
  //   success: function(result){  
  //     $("#cadDetailsQr").html('');
  //     cardQr = '';
  //       if(result.length == 0){
  //         //alert(result.length);
  //         $("#cadDetailsQr").empty(); 
  //         cardQr = "Connectors not exist.";

  //     }
  //     else{
  //       //alert(result.length);
  //       $("#cadDetailsQr").empty();
  //       jsonObjQr = $.parseJSON(JSON.stringify(result)); 
  //       $.each(jsonObjQr, function() { 
  //       cardQr += '<div class="col-md-4"><div class="card border-info mb-3 mx-auto" style="max-width: 18rem;"><div class="card-header">' + this['connector_code'] + '</div><div class="card-body"><h3 class="card-title text-bold"> Connector Type :' + this['connector_type'] + ' </h3><p class="card-text">Connector Name : ' + this['connector_name'] + '</p><p class="card-text">Connector Power : ' + this['connector_power'] + '</p></div></div></div>';
  //     }); 
  //     }
  //     $("#cadDetailsQr").html(cardQr);
  //         $('#qrModal').modal('show')
  //   }
  // });
  //   });

  $('#search_table tbody').on( 'click', '.qr_code', function () {  
    var evcs_id = table.row( $(this).parents('tr') ).data(); 
      //alert( evcs_id[0] );
      $.ajax({
        method:"POST",
        url: "{{ URL::to('ajax/evcs/qr_code') }}",
        data:{evcs_id:evcs_id[0]}, 
        cache: false,
        success: function(result){  
          $("#cadDetailsQr").html('');
          card = '';
          if(result.length == 0){
          //alert(result.length);
          $("#cadDetailsQr").empty(); 
          card = "Connectors not exist.";
          
        }
        else{
        //alert(result.length);
        $("#cadDetailsQr").empty();
        jsonObj = $.parseJSON(JSON.stringify(result)); 
        $.each(jsonObj, function() { 
          // var filename = this['connector_name']+this['id'] + '.svg';
          card += '<div class="col-md-4"><div class="card border-info mb-3 mx-auto" style="max-width: 18rem;"><div class="card-header text-center" id="qrcode"><a target="_blank" href="{{url("downloadFile")}}/'+this['id']+'">' + this['connector_code_hash_image'] + '</a></div><div class="card-body"><h3 class="card-title text-bold"> Connector Type :' + this['connector_type'] + ' </h3><p class="card-text">Connector Name : ' + this['connector_name'] + '</p><p class="card-text">Connector Power : ' + this['connector_power'] + '</p></div></div></div>';
        }); 
      }
      $("#cadDetailsQr").html(card);
      $('#qrModal').modal('show')
    }
  });
    });
    //table.columns().adjust().draw();
    
  } );
</script>
@stop
@endsection