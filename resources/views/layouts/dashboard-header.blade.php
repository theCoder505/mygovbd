<div class="dashboard-header">
    <nav class="navbar navbar-expand-lg navbar-light bg-white fixed-top">
        <a class="navbar-brand" href="/">
            <img style="width:120px" src="{{ asset('assets/images/logo.png') }}" alt=""></a>
        <div class="ml-auto" id="navbarSupportedContent">
            <ul class="navbar-nav ml-auto navbar-right-top flex-row ">
                @auth
                <li class="nav-item nav-user mx-0 px-0">
                    @if(auth()->user()->role!=1)
                    <span class="mt-3 d-inline-block {{able_to_work()?'text-light':'text-danger'}}">{{ number_format(total_amount(),2) }} TK
                    </span>
                    @endif
                </li>

               
                    <li class="nav-item dropdown nav-user order-lg-4 ">
                        <a class="nav-link nav-user-img" href="#" id="navbarDropdownMenuLink2"
                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><img
                                src="{{ asset('assets/images/avatar-1.jpg') }}" alt=""
                                class="avatar-xs rounded-circle"></a>

                        <div class="dropdown-menu dropdown-menu-right nav-user-dropdown"
                            aria-labelledby="navbarDropdownMenuLink2">
                            <div class="nav-user-info">
                                <h5 class="mb-0 text-white nav-user-name">{{ auth()->user()->name }}</h5>
                            </div>
                            <a class="dropdown-item" href="{{ route('logout') }}" onclick="event.preventDefault();document.getElementById('logout-form').submit();"><i class="fas fa-power-off mr-2"></i>Logout</a>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST">
                                @csrf
                            </form>
                             <a class="dropdown-item" href="{{route('change-password.index')}}"><i class="fas fa-recycle mr-2"></i>Change Password</a>
                        </div>
                    </li>
                @endauth
            </ul>
        </div>
    </nav>
</div>
