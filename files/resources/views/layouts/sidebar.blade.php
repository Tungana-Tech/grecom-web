<div class="navcontainer"> 
<nav class="nav"> 
<div class="nav-upper-options"> 




@if(session('role')==0)
<a tooltip="Dashboard" class="option1 nav-option {{ request()->is('dashboard') ? 'active' : '' }} " href="/dashboard"> <i class="bi bi-speedometer nav-icon"></i> <span> {{__("Dashboard")}} </span></a>
@endif




@if(session('role')==0 || session('role')==3 )
<div class="option1 nav-option {{ (request()->is('register-farmer') || request()->is('view-farmers')) ? 'active' : '' }} ">
<div class="dropdown">

<label class="option1 dropdown-toggle"  id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-expanded="false">
<i class="bi bi-people nav-icon"></i> <span> {{__('Beekeepers')}} </span>
</label>

<ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1">
	<li><a href="/register-farmer" class="dropdown-item"> {{__('Register Beekeeper')}}  </a></li>
<li><a href="/view-farmers" class="dropdown-item"> {{__('View Beekeepers')}} </a></li>
</ul>

</div>

</div>
@endif




@if(session('role')==0 | session('role')==3 )
<div class="option1 nav-option {{ (request()->is('farm-assignments') || request()->is('assign-farm') || request()->is('register-farm') || request()->is('view-farms')) ? 'active' : '' }}  ">
<div class="dropdown">

<label class="option1 dropdown-toggle"  id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-expanded="false">
<i class="bi bi-geo-alt nav-icon"></i> <span> {{__('Apiaries')}} </span>
</label>

<ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1">
	<li><a href="/register-farm" class="dropdown-item"> {{__('Register Apiary')}}  </a></li>

<li><a href="/view-farms" class="dropdown-item"> {{__('View Apiaries')}} </a></li>


<li><a href="/assign-farm" class="dropdown-item"> {{__('Assign Apiary')}} </a></li>


<li><a href="/farm-assignments" class="dropdown-item"> {{__('Apiary Assignments')}} </a></li>


</ul>

</div>

</div>
@endif






@if(session('role')==0)
<div class="option1 nav-option {{ (request()->is('register-hive') || request()->is('view-hives')) ? 'active' : '' }} ">
<div class="dropdown">

<label class="option1 dropdown-toggle"  id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-expanded="false">
<i class="bi bi-layers nav-icon"></i> <span> {{__('Hives')}} </span>
</label>

<ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1">
	<li><a href="/register-hive" class="dropdown-item"> {{__('Register Hive')}}  </a></li>
<li><a href="/view-hives" class="dropdown-item"> {{__('View Hives')}} </a></li>
</ul>

</div>

</div>
@endif



@if(session('role')==0 || session('role')==6 )
<a tooltip="Chat Box" class="option1 nav-option {{ request()->is('insights') ? 'active' : '' }} " href="/insights"> <i class="bi bi-chat nav-icon"></i> <span> {{__("Chat Box")}} </span></a>
@endif



@if(session('role')==0)
<a tooltip="Partners" class="option1 nav-option {{ request()->is('view-partners') ? 'active' : '' }} " href="/view-partners"> <i class="bi bi-person-raised-hand nav-icon"></i> <span> {{__("Partners")}} </span></a>
@endif








@if(session('role')==0)
<div class="option1 nav-option {{ (request()->is('register-device') || request()->is('view-devices')) ? 'active' : '' }}">
<div class="dropdown">

<label class="option1 dropdown-toggle"  id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-expanded="false">
<i class="bi bi-broadcast nav-icon"></i> <span> {{__('Sensors')}} </span>
</label>

<ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1">
	<li><a href="/register-device" class="dropdown-item"> {{__('Register Sensor')}}  </a></li>
<li><a href="/view-devices" class="dropdown-item"> {{__('View Sensors')}} </a></li>
</ul>

</div>

</div>
@endif




@if(session('role')==0 || session('role')==2 )
<a tooltip="Dashboard" class="option1 nav-option {{ request()->is('payments') ? 'active' : '' }} " href="/payments"> <i class="bi bi-credit-card nav-icon"></i> <span> {{__("Payments")}} </span></a>
@endif






@if(session('role')==0 || session('role')==4)
<a tooltip="Dashboard" class="option1 nav-option {{ request()->is('quality-tests')  ? 'active' : '' }} " href="/quality-tests"> <i class="bi bi-card-checklist nav-icon"></i> <span> {{__("Quality Tests")}} </span></a>
@endif




@if(session('role')==0 || session('role')==5 )
<a tooltip="Dashboard" class="option1 nav-option {{ request()->is('logistics') ? 'active' : '' }}" href="/logistics"> <i class="bi bi-truck nav-icon"></i> <span> {{__("Logistics")}} </span></a>
@endif


