@php
if(session('logged_in') !== 'yes') {
echo "<script>
window.location.href='/login'
</script>";
exit;
}
@endphp



<!-- for header part -->
<header class="header"> 

<div class="logosec"> 

<img src="/assets/images/logo.png" class="dashboard-logo">

<strong class="hide-on-desktop">Hi, {{session('name')}}</strong>

<button class="btn menuicn color-1" id="menuicn" onclick="header()"> <i class="bi bi-grid-fill"></i> </button> 

</div> 

<div class="searchbar">

</div> 


<div class="message">


<div class="dropdown me-2">
<button class="btn btn-1 dropdown-toggle btn-sm" data-bs-toggle="dropdown">
{{ strtoupper(app()->getLocale()) }}
</button>

<ul class="dropdown-menu">
<li>
<a class="dropdown-item" href="{{ route('lang.switch', 'en') }}">
English
</a>
</li>
<li>
<a class="dropdown-item" href="{{ route('lang.switch', 'fr') }}">
Français
</a>
</li>
</ul>
</div> 

<button id="theme-toggle" class="btn btn-sm btn-outline-secondary">
    🌙
</button>


<a href="/notifications" class="btn"> <i class="bi bi-bell"></i> <sup id="icon">1</sup> </a>


@if(session('photo') && file_exists('assets/profile-photos/'.session('photo')) )
<div>
<label style="background-image: url('/assets/profile-photos/{{session('photo')}}'); height: 50px; width: 50px; background-size: cover; background-position: center; border-radius: 100%; border: solid 2px #f0f0f0; "></label>
</div>
@else
<div>
<label style="background-image: url('/assets/images/no-image.png'); height: 50px; width: 50px; background-size: cover; background-position: center; border-radius: 100%; border: solid 2px #f0f0f0; "></label>
</div>
@endif




<div class="dropdown me-2">
<button class="btn fw-bold dropdown-toggle text-start" data-bs-toggle="dropdown">

{{session('name')}} <br />

@if(session('role')==0)
<label class="badge btn-light text-dark">Admin</label>
@endif

@if(session('role')==1)
<label class="badge btn-light text-dark">Beekeeper</label>
@endif

@if(session('role')==2)
<label class="badge btn-light text-dark">Finance Officer</label>
@endif

@if(session('role')==3)
<label class="badge btn-light text-dark">Sensitization Agent</label>
@endif

@if(session('role')==4)
<label class="badge btn-light text-dark">Lab Technician</label>
@endif

@if(session('role')==5)
<label class="badge btn-light text-dark">Log Manager</label>
@endif

@if(session('role')==6)
<label class="badge btn-light text-dark">Cluster/Cooperative Rep</label>
@endif


@if(session('role')==7)
<label class="badge btn-light text-dark">{{__("Partner")}}</label>
@endif




</button>

<ul class="dropdown-menu">
<li>
<a class="dropdown-item" href="/profile">
{{__('Profile')}}
</a>
</li>
<li>
<a class="dropdown-item" href="/logout">
{{__("Log Out")}}
</a>
</li>
</ul>
</div> 





</div> 


</header> 


<script>

function 
header(){

let menuicn = document.querySelector(".menuicn"); 
let nav = document.querySelector(".navcontainer"); 
nav.classList.toggle("navclose"); 

}
</script>


<script>
    const toggleBtn = document.getElementById('theme-toggle');
    const body = document.body;

    // Load saved theme
    if (localStorage.getItem('theme') === 'dark') {
        body.classList.add('dark-mode');
    }

    toggleBtn.addEventListener('click', () => {
        body.classList.toggle('dark-mode');

        if (body.classList.contains('dark-mode')) {
            localStorage.setItem('theme', 'dark');
        } else {
            localStorage.setItem('theme', 'light');
        }
    });
</script>




<script>
function get_notifications(){
const url = '/get-notifications';


const data = {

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

let notifications = response.notifications

if(notifications.length>0){
document.getElementById('icon').innerHTML = `<span class="text-danger">${notifications.length}</span>`
}else{
document.getElementById('icon').innerHTML = `<span class="text-danger">${notifications.length}</span>`
}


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

get_notifications()


</script>









