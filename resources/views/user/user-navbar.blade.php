@section('user-navbar') 
<nav class="navbar navbar-expand-lg bg-navbar">
  <div class="container-fluid">
    <a class="navbar-brand" href="#"><img src="https://book-tns.tzisolutions.com/uploads/TNT-Logo-2022-Gold-1-1536x425.png" class="img-fluid" style="width: 214px;max-width: 100%;"></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link text-white active" aria-current="page" href="https://book-tns.tzisolutions.com/user/"> <i class="fa fa-home"></i> Home</a>
        </li>
        <!-- <li class="nav-item">
          <a class="nav-link text-white" href="#">Link</a>
        </li>-->  
        <li class="nav-item dropdown">
          <a class="nav-link text-white dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            <i class="fa fa-clipboard-list"></i> Services
          </a>
          <ul class="dropdown-menu"> 
            <li>
              <a class="dropdown-item" href="{{ url('user/gift-certificate') }}"><i class="fa fa-gift"></i> Gift Card</a>
            </li> 
            <li>
              <a class="dropdown-item" href="{{ url('user/appointment') }}"><i class="fa fa-concierge-bell"></i> Appointment booking</a>
            </li> 
          </ul>
        </li>
        @guest

        <li class="nav-item">
          <a class="nav-link text-white" href="{{ route('user.login') }}"><i class="fa fa-sign-in-alt"></i> Login</a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-white" href="{{ route('user.user-registration') }}"><i class="fa fa-globe"></i> Register</a>
        </li>
        @else
        <li class="nav-item">
          <a class="nav-link text-white" href="{{ url('user/dashboard') }}"><i class="fab fa-dashcube"></i> Dashboard</a>
        </li> 

        <li class="nav-item dropdown">
          <!-- <a class="nav-link text-white" href="{{ url('user/update') }}"><i class="fa fa-user"></i> Manage Profile</a> -->
          <a class="nav-link text-white dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            <i class="fa fa-clipboard-list"></i> Manage Profile
          </a>
          <ul class="dropdown-menu">
            <li>
              <a class="dropdown-item" href="{{ url('user/previous-Gift-Card') }}">Previous Gift Card</a>
            </li>
            <li>
              <a class="dropdown-item" href="{{ url('user/login-history') }}"></i>Login History</a>
            </li>
             <li>
              <a class="dropdown-item" href="{{ url('user/transaction-history') }}">Transaction History</a>
            </li>
          </ul>          
        </li>

        <li class="nav-item">
          <a class="nav-link text-white" href="{{ route('user.change-password') }}"><i class="fa fa-user-lock"></i> Change Password</a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-white" href="{{ route('user.signout') }}"><i class="fa fa-sign-out-alt"></i> Logout</a>
        </li>
        @endguest
      </ul> 
    </div>
  </div>
</nav>
@endsection('user-navbar')