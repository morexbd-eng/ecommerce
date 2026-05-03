<li class="nav-item dropdown has-arrow main-drop">
    <a href="#" class="dropdown-toggle nav-link" data-toggle="dropdown">
        <span class="user-img">
            <img src="{{ auth()->user()->image 
                ? asset('uploads/users/' . auth()->user()->image) 
                : Avatar::create(auth()->user()->name)->toBase64() }}" 
                alt="{{ auth()->user()->name }}" class="rounded-circle">
            <span class="status online"></span>
        </span>
        <span>{{ auth()->user()->name }}</span>
    </a>
    <div class="dropdown-menu">
        <a class="dropdown-item" href="profile.html">My Profile</a>
        <a class="dropdown-item" href="settings.html">Settings</a>
        <a href="javascript:void(0)" class="dropdown-item" onclick="logoutUser()">Logout</a>
    </div>
</li>
<script>
    function logoutUser() {
        fetch("{{ route('logout') }}", {
            method: "POST",
            headers: {
                "X-CSRF-TOKEN": "{{ csrf_token() }}",
                "Accept": "application/json"
            }
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                toastr.success(data.message);
                setTimeout(() => {
                    window.location.href = "{{ route('login') }}";
                }, 1500);
            } else {
                toastr.error("Logout failed!");
            }
        })
        .catch(() => {
            toastr.error("An error occurred during logout!");
        });
    }
</script>