@if(session('role')==4 || session('role')==5 )
<a tooltip="Dashboard" class="option1 nav-option {{ request()->is('view-honey-collections') ? 'active' : '' }}" href="/view-honey-collections"> <i class="bi bi-collection nav-icon"></i> <span> {{__("Collection & Aggregation")}} </span></a>
@endif







@if(session('role')==0 || session('role')==6 )
<div class="option1 nav-option {{ (request()->is('new-honey-collection') || request()->is('view-honey-collections')) ? 'active' : '' }} ">
<div class="dropdown">

<label class="option1 dropdown-toggle"  id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-expanded="false">
<i class="bi bi-collection nav-icon"></i> <span> {{__('Collection & Aggregation')}} </span>
</label>

<ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1">
	<li><a href="/new-honey-collection" class="dropdown-item"> {{__('Add New')}}  </a></li>
<li><a href="/view-honey-collections" class="dropdown-item"> {{__('View Collections')}} </a></li>
</ul>

</div>

</div>
@endif






@if(session('role')==0 || session('role')==5 )
<div class="option1 nav-option {{ (request()->is('new-transporter') || request()->is('view-transporters')) ? 'active' : '' }}">
<div class="dropdown">

<label class="option1 dropdown-toggle"  id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-expanded="false">
<i class="bi bi-truck nav-icon"></i> <span> {{__('Transporters')}} </span>
</label>

<ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1">
	<li><a href="/new-transporter" class="dropdown-item"> {{__('Add New')}}  </a></li>
<li><a href="/view-transporters" class="dropdown-item"> {{__('View Transporters')}} </a></li>
</ul>

</div>

</div>
@endif







@if(session('role')==0)
<div class="option1 nav-option {{ (request()->is('new-center') || request()->is('view-centers')) ? 'active' : '' }} ">
<div class="dropdown">

<label class="option1 dropdown-toggle"  id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-expanded="false">
<i class="bi bi-crosshair nav-icon"></i> <span> {{__('Centers')}} </span>
</label>

<ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1">
	<li><a href="/new-center" class="dropdown-item"> {{__('Add New')}}  </a></li>
<li><a href="/view-centers" class="dropdown-item"> {{__('View Centers')}} </a></li>
</ul>

</div>

</div>
@endif





@if(session('role')==0)

<div class="option1 nav-option {{ (request()->is('new-cluster') || request()->is('view-clusters')) ? 'active' : '' }} ">
<div class="dropdown">

<label class="option1 dropdown-toggle"  id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-expanded="false">
<i class="bi bi-geo nav-icon"></i> <span> {{__('Clusters')}} </span>
</label>

<ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1">
	<li><a href="/new-cluster" class="dropdown-item"> {{__('Add New')}}  </a></li>
<li><a href="/view-clusters" class="dropdown-item"> {{__('View')}} </a></li>
</ul>

</div>

</div>

@endif



@if(session('role')==0)

<div class="option1 nav-option {{ (request()->is('new-province') || request()->is('view-provinces')) ? 'active' : '' }} ">
<div class="dropdown">

<label class="option1 dropdown-toggle"  id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-expanded="false">
<i class="bi bi-geo-alt nav-icon"></i> <span> {{__('Provinces')}} </span>
</label>

<ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1">
	<li><a href="/new-province" class="dropdown-item"> {{__('Add New')}}  </a></li>
<li><a href="/view-provinces" class="dropdown-item"> {{__('View')}} </a></li>
</ul>

</div>

</div>

@endif






@if(session('role')==0)
<div class="option1 nav-option {{ (request()->is('new-cooperative') || request()->is('view-cooperatives')) ? 'active' : '' }} ">
<div class="dropdown">

<label class="option1 dropdown-toggle"  id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-expanded="false">
<i class="bi bi-people nav-icon"></i> <span> {{__('Cooperatives')}} </span>
</label>

<ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1">
	<li><a href="/new-cooperative" class="dropdown-item"> {{__('Add New')}}  </a></li>
<li><a href="/view-cooperatives" class="dropdown-item"> {{__('View')}} </a></li>
</ul>

</div>

</div>
@endif





@if(session('role')==0)

<div class="option1 nav-option {{ (request()->is('new-product') || request()->is('view-products') || request()->is('orders') ) ? 'active' : '' }} ">
<div class="dropdown">

<label class="option1 dropdown-toggle"  id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-expanded="false">
<i class="bi bi-list nav-icon"></i> <span> {{__('E-Commerce')}} </span>
</label>

<ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1">
	<li><a href="/new-product" class="dropdown-item"> {{__('New Product')}}  </a></li>
