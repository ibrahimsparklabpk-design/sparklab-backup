<style>
/* 🔹 Sidebar base */
.page-sidebar {
    background: linear-gradient(180deg, #1b2735, #090a0f);
    color: #ffffff;
    height: 100vh;
    width: 240px;
    position: fixed;
    transition: all 0.3s ease-in-out;
    box-shadow: 2px 0 10px rgba(0, 0, 0, 0.4);
    overflow-y: auto;
}

/* 🔹 User info section */
.user-info-wrapper {
    text-align: center;
    padding: 20px 10px;
    border-bottom: 1px solid rgba(255,255,255,0.1);
    display: flex;
    align-items: center;
    justify-content: center;
}

.user-info-wrapper .profile-wrapper img {
    border-radius: 50%;
    border: 2px solid #00bcd4;
}
.user-info .greeting {
    font-size: 12px;
    color: #9ba4b4;
}
.user-info .username {
    font-size: 15px;
    font-weight: 600;
    color: #fff;
}

/* 🔹 Sidebar menu */
.page-sidebar ul {
    list-style: none;
    padding: 0;
    margin: 0;
}
.page-sidebar ul li {
    position: relative;
}
.page-sidebar ul li a {
    display: flex;
    align-items: center;
    padding: 12px 18px;
    color: #ffffff;
    text-decoration: none;
    font-size: 14px;
    font-weight: 500;
    transition: all 0.3s ease;
}
.page-sidebar ul li a i {
    margin-right: 10px;
    font-size: 16px;
    width: 20px;
    text-align: center;
}

/* 🔹 Hover & Active Effects */
.page-sidebar ul li a:hover {
    background: #ffffff !important;
    color: #000000 !important;
    box-shadow: inset 4px 0 0 #00bcd4;
    transform: scale(1.02);
}
.page-sidebar ul li.active > a {
    background: linear-gradient(to right, #00bcd4, #2196f3);
    color: #fff;
    box-shadow: inset 4px 0 0 #00bcd4;
}
.page-sidebar ul li.open > a {
    color: #00bcd4;
}

/* 🔹 Submenu */
.sub-menu {
    background: rgba(255, 255, 255, 0.05);
    margin: 0;
    padding: 5px 0;
    display: none;
}
.sub-menu li a {
    padding: 10px 35px;
    color: #ffffff;
    font-size: 13px;
    transition: all 0.3s ease;
}
.sub-menu li a:hover,
.sub-menu li.active a {
    background: #ffffff;
    color: #000000;
    transform: translateX(4px);
}

/* 🔹 Arrow indicator */
.arrow {
    margin-left: auto;
    transition: transform 0.3s;
}
li.open > a .arrow {
    transform: rotate(90deg);
}

/* 🔹 Smooth animations */
.sub-menu {
    transition: all 0.3s ease;
}

/* Scrollbar style */
.page-sidebar::-webkit-scrollbar {
    width: 6px;
}
.page-sidebar::-webkit-scrollbar-thumb {
    background-color: rgba(255,255,255,0.2);
    border-radius: 3px;
}
</style>

<div class="page-sidebar" id="main-menu" >
    <div class="page-sidebar-wrapper" id="main-menu-wrapper" style="    margin-top: 3rem;">

        <!-- Profile Section -->
        <div class="user-info-wrapper">
            <div class="profile-wrapper">
                <img src="{{ asset('admin/user_image/' . auth()->user()->user_image ) }}" alt="" width="69" height="69" />
            </div>
            <div class="user-info">
                <div class="greeting">Welcome</div>
                <div class="username">
                    <span class="semi-bold">{{ auth()->user()->fullname ?? 'Admin' }}</span>
                </div>
            </div>
        </div>

        <ul>
            @foreach($modules->where('module_id', null) as $parent)
                @php
                    $children = $modules->where('module_id', $parent->id);
                    $hasChildren = $children->count() > 0;
                    $isActive = request()->is(strtolower($parent->name) . '/*');
                    $parentLink = '#';
                    if (!empty($parent->route_name)) {
                        $routeName = strtolower(trim($parent->route_name));
                        if (Route::has($routeName.'.index')) {
                            $parentLink = route($routeName.'.index');
                        } elseif (Route::has($routeName)) {
                            $parentLink = route($routeName);
                        }
                    }
                @endphp

                @if(auth()->user()->hasPermission($parent->name, 'view'))
                    <li class="{{ $isActive ? 'active open' : '' }}">
                        <a href="{{ $hasChildren ? 'javascript:;' : $parentLink }}"
                           class="{{ $hasChildren ? 'toggle-dropdown' : '' }}">
                            <i class="{{ $parent->icon ?? 'fa fa-circle' }}"></i>
                            <span class="title">{{ $parent->name }}</span>
                            @if($hasChildren)
                                <span class="arrow {{ $isActive ? 'open' : '' }}">›</span>
                            @endif
                        </a>

                        @if($hasChildren)
                            <ul class="sub-menu" style="{{ $isActive ? 'display:block;' : '' }}">
                                @foreach($children as $child)
                                    @if(auth()->user()->hasPermission($child->name, 'view'))
                                        @php
                                            $childLink = '#';
                                            if (!empty($child->route_name)) {
                                                $childRoute = strtolower(trim($child->route_name));
                                                if (Route::has($childRoute.'.index')) {
                                                    $childLink = route($childRoute.'.index');
                                                } elseif (Route::has($childRoute)) {
                                                    $childLink = route($childRoute);
                                                }
                                            }
                                        @endphp
                                        <li class="{{ request()->is(strtolower($child->route_name).'/*') ? 'active' : '' }}">
                                            <a href="{{ $childLink }}">
                                                <i class="{{ $child->icon ?? 'fa fa-angle-right' }}"></i>
                                                {{ $child->name }}
                                            </a>
                                        </li>
                                    @endif
                                @endforeach
                            </ul>
                        @endif
                    </li>
                @endif
            @endforeach
        </ul>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    document.querySelectorAll(".toggle-dropdown").forEach(function(item) {
        item.addEventListener("click", function(e) {
            e.preventDefault();
            const parent = this.closest("li");
            const submenu = parent.querySelector(".sub-menu");
            if (submenu) {
                const isOpen = submenu.style.display === "block";
                document.querySelectorAll(".sub-menu").forEach(sm => sm.style.display = "none");
                document.querySelectorAll("li.open").forEach(li => li.classList.remove("open"));
                if (!isOpen) {
                    submenu.style.display = "block";
                    parent.classList.add("open");
                }
            }
        });
    });
});
</script>
