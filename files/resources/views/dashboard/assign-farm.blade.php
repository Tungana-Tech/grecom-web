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
        
       <div class="card">
        <div class="card-body">

            <h5 class="mb-4 text-muted">
                {{__('Assign Apiary')}}
            </h5>


            <form id="form1">
                @csrf
                <div class="row">

                    <div class="col-md-6 mb-2">
                        <label>{{__("Apiaries")}}</label>
                        <select class="form-control" name="farm_id" required>
                        <option>--{{__("Choose farm")}}--</option>
                        @foreach($farms as $f)
                        <option value="{{$f->id}}">{{$f->name}}</option>
                        @endforeach
                        </select>
                    </div>

                     <div class="col-md-6 mb-2">
                        <label>{{__("Beekeepers")}}</label>
                        <select class="form-control" name="farmer_id" required>
                        <option>--Choose farmers--</option>
                        @foreach($farmers as $f)
                        <option value="{{$f->id}}">{{$f->name}}</option>
                        @endforeach
                        </select>
                    </div>

                    <div class="col-md-12 mb-2">
                    <label>{{__('Date Assigned')}}</label>
                    <input type="date" name="date_assigned" required class="form-control">
                    </div>



                        <div class="col-md-12 mb-2">
                        <label> {{ __("Partner") }} </label>
                        <select class="form-select" name="partner_id">
                            <option value=""> {{ __("Choose partner") }} </option>
                            @foreach($partners as $p)
                            <option value="{{$p->id}}"> {{ $p->organization_name }} </option>
                            @endforeach
                        </select>
                            
                        </div>

                        

                    <div class="mt-2 col-md-12">
                        <button class="btn btn-1">{{__("Assign")}}</button>
                    </div>
                    
                </div>
            </form>

            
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

  xhr.open('POST', '/assign-farm-now', true);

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
        window.location.href = "/farm-assignments";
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








