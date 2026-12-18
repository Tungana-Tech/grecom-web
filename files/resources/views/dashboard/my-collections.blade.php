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
          <div class="col-md-8 mb-4">
           <h5 class="text-muted"> {{__('Honey Collection')}} </h5> 
          </div>


           @if(session('role')==0 || session('role')==6 )

          <div class="col-md-4 text-end mb-4">
            <a href="/new-honey-collection" class="btn btn-sm btn-1">{{__("Create New")}}</a>
          </div>

          @endif
          
        </div>


          <div class="d-flex flex-wrap justify-content-md-end gap-2 mb-4">

            <!-- Search -->
            <form method="GET" class="input-group input-group-sm">
                
                <input type="date" name="from_date" class="form-control">
                <input type="date" name="to_date" class="form-control">

                <input
                    type="search"
                    name="searchq"
                    class="form-control"
                    placeholder="Search by Batch#"
                    value="{{ request('searchq') }}"
                >
                <button class="btn btn-1 btn-sm">{{__("Search")}}</button>
                <a href="/my-collections" class="btn btn-sm btn-danger">x</a>
            </form>

    
        </div>




			<div class="table-responsive">
      <table class="table table-borderless table-striped">
        <thead>
          <tr> <th>{{__('Batch#')}}</th> <th>{{__('Collection Date')}}</th> <th>{{__('Apiary')}}</th> <th>{{__('Quantity')}}</th> <th>{{__('Comment')}}</th> <th> {{__('Status')}} </th> <th class="text-end">{{__('Action')}}</th>  </tr>
        </thead>
        <tbody>
          @foreach($collections as $c)
          <tr>
            <td>  {{$c->batch_id}} </td> <td>{{ \Carbon\Carbon::parse($c->date_collected)->format('d M Y') }}
 </td> <td> {{$c->farm_name}} </td> <td> {{number_format($c->qty)}}{{__('Kgs')}} </td> 

 <td> {{ \Illuminate\Support\Str::limit($c->comment, 20) }}
 </td>
            <td>
            @if($c->farmer_approved==1)
            <span class="badge bg-success w-100">{{__("Beekeeper approved")}}</span>
            @endif

             @if($c->farmer_approved==0)
            <span class="badge bg-danger w-100">{{__("Not approved by farmer")}}</span>
            @endif

            </td>

            <td class="text-end">

                 @if(session('role')==1)
               <label class="dropdown">
  <button class="btn btn-1 dropdown-toggle btn-sm" type="button" id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-expanded="false">
    {{__("Logistics")}}
  </button>
  <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1">

    <li><a class="dropdown-item" href="/view-honey-collection-logistics/{{$c->id}}">{{__("View")}}</a></li>
  
  </ul>
</label>
@endif


      @if(session('role')==1)
               <label class="dropdown">
  <button class="btn btn-2 dropdown-toggle btn-sm" type="button" id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-expanded="false">
  Tests
  </button>
  <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1">
  
    <li><a class="dropdown-item" href="/collection-honey-tests/{{$c->id}}">{{__("View")}}</a></li>
  
  </ul>
</label>
@endif




             </td>

          </tr>
          @endforeach
        </tbody>
      </table>
        
      </div>



    @if(count($collections)==0)
    <p class="text-muted">{{__("No collections found")}}</p>
    @endif
				
			</div>
			
		</div>


		
	</div>
	
</div>


</div>
</div>
</body>
@include('layouts/foot')
</html>


