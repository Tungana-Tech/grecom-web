<div style="font-family: Arial, sans-serif; background-color: #f4f6f8; padding: 20px;">
  <div style="max-width: 600px; margin: auto; background: #ffffff; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.05);">

    <!-- Header -->
    <div style="background-color: #f1f1f1; padding: 20px; text-align: left;">
      <img src="https://grecomrdc.com/assets/images/logo.png" alt="{{ __('Logo') }}" style="max-height: 50px;">
    </div>

    <!-- Body -->
    <div style="padding: 30px; color: #333;">
      <h2 style="margin-top: 0; color: #01a657;">
        {{ __('Greetings') }} {{$details['name']}},
      </h2>

      <p>{{ __('Your request to reset your password has been received.') }}</p>

      <div style="text-align: left; margin: 30px 0;">
        <a href="{{$details['link']}}" 
           style="background-color: #01a657; color: #ffffff; padding: 12px 24px; text-decoration: none; border-radius: 5px; display: inline-block; font-weight: bold;">
           {{ __('Reset Password') }}
        </a>
      </div>

      <p>{{ __("If the button above doesn't work, you can also click the link below:") }}</p>

      <p>
        <a href="{{$details['link']}}" style="color: #01a657;">
          {{$details['link']}}
        </a>
      </p>

      <p style="margin-top: 30px; color: #777;">
        {{ __('If you did not make this request, please ignore this email.') }}
      </p>
    </div>

    <!-- Footer -->
    <div style="background-color: #f1f1f1; padding: 15px; text-align: left; font-size: 12px; color: #888;">
      © {{ date('Y') }} {{ __('All rights reserved.') }}
    </div>

  </div>
</div>