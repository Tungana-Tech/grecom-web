<!DOCTYPE html>
<html>
@include('layouts/head')
<body>
@include('layouts/topbar')
<div class="main-container">
@include('layouts/sidebar')

<div class="main">

<div class="row align-items-center mb-4">
    <div class="col-md-6">
        <h5 class="text-muted">{{__("Client Management")}}</h5>
    </div>
    <div class="col-md-6 text-end">
        <a href="/clients" class="btn btn-light btn-sm">
            <i class="bi bi-arrow-left me-1"></i> {{__("View Clients")}}
        </a>
    </div>
</div>


<div class="row">

    <!-- ── Individual Client Form ── -->
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-body">

                <h6 class="fw-bold mb-3 color-1">
                    <i class="bi bi-person-plus-fill me-1"></i> {{__("Add Client")}}
                </h6>
                <label style="height:3px;width:40%;background:#01a657;display:block;" class="mb-3"></label>

                <form id="form1">
                    @csrf
                    <div class="row">

                        <div class="col-md-12 mb-2">
                            <label>{{__("Name")}} <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" required>
                        </div>

                        <div class="col-md-6 mb-2">
                            <label>{{__("Phone")}} <span class="text-danger">*</span></label>
                            <input type="text" name="phone" class="form-control" required>
                        </div>

                        <div class="col-md-6 mb-2">
                            <label>{{__("Email")}} <small class="text-muted">({{__("optional")}})</small></label>
                            <input type="email" name="email" class="form-control">
                        </div>

                        <div class="col-md-6 mb-2">
                            <label>{{__("Gender")}}</label>
                            <select name="gender" class="form-select">
                                <option value="">-- {{__("Select")}} --</option>
                                <option>Male</option>
                                <option>Female</option>
                                <option>Other</option>
                            </select>
                        </div>

                        <div class="col-md-6 mb-2">
                            <label>{{__("Date of Birth")}}</label>
                            <input type="date" name="dob" class="form-control">
                        </div>

                        <div class="col-md-6 mb-2">
                            <label>{{__("National ID/Passport")}}</label>
                            <input type="text" name="national_id" class="form-control">
                        </div>

                        <div class="col-md-6 mb-2">
                            <label>{{__("Address")}}</label>
                            <input type="text" name="address" class="form-control">
                        </div>

                        <div class="col-md-12 mb-2">
                            <label>{{__("Password")}} <small class="text-muted">({{__("defaults to phone number if blank")}})</small></label>
                            <input type="password" name="password" class="form-control">
                        </div>

                    </div>

                    <div class="mt-3">
                        <button type="submit" class="btn btn-1 w-100">
                            <i class="bi bi-check-circle-fill me-1"></i> {{__("Save Client")}}
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>


    <!-- ── Bulk Upload ── -->
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-body">

                <h6 class="fw-bold mb-3 color-1">
                    <i class="bi bi-upload me-1"></i> {{__("Bulk Upload")}}
                </h6>
                <label style="height:3px;width:40%;background:#01a657;display:block;" class="mb-3"></label>

                <div class="alert alert-info-subtle mb-3" style="font-size:0.88rem;">
                    <strong>{{__("CSV Format")}}</strong><br>
                    {{__("Required columns")}}: <code>name</code>, <code>phone</code><br>
                    {{__("Optional columns")}}: <code>email</code>, <code>gender</code>, <code>dob</code>, <code>national_id</code>, <code>address</code>, <code>password</code><br>
                    {{__("If password is blank, the phone number will be used as the default password.")}}<br>
                    {{__("Rows with duplicate phone or email will be skipped.")}}
                </div>

                <div class="mb-3">
                    <a href="/download-client-template" class="btn btn-light btn-sm">
                        <i class="bi bi-download me-1"></i> {{__("Download CSV Template")}}
                    </a>
                </div>

                <form id="form2" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">{{__("Select CSV File")}}</label>
                        <input type="file" name="csv_file" id="csv_file" class="form-control" accept=".csv" required>
                    </div>

                    <button type="submit" class="btn btn-1 w-100">
                        <i class="bi bi-cloud-upload me-1"></i> {{__("Upload & Import")}}
                    </button>
                </form>

                <!-- Upload Result -->
                <div id="upload_result" class="mt-3 d-none">
                    <div class="card border-success">
                        <div class="card-body">
                            <h6 class="text-success fw-bold">{{__("Upload Complete")}}</h6>
                            <p class="mb-1">✅ <strong id="res_created">0</strong> {{__("clients imported")}}</p>
                            <p class="mb-2">⚠️ <strong id="res_skipped">0</strong> {{__("rows skipped")}}</p>
                            <div id="res_errors" class="d-none">
                                <small class="text-danger fw-bold">{{__("Skipped rows")}}:</small>
                                <ul id="errors_list" class="mt-1 mb-0" style="font-size:0.82rem;max-height:160px;overflow-y:auto;"></ul>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>


        <!-- Tips card -->
        <div class="card mt-3">
            <div class="card-body">
                <h6 class="text-muted fw-bold mb-2">{{__("Tips for Bulk Upload")}}</h6>
                <ul class="mb-0" style="font-size:0.85rem;">
                    <li>{{__("Download the template first to ensure correct column order.")}}</li>
                    <li>{{__("Phone numbers must be unique across all users.")}}</li>
                    <li>{{__("Dates must be in YYYY-MM-DD format (e.g. 1990-06-15).")}}</li>
                    <li>{{__("Files larger than a few thousand rows should be split into batches.")}}</li>
                    <li>{{__("Clients are activated immediately — they can log in to the shop right away.")}}</li>
                </ul>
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
// ── Individual client save ──────────────────────────────────────────────────
document.getElementById('form1').addEventListener('submit', function(e) {
    e.preventDefault();
    showLoader();
    const xhr = new XMLHttpRequest();
    xhr.open('POST', '/save-client', true);
    xhr.onload = function() {
        const res = JSON.parse(xhr.responseText);
        hideLoader();
        if (res.status === 'success') {
            Swal.fire({
                icon: 'success', title: '{{__("Success")}}', text: res.message,
                showConfirmButton: false, timer: 1800,
                didClose: () => { document.getElementById('form1').reset(); }
            });
        } else {
            Swal.fire({ icon: 'error', title: 'Error', text: res.message, confirmButtonText: 'Try again' });
        }
    };
    xhr.onerror = function() { hideLoader(); };
    xhr.send(new FormData(this));
});
</script>



