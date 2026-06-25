<section class="site-header">

<div class="container">


<nav class="navbar navbar-expand-lg navbar-ligh" >
<div class="container-fluid">


<a class="navbar-brand" href="/">
<img src=" {{ asset('assets/images/logo.png') }} " alt="Nyuki Tech" class="logo">
</a>


@if(session('logged_in')!='yes')
   <a href="/login" class="btn btn-1 me-2 d-block d-md-none">{{ __('Login') }}</a>
    <a href="/register" class="btn btn-2 px-4 d-block d-md-none">
            {{__("Register")}}
          </a>
@endif



@if(session('logged_in')=='yes')
<strong class="show-on-mobile"> <i class="bi bi-person-circle color-1"></i> Welcome,{{session('name')}}</strong>
@endif



<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation" style="background-color: green; color: #000; padding: 8px;">
  <i class="bi bi-list"></i>
</button>


<div class="collapse navbar-collapse" id="navbarSupportedContent">
<ul class="navbar-nav mx-auto mb-2 mb-lg-0">


<li class="nav-item">
<a class="nav-link" href="/">{{ __('Home') }}</a>
</li>

<li class="nav-item">
<a class="nav-link" href="/hives-map">{{ __('Hives Map') }}</a>
</li>

<li class="nav-item">
<a class="nav-link" href="/shop">{{ __('Products') }}</a>
</li>

<!--
<li class="nav-item">
<a class="nav-link" href="/coming-soon">{{ __('Pricing') }}</a>
</li>

-->


</ul>
<div class="d-flex">

  <div class="dropdown me-2">
  <button class="btn btn-outline-success dropdown-toggle" data-bs-toggle="dropdown">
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

<button id="theme-toggle" class="btn btn-sm btn-outline-secondary me-2">
    🌙
</button>



@if(session('logged_in')=='yes')

   <a href="/dashboard" class="btn btn-1 me-2">{{ __('Dashboard') }}</a>

    @if(session('photo'))
        
          <label style="background-image: url('/assets/profile-photos/{{session('photo')}}'); height: 40px; width: 40px; background-size: cover; background-position: center; border-radius: 100%; border: solid 2px #f0f0f0; "></label>
  
        @endif 

     <div class="dropdown me-2">

  <button class="btn fw-bold dropdown-toggle" data-bs-toggle="dropdown">
    
 {{session('name')}} 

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
@endif

@if(session('logged_in')!='yes')
   <a href="/login" class="btn btn-1 me-2">{{ __('Login') }}</a>
    <a href="/register" class="btn btn-2 px-4">
            {{__("Register")}}
          </a>
@endif





</div>
</div>
</div>
</nav>


</div>



</section>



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






