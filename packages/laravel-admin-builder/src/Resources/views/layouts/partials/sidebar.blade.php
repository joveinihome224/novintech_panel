<!--begin::Sidebar-->
<div id="kt_app_sidebar" class="app-sidebar flex-column" data-kt-drawer="true" data-kt-drawer-name="app-sidebar"
    data-kt-drawer-activate="{default: true, lg: false}" data-kt-drawer-overlay="true" data-kt-drawer-width="225px"
    data-kt-drawer-direction="start" data-kt-drawer-toggle="#kt_app_sidebar_mobile_toggle">
    <!--begin::Logo-->
    <div class="app-sidebar-logo px-6" id="kt_app_sidebar_logo">
        <!--begin::Logo image-->
        <a href="../../demo1/dist/index.html">
            <img alt="Logo" src="{{ asset('vendor/admin-builder/images/defaults/default-dark.svg') }}"
                class="h-25px app-sidebar-logo-default" />
            <img alt="Logo" src=" {{ asset('vendor/admin-builder/images/defaults/default-small.svg') }}"
                class="h-20px app-sidebar-logo-minimize" />
        </a>
        <!--end::Logo image-->

        <!--begin::Sidebar toggle-->
        <!--begin::Minimized sidebar setup:
            if (isset($_COOKIE["sidebar_minimize_state"]) && $_COOKIE["sidebar_minimize_state"] === "on") {
                1. "src/js/layout/sidebar.js" adds "sidebar_minimize_state" cookie value to save the sidebar minimize state.
                2. Set data-kt-app-sidebar-minimize="on" attribute for body tag.
                3. Set data-kt-toggle-state="active" attribute to the toggle element with "kt_app_sidebar_toggle" id.
                4. Add "active" class to to sidebar toggle element with "kt_app_sidebar_toggle" id.
            }
        -->
        <div id="kt_app_sidebar_toggle"
            class="app-sidebar-toggle btn btn-icon btn-shadow btn-sm btn-color-muted btn-active-color-primary h-30px w-30px position-absolute top-50 start-100 translate-middle rotate"
            data-kt-toggle="true" data-kt-toggle-state="active" data-kt-toggle-target="body"
            data-kt-toggle-name="app-sidebar-minimize">
            <i class="ki-duotone ki-black-left-line fs-3 rotate-180">
                <span class="path1"></span>
                <span class="path2"></span>
            </i>
        </div>
        <!--end::Sidebar toggle-->
    </div>
    <!--end::Logo-->
    <!--begin::sidebar menu-->
    <div class="app-sidebar-menu overflow-hidden flex-column-fluid">
        <!--begin::Menu wrapper-->
        <div id="kt_app_sidebar_menu_wrapper" class="app-sidebar-wrapper">
            <!--begin::Scroll wrapper-->
            <div id="kt_app_sidebar_menu_scroll" class="scroll-y my-5 mx-3" data-kt-scroll="true"
                data-kt-scroll-activate="true" data-kt-scroll-height="auto"
                data-kt-scroll-dependencies="#kt_app_sidebar_logo, #kt_app_sidebar_footer"
                data-kt-scroll-wrappers="#kt_app_sidebar_menu" data-kt-scroll-offset="5px"
                data-kt-scroll-save-state="true">
                <!--begin::Menu-->
                <div class="menu menu-column menu-rounded menu-sub-indention fw-semibold fs-6" id="#kt_app_sidebar_menu"
                    data-kt-menu="true" data-kt-menu-expand="false">

                    @foreach ($adminMenu as $menu)
                        <!--begin:Menu item-->
                        <div class="menu-item">
                            @if (count($menu['children']) == 0)
                                <!--begin:Menu item-->
                                <div class="menu-item">
                                    <!--begin:Menu link-->
                                    <a class="menu-link @if ($menu['active']) active @endif"
                                        href="{{ route($menu['route'],$menu['route_params']) }}">
                                        @if (!$menu['icon'])
                                            <i class="fa-solid fa-circle-left mx-2"></i>
                                        @else
                                            <i class="{{ $menu['icon'] }}  mx-2"></i>
                                        @endif
                                        <span class="menu-title">{{ $menu['label'] }}</span>
                                        @if ($menu['badge'])
                                            <span
                                                class="badge badge-{{ $menu['badge']['color'] }} badge-{{ $menu['badge']['style'] }}">
                                                {{ $menu['badge']['value'] }}
                                            </span>
                                        @endif
                                    </a>
                                    <!--end:Menu link-->
                                </div>
                                <!--end:Menu item-->
                            @else
                                <!--begin:Menu item-->
                                <div data-kt-menu-trigger="click"
                                    class="menu-item menu-accordion @if ($menu['active']) here show @endif">
                                    <!--begin:Menu link-->
                                    <span class="menu-link ">
                                        @if (!$menu['icon'])
                                            <i class="fa-solid fa-circle-left mx-2"></i>
                                        @else
                                            <i class="{{ $menu['icon'] }}  mx-2"></i>
                                        @endif
                                        <span class="menu-title">{{ $menu['label'] }}</span>
                                        <span class="menu-arrow"></span>
                                    </span>
                                    <!--end:Menu link-->

                                    <div class="menu-sub menu-sub-accordion">

                                        @foreach ($menu['children'] as $submenu)
                                            @if (count($submenu['children']) == 0)
                                                <!--begin:Menu item-->
                                                <div class="menu-item">
                                                    <!--begin:Menu link-->
                                                    <a class="menu-link @if ($submenu['active']) active @endif"
                                                        href="{{ route($submenu['route'],$submenu['route_params']) }}">
                                                        @if (!$submenu['icon'])
                                                            <span class="menu-bullet">
                                                                <span class="bullet bullet-dot"></span>
                                                            </span>
                                                        @else
                                                            <i class="{{ $submenu['icon'] }}  mx-2"></i>
                                                        @endif
                                                        <span class="menu-title">{{ $submenu['label'] }}</span>
                                                    </a>
                                                    <!--end:Menu link-->
                                                </div>
                                                <!--end:Menu item-->
                                            @else
                                                <!--begin:Menu item-->
                                                <div data-kt-menu-trigger="click"
                                                    class="menu-item menu-accordion @if ($submenu['active']) here show @endif">
                                                    <!--begin:Menu link-->
                                                    <span class="menu-link ">
                                                        @if (!$submenu['icon'])
                                                            <span class="menu-bullet">
                                                                <span class="bullet bullet-dot"></span>
                                                            </span>
                                                        @else
                                                            <i class="{{ $submenu['icon'] }}  mx-2"></i>
                                                        @endif
                                                        <span class="menu-title">{{ $submenu['label'] }}</span>
                                                        <span class="menu-arrow"></span>
                                                    </span>
                                                    <!--end:Menu link-->
                                                    <!--begin:Menu sub-->
                                                    <div class="menu-sub menu-sub-accordion menu-active-bg">
                                                        @foreach ($submenu['children'] as $submenu2)
                                                                <!--begin:Menu item-->
                                                                <div class="menu-item">
                                                                    <!--begin:Menu link-->
                                                                    <a class="menu-link @if ($submenu2['active']) active @endif"
                                                                        href="{{ route($submenu2['route'],$submenu2['route_params']) }}">
                                                                        @if (!$submenu2['icon'])
                                                                            <span class="menu-bullet">
                                                                                <span class="bullet bullet-dot"></span>
                                                                            </span>
                                                                        @else
                                                                            <i class="{{ $submenu2['icon'] }}  mx-2"></i>
                                                                        @endif
                                                                        <span
                                                                            class="menu-title">{{ $submenu2['label'] }}</span>
                                                                    </a>
                                                                    <!--end:Menu link-->
                                                                </div>
                                                                <!--end:Menu item-->
                                                        @endforeach

                                                    </div>
                                                    <!--end:Menu sub-->
                                                </div>
                                                <!--end:Menu item-->
                                            @endif
                                        @endforeach


                                    </div>
                                </div>
                            @endif
                        </div>
                        <!--end:Menu item-->
                    @endforeach






                </div>
                <!--end::Menu-->
            </div>
            <!--end::Scroll wrapper-->
        </div>
        <!--end::Menu wrapper-->
    </div>
    <!--end::sidebar menu-->
    <!--begin::Footer-->
    <div class="app-sidebar-footer flex-column-auto pt-2 pb-6 px-6" id="kt_app_sidebar_footer">
        <a href="https://preview.keenthemes.com/html/metronic/docs"
            class="btn btn-flex flex-center btn-custom btn-primary overflow-hidden text-nowrap px-0 h-40px w-100"
            data-bs-toggle="tooltip" data-bs-trigger="hover" data-bs-dismiss-="click"
            title="200+ in-house components and 3rd-party plugins">
            <span class="btn-label">Docs & Components</span>
            <i class="ki-duotone ki-document btn-icon fs-2 m-0">
                <span class="path1"></span>
                <span class="path2"></span>
            </i>
        </a>
    </div>
    <!--end::Footer-->
</div>
<!--end::Sidebar-->
