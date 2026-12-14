<div class="dashboard-header">
    <nav class="navbar navbar-expand-lg navbar-light bg-white fixed-top">
        <a class="navbar-brand" href="/">
            <img style="width:120px" src="{{ asset('assets/images/logo.png') }}" alt=""></a>
        <div class="ml-auto" id="navbarSupportedContent">
            <ul class="navbar-nav ml-auto navbar-right-top flex-row ">
                @auth
                    @php
                        $isHeaderAdmin = (int) auth()->user()->role === 1;
                        $headerNotifPrefix = $isHeaderAdmin ? 'admin.notifications' : 'notifications';
                    @endphp
                    <li class="nav-item dropdown notification order-lg-3">
                        <a class="nav-link nav-icons position-relative" href="#" id="headerNotificationsDropdown"
                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" title="Notifications"
                            style="color: #1e293b;">
                            <i class="fas fa-fw fa-bell"></i>
                            @if (($navUnreadNotificationsCount ?? 0) > 0)
                                <span class="badge badge-danger"
                                    style="position: absolute; top: 6px; right: 2px; font-size: 10px; padding: 2px 5px; border-radius: 999px;">
                                    {{ $navUnreadNotificationsCount > 99 ? '99+' : $navUnreadNotificationsCount }}
                                </span>
                            @endif
                        </a>
                        <ul class="dropdown-menu dropdown-menu-right notification-dropdown"
                            aria-labelledby="headerNotificationsDropdown"
                            style="min-width: 320px; max-width: 360px; background: #ffffff; border: 1px solid #e2e8f0; box-shadow: 0 10px 25px rgba(15,23,42,0.12);">
                            <li>
                                <div class="d-flex justify-content-between align-items-center px-3 py-2 border-bottom"
                                    style="background: #f8fafc; color: #0f172a; font-weight: 600;">
                                    <span>Notifications</span>
                                    @if (($navUnreadNotificationsCount ?? 0) > 0)
                                        <span class="badge badge-primary">{{ $navUnreadNotificationsCount }} New</span>
                                    @endif
                                </div>
                                <div style="max-height: 290px; overflow-y: auto;">
                                    @forelse(($navRecentNotifications ?? collect()) as $notif)
                                        @php
                                            $nData = $notif->data ?? [];
                                            $nUnread = is_null($notif->read_at);
                                        @endphp
                                        <a href="{{ route($headerNotifPrefix . '.visit', $notif->id) }}"
                                            class="dropdown-item py-2 px-3 border-bottom"
                                            style="white-space: normal; background: {{ $nUnread ? '#f5f7ff' : '#ffffff' }}; color: #1e293b;">
                                            <div class="d-flex align-items-start" style="gap: 8px;">
                                                <i
                                                    class="fas {{ $isHeaderAdmin ? 'fa-file-alt' : 'fa-check-circle' }} mt-1 {{ $nUnread ? 'text-primary' : 'text-muted' }}"></i>
                                                <div style="min-width: 0; flex: 1;">
                                                    <div
                                                        class="small {{ $nUnread ? 'font-weight-bold text-dark' : 'font-weight-normal text-dark' }}">
                                                        {{ $nData['message'] ?? 'Service notification' }}
                                                    </div>
                                                    <div class="text-muted" style="font-size: 11px;">
                                                        {{ $notif->created_at->diffForHumans() }}
                                                    </div>
                                                </div>
                                            </div>
                                        </a>
                                    @empty
                                        <div class="px-3 py-4 text-center text-muted small">
                                            No notifications yet.
                                        </div>
                                    @endforelse
                                </div>
                            </li>
                            <li>
                                <a class="dropdown-item text-center py-2 font-weight-bold text-primary"
                                    href="{{ route($headerNotifPrefix . '.index') }}" style="background: #f8fafc;">
                                    View all notifications
                                </a>
                            </li>
                        </ul>
                    </li>


                    <li class="nav-item dropdown nav-user order-lg-4 ">
                        <a class="nav-link nav-user-img" href="#" id="navbarDropdownMenuLink2" data-toggle="dropdown"
                            aria-haspopup="true" aria-expanded="false"><img src="{{ asset('assets/images/avatar-1.jpg') }}"
                                alt="" class="avatar-xs rounded-circle"></a>

                        <div class="dropdown-menu dropdown-menu-right nav-user-dropdown"
                            aria-labelledby="navbarDropdownMenuLink2">
                            <div class="nav-user-info">
                                <h5 class="mb-0 text-white nav-user-name text-center">{{ auth()->user()->name }}</h5>
                            </div>
                            <div class="nav-item nav-user mx-0 px-0 text-center">
                                @if (auth()->user()->role != 1)
                                    <span class="mt-3 d-inline-block text-white">{{ number_format(total_amount(), 2) }} TK</span>
                                @endif
                            </div>
                            <a class="dropdown-item" href="{{ route('logout') }}"
                                onclick="event.preventDefault();document.getElementById('logout-form').submit();"><i
                                    class="fas fa-power-off mr-2"></i>Logout</a>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST">
                                @csrf
                            </form>
                            <a class="dropdown-item" href="{{ route('change-password.index') }}"><i
                                    class="fas fa-recycle mr-2"></i>Change Password</a>
                        </div>
                    </li>
                @endauth
            </ul>
        </div>
    </nav>
</div>
