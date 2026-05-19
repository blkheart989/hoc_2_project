<div class="bottom-nav">
    <a href="{{ url('/') }}" class="nav-item {{ request()->is('/') ? 'active' : '' }}">
        <i class="fas fa-home"></i>
        <span>Home</span>
    </a>
    <a href="{{ url('/mining') }}" class="nav-item {{ request()->is('mining') ? 'active' : '' }}">
        <i class="fas fa-hard-hat"></i>
        <span>Mining</span>
    </a>
    <a href="{{ url('/my-investments') }}" class="nav-item {{ request()->is('my-investments') ? 'active' : '' }}">
        <i class="fas fa-chart-line"></i>
        <span>My mining</span>
    </a>
    <a href="{{ url('/wallet-history') }}" class="nav-item {{ request()->is('wallet-history') ? 'active' : '' }}">
        <i class="fas fa-history"></i>
        <span>History</span>
    </a>
    <a href="{{ url('/profile') }}" class="nav-item {{ request()->is('profile') ? 'active' : '' }}">
        <i class="fas fa-user"></i>
        <span>Me</span>
    </a>
</div>