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

				<h5 class="text-muted mb-4"> {{$transporter->name}} {{__('Logistics')}} </h5>



        <div class="table-responsive">
          <table class="table table-borderless table-striped">
            <thead>
              
              <tr>
                <th> {{__('Reference#')}} </th>  <th> {{__('Dispatch Date')}} </th>  <th> {{__('Date Received')}} </th>  <th> {{__('Source')}} </th>  <th> {{__('Destination')}} </th>  <th> {{__('Quantity sent')}} </th>  <th> {{__('Quantity Receved')}} </th>  <th> {{__('Status')}} </th> 
              </tr>

            </thead>

            <tbody>
              @foreach($logistics as $l)
              <tr>
                <td> 

               <a class="color-3 fw-bold" href="/view-transportation/{{$l->id}}"> {{$l->reference_number}} </td> 

                <td> {{ \Carbon\Carbon::parse($l->dispatch_date)->format('d M Y') }} </td>

                <td> {{ $l->date_received ? \Carbon\Carbon::parse($l->date_received)->format('d M Y') : '-' }} </td>
                

                <td>

                @if($l->source_type=='Farm')
                {{$l->farm_name}}
                @endif

                @if($l->source_type=='Center')
                {{$l->source_center_name}}
                @endif
                 
                </td> 

                <td> {{$l->destination_center_name}} </td> <td> {{$l->qty_sent}}Kgs </td> <td> {{$l->qty_received}}Kgs </td>

                <td>
    @if($l->status === 'Received')
        <span class="badge bg-success">Received</span>
    @elseif($l->status === 'In Transit')
        <span class="badge bg-warning text-dark">In Transit</span>
    @elseif($l->status === 'Cancelled')
        <span class="badge bg-danger">Cancelled</span>
    @else
        <span class="badge bg-secondary">
            {{ $l->status ?? 'Pending' }}
        </span>
    @endif
</td>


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
