@php($prefs=auth()->user()?->profile?->preferences() ?? [])
<style>
html{font-size:{{ ['large'=>'120%','extra_large'=>'145%'][$prefs['font_size']??'']??'100%' }}}
:focus-visible{outline:4px solid #c54c00!important;outline-offset:4px}
@if($prefs['reduce_motion']??false)
*{transition:none!important;animation:none!important;scroll-behavior:auto!important}
@endif
@if($prefs['high_contrast']??false)
body,body *{background:#080808!important;color:white!important;border-color:white!important}
body a,body button{color:#ffed76!important;text-decoration:underline!important}
:focus-visible{outline-color:#ffed76!important}
@endif
</style>