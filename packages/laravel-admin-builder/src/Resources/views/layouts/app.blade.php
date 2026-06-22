@include("core::layouts.partials.header")
<!--begin::Content wrapper-->
<div class="d-flex flex-column flex-column-fluid">

    @include("core::layouts.partials.toolbar")

    <!--begin::Content wrapper-->
    <div class="d-flex flex-column flex-column-fluid">

        <!--begin::Content-->
        <div id="kt_app_content" class="app-content flex-column-fluid">
            <!--begin::Content container-->
            <div id="kt_app_content_container" class="app-container container-xxl">
                @yield("content")
            </div>
            <!--end::Content container-->
        </div>
        <!--end::Content-->
    </div>
    <!--end::Content wrapper-->
</div>
<!--end::Content wrapper-->

@include("core::layouts.partials.footer")
