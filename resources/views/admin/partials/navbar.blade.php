<header class="topbar">

    <div>
        <h1>Dashboard</h1>
        <p>Welcome back, {{ Auth::user()->name }}</p>
    </div>

    <div class="topbar-right">

        <div class="admin-user">

            <div class="avatar">
                {{ strtoupper(substr(Auth::user()->name,0,1)) }}
            </div>

            <div>
                <strong>{{ Auth::user()->name }}</strong>
                <span>Administrator</span>
            </div>

        </div>

    </div>

</header>