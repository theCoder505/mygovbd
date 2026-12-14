@extends('layouts.app')

@section('page-title', 'My Notifications')

@section('css')
    @include('services._light-theme')
    @include('notifications._styles')
@endsection

@section('main-content')
    @include('notifications._list', [
        'routePrefix' => 'notifications',
        'pageHeading' => 'My Notifications',
        'pageSubheading' => 'Click any notification to view the full details and result of your accepted application.',
        'searchPlaceholder' => 'Search service or note...',
        'clickHint' => 'Click to view details',
        'actionLabel' => 'View Details',
    ])
@endsection

@section('javascript')
    @include('notifications._scripts')
@endsection
