<!DOCTYPE html>
<html>
@include('layouts/head')
<body>
@include('layouts/topbar')
<div class="main-container">
@include('layouts/sidebar')

<div class="main">


<div class="container">

	<div class="row justify-content-center">

		<div class="col-md-8">

            <div class="text-end mb-4">
            <button onclick="show_ai_form()" class="btn btn-1"><i class="bi bi-star"></i>  {{ __("AI Assistant") }}  </button>
            </div>

			<div class="card" id="manual_insight">

				<div class="card-body">

					<div class="mb-4" style="border-bottom: solid 1px #f0f0f0; padding-bottom: 10px;">
						<h5 class="text-muted">{{__("Insights")}}</h5>
					</div>

					 <div class="p-4" style="max-height: 80vh; overflow-y: scroll;">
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



            @if(count($insights)==0)
            <div class="text-muted">
              {{__("No insights found")}}
            </div>
            @endif





	<div class="card m-4">
    <div class="card-body">
<form id="form1">
@csrf
<div>
    <label>{{__("Title")}}</label>
    <input type="text" name="title" class="form-control" required>
    <input type="hidden" name="farmer_id" value="{{session('user_id')}}" class="form-control" required>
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
		
	</div>
	
</div>


</div>
</div>
</body>
@include('layouts/foot')
</html>

<div class="ai-chat-window d-none" id="ai_chat_window">

<div class="mb-1 border-bottom pb-2">

<div class="row">

<div class="col-md-8 col-8">
<button class="btn btn-light" onclick="show_chat()">{{__("Chat")}}</button>
<button class="btn btn-light" onclick="show_history()">{{__("History")}}</button>  
</div>

<div class="col-md-4 col-4 text-end">
<button onclick="hide_ai_form()" class="btn p-0"> <i class="bi bi-x"></i> </button>
</div>
     
</div>

</div>


<div style="max-height:500px; overflow-y: scroll;" id="response_history" class="d-none"></div>


<div style="max-height: 500px; overflow-y: scroll;" id="responses" class="d-block"> 
    
</div>


<div class="mt-3">
    <form id="form2">
        @csrf
        <div class="mb-2">
        <textarea id="prompt" name="prompt" placeholder="{{__('Ask anything')}}" required class="form-control"></textarea>
        </div>
        <div>
            <button id="ai-btn" class="btn btn-1">{{__("Send")}}</button> 
             <label id="spinner" class="spinner-border text-success mt-2 float-end spinner-border-sm d-none" role="status"></label>
        </div>
    </form>
</div>
    
</div>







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
        window.location.href = "/my-insights";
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
document.getElementById('form2').addEventListener('submit', function (e) {
  e.preventDefault(); // prevent default form submission
  var xhr = new XMLHttpRequest();
  var formData = new FormData(this);

// show
document.getElementById('spinner').classList.remove('d-none');
document.getElementById('spinner').classList.add('d-block');
document.getElementById('ai-btn').disabled = true

     // Convert FormData to object for easy access
    const data = Object.fromEntries(formData.entries());

  xhr.open('POST', '/generate-ai-insight', true);

  xhr.onload = function () {
    if (xhr.status >= 200 && xhr.status < 300) {

      let response = JSON.parse(xhr.responseText)
      //console.log(xhr.responseText)
      if(response.status=='success'){

        let insight = response.insight
    
        document.getElementById('spinner').classList.remove('d-block');
document.getElementById('spinner').classList.add('d-none');
    
    document.getElementById('prompt').value = ''

    const container = document.getElementById('responses');

container.insertAdjacentHTML('beforeend', `
<label class="bg-light p-3 rounded d-block mb-2">
    ${insight}
</label>
`);

// auto scroll
container.scrollTop = container.scrollHeight;

container.scrollTo({
    top: container.scrollHeight,
    behavior: 'smooth'
}); 

document.getElementById('ai-btn').disabled = false



      }else{

        Swal.fire({
  title: "Error",
  text: response.message,
  icon: "error",
  confirmButtonText : 'Try again'
});

        console.log(response.callback)

        document.getElementById('ai-btn').disabled = false

         document.getElementById('spinner').classList.remove('d-block');
document.getElementById('spinner').classList.add('d-none');
        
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
function get_history(){
const url = '/get-ai-response-history';


const data = {
user_id : @json(session('user_id'))
};


return new Promise((resolve, reject) => {
const xhr = new XMLHttpRequest();
xhr.open('POST', url, true);
xhr.setRequestHeader('Content-Type', 'application/json');
xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');

// CSRF token (Laravel)
const token = document.querySelector('meta[name="csrf-token"]')?.content;
if (token) {
xhr.setRequestHeader('X-CSRF-TOKEN', token);
}

xhr.onload = function () {
if (xhr.status >= 200 && xhr.status < 300) {
try {
let response  = JSON.parse(xhr.responseText)

if(response.status=='success'){

let responses = response.responses
let res_to_show = ``

if(responses.length>0){

    responses.forEach((data)=>{

        res_to_show += ` <h6 class="fw-bold">${data.prompt}</h6> <label class="bg-light p-3 rounded d-block mb-4">
    ${data.response}
</label>`

    })

}else{
res_to_show = ``
}



    const container = document.getElementById('response_history');

container.insertAdjacentHTML('beforeend', `

    ${res_to_show}

`);

// auto scroll
container.scrollTop = container.scrollHeight;

container.scrollTo({
    top: container.scrollHeight,
    behavior: 'smooth'
}); 


}else{
Swal.fire({
title: "Error",
text: response.message,
icon: "error",
confirmButtonText : 'Try again'
});


}

} catch {
reject('Invalid JSON response');
}
} else {
reject(xhr.responseText || xhr.statusText);
}
};

xhr.onerror = function () {
reject('Network error');
};

xhr.send(JSON.stringify(data));
});
}


//get_history()


</script>



<script>
    function show_chat(){
        document.getElementById('responses').classList.remove('d-none');
document.getElementById('responses').classList.add('d-block');  

     document.getElementById('response_history').classList.remove('d-block');
document.getElementById('response_history').classList.add('d-none'); 


    }


    function show_history(){

        document.getElementById('response_history').classList.remove('d-none');
document.getElementById('response_history').classList.add('d-block');


     document.getElementById('responses').classList.remove('d-block');
document.getElementById('responses').classList.add('d-none'); 

get_history()



    }


</script>






<script>
    function show_ai_form(){
        document.getElementById('ai_chat_window').classList.remove('d-none');
document.getElementById('ai_chat_window').classList.add('d-block');  

     //document.getElementById('manual_insight').classList.remove('d-block');
//document.getElementById('manual_insight').classList.add('d-none'); 


    }


    function hide_ai_form(){

        //document.getElementById('manual_insight').classList.remove('d-none');
//document.getElementById('manual_insight').classList.add('d-block');


     document.getElementById('ai_chat_window').classList.remove('d-block');
document.getElementById('ai_chat_window').classList.add('d-none'); 



    }


</script>









