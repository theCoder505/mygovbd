@extends('layouts.app')

@section('page-title', 'Admin Notifications')

@section('css')
    @include('services._light-theme')
    @include('notifications._styles')
@endsection

@section('main-content')
    @include('notifications._list', [
        'routePrefix' => 'admin.notifications',
        'pageHeading' => 'Admin Notifications',
        'pageSubheading' => 'Click any notification to go directly to the submission page and manage that service data.',
        'searchPlaceholder' => 'Search service or applicant...',
        'clickHint' => 'Click to manage submission',
        'actionLabel' => 'Manage',
    ])
@endsection

@section('javascript')
    @include('notifications._scripts')
@endsection
