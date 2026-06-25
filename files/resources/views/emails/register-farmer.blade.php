<div style="font-family: Arial, sans-serif; background:#f4f6f8; padding:20px;">
    <div style="max-width:600px; margin:auto; background:#ffffff; border-radius:8px; overflow:hidden; box-shadow:0 2px 8px rgba(0,0,0,0.05);">

        <!-- Header with Logo -->
        <div style="background:#f1f1f1; padding:20px; text-align:center;">
            <img src="https://grecomrdc.com/assets/images/logo.png" alt="{{ __('Logo') }}" style="max-height:50px;">
        </div>

        <!-- Body -->
        <div style="padding:25px; color:#333;">

            <!-- Greeting -->
            <h4 style="color:#01a657;">{{ __('Welcome') }} {{$details['name']}}</h4>

            <!-- Notification -->
            <p>
                {{ __('Your account at Nyuki Digital Platform has successfully been created') }}.
            </p>

            <h4>
                {{ __('Your registration number is') }}: {{$details['farmer_number']}}
            </h4>

            <p>
                {{ __('Use your email address and password to login') }}.
            </p>

            <p>
                {{ __('Email address') }}: <strong>{{$details['email']}}</strong>
            </p>

            <p>
                {{ __('Password') }}: <strong>{{$details['password']}}</strong>
            </p>

            <p>
                <a href="{{env('APP_URL')}}/login" style="color:#01a657; text-decoration:none;">
                    {{ __('Click here to login') }}
                </a>
            </p>

            <p>
                {{ __('Regards') }},<br>
                <strong>{{ __('Nyuki Digital Platform Team') }}</strong>
            </p>

        </div>

        <!-- Footer -->
        <div style="background:#f1f1f1; padding:15px; font-size:12px; color:#888; text-align:center;">
            © {{ date('Y') }} {{ __('All rights reserved.') }}
        </div>

    </div>
</div>