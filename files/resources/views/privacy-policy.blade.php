@include('./layouts/head')

@include('./layouts/header')

<section class="py-5">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-8">

        <h2 class="fw-bold mb-1">{{__("Privacy Policy")}}</h2>
        <p class="text-muted small mb-4">{{__("Effective Date: January 1, 2025")}}</p>

        <p class="text-muted">
          {{__("This Privacy Policy explains how Grecom collects, uses, and protects your personal information when you use the Nyuki Tech Digital Platform. By accessing the platform, you agree to the practices described in this policy.")}}
        </p>

        <hr class="my-4">

        <h5 class="fw-bold">{{__("1. Information We Collect")}}</h5>
        <p class="text-muted">{{__("We collect the following categories of information:")}}</p>
        <ul class="text-muted">
          <li>{{__("Personal details: name, email address, phone number, national ID or passport number, and profile photo.")}}</li>
          <li>{{__("Farm and apiary data: farm name, location, size, hive registrations, and honey collection records.")}}</li>
          <li>{{__("IoT sensor data: real-time temperature, humidity, and hive activity readings from connected devices.")}}</li>
          <li>{{__("Transaction data: payment amounts, payment method, and payment references.")}}</li>
          <li>{{__("Usage data: pages visited, actions taken, and session information.")}}</li>
        </ul>

        <hr class="my-4">

        <h5 class="fw-bold">{{__("2. How We Use Your Information")}}</h5>
        <p class="text-muted">{{__("We use your information to:")}}</p>
        <ul class="text-muted">
          <li>{{__("Operate and improve the Nyuki Tech Digital Platform.")}}</li>
          <li>{{__("Process honey collections, quality tests, transportation logistics, and farmer payments.")}}</li>
          <li>{{__("Provide advisory insights and training resources to beekeepers and field agents.")}}</li>
          <li>{{__("Send notifications about your account, collections, tests, and payments.")}}</li>
          <li>{{__("Generate reports and analytics for platform management and partner reporting.")}}</li>
        </ul>

        <hr class="my-4">

        <h5 class="fw-bold">{{__("3. Information Sharing")}}</h5>
        <p class="text-muted">
          {{__("We do not sell your personal information. We may share your data with cooperatives, clusters, logistics partners, and collection centers that you are assigned to within the platform. Data may also be shared with regulatory or government bodies where required by law in the Democratic Republic of Congo.")}}
        </p>

        <hr class="my-4">

        <h5 class="fw-bold">{{__("4. Data Security")}}</h5>
        <p class="text-muted">
          {{__("We implement appropriate technical and organizational measures to protect your data against unauthorized access, loss, or disclosure. Access to the platform requires authenticated credentials, and sensitive data is stored securely.")}}
        </p>

        <hr class="my-4">

        <h5 class="fw-bold">{{__("5. Your Rights")}}</h5>
        <p class="text-muted">
          {{__("You have the right to access, correct, or request deletion of your personal data. To exercise these rights, please contact your platform administrator or reach out to Grecom directly.")}}
        </p>

        <hr class="my-4">

        <h5 class="fw-bold">{{__("6. Contact Us")}}</h5>
        <p class="text-muted">
          {{__("For questions or concerns about this Privacy Policy, please contact Grecom at:")}} <a href="mailto:info@grecomrdc.com">info@grecomrdc.com</a>
        </p>

      </div>
    </div>
  </div>
</section>

@include('./layouts/footer')
@include('./layouts/foot')
