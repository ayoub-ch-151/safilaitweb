@php
    $__safilaitLogoB64 = base64_encode(file_get_contents(public_path('images/safilait-app-icon.png')));
@endphp
<img src="data:image/png;base64,{{ $__safilaitLogoB64 }}" height="40" width="40" alt="Safilait" style="display: inline-block; vertical-align: middle; margin-right: 10px;">
