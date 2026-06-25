<!DOCTYPE html>
<html>
@include('layouts/head')
<body>
@include('layouts/topbar')
<div class="main-container">
@include('layouts/sidebar')

<div class="main">

<div class="row justify-content-center">

	<div class="col-md-12">





		<div class="card mb-4">
			<div class="card-body">

        <div class="row">

  <div class="col-md-6">
  <h5 class="text-muted mb-4"> {{__('Honey Collection Logistics')}} </h5>
  
  </div>


      <div class="col-md-6 text-end mb-4">
        <div class="d-flex flex-wrap justify-content-md-end gap-2">

            <a href="/export-logistics" class="btn btn-sm btn-1"> <i class="bi bi-file-earmark-excel"></i> {{__("Export")}} </a>

            <!-- Search -->
            <form method="GET" class="input-group input-group-sm">
                
                <input type="date" name="from_date" class="form-control">
                <input type="date" name="to_date" class="form-control">

                <input
                    type="search"
                    name="searchq"
                    class="form-control"
                    placeholder="Search Ref#"
                    value="{{ request('searchq') }}"
                >
                <button class="btn btn-1 btn-sm">{{__("Search")}}</button>
                <a href="/logistics" class="btn btn-sm btn-danger">x</a>
            </form>


        </div>
    
  </div>
  
</div>



        <div class="table-responsive">
          <table class="table table-striped">
            <thead>
              
              <tr>
                <th> {{__('Reference#')}} </th>  <th> {{__('Dispatch Date')}} </th>  <th> {{__('Source')}} </th>  <th> {{__('Destination')}} </th>  <th> {{__('Quantity sent')}} </th>  <th> {{__('Quantity Receved')}} </th>  <th> {{__('Status')}} </th> <th> {{__('Transporter')}}</th> 
              </tr>

            </thead>

            <tbody>
              @foreach($logistics as $l)
              <tr>
                <td> 

               <a class="color-3 fw-bold" href="/view-transportation/{{$l->id}}"> {{$l->reference_number}} </td> 

                <td> {{ \Carbon\Carbon::parse($l->dispatch_date)->format('d M Y') }} </td>
                

                <td>

                @if($l->source_type=='Farm')
                {{$l->farm_name}}
                @endif

                @if($l->source_type=='Center')
                {{$l->source_center_name}}
                @endif
                 
                </td> 

                <td> {{$l->destination_center_name}} </td> <td> {{number_format($l->qty_sent)}}Kgs </td> <td> {{ number_format($l->qty_received)}}Kgs </td>

                <td>
    @if($l->status === 'Received')
        <span class="badge bg-success w-100">Received</span>
    @elseif($l->status === 'In Transit')
        <span class="badge bg-warning text-dark w-100">In Transit</span>
    @elseif($l->status === 'Cancelled')
        <span class="badge bg-danger w-100">Cancelled</span>
    @else
        <span class="badge bg-secondary w-100">
            {{ $l->status ?? 'Pending' }}
        </span>
    @endif
</td>


                 <td> {{$l->transporter_name}} </td>
              </tr>
              @endforeach
            </tbody>

          </table>
          
        </div>



			</div>
			
		</div>


    


		
	</div>
	
</div>


</div>
</div>
</body>
@include('layouts/foot')
</html>






