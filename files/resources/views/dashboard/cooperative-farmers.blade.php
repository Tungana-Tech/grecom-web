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

				<h5 class="text-muted mb-4"> {{$cooperative->name}} {{__('Beekeepers')}} </h5>



        <div class="table-responsive">

          <table class="table table-borderless table-striped">

            <thead>
              <tr>
                <th> {{__("Beekeeper#")}}</th> <th> {{__("Name")}}</th>    <th> {{__('Email')}} </th> <th> {{__('Phone')}} </th> <th> {{__('City')}} </th> <th> {{__('Address')}} </th> <th> {{__('Category')}} </th>
              </tr>
            </thead>

            <body>
              @foreach($farmers as $f)
              <tr>
                <td> <a href="/view-farmer/{{$f->id}}" class="color-3 fw-bold">{{$f->farmer_number}}</a> </td>
                <td> {{$f->name}} </td>
                <td> {{$f->email}} </td>
                <td> {{$f->phone}} </td>
                <td> {{$f->city}} </td>
                <td> {{$f->address}} </td>
                <td> {{$f->category}} </td>


              </tr>
              @endforeach
            </body>
            
          </table>
          
        </div>

        @if(count($farmers)==0)

        <div class="text-muted">
          No farmers found
        </div>

        @endif

            <!-- Pagination Links -->
  <div class="d-flex justify-content-center">
    {{ $farmers->links('pagination::bootstrap-5') }}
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

