@if (request()->is('admin/*') || request()->is('admin'))
    @include('partials.admin.header')
@elseif (request()->is('dashboard/*') || request()->is('dashboard'))
    @include('partials.dashboard.header')
@else
    @include('partials.header')
@endif