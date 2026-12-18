<!DOCTYPE html>
<html>
@include('layouts/head')

<style>
    .chat-user img {
    border: 2px solid #eee;
}

.chat-user{
    border-bottom : solid 1px #f0f0f0;
    padding-bottom : 10px;
}

.chat-user:hover {
    background: #f8f9fa;
    border-radius: 8px;
    cursor: pointer;
}

</style>

<body>
@include('layouts/topbar')
<div class="main-container">
@include('layouts/sidebar')

<div class="main">



<div class="container">

<div class="row">

    <div class="mb-1 col-md-6">

        <select class="form-select" style="max-width: 200px;" id="view_selection" onchange="change_view()">
            <option value="Individuals" selected>{{__("Individuals")}}</option>
            <option value="Groups">{{__("Groups")}}</option>
        </select>

    </div>

    <div class="col-md-6 mb-1">
        @if(session('role')==0)
    <div class="mb-4 alert bg-light">
<strong> <i class="bi bi-envelope-fill color-1"></i> {{__("SMS Balance : ")}} {{ number_format(check_sms_balance()['response']['data']['balance'] ?? 0) }} | {{__("Expires On : ")}}

    @php
    $expireAt = check_sms_balance()['response']['data']['expireAt'] ?? null;
@endphp

{{ $expireAt ? \Carbon\Carbon::parse($expireAt)->format('d M Y h:i A') : '-' }}

 </strong>
</div>
 @endif 
    </div>

</div>


<!-- group insight div-->

<div id="group_insight_div">

<div class="row">

    <div class="col-md-6">

    <div class="card m-2">
    <div class="card-body">
<form id="form2">
@csrf

<div class="row">

<div class="mb-4 col-md-6">
<h6>{{__("Clusters")}}</h6>
@if(count($clusters)>0)
@foreach($clusters as $c)
<input type="checkbox" value="{{$c->id}}" name="clusters[]"> {{$c->name}} <br />
@endforeach
@else
<p class="text-muted">{{__("No records found")}}</p>
@endif
</div>

<div class="mb-4 col-md-6">
<h6>{{__("Cooperatives")}}</h6>
@if(count($cooperatives)>0)
@foreach($cooperatives as $c)
<input type="checkbox" value="{{$c->id}}" name="cooperatives[]"> {{$c->name}} <br />
@endforeach
@else
<p class="text-muted">{{__("No records found")}}</p>
@endif
</div>


<div class="mb-4 col-md-6">
<h6>{{__("Provinces")}}</h6>
@if(count($provinces)>0)
@foreach($provinces as $p)
<input type="checkbox" value="{{$p->id}}" name="provinces[]"> {{$p->name}} <br />
@endforeach
@else
<p class="text-muted">{{__("No records found")}}</p>
@endif
</div>
    
</div>

<div>
    <label>{{__("Title")}}</label>
    <input type="text" name="title" class="form-control" required>
</div>

<div>
    <label>{{__("Photo")}}</label>
    <input type="file" name="photo" class="form-control">
</div>

<div>
    <label>{{__("Description")}}</label>
    <textarea class="form-control" name="description" required rows="4"></textarea>
</div>

<div class="mt-2">
<button class="btn btn-1">{{__("Send")}}</button>
</div>



</form>
</div>
    
</div>
        
    </div>
    
</div>
</div>


    <!-- individual insight div -->
    <div id="individual_insight_div">
    <div class="row">

        <div class="col-md-3 mb-4">

            <div class="card">

                <div class="card-body">

                <div class="row mb-3" style="border-bottom : solid 1px #f0f0f0;">

                <div class="col-md-8 mb-3 col-8">
                <h6 class="text-muted">{{__("Beekeepers")}}</h6>
                   </div>

                   <div class="col-md-4 text-end mb-3 col-4">
                       <a href="/register-farmer" class="btn btn-sm btn-1">{{__("New +")}}</a>
                   </div>
                    
                </div>

                <div class="mb-2">
                    <input type="text" id="farmer_search" class="form-control form-control-sm"
                        placeholder="{{__('Search farmers...')}}"
                        oninput="filterFarmers(this.value)">
                </div>

                <div class="show-on-mobile">

                     <div class="d-flex flex-nowrap overflow-auto py-2" style="max-width:100%;" id="mobile_farmer_list">

    @foreach($farmers as $f)
    <a href="/insights?farmer_id={{$f->id}}"
       class="text-decoration-none text-dark me-3 flex-shrink-0 farmer-item"
       data-name="{{ strtolower($f->name) }}">
       
        <div class="text-center">
            @if($f->photo && file_exists('assets/profile-photos/'.$f->photo)==true )
            <img 
                src="{{ asset('assets/profile-photos/'.$f->photo)  }}"
                class="rounded-circle mb-2"
                width="60"
                height="60"
                style="object-fit: cover;"
                alt="{{ $f->name }}"
            >
              @else
        <img 
            src="assets/images/no-image.png"
            class="rounded-circle mb-2"
            width="60"
            height="60"
            style="object-fit: cover;"
            alt="{{ $f->name }}"
        >
        @endif

            <div style="font-size: 14px;">
                <strong>{{ $f->name }}</strong>
            </div>
        </div>

    </a>
    @endforeach

