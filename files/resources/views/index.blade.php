@include('./layouts/head')

@include('./layouts/header')

<section class="py-5 hero-div">
  <div class="container">
    <div class="row align-items-center g-5">

      <!-- Left: Hero Content -->
      <div class="col-md-6">
        <span class="badge  text-dark mb-3" style="background-color:#01a657;">
          {{ __('Nyuki Tech Digital Platform') }}
        </span>

        <h1 class="fw-bold mb-3 hero-title">
          {{ __('Powering the Honey Value Chain Through Data & Connectivity') }}
          
        </h1>

        <p class="text-muted">
          {{ __("Nyuki Tech Digital Platform supports beekeeping advisory services, product traceability, and market linkages—enabling a data-driven ecosystem from hive installation to distribution and customer access.") }}
          
        </p>

        <p class="text-muted">
          {{ __("Developed and owned by Grecom, Nyuki Tech Digital Platform integrates an IoT-powered ecosystem that collects real-time apiary data and provides actionable insights for efficient beehive installation and apiary business operations.") }}
         
        </p>


        <div>
          <img class="shadow" src="/assets/images/office-620822_1280.jpg" style="height: 50px; width: 50px; border-radius: 100%; border: solid 2px #ffff34; "> 
          <img class="shadow" src="/assets/images/beehives-5195120_1280.jpg" style="height: 50px; width: 50px; border-radius: 100%; border: solid 2px #ffff34; margin-left: -10px; ">
          <img class="shadow" src="/assets/images/beekeeper-2156663_1280.jpg" style="height: 50px; width: 50px; border-radius: 100%; border: solid 2px #ffff34; margin-left: -10px; ">
          <img class="shadow" src="/assets/images/hands-820272_1280.jpg" style="height: 50px; width: 50px; border-radius: 100%; border: solid 2px #ffff34; margin-left: -10px; ">
          <img class="shadow" src="/assets/images/bee-3305388_1280.jpg" style="height: 50px; width: 50px; border-radius: 100%; border: solid 2px #ffff34; margin-left: -10px; ">
        </div>

        <div class="mt-3">
          <a href="/login" class="btn btn-1 me-2 px-4">
            {{__('Dashboard')}}
          </a>
          <a href="/register" class="btn btn-2 px-4">
            {{__("Register")}}
          </a>
        </div>
      </div>

      <!-- Right: Services -->
      <div class="col-md-6">
        <h4 class="fw-bold mb-4">
          {{__("Our Services")}}
      </h4>

        <div class="row g-4">

          <!-- Service Card -->
          <div class="col-md-6">
            <div class="card h-100 border-0 shadow-sm">
              <div class="card-body">
                <div class="mb-3 color-1 fs-3">
                  <i class="bi bi-geo-alt-fill"></i>
                </div>
                <h6 class="fw-bold"> {{__("Field Agents & Management")}}</h6>
                <p class="text-muted small">
                  {{__("Field agents capture hive locations, installation details, and apiary data directly from the field.")}}
                </p>
              </div>
            </div>
          </div>

          <!-- Service Card -->
          <div class="col-md-6">
            <div class="card h-100 border-0 shadow-sm">
              <div class="card-body">
                <div class="mb-3 color-1 fs-3">
                  <i class="bi bi-diagram-3-fill"></i>
                </div>
                <h6 class="fw-bold"> {{__("Cluster & Cooperative Assignment")}}</h6>
                <p class="text-muted small">
                  {{__("Platform enables beekeepers to be grouped in clusters and promoted to cooperatives")}}
                </p>
              </div>
            </div>
          </div>

          <!-- Service Card -->
          <div class="col-md-6">
            <div class="card h-100 border-0 shadow-sm">
              <div class="card-body">
                <div class="mb-3 color-1 fs-3">
                  <i class="bi bi-journal"></i>
                </div>
                <h6 class="fw-bold"> {{__("Advisory & Training Services")}}</h6>
                <p class="text-muted small">
                  {{__("Grecom also delivers advisory and training services to provide technical knowledge to beekeepers")}}
                  
                </p>
              </div>
            </div>
          </div>

          <!-- Service Card -->
          <div class="col-md-6">
            <div class="card h-100 border-0 shadow-sm">
              <div class="card-body">
                <div class="mb-3 color-1 fs-3">
                  <i class="bi bi-truck"></i>
                </div>
                <h6 class="fw-bold"> {{__("Transport Workflow")}}</h6>
                <p class="text-muted small">
                  {{__("Grecom also enables digital-based services for transporting collected honey from clusters")}}
                  
                </p>
              </div>
            </div>
          </div>

        </div>
      </div>

    </div>
  </div>
