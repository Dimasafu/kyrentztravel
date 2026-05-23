<aside class="sidebar">

    <div class="sidebar-brand">
        <div class="brand-logo">KT</div>
        <div>
            <h2>Kyrentz</h2>
            <span>Travel Admin</span>
        </div>
    </div>

    <nav class="sidebar-menu">

        <a href="{{ route('admin.dashboard') }}">
    
            <i data-lucide="layout-dashboard"></i>
            <span>Dashboard</span>
    
        </a>
    
        <a href="{{ route('admin.cars.index') }}">
    
            <i data-lucide="car"></i>
            <span>Rent Car</span>
    
        </a>
    
        <a href="{{ route('admin.packages.index') }}">
    
            <i data-lucide="plane"></i>
            <span>Travel & Tour</span>
    
        </a>
    
        <a href="{{ route('admin.galleries.index') }}">
    
            <i data-lucide="image"></i>
            <span>Gallery</span>
    
        </a>
    
        <a href="{{ route('admin.testimonials.index') }}">
    
            <i data-lucide="star"></i>
            <span>Testimonials</span>
    
        </a>
    
    </nav>

        {{-- Logout Bottom --}}
        <div class="sidebar-bottom">

            <form method="POST" action="{{ route('logout') }}">
                @csrf
    
                <button type="submit" class="logout-btn">
                    Logout
                </button>
            </form>
    
        </div>

</aside>