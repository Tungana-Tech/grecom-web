@include('./layouts/head')

@include('./layouts/header')


<style>
.reg-section-header {
    background: linear-gradient(135deg, #01a657 0%, #018a49 100%);
    color: #fff;
    border-radius: 6px 6px 0 0;
    padding: 10px 16px;
    font-weight: 600;
    font-size: 0.95rem;
    display: flex;
    align-items: center;
    gap: 10px;
}
.reg-section-header .step-badge {
    background: rgba(255,255,255,0.25);
    border-radius: 50%;
    width: 28px;
    height: 28px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.85rem;
    flex-shrink: 0;
}
.reg-section {
    border: 1px solid #d4edda;
    border-radius: 8px;
    margin-bottom: 18px;
    overflow: hidden;
}
.reg-section-body {
    padding: 18px 16px 10px;
    background: #fff;
}
.hive-total-display {
    background: #e8f5e9;
    border: 2px solid #01a657;
    border-radius: 8px;
    padding: 12px 16px;
    text-align: center;
}
.hive-total-display .total-num {
    font-size: 2rem;
    font-weight: 700;
    color: #01a657;
    line-height: 1;
}
.sync-badge {
    font-size: 0.7rem;
    background: #e3f2fd;
    color: #1565c0;
    border-radius: 4px;
    padding: 2px 6px;
    margin-left: 6px;
    vertical-align: middle;
}
</style>



<section class="py-5 hero-div">

<div class="container">
    <div class="row justify-content-center">

        <div class="col-md-7">

            <div class="card mb-4">
                <div class="card-body">

                    <div class="mb-4">
                        <h5 class="mb-3">{{__("Registration")}}</h5>

                        <div class="alert alert-success-subtle color-3 fw-bold">
                            <b>Note : </b> {{__("Fill in all the details correctly")}}
                        </div>

                        <div class="py-1">
                            <button id="btn1" onclick="show_beekeeper_form()" class="btn btn-1 btn-sm">
                                <i class="bi bi-person-circle"></i> {{__("Register as Beekeeper")}}
                            </button>
                            <button id="btn2" onclick="show_partner_form()" class="btn btn-light btn-sm">
                                <i class="bi bi-person-raised-hand"></i> {{__("Register as partner")}}
                            </button>
                        </div>
                    </div>



                    <!-- ========== BEEKEEPER FORM ========== -->
                    <form id="form1" enctype="multipart/form-data" class="d-block">

                        <div class="mb-3">
                            <h5 class="color-1">{{__("Beekeeper Registration")}}</h5>
                            <label style="height:3px;width:50%;background-color:#01a657;display:block;"></label>
                        </div>

                        @csrf

                        <!-- SECTION 1: Beekeeper Information -->
                        <div class="reg-section">
                            <div class="reg-section-header">
                                <span class="step-badge">1</span>
                                {{__("Beekeeper Information")}}
                            </div>
                            <div class="reg-section-body">
                                <div class="row">

                                    <div class="col-md-6 mb-2">
                                        <label>{{__('Name')}} <span class="text-danger">*</span></label>
                                        <input type="text" name="name" class="form-control" required>
                                    </div>

                                    <div class="col-md-6 mb-2">
                                        <label>{{__('Gender')}}</label>
                                        <select class="form-select" name="gender">
                                            <option value="">-- {{__('Select')}} --</option>
                                            <option>Male</option>
                                            <option>Female</option>
                                            <option>Other</option>
                                        </select>
                                    </div>

                                    <div class="col-md-6 mb-2">
                                        <label>{{__('Date of Birth')}}</label>
                                        <input type="date" name="dob" class="form-control">
                                    </div>

                                    <div class="col-md-6 mb-2">
                                        <label>{{__('National ID/Passport')}}</label>
                                        <input type="text" name="national_id" class="form-control">
                                    </div>

                                    <div class="col-md-6 mb-2">
                                        <label>{{__('Phone')}} <span class="text-danger">*</span></label>
                                        <input type="text" name="phone" class="form-control" required>
                                    </div>

                                    <div class="col-md-6 mb-2">
                                        <label>{{__('Email')}} <small class="text-muted">({{__('optional')}})</small></label>
                                        <input type="email" name="email" class="form-control">
                                    </div>

                                </div>
                            </div>
                        </div>

                        <!-- SECTION 2: Membership & Location -->
                        <div class="reg-section">
                            <div class="reg-section-header">
                                <span class="step-badge">2</span>
                                {{__("Membership & Location")}}
                            </div>
                            <div class="reg-section-body">
                                <div class="row">

                                    <div class="col-md-6 mb-2">
                                        <label>{{__('Category')}}</label>
                                        <select class="form-select" name="category">
                                            <option value="">-- {{__('Select')}} --</option>
                                            <option>Independent</option>
                                            <option>Cluster Member</option>
                                            <option>Cooperative Member</option>
                                            <option>Cluster &amp; Cooperative Member</option>
                                        </select>
                                    </div>

                                    <div class="col-md-6 mb-2">
                                        <label>{{__('Cluster')}}</label>
                                        <select class="form-select" name="cluster_id">
                                            <option value="">-- {{__("Choose cluster")}} --</option>
                                            @foreach($clusters as $c)
                                            <option value="{{$c->id}}">{{$c->name}}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="col-md-6 mb-2">
                                        <label>{{__('Cooperative')}}</label>
                                        <select class="form-select" name="cooperative_id">
                                            <option value="">-- {{__("Choose cooperative")}} --</option>
                                            @foreach($cooperatives as $c)
                                            <option value="{{$c->id}}">{{$c->name}}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="col-md-6 mb-2">
                                        <label>{{__('Province')}}</label>
                                        <select class="form-select" name="province_id" id="province_id"
                                            onchange="get_cities(); sync_apiary_province(this.value)">
                                            <option value="">-- {{__("Choose province")}} --</option>
                                            @foreach($provinces as $p)
                                            <option value="{{$p->id}}">{{$p->name}}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="col-md-6 mb-2">
                                        <label>{{__('City / Territory')}}</label>
                                        <select class="form-select" name="city" id="cities_div">
                                            <option value="">-- {{__("Choose province first")}} --</option>
                                        </select>
                                    </div>

                                    <div class="col-md-6 mb-2">
                                        <label>{{__('Address')}}</label>
                                        <input type="text" name="address" class="form-control">
                                    </div>

                                </div>
                            </div>
                        </div>

                        <!-- SECTION 3: Apiary -->
                        <div class="reg-section">
                            <div class="reg-section-header">
                                <span class="step-badge">3</span>
                                {{__("Apiary")}}
                            </div>
                            <div class="reg-section-body">
                                <div class="row">

                                    <div class="col-md-6 mb-2">
                                        <label>{{__('Apiary Name')}} <span class="text-danger">*</span></label>
                                        <input type="text" name="apiary_name" id="apiary_name" class="form-control" required>
                                    </div>

                                    <div class="col-md-6 mb-2">
                                        <label>{{__('Size (hectares)')}}</label>
                                        <input type="text" name="apiary_size" class="form-control" placeholder="e.g. 2.5">
                                    </div>

                                    <div class="col-md-6 mb-2">
                                        <label>
                                            {{__('Province')}}
                                            <span class="sync-badge"><i class="bi bi-arrow-repeat"></i> {{__('synced')}}</span>
                                        </label>
                                        <select class="form-select" name="apiary_province_id" id="apiary_province_id"
                                            onchange="get_apiary_cities()">
                                            <option value="">-- {{__("Choose province")}} --</option>
                                            @foreach($provinces as $p)
                                            <option value="{{$p->id}}">{{$p->name}}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="col-md-6 mb-2">
                                        <label>{{__('City / Territory')}}</label>
                                        <select class="form-select" name="apiary_city" id="apiary_cities_div">
                                            <option value="">-- {{__("Choose province first")}} --</option>
                                        </select>
                                    </div>

                                    <div class="col-md-12 mb-2">
                                        <label>{{__('Address')}}</label>
                                        <input type="text" name="apiary_address" class="form-control">
                                    </div>

                                    <div class="col-md-6 mb-2">
                                        <label>{{__('Latitude')}} <small class="text-muted">({{__('optional')}})</small></label>
                                        <input type="text" name="apiary_lat" class="form-control" placeholder="e.g. -4.3217">
                                    </div>

                                    <div class="col-md-6 mb-2">
                                        <label>{{__('Longitude')}} <small class="text-muted">({{__('optional')}})</small></label>
                                        <input type="text" name="apiary_lng" class="form-control" placeholder="e.g. 15.3222">
                                    </div>

                                </div>
                            </div>
                        </div>

                        <!-- SECTION 4: Hive Inventory -->
                        <div class="reg-section">
                            <div class="reg-section-header">
                                <span class="step-badge">4</span>
                                {{__("Hive Inventory")}}
                            </div>
                            <div class="reg-section-body">
                                <div class="row align-items-center">

                                    <div class="col-md-4 mb-2">
                                        <label>{{__('Traditional Hives')}}</label>
                                        <input type="number" name="traditional_hives" id="traditional_hives"
                                            class="form-control" min="0" value="0"
                                            oninput="calc_total_hives()">
                                    </div>

                                    <div class="col-md-4 mb-2">
                                        <label>{{__('Modern Hives')}}</label>
                                        <input type="number" name="modern_hives" id="modern_hives"
                                            class="form-control" min="0" value="0"
                                            oninput="calc_total_hives()">
                                    </div>

                                    <div class="col-md-4 mb-2">
                                        <label>{{__('Connected Hives')}}</label>
                                        <input type="number" name="connected_hives" id="connected_hives"
                                            class="form-control" min="0" value="0"
                                            oninput="calc_total_hives()">
                                    </div>

                                    <div class="col-md-12 mt-3 mb-2">
                                        <div class="hive-total-display">
                                            <div class="text-muted mb-1" style="font-size:0.85rem;">{{__('Total Hives')}} ({{__('auto-calculated')}})</div>
                                            <div class="total-num" id="total_hives_display">0</div>
                                            <input type="hidden" name="total_hives" id="total_hives_input" value="0">
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>

                        <!-- SECTION 5: Account & Payment -->
                        <div class="reg-section">
                            <div class="reg-section-header">
                                <span class="step-badge">5</span>
                                {{__("Account & Security")}}
                            </div>
                            <div class="reg-section-body">
                                <div class="row">

                                    <div class="col-md-12 mb-2">
                                        <label>{{__('Preferred Payment Method')}}</label>
                                        <select class="form-select" name="payment_method">
                                            <option>MOBILE MONEY</option>
                                            <option>CASH</option>
                                            <option>BANK TRANSFER</option>
                                            <option>OTHER</option>
                                        </select>
                                    </div>

                                    <div class="col-md-12 mb-2">
                                        <label>{{__('Payment Reference')}} <small class="text-muted">({{__('e.g. mobile money number')}})</small></label>
                                        <textarea class="form-control" name="payment_reference" rows="2"></textarea>
                                    </div>

                                    <div class="col-md-6 mb-2">
                                        <label>{{__('Password')}} <span class="text-danger">*</span></label>
                                        <input type="password" name="password" id="password" class="form-control" required>
                                    </div>

                                    <div class="col-md-6 mb-2">
                                        <label>{{__('Confirm Password')}} <span class="text-danger">*</span></label>
                                        <input type="password" name="confirm_password" id="confirm_password" class="form-control" required>
                                    </div>

                                </div>

                                <div class="mt-3">
                                    <button type="submit" class="btn btn-1 w-100">
                                        <i class="bi bi-check-circle-fill me-1"></i> {{__('Register Beekeeper')}}
                                    </button>
                                </div>
                            </div>
                        </div>

                    </form>



                    <!-- ========== PARTNER FORM ========== -->
                    <form id="form2" class="d-none" enctype="multipart/form-data">
                        <div>
                            <h5 class="color-1">{{__("Partner Registration")}}</h5>
                            <label style="height:3px;width:50%;background-color:#01a657;display:block;"></label>
                        </div>

                        @csrf
                        <div class="row mt-3">

                            <div class="col-md-6 mb-2">
                                <label>{{__('Name')}}</label>
                                <input type="text" name="name" class="form-control" required>
                            </div>

                            <div class="col-md-6 mb-2">
                                <label>{{__('National ID/Passport')}}</label>
                                <input type="text" name="national_id" class="form-control">
                            </div>

                            <div class="col-md-6 mb-2">
                                <label>{{__('Phone')}}</label>
                                <input type="text" name="phone" class="form-control" required>
                            </div>

                            <div class="col-md-6 mb-2">
                                <label>{{__('Email')}}</label>
                                <input type="email" name="email" class="form-control" required>
                            </div>

                            <div class="col-md-6 mb-2">
                                <label>{{__('Organization Name')}}</label>
                                <input type="text" name="organization_name" class="form-control" required>
                            </div>

                            <div class="col-md-6 mb-2">
                                <label>{{__("Country")}}</label>
                                <select class="form-select" name="country" id="country" required>
                                    <option value="">{{__("Select country")}}</option>
                                    <option value="Afghanistan">Afghanistan</option>
                                    <option value="Albania">Albania</option>
                                    <option value="Algeria">Algeria</option>
                                    <option value="Andorra">Andorra</option>
                                    <option value="Angola">Angola</option>
                                    <option value="Argentina">Argentina</option>
                                    <option value="Armenia">Armenia</option>
                                    <option value="Australia">Australia</option>
                                    <option value="Austria">Austria</option>
                                    <option value="Azerbaijan">Azerbaijan</option>
                                    <option value="Bahrain">Bahrain</option>
                                    <option value="Bangladesh">Bangladesh</option>
                                    <option value="Belarus">Belarus</option>
                                    <option value="Belgium">Belgium</option>
                                    <option value="Benin">Benin</option>
                                    <option value="Bhutan">Bhutan</option>
                                    <option value="Bolivia">Bolivia</option>
                                    <option value="Bosnia and Herzegovina">Bosnia and Herzegovina</option>
                                    <option value="Botswana">Botswana</option>
                                    <option value="Brazil">Brazil</option>
                                    <option value="Bulgaria">Bulgaria</option>
                                    <option value="Burkina Faso">Burkina Faso</option>
                                    <option value="Burundi">Burundi</option>
                                    <option value="Cambodia">Cambodia</option>
                                    <option value="Cameroon">Cameroon</option>
                                    <option value="Canada">Canada</option>
                                    <option value="Cape Verde">Cape Verde</option>
                                    <option value="Central African Republic">Central African Republic</option>
                                    <option value="Chad">Chad</option>
                                    <option value="Chile">Chile</option>
                                    <option value="China">China</option>
                                    <option value="Colombia">Colombia</option>
                                    <option value="Comoros">Comoros</option>
                                    <option value="Congo">Congo</option>
                                    <option value="Democratic Republic of the Congo">Democratic Republic of the Congo</option>
                                    <option value="Costa Rica">Costa Rica</option>
                                    <option value="Croatia">Croatia</option>
                                    <option value="Cuba">Cuba</option>
                                    <option value="Cyprus">Cyprus</option>
                                    <option value="Czech Republic">Czech Republic</option>
                                    <option value="Denmark">Denmark</option>
                                    <option value="Djibouti">Djibouti</option>
                                    <option value="Dominican Republic">Dominican Republic</option>
                                    <option value="Ecuador">Ecuador</option>
                                    <option value="Egypt">Egypt</option>
                                    <option value="El Salvador">El Salvador</option>
                                    <option value="Estonia">Estonia</option>
                                    <option value="Ethiopia">Ethiopia</option>
                                    <option value="Finland">Finland</option>
                                    <option value="France">France</option>
                                    <option value="Gabon">Gabon</option>
                                    <option value="Gambia">Gambia</option>
                                    <option value="Georgia">Georgia</option>
                                    <option value="Germany">Germany</option>
                                    <option value="Ghana">Ghana</option>
                                    <option value="Greece">Greece</option>
                                    <option value="Guatemala">Guatemala</option>
                                    <option value="Guinea">Guinea</option>
                                    <option value="Guinea-Bissau">Guinea-Bissau</option>
                                    <option value="Guyana">Guyana</option>
                                    <option value="Haiti">Haiti</option>
                                    <option value="Honduras">Honduras</option>
                                    <option value="Hungary">Hungary</option>
                                    <option value="Iceland">Iceland</option>
                                    <option value="India">India</option>
                                    <option value="Indonesia">Indonesia</option>
                                    <option value="Iran">Iran</option>
                                    <option value="Iraq">Iraq</option>
                                    <option value="Ireland">Ireland</option>
                                    <option value="Israel">Israel</option>
                                    <option value="Italy">Italy</option>
                                    <option value="Jamaica">Jamaica</option>
                                    <option value="Japan">Japan</option>
                                    <option value="Jordan">Jordan</option>
                                    <option value="Kenya">Kenya</option>
                                    <option value="Kuwait">Kuwait</option>
                                    <option value="Kyrgyzstan">Kyrgyzstan</option>
                                    <option value="Laos">Laos</option>
                                    <option value="Latvia">Latvia</option>
                                    <option value="Lebanon">Lebanon</option>
                                    <option value="Lesotho">Lesotho</option>
                                    <option value="Liberia">Liberia</option>
                                    <option value="Libya">Libya</option>
                                    <option value="Lithuania">Lithuania</option>
                                    <option value="Luxembourg">Luxembourg</option>
                                    <option value="Madagascar">Madagascar</option>
                                    <option value="Malawi">Malawi</option>
                                    <option value="Malaysia">Malaysia</option>
                                    <option value="Maldives">Maldives</option>
                                    <option value="Mali">Mali</option>
                                    <option value="Malta">Malta</option>
                                    <option value="Mexico">Mexico</option>
                                    <option value="Moldova">Moldova</option>
                                    <option value="Mongolia">Mongolia</option>
                                    <option value="Morocco">Morocco</option>
                                    <option value="Mozambique">Mozambique</option>
                                    <option value="Namibia">Namibia</option>
                                    <option value="Nepal">Nepal</option>
                                    <option value="Netherlands">Netherlands</option>
                                    <option value="New Zealand">New Zealand</option>
                                    <option value="Nicaragua">Nicaragua</option>
                                    <option value="Niger">Niger</option>
                                    <option value="Nigeria">Nigeria</option>
                                    <option value="Norway">Norway</option>
                                    <option value="Oman">Oman</option>
                                    <option value="Pakistan">Pakistan</option>
                                    <option value="Panama">Panama</option>
                                    <option value="Paraguay">Paraguay</option>
                                    <option value="Peru">Peru</option>
                                    <option value="Philippines">Philippines</option>
                                    <option value="Poland">Poland</option>
                                    <option value="Portugal">Portugal</option>
                                    <option value="Qatar">Qatar</option>
                                    <option value="Romania">Romania</option>
                                    <option value="Russia">Russia</option>
                                    <option value="Rwanda">Rwanda</option>
                                    <option value="Saudi Arabia">Saudi Arabia</option>
                                    <option value="Senegal">Senegal</option>
                                    <option value="Serbia">Serbia</option>
                                    <option value="Singapore">Singapore</option>
                                    <option value="South Africa">South Africa</option>
                                    <option value="South Korea">South Korea</option>
                                    <option value="Spain">Spain</option>
                                    <option value="Sri Lanka">Sri Lanka</option>
                                    <option value="Sudan">Sudan</option>
                                    <option value="Sweden">Sweden</option>
                                    <option value="Switzerland">Switzerland</option>
                                    <option value="Syria">Syria</option>
                                    <option value="Tanzania">Tanzania</option>
                                    <option value="Thailand">Thailand</option>
                                    <option value="Togo">Togo</option>
                                    <option value="Tunisia">Tunisia</option>
                                    <option value="Turkey">Turkey</option>
                                    <option value="Uganda">Uganda</option>
                                    <option value="Ukraine">Ukraine</option>
                                    <option value="United Arab Emirates">United Arab Emirates</option>
                                    <option value="United Kingdom">United Kingdom</option>
                                    <option value="United States">United States</option>
                                    <option value="Uruguay">Uruguay</option>
                                    <option value="Uzbekistan">Uzbekistan</option>
                                    <option value="Venezuela">Venezuela</option>
                                    <option value="Vietnam">Vietnam</option>
                                    <option value="Yemen">Yemen</option>
                                    <option value="Zambia">Zambia</option>
                                    <option value="Zimbabwe">Zimbabwe</option>
                                </select>
                            </div>

                            <div class="col-md-12 mb-2">
                                <label>{{__('Address')}}</label>
                                <input type="text" name="address" class="form-control">
                            </div>

                            <div class="col-md-6 mb-2">
                                <label>{{__('Password')}}</label>
                                <input type="password" name="password" class="form-control" required>
                            </div>

                            <div class="col-md-6 mb-2">
                                <label>{{__('Confirm Password')}}</label>
                                <input type="password" name="confirm_password" class="form-control" required>
                            </div>

                            <div class="col-md-12 mt-2">
                                <button class="btn btn-1">{{__('Proceed')}}</button>
                            </div>

                        </div>
                    </form>

                </div>
            </div>

        </div>

    </div>
</div>

</section>



@include('./layouts/footer')
@include('./layouts/foot')




<script>
// ─── Hive total auto-calculation ───────────────────────────────────────────
function calc_total_hives() {
    const t = parseInt(document.getElementById('traditional_hives').value) || 0;
    const m = parseInt(document.getElementById('modern_hives').value) || 0;
    const c = parseInt(document.getElementById('connected_hives').value) || 0;
    const total = t + m + c;
    document.getElementById('total_hives_display').textContent = total;
    document.getElementById('total_hives_input').value = total;
}
</script>



<script>
// ─── Province sync: Beekeeper → Apiary ─────────────────────────────────────
function sync_apiary_province(province_id) {
    const sel = document.getElementById('apiary_province_id');
    sel.value = province_id;
    get_apiary_cities();
}
</script>



<script>
// ─── Province → City AJAX (Beekeeper section) ──────────────────────────────
function get_cities() {
    const province_id = document.getElementById('province_id').value;
    if (!province_id) return;

    fetch_province_cities(province_id, function(cities) {
        const sel = document.getElementById('cities_div');
        sel.textContent = '';
        cities.forEach(function(c) {
            sel.appendChild(new Option(c.name, c.id));
        });
    });
}

// ─── Province → City AJAX (Apiary section) ─────────────────────────────────
function get_apiary_cities() {
    const province_id = document.getElementById('apiary_province_id').value;
    if (!province_id) return;

    fetch_province_cities(province_id, function(cities) {
        const sel = document.getElementById('apiary_cities_div');
        sel.textContent = '';
        cities.forEach(function(c) {
            sel.appendChild(new Option(c.name, c.name));
        });
    });
}

function fetch_province_cities(province_id, callback) {
    const token = document.querySelector('meta[name="csrf-token"]')?.content;
    const xhr = new XMLHttpRequest();
    xhr.open('POST', '/get-province-cities', true);
    xhr.setRequestHeader('Content-Type', 'application/json');
    xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
    if (token) xhr.setRequestHeader('X-CSRF-TOKEN', token);

    xhr.onload = function() {
        if (xhr.status >= 200 && xhr.status < 300) {
            try {
                const response = JSON.parse(xhr.responseText);
                if (response.status === 'success') {
                    callback(response.cities);
                }
            } catch(e) {}
        }
    };
    xhr.send(JSON.stringify({ province_id: province_id }));
}
</script>



<script>
// ─── Beekeeper form submit (direct registration, no OTP) ───────────────────
document.getElementById('form1').addEventListener('submit', function(e) {
    e.preventDefault();

    const formData = new FormData(this);
    const data = Object.fromEntries(formData.entries());

    if (data.password !== data.confirm_password) {
        Swal.fire({ title: 'Error', text: 'Password does not match', icon: 'error', confirmButtonText: 'Try again' });
        return;
    }

    showLoader();

    const xhr = new XMLHttpRequest();
    xhr.open('POST', '/save-registration-info', true);
    xhr.onload = function() {
        if (xhr.status >= 200 && xhr.status < 300) {
            const response = JSON.parse(xhr.responseText);
            if (response.status === 'success') {
                hideLoader();
                Swal.fire({
                    icon: 'success',
                    title: @json(__('Registration Complete!')),
                    text: @json(__('Beekeeper registered successfully. The account is pending admin approval.')),
                    confirmButtonText: @json(__('OK'))
                }).then(() => {
                    window.location.href = '/register';
                });
            } else {
                hideLoader();
                Swal.fire({ title: 'Error', text: response.message, icon: 'error', confirmButtonText: 'Try again' });
            }
        }
    };
    xhr.onerror = function() { hideLoader(); };
    xhr.send(formData);
});
</script>



<script>
// ─── Partner form submit (OTP flow unchanged) ───────────────────────────────
document.getElementById('form2').addEventListener('submit', function(e) {
    e.preventDefault();

    const formData = new FormData(this);
    const data = Object.fromEntries(formData.entries());

    if (data.password !== data.confirm_password) {
        Swal.fire({ title: 'Error', text: 'Password does not match', icon: 'error', confirmButtonText: 'Try again' });
        return;
    }

    showLoader();

    const xhr = new XMLHttpRequest();
    xhr.open('POST', '/save-partner-info', true);
    xhr.onload = function() {
        if (xhr.status >= 200 && xhr.status < 300) {
            const response = JSON.parse(xhr.responseText);
            if (response.status === 'success') {
                partner_otp_form();
            } else {
                hideLoader();
                Swal.fire({ title: 'Error', text: response.message, icon: 'error', confirmButtonText: 'Close' });
            }
        }
    };
    xhr.onerror = function() { hideLoader(); };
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
        didOpen: () => { Swal.showLoading(); }
    });
}
function hideLoader() { Swal.close(); }

