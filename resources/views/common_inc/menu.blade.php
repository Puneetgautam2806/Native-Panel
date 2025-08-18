<!-- Menu -->

@php
$currentPath = request()->path(); // for active state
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
        <span class="app-brand-text demo menu-text fw-bold ms-2">Naive Panel</span>
      </a>

      <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none">
        <i class="bx bx-chevron-left bx-sm d-flex align-items-center justify-content-center"></i>
      </a>
    </div>

    <div class="menu-inner-shadow"></div>

    <ul class="menu-inner py-1">
      <!-- Dashboards -->
      <li class="menu-item active">
        <a href="{{route('dashboard')}}" class="menu-link   ">
          <i class="menu-icon tf-icons bx bx-home-smile"></i>
          <div class="text-truncate" data-i18n="Dashboards">Dashboards</div>
          
        </a>
        
      </li>

      <!-- Layouts -->
     
      {{-- @foreach ($categories as $category) --}}
      <li class="menu-header small text-uppercase">
        <span class="menu-header-text"></span>
      </li>
      {{-- @foreach ($parent_menus->where('category', $category->category) as $parent)
      @php
          $isActiveMenu = Str::contains($currentPath, $parent->path) ? 'active open' : '';
      @endphp --}}
      <li class="menu-item ">
        <a href="javascript:void(0);" class="menu-link menu-toggle">
          <i class="menu-icon tf-icons bx "></i>
          <div class="text-truncate" data-i18n=""></div>
        </a>

        <ul class="menu-sub">
          {{-- @foreach ($sub_menus->where('parent_id', $parent->id) as $sub)
                    @php
                        $isActiveSub = Str::contains($currentPath, $sub->path) ? 'active' : '';
                    @endphp --}}
          <li class="menu-item">
            <a href="#" class="menu-link">
              <div class="text-truncate" data-i18n=""></div>
            </a>
          </li>
          {{-- @endforeach --}}
          
        </ul>
      </li>
      {{-- @endforeach
      @endforeach --}}
     

    </ul>
  </aside>
  <!-- / Menu -->