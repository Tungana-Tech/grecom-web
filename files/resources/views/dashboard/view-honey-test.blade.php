<!DOCTYPE html>
<html>
@include('layouts/head')
<body>
@include('layouts/topbar')
<div class="main-container">
@include('layouts/sidebar')

<div class="main">

<div class="row justify-content-center">

	<div class="col-md-8">

    <div class="row">
      <div class="col-md-6 col-6 mb-4">
        <h5 class="text-muted">{{__("Honey Test Report")}}</h5>
      </div>

      <div class="col-md-6 col-6 text-end mb-4">
        
    <button class="btn btn-1 btn-sm" onclick="print_section()">
        <i class="bi bi-printer"></i> {{__("Print PDF")}}
    </button>
      </div>
      
    </div>

  



<div id="print-area">
  

  <div class="card  mb-4">
    <div class="card-header bg-light">
        <img src="{{ asset('assets/images/logo.png') }}"  style="height:40px;" class="mb-1">
        <h5 class="mb-0">{{__("Honey Test Report")}}</h5>
        <small class="text-muted">
            {{__("Reference #:")}} <strong>{{ $test->reference_number }}</strong>
        </small>
    </div>

    <div class="card-body">

        <div class="row mb-3">

            <div class="col-md-4">
                <small class="text-muted">{{__("Status")}}</small>
                <div>
                    <span class="badge bg-info">
                        {{ $test->status ?? 'Fail' }}
                    </span>
                </div>
            </div>

            <div class="col-md-4">
                <small class="text-muted">{{__("Date Tested")}}</small>
                <div class="fw-semibold">
                    {{ \Carbon\Carbon::parse($test->date_tested)->format('d M Y') }}
                </div>
            </div>
        </div>

        <hr>

    

        <div class="row mb-3">
            <div class="col-md-4">
                <small class="text-muted">{{__("Sample Quantity")}}</small>
                <div class="fw-semibold">{{ $test->qty }}Kgs</div>
            </div>

            <div class="col-md-4">
                <small class="text-muted">{{__("Moisture")}}</small>
                <div class="fw-semibold">{{ $test->moisture ?? '-' }}</div>
            </div>

            <div class="col-md-4">
                <small class="text-muted">PH</small>
                <div class="fw-semibold">{{ $test->ph ?? '-' }}</div>
            </div>
        </div>

        <hr>

        <div class="row mb-3">
            <div class="col-md-4">
                <small class="text-muted">HMF</small>
                <div class="fw-semibold">{{ $test->hmf ?? '-' }}</div>
            </div>

            <div class="col-md-12">
                <small class="text-muted">{{__("Enzymatic Activity")}}</small>
                <div class="fw-semibold">
                    {{ $test->enzymatic_activity ?? '-' }}
                </div>
            </div>

            <div class="col-md-12">
                <small class="text-muted">{{__("Sugar Profile")}}</small>
                <div class="fw-semibold">
                {{{ $test->sugar_profile ?? '-' }}}
                </div>
            </div>
        </div>

        <hr>

        <div class="row">
            <div class="col-md-12">
                <small class="text-muted">{{__("Microbilogical Tests")}}</small>
                <div class="fw-semibold">
                    {{ $test->microbiological_tests ?? '-' }}
                </div>
            </div>


            <div class="col-md-12">
                <small class="text-muted">{{__("Residue Analysis")}}</small>
                <div class="fw-semibold">
                    {{ $test->residue_analysis ?? '-' }}
                </div>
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


<script>
function print_section() {
    const printContents = document.getElementById('print-area').innerHTML;
    const originalContents = document.body.innerHTML;

    document.body.innerHTML = printContents;
    window.print();
    document.body.innerHTML = originalContents;
    window.location.reload();
}
</script>







