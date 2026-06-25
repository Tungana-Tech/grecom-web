<!DOCTYPE html>
<html>
@include('layouts/head')
<body>
@include('layouts/topbar')
<div class="main-container">
@include('layouts/sidebar')

<div class="main">


<div class="row justify-content-center">

	<div class="col-md-6">

		<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0"> {{ __("Notifications") }} </h4>
        <!--
        <button class="btn btn-sm btn-outline-primary">Mark all as read</button>

        -->
    </div>

    @if(count($notifications)>0)

    <div class="card shadow-sm">
        <div class="list-group list-group-flush">

          @foreach($notifications as $n)
<div class="list-group-item d-flex align-items-start gap-3">

    <!-- Icon -->
    <div class="flex-shrink-0">
        <i class="bi bi-exclamation color-1 fs-5"></i>
    </div>

    <!-- Content -->
    <div class="flex-grow-1">
        <h6 class="mb-1 color-1">{{ $n->title }}</h6>
        <p class="mb-1 text-muted small">{{ $n->message }}</p>
        <small class="text-secondary">
            {{ \Carbon\Carbon::parse($n->created)->diffForHumans() }}
        </small>
    </div>

</div>
@endforeach

        </div>
    </div>
    @endif

    @if(count($notifications)==0)
    <!-- Empty State -->
    <div class="mt-4" id="emptyState">
        <p class="text-muted">{{__("No notifications yet")}}</p>
    </div>
    @endif

</div>
		
	</div>
  
</div>


</div>
</div>
</body>
@include('layouts/foot')
</html>
