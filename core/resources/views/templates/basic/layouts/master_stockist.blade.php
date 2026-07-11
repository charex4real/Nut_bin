@extends($activeTemplate . 'layouts.app')
@section('panel')
    @include($activeTemplate . 'partials.header')

    @include($activeTemplate.'partials.dashboard_stockist')

@endsection
