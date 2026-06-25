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
  <h5 class="text-muted mb-4"> {{__('Quality Tests')}} </h5>
  
  </div>


      <div class="col-md-6 text-end mb-4">
        <div class="d-flex flex-wrap justify-content-md-end gap-2">

            <!-- Search -->
            <form method="GET" class="input-group input-group-sm">
                
                <input type="date" name="from_date" class="form-control">
                <input type="date" name="to_date" class="form-control">

                <input
                    type="search"
                    name="searchq"
                    class="form-control"
                    placeholder="Search by Ref#"
                    value="{{ request('searchq') }}"
                >
                <button class="btn btn-1 btn-sm">{{__("Search")}}</button>
                <a href="/quality-tests" class="btn btn-sm btn-danger">x</a>
            </form>

      
          

        </div>
    
  </div>
  
</div>

         <div class="table-responsive">
          <table class="table table-striped">

          <thead>
            <tr>
              <th>{{__('Reference#')}}</th> <th>{{__('Stage')}}</th>  <th>{{__('Date Tested')}}</th>  <th>{{__('Quantity')}}</th>  <th>{{__('Moisture')}}</th>  <th>{{__('PH')}}</th> <th>{{__('HMF')}}</th>  <th>{{__('Status')}}</th>  <th>{{__('Dispatch Ref#')}}</th> <th>{{__(' Collection Batch#')}}</th>
            </tr>
          </thead>

          <tbody>
            @foreach($tests as $t)
            <tr>
              <td> <a class="fw-bold color-3" href="/view-honey-test/{{$t->id}}"> {{$t->reference_number}}</a> </td> 

                  <td> <span class="badge bg-light text-dark">{{$t->test_stage}}</span> </td>

               <td> {{ \Carbon\Carbon::parse($t->date_tested)->format('d M Y') }}  </td>  <td> {{number_format($t->qty)}}Kgs </td>  <td> {{$t->moisture}} </td> 

               <td> {{$t->ph}} </td>

                <td> {{$t->hmf}} </td>

                <td> 

                @if($t->status=='Pass')
                <span class="badge bg-success"> {{__($t->status)}} </span>
                @endif


                 @if($t->status!='Pass')
                <span class="badge bg-danger"> {{__($t->status)}} </span>
                @endif

              </td>

              <td>
                 <a class="color-3 fw-bold" href="/view-transportation/{{$t->transportation_id}}">
                {{$t->transportation_reference_number}}
              </a>
              </td>

               <td>
                 <a class="color-3 fw-bold" href="/collection-honey-tests/{{$t->collection_id}}">
                {{$t->collection_batch_id}}
              </a>
              </td>

              

            </tr>
            @endforeach
          </tbody>
            
          </table>
          
        </div>


        @if(count($tests)==0)
        <div class="text-muted">
          No records found 
        </div>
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







