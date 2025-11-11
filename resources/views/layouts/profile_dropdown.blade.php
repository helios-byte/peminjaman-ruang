<!-- resources/views/layouts/profile_dropdown.blade.php -->
<div class="dropdown">
  <div class="user-menu dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
    <img src="https://ui-avatars.com/api/?name={{ auth()->user()->name }}" alt="User">
    <div>
      <strong>{{ auth()->user()->name }}</strong><br>
      <small class="text-muted">{{ ucfirst(auth()->user()->role) }}</small>
    </div>
  </div>
  <ul class="dropdown-menu dropdown-menu-end shadow-sm">
    <li>
      <a class="dropdown-item" href="{{ route('profile.show') }}">
        <i class="bi bi-person me-2"></i> Lihat Profil
      </a>
    </li>
    <li>
  <form id="logout-form" action="{{ route('logout') }}" method="POST" class="m-0">
  @csrf
  <button type="submit" class="dropdown-item text-danger">
    <i class="bi bi-box-arrow-right me-2"></i> Logout
  </button>
</form>

</li>

  </ul>
</div>
