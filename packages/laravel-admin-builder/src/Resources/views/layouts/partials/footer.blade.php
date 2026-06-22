
						<!--begin::Footer-->
						<div id="kt_app_footer" class="app-footer">
							<!--begin::Footer container-->
							<div class="app-container container-fluid d-flex flex-column flex-md-row flex-center flex-md-stack py-3">
								<!--begin::Copyright-->
								<div class="text-dark order-2 order-md-1">
									<span class="text-muted fw-semibold me-1">2023&copy;</span>
									<a href="https://keenthemes.com" target="_blank" class="text-gray-800 text-hover-primary">Keenthemes</a>
								</div>
								<!--end::Copyright-->
								<!--begin::Menu-->
								<ul class="menu menu-gray-600 menu-hover-primary fw-semibold order-1">
									<li class="menu-item">
										<a href="https://keenthemes.com" target="_blank" class="menu-link px-2">About</a>
									</li>
									<li class="menu-item">
										<a href="https://devs.keenthemes.com" target="_blank" class="menu-link px-2">Support</a>
									</li>
									<li class="menu-item">
										<a href="https://1.envato.market/EA4JP" target="_blank" class="menu-link px-2">Purchase</a>
									</li>
								</ul>
								<!--end::Menu-->
							</div>
							<!--end::Footer container-->
						</div>
						<!--end::Footer-->
					</div>
					<!--end:::Main-->
				</div>
				<!--end::Wrapper-->
			</div>
			<!--end::Page-->
		</div>
		<!--end::App-->


		<!--begin::Scrolltop-->
		<div id="kt_scrolltop" class="scrolltop" data-kt-scrolltop="true">
			<i class="ki-duotone ki-arrow-up">
				<span class="path1"></span>
				<span class="path2"></span>
			</i>
		</div>
		<!--end::Scrolltop-->


		<!--begin::Javascript-->
		<script>var hostUrl = "assets/";</script>
		<!--begin::Global Javascript Bundle(mandatory for all pages)-->
		<script src="{{asset('vendor/admin-builder/plugins/global/plugins.bundle.js')}}"></script>
		<script src="{{asset('vendor/admin-builder/js/scripts.bundle.js')}}"></script>
		<!--end::Global Javascript Bundle-->
		<!--begin::Vendors Javascript(used for this page only)-->
		<script src="{{asset('vendor/admin-builder/plugins/custom/fslightbox/fslightbox.bundle.js')}}"></script>
		<script src="{{asset('vendor/admin-builder/plugins/custom/datatables/datatables.bundle.js')}}"></script>
		<script src="{{asset('vendor/admin-builder/plugins/custom/datepicker/persian-date.min.js')}}"></script>
		<script src="{{asset('vendor/admin-builder/plugins/custom/datepicker/persian-datepicker.min.js')}}"></script>

		<!--end::Vendors Javascript-->
		<!--begin::Custom Javascript(used for this page only)-->
		<script src="{{asset('vendor/admin-builder/js/widgets.bundle.js')}}"></script>
		<script src="{{asset('vendor/admin-builder/js/custom/widgets.js')}}"></script>
		<script src="{{asset('vendor/admin-builder/js/custom/apps/chat/chat.js')}}"></script>
		<script src="{{asset('vendor/admin-builder/js/custom/utilities/modals/upgrade-plan.js')}}"></script>
		<script src="{{asset('vendor/admin-builder/js/custom/utilities/modals/create-app.js')}}"></script>
		<script src="{{asset('vendor/admin-builder/js/custom/utilities/modals/users-search.js')}}"></script>
        <script src="{{asset('vendor/admin-builder/plugins/custom/select2/select2.min.js')}}"></script>

        <script src="{{asset('vendor/admin-builder/plugins/custom/toastr/toastr.js')}}"></script>
		<!--end::Custom Javascript-->

		<!--end::Javascript-->
        @stack("scripts")
        <script>
            toastr.options = {
                "closeButton": false,
                "debug": false,
                "newestOnTop": false,
                "progressBar": true,
                "positionClass": "toast-top-right",
                "preventDuplicates": false,
                "onclick": null,
                "showDuration": "300",
                "hideDuration": "1000",
                "timeOut": "5000",
                "extendedTimeOut": "1000",
                "showEasing": "swing",
                "hideEasing": "linear",
                "showMethod": "fadeIn",
                "hideMethod": "fadeOut"
            }

            @if(session()->has("success"))
                toastr.success("{{session('success')}}","{{__('core::message.success')}}");
            @elseif(session()->has("error"))
                toastr.error("{{session('error')}}","{{__('core::message.error')}}");
            @endif
        </script>
        <script>
        $(function () {
        var select2 = $('.selectbox2').select2();
        // For all Select2
        if (select2.length) {
            select2.each(function () {
            var $this = $(this);
            $this.wrap('<div class="position-relative"></div>');
            $this.select2({
                dropdownParent: $this.parent()
            });
            });
        }
        });
        </script>
	</body>
	<!--end::Body-->
</html>
