<!-- Menu -->
@php
$currentPath = request()->path(); 

// for active state
@endphp
<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
    <div class="app-brand demo">
      <a href="javascript:void(0)" class="app-brand-link">
        <span class="app-brand-logo demo">
            <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" fill="#3d78f0" height="800px" width="25" version="1.1" id="Capa_1" viewBox="0 0 23.63 23.63" xml:space="preserve" stroke="#3d78f0">
                <g id="SVGRepo_bgCarrier" stroke-width="0"/>
                <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"/>
                <g id="SVGRepo_iconCarrier"> <g> <g> <polygon points="0,0.663 9.401,0.663 15.882,7.146 15.882,14.127 5.307,3.608 5.274,22.969 0,22.969 "/> <polygon points="23.631,22.969 14.232,22.969 7.752,16.485 7.752,9.501 18.327,20.018 18.359,0.662 23.631,0.662 "/> </g> <g> </g> <g> </g> <g> </g> <g> </g> <g> </g> <g> </g> <g> </g> <g> </g> <g> </g> <g> </g> <g> </g> <g> </g> <g> </g> <g> </g> <g> </g> </g> </g>
            </svg>
        </span>
        <span class="app-brand-text demo menu-text fw-bold ms-2">Native Panel</span>
      </a>

      <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none">
        <i class="bx bx-chevron-left bx-sm d-flex align-items-center justify-content-center"></i>
      </a>
    </div>

    <div class="menu-inner-shadow"></div>

    <ul class="menu-inner py-1">
        @foreach ($parentMenus as $parentMenu)
            @php
            // dd($parentMenu->path);
                $isActiveMenu = !empty($parentMenu->path) && str_contains($currentPath, $parentMenu->path) ? 'active' : '';
                $isOpenMenu = !empty($parentMenu->path) && str_contains($currentPath, $parentMenu->path) ? 'open' : '';
            @endphp

            @if ($parentMenu->is_parent && $parentMenu->children->count() > 0)
                <!-- Parent Menu with Children -->
                <li class="menu-item  {{ $isOpenMenu  }} {{ $isActiveMenu }}">
                    <a href="javascript:void(0);" class="menu-link menu-toggle">
                        @if ($parentMenu->icon)
                            <i class="menu-icon tf-icons {{ $parentMenu->icon }}"></i>
                        @endif
                        <div class="text-truncate" data-i18n="{{ $parentMenu->menu_name }}">{{ $parentMenu->menu_name }}</div>
                    </a>

                    <ul class="menu-sub">
                        @foreach ($parentMenu->children as $subMenu)
                            @php
            $isActiveSub = str_contains($currentPath, $subMenu->path ?? '') ? 'active' : '';
                            @endphp
                            <li class="menu-item {{ $isActiveSub }}">
                                <a href="{{ $subMenu->path ? url($subMenu->path) : '#' }}" class="menu-link">
                                    <div class="text-truncate" data-i18n="{{ $subMenu->menu_name }}">{{ $subMenu->menu_name }}</div>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </li>
            @else
                <!-- Single Menu Item -->
                <li class="menu-item {{ $isActiveMenu }}">
                    <a href="{{ $parentMenu->path ? url($parentMenu->path) : '#' }}" class="menu-link">
                        @if ($parentMenu->icon)
                            <i class="menu-icon tf-icons {{ $parentMenu->icon }}"></i>
                        @endif
                        <div class="text-truncate" data-i18n="{{ $parentMenu->menu_name }}">{{ $parentMenu->menu_name }}</div>
                    </a>
                </li>
            @endif
        @endforeach
    </ul>
</aside>
<!-- / Menu -->