</div>
                    
                </div>

               



                   

                    <div style="max-height: 70vh; overflow-y: scroll; " class="show-on-desktop" id="desktop_farmer_list">

                   @foreach($farmers as $f)
                   <a href="/insights?farmer_id={{$f->id}}" style="text-decoration: none;" class="text-dark farmer-item" data-name="{{ strtolower($f->name) }}">
    <div class="d-flex align-items-center mb-3 chat-user">
         @if($f->photo && file_exists('assets/profile-photos/'.$f->photo)==true )
        <img 
            src="{{ asset('assets/profile-photos/'.$f->photo) }}"
            class="rounded-circle me-3"
            width="45"
            height="45"
            style="object-fit: cover;"
            alt="{{ $f->name }}"
        >
        @else
        <img 
            src="assets/images/no-image.png"
            class="rounded-circle me-3"
            width="45"
            height="45"
            style="object-fit: cover;"
            alt="{{ $f->name }}"
        >
        @endif

        <div>
            <strong>{{ $f->name }}</strong>
        </div>
    </div>
</a>
@endforeach

<p id="no_farmer_result" class="text-muted text-center py-3" style="display:none;">{{__("No farmers found")}}</p>

                    </div>




                </div>
                
            </div>
            
        </div>




<div class="col-md-7">

    <div class="card">
        <div class="card-body">

            <div class="pb-2">
            
            @if($selected_farmer)

            <div style="border-bottom:solid 1px #f0f0f0;">
                 <div class="row">
                <div class="col-md-10">
                      <div class="d-flex align-items-center mb-2">
        <img 
            src="{{ $selected_farmer->photo 
                ? asset('assets/profile-photos/'.$selected_farmer->photo) 
                : asset('assets/images/no-image.png') }}"
            class="rounded-circle me-3"
            width="45"
            height="45"
            style="object-fit: cover; border: 2px solid #eee;"
            alt="{{ $selected_farmer->name }}"
        >

        <div>
            <strong>{{ $selected_farmer->name }}</strong> <br />
            <small class="text-muted">{{__("Chat Box")}}</small>
        </div>
    </div>
                    
                </div>

                <div class="col-md-2 text-end">
                <a href="tel:{{$selected_farmer->phone}}" target="_blank" class="btn text-dark"> <i class="bi bi-telephone-fill"></i> </a>
                </div>
                
            </div> 
            </div>

          

          

            @endif
            
            </div>



            @if($selected_farmer)

            <!-- insights sections -->

            <div class="p-4" style="max-height: 70vh; overflow-y: scroll; max-width: 600px; ">

            @foreach($insights as $i)

    @php
        $isSender = $i->sender_id == session('user_id');
        $alignClass = $isSender ? 'text-end' : 'text-start';
    @endphp

    <div style="border-bottom: 1px solid #f0f0f0;" class="mb-4 pb-3 {{ $alignClass }}">

        @if($i->photo)
            <img src="/assets/insight-photos/{{$i->photo}}" class="w-50 rounded mb-2" alt="{{ __('Insight image') }}">
        @endif

        <h5 class="text-muted">{{ $i->title }}</h5>

        <p class="text-muted">{{ $i->description }}</p>

        <small class="text-muted">
            {{ \Carbon\Carbon::parse($i->created)->format('d M Y, h:i A') }}
        </small>

    </div>

@endforeach
                
            </div>



<div class="card m-2">
    <div class="card-body">
<form id="form1">
@csrf
<div>
    <label>{{__("Title")}}</label>
    <input type="text" name="title" class="form-control" required>
    <input type="hidden" name="farmer_id" value="{{$selected_farmer->id}}" class="form-control" required>
