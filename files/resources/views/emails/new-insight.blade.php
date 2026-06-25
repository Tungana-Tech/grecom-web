<div style="font-family: Arial, sans-serif; background:#f4f6f8; padding:20px;">
    <div style="max-width:600px; margin:auto; background:#ffffff; border-radius:8px; overflow:hidden; box-shadow:0 2px 8px rgba(0,0,0,0.05);">

        <!-- Header with Logo -->
        <div style="background:#f1f1f1; padding:20px; text-align:center;">
            <img src="https://grecomrdc.com/assets/images/logo.png" alt="{{ __('Logo') }}" style="max-height:50px;">
        </div>

        <!-- Body -->
        <div style="padding:25px; color:#333;">

            <!-- Greeting -->
            <h4 style="margin-bottom:5px; color:#01a657;">{{ __('Hi') }} {{ $details['name'] }},</h4>

            <!-- Notification -->
            <p style="margin-top:0; color:#555;">
                {{ __('You have a new insight from') }} <strong>{{ __('Nyuki Tech Digital Platform') }}</strong>.
            </p>

            <!-- Image -->
            @if($details['photo'])
            <img 
                src="{{ asset('assets/insight-photos/'.$details['photo']) }}" 
                alt="{{ __('Insight image') }}"
                style="height:120px; border-radius:8px; margin:15px 0;"
            >
            @endif

            <!-- Insight Title & Description -->
            <h5 style="margin-bottom:8px; color:#01a657;">
                {{ $details['request']->title }}
            </h5>

            <p style="color:#444; line-height:1.6;">
                {{ $details['request']->description }}
            </p>

            <hr style="margin:20px 0; border:none; border-top:1px solid #eee;">

            <small style="color:#777; text-align:center; display:block;">
                — {{ __('Nyuki Tech Digital Platform') }}
            </small>

        </div>

        <!-- Footer -->
        <div style="background:#f1f1f1; padding:15px; font-size:12px; color:#888; text-align:center;">
            © {{ date('Y') }} {{ __('All rights reserved.') }}
        </div>

    </div>
</div>

