<div style="font-family: Arial, sans-serif; background:#f4f6f8; padding:20px;">
    <div style="max-width:600px; margin:auto; background:#ffffff; border-radius:8px; overflow:hidden; box-shadow:0 2px 8px rgba(0,0,0,0.05);">

        <!-- Header with Logo -->
        <div style="background:#f1f1f1; padding:20px; text-align:center;">
            <img src="https://grecomrdc.com/assets/images/logo.png" alt="{{ __('Logo') }}" style="max-height:50px;">
        </div>

        <!-- Body -->
        <div style="padding:25px; color:#333;">

            <!-- Greeting -->
            <h4 style="color:#01a657;">{{ __('Hi') }} {{$details['name']}},</h4>

            <!-- Notification -->
            <p>
                {{ __('Honey has been collected from your') }} <strong>{{$details['farm']->name}} {{ __('farm') }}</strong>.
            </p>

            <!-- Details -->
            <h4>{{ __('Details') }}:</h4>

            <p>
                <strong>{{ __('Collection date') }}:</strong> {{ $details['request']->date_collected }}
            </p>

            <p>
                <strong>{{ __('Quantity collected') }}:</strong> {{ $details['request']->qty }} {{ __('Kgs') }}
            </p>

            <p>
                <strong>{{ __('Extraction method') }}:</strong> {{ $details['request']->extraction_method }}
            </p>

            <p>
                <strong>{{ __('Equipments used') }}:</strong> {{ $details['request']->equipments_used }}
            </p>

            <p>
                <strong>{{ __('Comment') }}:</strong> {{ $details['request']->comment }}
            </p>

        </div>

        <!-- Footer -->
        <div style="background:#f1f1f1; padding:15px; font-size:12px; color:#888; text-align:center;">
            © {{ date('Y') }} {{ __('All rights reserved.') }}
        </div>

    </div>
</div>

