<div class="topbar">
    <h3 class="fw-bold text-primary">@yield('title')</h3>

    <div class="d-flex align-items-center gap-4 flex-wrap">
        <div class="search-box">
            <input type="text" id="searchInput" placeholder="Cari peminjaman..." autocomplete="off">
        </div>

        <div class="user-info position-relative" id="userMenuToggle">
            <img src="https://ui-avatars.com/api/?name={{ auth()->user()->name }}" alt="user">
            <div>
                <strong>{{ auth()->user()->name }}</strong><br>
                <small class="text-muted">Peminjam</small>
            </div>

            <!-- Dropdown Profil -->
            <div id="profileDropdown" class="profile-popup">
                <div class="popup-header">
                    <img src="https://ui-avatars.com/api/?name={{ auth()->user()->name }}" class="popup-avatar">
                    <h6 class="mt-2 mb-0 fw-semibold">{{ auth()->user()->name }}</h6>
                    <small class="text-muted">{{ auth()->user()->email }}</small>
                </div>
                <hr class="my-2">
                <div class="popup-body">
                    <a href="{{ route('profile.show') }}" class="popup-item">
                        <i class="bi bi-person-circle"></i> Lihat Profil
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="popup-item text-danger w-100 border-0 bg-transparent text-start">
                            <i class="bi bi-box-arrow-right me-2"></i> Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function(){
    const dropdown = $('#profileDropdown');
    $('#userMenuToggle').on('click', function(e){
        e.stopPropagation();
        dropdown.fadeToggle(150);
    });
    $(document).on('click', function(e){
        if (!$(e.target).closest('#userMenuToggle, #profileDropdown').length) {
            dropdown.fadeOut(150);
        }
    });
});
</script>