function show_beekeeper_form() {
    document.getElementById('btn1').classList.replace('btn-light', 'btn-1');
    document.getElementById('btn2').classList.replace('btn-1', 'btn-light');
    document.getElementById('form1').classList.replace('d-none', 'd-block');
    document.getElementById('form2').classList.replace('d-block', 'd-none');
}
function show_partner_form() {
    document.getElementById('btn1').classList.replace('btn-1', 'btn-light');
    document.getElementById('btn2').classList.replace('btn-light', 'btn-1');
    document.getElementById('form1').classList.replace('d-block', 'd-none');
    document.getElementById('form2').classList.replace('d-none', 'd-block');
}
</script>



<script>
// ─── Partner OTP verification ───────────────────────────────────────────────
function partner_otp_form() {
    Swal.fire({
        title: @json($message_title1),
        text: @json($text1),
        input: 'text',
        inputAttributes: { autocapitalize: 'off', maxlength: 4 },
        showCancelButton: true,
        confirmButtonText: 'Confirm',
        showLoaderOnConfirm: true,
        preConfirm: (otp) => {
            if (!otp) { Swal.showValidationMessage('OTP is required'); return false; }
            return fetch('/verify-partner-otp', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                body: JSON.stringify({ otp: otp })
            })
            .then(r => r.json())
            .then(data => { if (data.status !== 'success') throw new Error(data.message); return data; })
            .catch(err => { Swal.showValidationMessage(err.message); });
        },
        allowOutsideClick: () => !Swal.isLoading()
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.fire({ icon: 'success', title: @json($message_title2), text: @json($text2) })
                .then(() => { window.location.href = '/login'; });
        }
    });
}
</script>
