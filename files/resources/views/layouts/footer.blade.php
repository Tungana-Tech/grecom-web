<footer class="text-white pt-5" style="background-color:#000;">
  <div class="container">

    <div class="row g-4">

      <!-- About Grecom -->
      <div class="col-md-4">
        <h6 class="fw-bold text-uppercase mb-3"> {{__("About Grecom")}}</h6>
        <p class="text-muted small">
          {{__("Grecom is a technology-driven organization delivering innovative digital solutions across agriculture, sustainability, and value chain systems. Grecom is the developer and owner of the Nyuki Digital Platform.")}}
          
        </p>
      </div>

      <!-- Products -->
      <div class="col-md-4">
        <h6 class="fw-bold text-uppercase mb-3">   {{__("Products")}}</h6>
        <ul class="list-unstyled small">
          <li class="mb-2">
            <a href="/login" class="footer-link">   {{__("Nyuki Digital Platform")}}</a>
          </li>
          <li class="mb-2">
            <a href="/login" class="footer-link">   {{__("IoT Beehive Monitoring")}}</a>
          </li>
          <li class="mb-2">
            <a href="/login" class="footer-link">   {{__("Honey Traceability System")}}</a>
          </li>
          <li class="mb-2">
            <a href="/login" class="footer-link">   {{__("Market Linkages")}}</a>
          </li>
        </ul>
      </div>

      <!-- IoT Dashboard -->
      <div class="col-md-4">
        <h6 class="fw-bold text-uppercase mb-3">  {{__("IoT Dashboard")}}</h6>
        <ul class="list-unstyled small">
          <li class="mb-2">
            <a href="/login" class="footer-link">  {{__("Live Hive Monitoring")}}</a>
          </li>
          <li class="mb-2">
            <a href="/login" class="footer-link">  {{__("Data Analytics & Insights")}} </a>
          </li>
          <li class="mb-2">
            <a href="/login" class="footer-link">   {{__("Reports & Alerts")}} </a>
          </li>
          <li class="mb-2">
            <a href="/login" class="footer-link">  {{__("Dashboard Login")}} </a>
          </li>
        </ul>
      </div>

    </div>

    <!-- Divider -->
    <hr class="border-secondary my-4">

    <!-- Bottom Bar -->
    <div class="row align-items-center pb-3">
      <div class="col-md-6 text-center text-md-start small text-muted">
        © {{ date('Y') }} {{ __('Nyuki Digital Platform') }}. {{__("All rights reserved.")}}
      </div>
      <div class="col-md-6 text-center text-md-end small mt-2 mt-md-0">
        <a href="/privacy-policy" class="footer-link me-3">{{__("Privacy Policy")}}</a>
        <a href="/terms" class="footer-link">{{__("Terms of Service")}}</a>
      </div>
    </div>

  </div>
</footer>

<style>
  .footer-link {
  color: #adb5bd;
  text-decoration: none;
}

.footer-link:hover {
  color: #ffff34;
  text-decoration: underline;
}

</style>





<!-- Bottom Navbar -->
<nav class="navbar  border-top fixed-bottom d-md-none" style="background-color: #01a657;">
    <div class="container-fluid d-flex justify-content-around text-center">

        <a href="/" class="text-decoration-none text-white">
            <div>
                <i class="bi bi-house-fill"></i>
                <div style="font-size: 12px;">Home</div>
            </div>
        </a>

        <a href="/hives-map" class="text-decoration-none text-white">
            <div>
                <i class="bi bi-layers-fill"></i>
                <div style="font-size: 12px;">Hives</div>
            </div>
        </a>

        <a href="/shop" class="text-decoration-none text-white">
            <div>
                <i class="bi bi-bag"></i>
                <div style="font-size: 12px;">Products</div>
            </div>
        </a>

        <a href="/login" class="text-decoration-none text-white">
            <div>
                <i class="bi bi-person-fill"></i>
                <div style="font-size: 12px;">Login</div>
            </div>
        </a>

    </div>
</nav>