<li><a href="/view-products" class="dropdown-item"> {{__('View Products')}} </a></li>
<li><a href="/orders" class="dropdown-item"> {{__('Orders')}} </a></li>
</ul>

</div>

</div>

@endif







@if(session('role')==0)
<div class="option1 nav-option {{ (request()->is('honey-collection-reports') || request()->is('payment-reports') || request()->is('hives-reports') || request()->is('order-reports') || request()->is('test-reports') ) ? 'active' : '' }} ">
<div class="dropdown">

<label class="option1 dropdown-toggle"  id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-expanded="false">
<i class="bi bi-bar-chart nav-icon"></i> <span> {{__('Reports')}} </span>
</label>

<ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1">

	<li><a href="/honey-collection-reports" class="dropdown-item"> {{__('Honey Collection Reports')}}  </a></li>


	<li><a href="/payment-reports" class="dropdown-item"> {{__('Payment Reports')}}  </a></li>


	<li><a href="/hives-reports" class="dropdown-item"> {{__('Hives Reports')}}  </a></li>
	<li><a href="/order-reports" class="dropdown-item"> {{__('Order Reports')}}  </a></li>

	<li><a href="/test-reports" class="dropdown-item"> {{__('Test Reports')}}  </a></li>


</ul>

</div>

</div>

@endif








@if(session('role')==0)
<div class="option1 nav-option {{ (request()->is('payment-settings') || request()->is('system-settings')) ? 'active' : '' }} ">
<div class="dropdown">

<label class="option1 dropdown-toggle"  id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-expanded="false">
<i class="bi bi-gear nav-icon"></i> <span> {{__('Settings')}} </span>
</label>

<ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1">
	<li><a href="/payment-settings" class="dropdown-item"> {{__('Payment Settings')}}  </a></li>
</ul>

</div>

</div>
@endif




@if(session('role')==1)
<a tooltip="Profile" class="option1 nav-option {{ request()->is('my-farms') ? 'active' : '' }}" href="/my-farms"> <i class="bi bi-geo-alt nav-icon"></i> <span> {{__("My Apiaries")}}</span></a>


<a tooltip="Profile" class="option1 nav-option {{ request()->is('my-collections') ? 'active' : '' }}" href="/my-collections"> <i class="bi bi-collection nav-icon"></i> <span> {{__("My Collections")}}</span></a>


<a tooltip="Profile" class="option1 nav-option {{ request()->is('my-payments') ? 'active' : '' }}" href="/my-payments"> <i class="bi bi-credit-card nav-icon"></i> <span> {{__("My Payments")}}</span></a>


<a tooltip="Chat Box" class="option1 nav-option {{ request()->is('my-insights') ? 'active' : '' }}" href="/my-insights"> <i class="bi bi-chat nav-icon"></i> <span> {{__("My Chat Box")}}</span></a>


@endif

@if(session('role')==7)
<a tooltip="Profile" class="option1 nav-option {{ request()->is('my-projects') ? 'active' : '' }}" href="/my-projects"> <i class="bi bi-list nav-icon"></i> <span> {{__("My Apiaries")}}</span></a>

@endif



<a tooltip="Profile" class="option1 nav-option {{ request()->is('profile') ? 'active' : '' }}" href="/profile"> <i class="bi bi-person-circle nav-icon"></i> <span> {{__("Profile")}}</span></a>










@if(session('role')==0)
<div class="option1 nav-option {{ (request()->is('clients') || request()->is('add-client')) ? 'active' : '' }} ">
<div class="dropdown">

<label class="option1 dropdown-toggle"  id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-expanded="false">
<i class="bi bi-person-badge nav-icon"></i> <span> {{__('Clients')}} </span>
</label>

<ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1">
	<li><a href="/add-client" class="dropdown-item"> {{__('Add Client')}}  </a></li>
	<li><a href="/clients" class="dropdown-item"> {{__('View Clients')}}  </a></li>
</ul>

</div>

</div>
@endif



@if(session('role')==0)
<div class="option1 nav-option {{ (request()->is('new-user') || request()->is('view-users')) ? 'active' : '' }} ">
<div class="dropdown">

<label class="option1 dropdown-toggle"  id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-expanded="false">
<i class="bi bi-people nav-icon"></i> <span> {{__('Users')}} </span>
</label>

<ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1">
	<li><a href="/new-user" class="dropdown-item"> {{__('New User')}}  </a></li>
	<li><a href="/view-users" class="dropdown-item"> {{__('View Users')}}  </a></li>
</ul>

</div>

</div>
@endif





<a tooltip="Log Out" class="option1 nav-option" href="/logout"> <i class="bi bi-power nav-icon text-danger"></i> <span>{{__("Log Out")}} </span></a> 

</div> 
</nav> 
</div>