</div>

<div>
    <label>{{__("Photo")}}</label>
    <input type="file" name="photo" class="form-control">
</div>

<div>
    <label>{{__("Description")}}</label>
    <textarea class="form-control" name="description" required rows="4"></textarea>
</div>

<div class="mt-2">
<button class="btn btn-1">{{__("Send")}}</button>
</div>



</form>
</div>
    
</div>

@else
<div class="py-5 text-center">
    <h1 class="color-3"> <i class="bi bi-chat"></i> </h1>
    <h6 class="text-muted">Nyuki Tech Digital Platform</h6>
    <h5 class="text-muted">{{__("Chat Box")}}</h5>

</div>
@endif


            
        </div>
        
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




<script>
document.getElementById('form1').addEventListener('submit', function (e) {
  e.preventDefault(); // prevent default form submission
  var xhr = new XMLHttpRequest();
  var formData = new FormData(this);

  showLoader()

     // Convert FormData to object for easy access
    const data = Object.fromEntries(formData.entries());

  xhr.open('POST', '/save-insight', true);

  xhr.onload = function () {
    if (xhr.status >= 200 && xhr.status < 300) {

      let response = JSON.parse(xhr.responseText)
      //console.log(xhr.responseText)
      if(response.status=='success'){
      	hideLoader()

       Swal.fire({
    position: "center",
    icon: "success",
    title: "Success",
    text: response.message,
    showConfirmButton: false,
    timer: 2000,
    timerProgressBar: true,
    didClose: () => {
        window.location.href = "/insights?farmer_id="+response.farmer_id;
    }
});    

      }else{
      	hideLoader()

        Swal.fire({
  title: "Error",
  text: response.message,
  icon: "error",
  confirmButtonText : 'Try again'
});
        
      }

    } else {
    	hideLoader()
      //console.log(xhr.status)
    }
  };

  xhr.onerror = function () {

  };

  xhr.send(formData);
});


</script>




<script>
document.getElementById('form2').addEventListener('submit', function (e) {
  e.preventDefault(); // prevent default form submission
  var xhr = new XMLHttpRequest();
  var formData = new FormData(this);

  showLoader()

     // Convert FormData to object for easy access
    const data = Object.fromEntries(formData.entries());

  xhr.open('POST', '/save-bulk-insight', true);

  xhr.onload = function () {
    if (xhr.status >= 200 && xhr.status < 300) {

      let response = JSON.parse(xhr.responseText)
      //console.log(xhr.responseText)
      if(response.status=='success'){
        hideLoader()

       Swal.fire({
    position: "center",
    icon: "success",
    title: "Success",
    text: response.message,
    showConfirmButton: false,
    timer: 2000,
    timerProgressBar: true,
    didClose: () => {
        window.location.href = "/insights"
    }
});    

      }else{
        hideLoader()

        Swal.fire({
  title: "Error",
  text: response.message,
  icon: "error",
  confirmButtonText : 'Try again'
});
        
      }

    } else {
        hideLoader()
      //console.log(xhr.status)
    }
  };

  xhr.onerror = function () {

  };

  xhr.send(formData);
});


</script>






<script>
function showLoader(message = 'Please wait...') {
  Swal.fire({
    title: 'Processing',
    text: message,
    allowOutsideClick: false,
    allowEscapeKey: false,
    didOpen: () => {
      Swal.showLoading();
    }
  });
}

function hideLoader() {
  Swal.close();
}

</script>



<script>

    function  change_view(){
        let view  = document.getElementById('view_selection').value
        if(view=='Individuals'){
                document.getElementById("individual_insight_div").style.display="block"
        document.getElementById("group_insight_div").style.display="none"
        }else{

            document.getElementById("individual_insight_div").style.display="none"
        document.getElementById("group_insight_div").style.display="block"

        }

    }

    change_view()


</script>


<script>
function filterFarmers(query) {
    const q = query.toLowerCase().trim();
    const items = document.querySelectorAll('.farmer-item');
    let visibleCount = 0;

    items.forEach(function(item) {
        const name = item.getAttribute('data-name') || '';
        const match = name.includes(q);
        item.style.display = match ? '' : 'none';
        if (match) visibleCount++;
    });

    const noResult = document.getElementById('no_farmer_result');
    if (noResult) noResult.style.display = visibleCount === 0 ? 'block' : 'none';
}
</script>






