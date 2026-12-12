<li class="nav-item ">
    <a class="nav-link {{ request()->route()->getName()=='' ? 'active' : '' }} " href="/"><i
            class="fa fa-fw fa-user-circle"></i>Dashboard</a>
</li>

<li class="nav-item ">
    <a class="nav-link {{ request()->route()->getName()=='information.create' || request()->route()->getName()=='information.index' ? 'active' : '' }} "
        href="#" data-toggle="collapse" aria-expanded="false" data-target="#submenu-1" aria-controls="submenu-1"><i
            class="fa fa-fw fa-user-circle"></i>Information</a>
    <div id="submenu-1" class="collapse submenu">
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link" href="{{ route('information.create') }}">Create </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('information.index') }}">List </a>
            </li>
        </ul>
    </div>

    <a class="nav-link {{ request()->route()->getName()=='apostille.index' || request()->route()->getName()=='apostille.create' || request()->route()->getName()=='apostille.show' || request()->route()->getName()=='apostille.edit' ? 'active' : '' }} "
        href="{{ route('apostille.index') }}"><i class="fa fa-fw fa-bars"></i>Apostille</a>

    <a class="nav-link {{ str_starts_with(request()->route()->getName() ?? '', 'police-clearance.') ? 'active' : '' }} "
        href="{{ route('police-clearance.index') }}"><i class="fa fa-fw fa-bars"></i>Police Clearance</a>

    @if(auth()->user()->role==1)
    <a class="nav-link {{ request()->route()->getName()=='all-users' ? 'active' : '' }} "
        href="{{route('all-users')}}"><i class="fa fa-fw fa-user-circle"></i>Users </a>
    <a style="position: relative"
        class="nav-link {{ request()->route()->getName()=='conversation.admin.index' ? 'active' : '' }} "
        href="{{route('conversation.admin.index')}}"><i class="fa fa-fw fa-user-circle"></i>Conversations
        @php
        $conversations=\App\Models\Conversation::whereNotNull('sender_id')->where('read_status',null)->get()->count();
        @endphp
        @if($conversations>0)
        <div style="color:rgb(216, 241, 6);position: absolute; top:0;right:20%;font-weight:bold">New {{ $conversations
            }}</div>
        @endif
    </a>
    @endif

    <a class="nav-link {{ request()->route()->getName()=='recharge' ? 'active' : '' }} "
        href="{{route('recharge')}}"><img style="width: 50px" src="{{ asset('logo/bkash.png') }}" alt=""> Recharge
        Account </a>
    @if(auth()->user()->role==1)
    <a class="nav-link {{ request()->route()->getName()=='setting' ? 'active' : '' }} " href="{{route('setting')}}"><i
            class="fa fa-fw fa-cog"></i> Settings </a>
    @endif
</li>