</section>



<section class="py-5">
  <div class="container">

    <!-- Section Header -->
    <div class="row mb-5 text-center">
      <div class="col-md-8 mx-auto">
        <span class="badge text-dark mb-2" style="background-color:#ffff34;">
          {{__("How Nyuki Tech Digital Platform Works")}}      
        </span>
        <h2 class="fw-bold">
          {{__("Onboarding Onto Our Platform")}}
          
          
        </h2>
        <p class="text-muted">
          {{__("Nyuki Tech Digital Platform integrates technology, data, and market access to support
          beekeepers across the entire honey value chain.")}}
          
        </p>
      </div>
    </div>

    <!-- Steps -->
    <div class="row g-4">

      <!-- Step 1 -->
      <div class="col-md-3">
        <div class="card h-100 border-0 shadow-sm text-center">
          <div class="card-body">
            <div class="step-number mb-3">01</div>
            <div class="fs-2 color-1 mb-2">
              <i class="bi bi-person-check-fill"></i>
            </div>
            <h6 class="fw-bold">{{__("Registration")}}</h6>
            <p class="text-muted small">

              {{__("Beekeepers, field agents, and partners register and access the Nyuki digital ecosystem.")}}

            </p>
          </div>
        </div>
      </div>

      <!-- Step 2 -->
      <div class="col-md-3">
        <div class="card h-100 border-0 shadow-sm text-center">
          <div class="card-body">
            <div class="step-number mb-3">02</div>
            <div class="fs-2 color-1 mb-2">
              <i class="bi bi-geo-alt-fill"></i>
            </div>
            <h6 class="fw-bold"> {{__("Hive Management & Tagging")}}</h6>
            <p class="text-muted small">

              {{__("Hives are tagged, geolocated, and monitored to ensure accurate tracking and management.")}}

            </p>
          </div>
        </div>
      </div>

      <!-- Step 3 -->

        <div class="col-md-3">
        <div class="card h-100 border-0 shadow-sm text-center">
          <div class="card-body">
            <div class="step-number mb-3">03</div>
            <div class="fs-2 color-1 mb-2">
              <i class="bi bi-cpu-fill"></i>
            </div>
            <h6 class="fw-bold"> {{__("IoT Integration")}}</h6>
            <p class="text-muted small">

              {{__("Smart sensors collect real-time data to generate insights for hive health, productivity, and business decisions.")}}
            </p>
          </div>
        </div>
      </div>



      <!-- Step 4 -->

      <div class="col-md-3">
        <div class="card h-100 border-0 shadow-sm text-center">
          <div class="card-body">
            <div class="step-number mb-3">04</div>
            <div class="fs-2 color-1 mb-2">
              <i class="bi bi-droplet-half"></i>
            </div>
            <h6 class="fw-bold"> {{__("Honey Collection & Aggregation")}}</h6>
            <p class="text-muted small">


              {{__("Harvested honey is recorded, aggregated, and traced from apiaries to collection centers.")}}

            </p>
          </div>
        </div>
      </div>

    

    </div>

  </div>
</section>




@include('./layouts/footer')
@include('./layouts/foot')

<style>
  .step-number {
  width: 42px;
  height: 42px;
  line-height: 42px;
  margin: 0 auto;
  border-radius: 50%;
  background: #ffff34;
  color: green;
  font-weight: 700;
}

</style>