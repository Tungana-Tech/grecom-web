@include('./layouts/head')

@include('./layouts/header')

<section class="py-5">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-8">

        <h2 class="fw-bold mb-1">{{__("Terms of Service")}}</h2>
        <p class="text-muted small mb-4">{{__("Effective Date: January 1, 2025")}}</p>

        <p class="text-muted">
          {{__("These Terms of Service govern your use of the Nyuki Tech Digital Platform, developed and owned by Grecom. By registering or accessing the platform, you agree to be bound by these terms.")}}
        </p>

        <hr class="my-4">

        <h5 class="fw-bold">{{__("1. Acceptance of Terms")}}</h5>
        <p class="text-muted">
          {{__("By accessing or using the platform, you confirm that you have read, understood, and agreed to these Terms of Service. If you do not agree, you must not use the platform.")}}
        </p>

        <hr class="my-4">

        <h5 class="fw-bold">{{__("2. Platform Description")}}</h5>
        <p class="text-muted">
          {{__("The Nyuki Tech Digital Platform is a honey value chain management system that supports beehive registration, IoT monitoring, honey collection and testing, logistics tracking, farmer payments, and e-commerce. The platform is operated by Grecom and is intended for registered beekeepers, field agents, cooperatives, and partners in the Democratic Republic of Congo.")}}
        </p>

        <hr class="my-4">

        <h5 class="fw-bold">{{__("3. Account Responsibilities")}}</h5>
        <p class="text-muted">{{__("You are responsible for:")}}</p>
        <ul class="text-muted">
          <li>{{__("Keeping your login credentials confidential and not sharing them with others.")}}</li>
          <li>{{__("All activity that occurs under your account.")}}</li>
          <li>{{__("Notifying your platform administrator immediately if you suspect unauthorized access to your account.")}}</li>
        </ul>

        <hr class="my-4">

        <h5 class="fw-bold">{{__("4. Permitted Use")}}</h5>
        <p class="text-muted">
          {{__("You agree to use the platform only for its intended purposes. You must not attempt to access data belonging to other users, interfere with platform operations, upload false or misleading information, or use the platform for any unlawful purpose.")}}
        </p>

        <hr class="my-4">

        <h5 class="fw-bold">{{__("5. Data Accuracy")}}</h5>
        <p class="text-muted">
          {{__("Users are responsible for ensuring that all information they enter into the platform — including farm data, honey collection records, and payment details — is accurate and complete. Grecom is not liable for decisions made based on inaccurate data submitted by users.")}}
        </p>

        <hr class="my-4">

        <h5 class="fw-bold">{{__("6. Intellectual Property")}}</h5>
        <p class="text-muted">
          {{__("All content, software, and intellectual property on the Nyuki Tech Digital Platform are owned by Grecom. You may not copy, reproduce, modify, or distribute any part of the platform without prior written permission from Grecom.")}}
        </p>

        <hr class="my-4">

        <h5 class="fw-bold">{{__("7. Limitation of Liability")}}</h5>
        <p class="text-muted">
          {{__("Grecom is not liable for any indirect, incidental, or consequential damages arising from your use of or inability to use the platform. The platform is provided on an 'as is' basis, and we do not guarantee uninterrupted or error-free access.")}}
        </p>

        <hr class="my-4">

        <h5 class="fw-bold">{{__("8. Governing Law")}}</h5>
        <p class="text-muted">
          {{__("These Terms of Service are governed by the laws of the Democratic Republic of Congo. Any disputes arising from the use of the platform shall be subject to the jurisdiction of the competent courts of the DRC.")}}
        </p>

        <hr class="my-4">

        <h5 class="fw-bold">{{__("9. Contact")}}</h5>
        <p class="text-muted">
          {{__("For questions about these Terms of Service, please contact Grecom at:")}} <a href="mailto:info@grecomrdc.com">info@grecomrdc.com</a>
        </p>

      </div>
    </div>
  </div>
</section>

@include('./layouts/footer')
@include('./layouts/foot')
