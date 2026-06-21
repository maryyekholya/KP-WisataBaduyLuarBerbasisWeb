<nav class="navbar">
    <a href="#" class="nav-brand">
        <div class="nav-emblem"><i class="fas fa-leaf"></i></div>
        <div>
            <div class="nav-brand-name">Cheppy Farm</div>
            <div class="nav-brand-sub">Edu Wisata</div>
        </div>
    </a>

    <div class="nav-links">
        <a href="#" class="nav-link active" onclick="switchTab('dashboard',this)"><i class="fas fa-th-large"></i> Dashboard</a>
        <a href="#" class="nav-link" onclick="switchTab('paket',this)"><i class="fas fa-boxes"></i> Paket Wisata</a>
        <a href="#" class="nav-link" onclick="switchTab('jadwal',this)"><i class="fas fa-calendar-alt"></i> Jadwal</a>
        <a href="#" class="nav-link" onclick="switchTab('reservasi',this)"><i class="fas fa-bookmark"></i> Reservasi Saya</a>
        <a href="#" class="nav-link" onclick="switchTab('pembayaran',this)" style="position:relative">
            <i class="fas fa-credit-card"></i> Pembayaran
            @if(isset($myPayments) && $myPayments->where('status','unpaid')->count() > 0)
                <span class="nav-badge"></span>
            @endif
        </a>
        <a href="#" class="nav-link" onclick="switchTab('tiket',this)"><i class="fas fa-ticket-alt"></i> Tiket Saya</a>
    </div>

    <div class="nav-right">
        <div class="nav-avatar-btn" id="avatarBtn" onclick="toggleDropdown(this)">
            <div class="nav-avatar">{{ strtoupper(substr($user->name, 0, 2)) }}</div>
            <i class="fas fa-chevron-down nav-chevron"></i>
            <div class="nav-dropdown">
                <a href="#" class="dd-item" onclick="switchTab('profil',null); closeDropdown();"><i class="fas fa-user-circle"></i> Profil Saya</a>
                <div class="dd-sep"></div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="dd-item danger"><i class="fas fa-sign-out-alt"></i> Logout</button>
                </form>
            </div>
        </div>
    </div>
</nav>