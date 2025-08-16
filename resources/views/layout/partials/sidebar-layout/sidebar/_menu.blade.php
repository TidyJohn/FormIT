<div class="app-sidebar-menu overflow-hidden flex-column-fluid">
	<div id="kt_app_sidebar_menu_wrapper" class="app-sidebar-wrapper hover-scroll-overlay-y my-5" data-kt-scroll="true"
		data-kt-scroll-activate="true" data-kt-scroll-height="auto"
		data-kt-scroll-dependencies="#kt_app_sidebar_logo, #kt_app_sidebar_footer"
		data-kt-scroll-wrappers="#kt_app_sidebar_menu" data-kt-scroll-offset="5px" data-kt-scroll-save-state="true">
		<div class="menu menu-column menu-rounded menu-sub-indention px-3 fw-semibold fs-6" id="#kt_app_sidebar_menu"
			data-kt-menu="true" data-kt-menu-expand="false">

			<div class="menu-item">

				<a class="menu-link {{ request()->routeIs('homepage') ? 'active' : '' }}"
					href="{{ route('homepage') }}">
					<span class="menu-bullet">
						<i class="ki-solid ki-home"></i>
					</span>
					<span class="menu-title">Homepage</span>
				</a>
				<a class="menu-link {{ request()->routeIs('features') ? 'active' : '' }}"
					href="{{ route('features') }}">
					<span class="menu-bullet">
						<i class="ki-solid ki-setting"></i>
					</span>
					<span class="menu-title">Features</span>
				</a>
				<a class="menu-link {{ request()->routeIs('contact') ? 'active' : '' }}"
					href="{{ route('contact') }}">
					<span class="menu-bullet">
						<i class="ki-solid ki-phone"></i>
					</span>
					<span class="menu-title">Contact</span>
				</a>
				<a class="menu-link {{ request()->routeIs('about') ? 'active' : '' }}"
					href="{{ route('about') }}">
					<span class="menu-bullet">
						<i class="ki-solid ki-question"></i>
					</span>
					<span class="menu-title">About</span>
				</a>
				<a class="menu-link {{ request()->routeIs('forms.*') ? 'active' : '' }}"
					href="{{ route('forms.index') }}">
					<span class="menu-bullet">
						{!! getIcon('abstract-34', 'fs-2') !!}
					</span>
					<span class="menu-title">Forms</span>
				</a>

			</div>

			@role('administrator')
			<div data-kt-menu-trigger="click"
				class="menu-item menu-accordion {{ request()->routeIs('user-management.*') ? 'here show' : '' }}">
				<span class="menu-link">
					<span class="menu-icon">{!! getIcon('abstract-28', 'fs-2') !!}</span>
					<span class="menu-title">User Management</span>
					<span class="menu-arrow"></span>
				</span>
				<div class="menu-sub menu-sub-accordion">
					<div class="menu-item">
						<a class="menu-link {{ request()->routeIs('user-management.users.*') ? 'active' : '' }}"
							href="{{ route('user-management.users.index') }}">
							<span class="menu-bullet">
								<span class="bullet bullet-dot"></span>
							</span>
							<span class="menu-title">Users</span>
						</a>
					</div>
					<div class="menu-item">
						<a class="menu-link {{ request()->routeIs('user-management.roles.*') ? 'active' : '' }}"
							href="{{ route('user-management.roles.index') }}">
							<span class="menu-bullet">
								<span class="bullet bullet-dot"></span>
							</span>
							<span class="menu-title">Roles</span>
						</a>
					</div>
					<div class="menu-item">
						<a class="menu-link {{ request()->routeIs('user-management.permissions.*') ? 'active' : '' }}"
							href="{{ route('user-management.permissions.index') }}">
							<span class="menu-bullet">
								<span class="bullet bullet-dot"></span>
							</span>
							<span class="menu-title">Permissions</span>
						</a>
					</div>
				</div>
			</div>
			@endrole
		</div>
	</div>
</div>