<script>
// ── Bulk upload ─────────────────────────────────────────────────────────────
document.getElementById('form2').addEventListener('submit', function(e) {
    e.preventDefault();

    const file = document.getElementById('csv_file').files[0];
    if (!file) {
        Swal.fire({ icon: 'warning', title: '{{__("No file selected")}}', text: '{{__("Please select a CSV file to upload.")}}' });
        return;
    }

    Swal.fire({
        title: '{{__("Uploading...")}}',
        text: '{{__("Please wait while clients are being imported.")}}',
        allowOutsideClick: false,
        didOpen: () => { Swal.showLoading(); }
    });

    const xhr = new XMLHttpRequest();
    xhr.open('POST', '/bulk-upload-clients', true);
    xhr.onload = function() {
        Swal.close();
        const res = JSON.parse(xhr.responseText);
        if (res.status === 'success') {
            document.getElementById('res_created').textContent = res.created;
            document.getElementById('res_skipped').textContent = res.skipped;

            const errDiv  = document.getElementById('res_errors');
            const errList = document.getElementById('errors_list');
            errList.textContent = '';

            if (res.errors && res.errors.length > 0) {
                errDiv.classList.remove('d-none');
                res.errors.forEach(function(msg) {
                    const li = document.createElement('li');
                    li.textContent = msg;
                    errList.appendChild(li);
                });
            } else {
                errDiv.classList.add('d-none');
            }

            document.getElementById('upload_result').classList.remove('d-none');
            document.getElementById('form2').reset();
        } else {
            Swal.fire({ icon: 'error', title: 'Error', text: res.message });
        }
    };
    xhr.onerror = function() {
        Swal.fire({ icon: 'error', title: 'Error', text: 'Upload failed. Please try again.' });
    };
    xhr.send(new FormData(this));
});
</script>



<script>
function showLoader(msg = 'Please wait...') {
    Swal.fire({ title: 'Processing', text: msg, allowOutsideClick: false, allowEscapeKey: false, didOpen: () => { Swal.showLoading(); } });
}
function hideLoader() { Swal.close(); }
</script>
