	@auth
    <!-- Main sidebar -->
    <div class="sidebar sidebar-main sidebar-fixed gememis-sidebar">
        <div class="sidebar-content">
            <!-- User menu -->
            <div class="sidebar-user">
                <div class="category-content">
                    <div class="media">
                        <a href="{{ route('profiles.index') }}" class="media-left">
                            @if (empty(Auth::user()->profile_image))
                            <img src="{{ asset('assets/images/placeholder.jpg') }}" class="img-circle img-sm" alt="">
                            @else
                            <img src="{{ asset('profile_images/'.Auth::user()->profile_image) }}" class=" img-circle">
                            @endif
                            </a>
                        <div class="media-body">
                            <span class="media-heading text-semibold"><i class=" icon-phone-wave"></i> <a href="tel:{{ Auth::user()->phone_number }}" class=" text-white">{{ Auth::user()->phone_number }}</a></span>
                            <div class="text-size-mini text-muted">
                                &nbsp;{{ Auth::user()->email }}
                            </div>
                        </div>
                        <div class="media-right media-middle">
                            <ul class="icons-list">
                                
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /user menu -->
            <!-- Main navigation -->
            <div class="sidebar-category sidebar-category-visible">
                <div class="category-content no-padding ">
                    <ul class="navigation navigation-main navigation-accordion mb-20">
                        <!-- Main -->
                        <li class="navigation-header"><span>Main</span> <i class="icon-menu" title="Main pages" ></i>
                        </li>
                        <div class=" p-10">
                            <input type="text" class="form-control gememis-menu-search" placeholder=" search menu">
                        </div>
                        
                        @if ((int) session('moduleNo', 1) === 1)
                            <li class="{{ Route::is('dashboard') ? 'active' : '' }}">
                                <a href="{{ route('dashboard') }}"><i class="icon-home4" style="font-size:23px"></i> <span>GeMEMIS Dashboard</span></a>
                            </li>

                            @can('view-user-menu')
                                @canany([
                                    'view-user-submenu',
                                    'view-role-submenu',
                                    'view-permission-submenu',
                                    'view-audit-submenu',
                                    'view-customer-password-reset-submenu',
                                ])
                                    <li>
                                        <a href="#"><i style="font-size:25px" class="icon-users"></i> <span class="text-bold">User Administration</span></a>
                                        <ul>
                                            @can('view-user-submenu')
                                                <li class="text-capitalize {{ Route::is('users.index') ? 'active' : '' }}">
                                                    <a href="{{ route('users.index') }}"><i style="font-size:20px" class="icon-users"></i> <span class="text-bold">Users</span></a>
                                                </li>
                                            @endcan
                                            @can('view-role-submenu')
                                                <li class="text-capitalize {{ Route::is('roles.index') ? 'active' : '' }}">
                                                    <a href="{{ route('roles.index') }}"><i style="font-size:20px" class="icon-users"></i> <span class="text-bold">Roles</span></a>
                                                </li>
                                            @endcan
                                            @can('view-permission-submenu')
                                                <li class="text-capitalize {{ Route::is('permissions.index') ? 'active' : '' }}">
                                                    <a href="{{ route('permissions.index') }}"><i style="font-size:20px" class="icon-users"></i> <span class="text-bold">Permissions</span></a>
                                                </li>
                                            @endcan
                                            @can('view-audit-submenu')
                                                <li class="text-capitalize {{ Route::is('audits.index') ? 'active' : '' }}">
                                                    <a href="{{ route('audits.index') }}"><i style="font-size:20px" class="icon-users"></i> <span class="text-bold">Audits</span></a>
                                                </li>
                                            @endcan
                                            @can('view-customer-password-reset-submenu')
                                                <li class="text-capitalize {{ Route::is('resertCustomerPassword.index') ? 'active' : '' }}">
                                                    <a href="{{ route('resertCustomerPassword.index') }}"><i style="font-size:20px" class="icon-users"></i> <span class="text-bold">Reset Customer Password</span></a>
                                                </li>
                                            @endcan
                                        </ul>
                                    </li>
                                @endcanany
                            @endcan

                            @can('view-system-menu')
                                @canany([
                                    'view-income-list-submenu',
                                    'view-default-settings-submenu',
                                    'view-api-request-submenu',
                                    'view-api-log-submenu',
                                    'view-integration-mapping-submenu',
                                ])
                                    <li>
                                        <a href="#"><i style="font-size:25px" class="icon-cog3"></i> <span class="text-bold">System Settings</span></a>
                                        <ul>
                                            @can('view-income-list-submenu')
                                                <li class="text-capitalize {{ Route::is('income_list.index') ? 'active' : '' }}">
                                                    <a href="{{ route('income_list.index') }}"><i style="font-size:20px" class="icon-cog3"></i> <span class="text-bold">Service GFS Codes</span></a>
                                                </li>
                                            @endcan
                                            @can('view-default-settings-submenu')
                                                <li class="text-capitalize {{ Route::is('default_settings.index') ? 'active' : '' }}">
                                                    <a href="{{ route('default_settings.index') }}"><i style="font-size:20px" class="icon-cog3"></i> <span class="text-bold">Default Settings</span></a>
                                                </li>
                                            @endcan
                                            @can('view-api-request-submenu')
                                                <li class="text-capitalize {{ Route::is('api_requests.index') ? 'active' : '' }}">
                                                    <a href="{{ route('api_requests.index') }}"><i style="font-size:20px" class="icon-cog3"></i> <span class="text-bold">API Requests</span></a>
                                                </li>
                                            @endcan
                                            @can('view-api-log-submenu')
                                                <li class="text-capitalize {{ Route::is('api_logs.index') ? 'active' : '' }}">
                                                    <a href="{{ route('api_logs.index') }}"><i style="font-size:20px" class="icon-cog3"></i> <span class="text-bold">API Logs</span></a>
                                                </li>
                                            @endcan
                                            @can('view-integration-mapping-submenu')
                                                <li class="text-capitalize {{ Route::is('intergration_mapping.index') ? 'active' : '' }}">
                                                    <a href="{{ route('intergration_mapping.index') }}"><i style="font-size:20px" class="icon-cog3"></i> <span class="text-bold">Integration Mapping</span></a>
                                                </li>
                                            @endcan
                                        </ul>
                                    </li>
                                @endcanany
                            @endcan

                            @can('view-company-menu')
                                @canany([
                                    'view-company-submenu',
                                    'view-company-profile-submenu',
                                    'view-company-user-submenu',
                                    'view-associate-company-submenu',
                                    'view-country-submenu',
                                    'view-sector-submenu',
                                ])
                                    <li>
                                        <a href="#"><i style="font-size:25px" class="icon-office"></i> <span class="text-bold">Companies</span></a>
                                        <ul>
                                            @can('view-company-submenu')
                                                <li class="text-capitalize {{ Route::is('companies.index') ? 'active' : '' }}">
                                                    <a href="{{ route('companies.index') }}"><i style="font-size:20px" class="icon-office"></i> <span class="text-bold">Companies</span></a>
                                                </li>
                                            @endcan
                                            @can('view-company-profile-submenu')
                                                <li class="text-capitalize {{ Route::is('company_profiles.index') ? 'active' : '' }}">
                                                    <a href="{{ route('company_profiles.index') }}"><i style="font-size:20px" class="icon-office"></i> <span class="text-bold">Company Profiles</span></a>
                                                </li>
                                            @endcan
                                            @can('view-company-user-submenu')
                                                <li class="text-capitalize {{ Route::is('company_users.index') ? 'active' : '' }}">
                                                    <a href="{{ route('company_users.index') }}"><i style="font-size:20px" class="icon-office"></i> <span class="text-bold">Company Users</span></a>
                                                </li>
                                            @endcan
                                            @can('view-associate-company-submenu')
                                                <li class="text-capitalize {{ Route::is('associate_companies.index') ? 'active' : '' }}">
                                                    <a href="{{ route('associate_companies.index') }}"><i style="font-size:20px" class="icon-office"></i> <span class="text-bold">Associate Companies</span></a>
                                                </li>
                                            @endcan
                                            @can('view-country-submenu')
                                                <li class="text-capitalize {{ Route::is('countries.index') ? 'active' : '' }}">
                                                    <a href="{{ route('countries.index') }}"><i style="font-size:20px" class="icon-office"></i> <span class="text-bold">Countries</span></a>
                                                </li>
                                            @endcan
                                            @can('view-sector-submenu')
                                                <li class="text-capitalize {{ Route::is('sectors.index') ? 'active' : '' }}">
                                                    <a href="{{ route('sectors.index') }}"><i style="font-size:20px" class="icon-office"></i> <span class="text-bold">Sectors</span></a>
                                                </li>
                                            @endcan
                                        </ul>
                                    </li>
                                @endcanany
                            @endcan

                            @can('view-event-menu')
                                @canany([
                                    'view-exhibition-event-submenu',
                                    'view-event-program-submenu',
                                    'view-event-space-submenu',
                                    'view-catalogue-setting-submenu',
                                    'view-product-submenu',
                                    'view-exhibitor-report-submenu',
                                    'view-exhibition-product-report-submenu',
                                ])
                                    <li>
                                        <a href="#"><i style="font-size:25px" class="icon-calendar3"></i> <span class="text-bold">Exhibition Events</span></a>
                                        <ul>
                                            @can('view-exhibition-event-submenu')
                                                <li class="text-capitalize {{ Route::is('Exhibition-Events.index') ? 'active' : '' }}">
                                                    <a href="{{ route('Exhibition-Events.index') }}"><i style="font-size:20px" class="icon-calendar3"></i> <span class="text-bold">Exhibition Events</span></a>
                                                </li>
                                            @endcan
                                            @can('view-event-program-submenu')
                                                <li class="text-capitalize {{ Route::is('event_programs.index') ? 'active' : '' }}">
                                                    <a href="{{ route('event_programs.index') }}"><i style="font-size:20px" class="icon-calendar3"></i> <span class="text-bold">Event Programs</span></a>
                                                </li>
                                            @endcan
                                            @can('view-event-space-submenu')
                                                <li class="text-capitalize {{ Route::is('event-spaces.index') ? 'active' : '' }}">
                                                    <a href="{{ route('event-spaces.index') }}"><i style="font-size:20px" class="icon-calendar3"></i> <span class="text-bold">Event Spaces</span></a>
                                                </li>
                                            @endcan
                                            @can('view-catalogue-setting-submenu')
                                                <li class="text-capitalize {{ Route::is('catalogue_settings.index') ? 'active' : '' }}">
                                                    <a href="{{ route('catalogue_settings.index') }}"><i style="font-size:20px" class="icon-calendar3"></i> <span class="text-bold">Catalogue Settings</span></a>
                                                </li>
                                            @endcan
                                            @can('view-product-submenu')
                                                <li class="text-capitalize {{ Route::is('products.index') ? 'active' : '' }}">
                                                    <a href="{{ route('products.index') }}"><i style="font-size:20px" class="icon-calendar3"></i> <span class="text-bold">Products</span></a>
                                                </li>
                                            @endcan
                                            @can('view-exhibitor-report-submenu')
                                                <li class="text-capitalize {{ Route::is('exhibitors.index') ? 'active' : '' }}">
                                                    <a href="{{ route('exhibitors.index') }}"><i style="font-size:20px" class="icon-calendar3"></i> <span class="text-bold">Exhibitor Report</span></a>
                                                </li>
                                            @endcan
                                            @can('view-exhibition-product-report-submenu')
                                                <li class="text-capitalize {{ Route::is('exhibition_products.index') ? 'active' : '' }}">
                                                    <a href="{{ route('exhibition_products.index') }}"><i style="font-size:20px" class="icon-calendar3"></i> <span class="text-bold">Exhibition Products</span></a>
                                                </li>
                                            @endcan
                                        </ul>
                                    </li>
                                @endcanany
                            @endcan

                            @can('view-space-menu')
                                @canany([
                                    'view-booking-submenu',
                                    'view-booking-transfer-submenu',
                                    'view-service-booking-submenu',
                                    'view-pavilion-submenu',
                                    'view-booth-category-submenu',
                                    'view-exhibition-space-category-submenu',
                                    'view-street-submenu',
                                    'view-additional-service-submenu',
                                ])
                                    <li>
                                        <a href="#"><i style="font-size:25px" class="icon-map5"></i> <span class="text-bold">Space Allocation</span></a>
                                        <ul>
                                            @can('view-booking-submenu')
                                                <li class="text-capitalize {{ Route::is('booking.index') ? 'active' : '' }}">
                                                    <a href="{{ route('booking.index') }}"><i style="font-size:20px" class="icon-map5"></i> <span class="text-bold">Booking</span></a>
                                                </li>
                                            @endcan
                                            @can('view-booking-transfer-submenu')
                                                <li class="text-capitalize {{ Route::is('booking_transfer.index') ? 'active' : '' }}">
                                                    <a href="{{ route('booking_transfer.index') }}"><i style="font-size:20px" class="icon-map5"></i> <span class="text-bold">Booking Transfer</span></a>
                                                </li>
                                            @endcan
                                            @can('view-service-booking-submenu')
                                                <li class="text-capitalize {{ Route::is('book-services.index') ? 'active' : '' }}">
                                                    <a href="{{ route('book-services.index') }}"><i style="font-size:20px" class="icon-map5"></i> <span class="text-bold">Book Services</span></a>
                                                </li>
                                            @endcan
                                            @can('view-pavilion-submenu')
                                                <li class="text-capitalize {{ Route::is('pavilions.index') ? 'active' : '' }}">
                                                    <a href="{{ route('pavilions.index') }}"><i style="font-size:20px" class="icon-map5"></i> <span class="text-bold">Pavilions</span></a>
                                                </li>
                                            @endcan
                                            @can('view-booth-category-submenu')
                                                <li class="text-capitalize {{ Route::is('boothCategories.index') ? 'active' : '' }}">
                                                    <a href="{{ route('boothCategories.index') }}"><i style="font-size:20px" class="icon-map5"></i> <span class="text-bold">Booth Categories</span></a>
                                                </li>
                                            @endcan
                                            @can('view-exhibition-space-category-submenu')
                                                <li class="text-capitalize {{ Route::is('spaceCategories.index') ? 'active' : '' }}">
                                                    <a href="{{ route('spaceCategories.index') }}"><i style="font-size:20px" class="icon-map5"></i> <span class="text-bold">Space Categories</span></a>
                                                </li>
                                            @endcan
                                            @can('view-street-submenu')
                                                <li class="text-capitalize {{ Route::is('streets.index') ? 'active' : '' }}">
                                                    <a href="{{ route('streets.index') }}"><i style="font-size:20px" class="icon-map5"></i> <span class="text-bold">Streets</span></a>
                                                </li>
                                            @endcan
                                            @can('view-additional-service-submenu')
                                                <li class="text-capitalize {{ Route::is('additional_services.index') ? 'active' : '' }}">
                                                    <a href="{{ route('additional_services.index') }}"><i style="font-size:20px" class="icon-map5"></i> <span class="text-bold">Additional Services</span></a>
                                                </li>
                                            @endcan
                                        </ul>
                                    </li>
                                @endcanany
                            @endcan

                            @can('view-invoice-menu')
                                @canany([
                                    'view-invoice-submenu',
                                    'view-payment-submenu',
                                    'view-bank-account-submenu',
                                    'view-canceled-invoice-submenu',
                                    'view-invoice-with-balance-submenu',
                                ])
                                    <li>
                                        <a href="#"><i style="font-size:25px" class="icon-calculator"></i> <span class="text-bold">Accounting</span></a>
                                        <ul>
                                            @can('view-invoice-submenu')
                                                <li class="text-capitalize {{ Route::is('adviceNotes.index') ? 'active' : '' }}">
                                                    <a href="{{ route('adviceNotes.index') }}"><i style="font-size:20px" class="icon-calculator"></i> <span class="text-bold">Advice Notes</span></a>
                                                </li>
                                            @endcan
                                            @can('view-payment-submenu')
                                                <li class="text-capitalize {{ Route::is('payments.index') ? 'active' : '' }}">
                                                    <a href="{{ route('payments.index') }}"><i style="font-size:20px" class="icon-calculator"></i> <span class="text-bold">Payments</span></a>
                                                </li>
                                            @endcan
                                            @can('view-bank-account-submenu')
                                                <li class="text-capitalize {{ Route::is('bank_accounts.index') ? 'active' : '' }}">
                                                    <a href="{{ route('bank_accounts.index') }}"><i style="font-size:20px" class="icon-calculator"></i> <span class="text-bold">Bank Accounts</span></a>
                                                </li>
                                            @endcan
                                            @can('view-canceled-invoice-submenu')
                                                <li class="text-capitalize {{ Route::is('canceled_invoices.index') ? 'active' : '' }}">
                                                    <a href="{{ route('canceled_invoices.index') }}"><i style="font-size:20px" class="icon-calculator"></i> <span class="text-bold">Canceled Invoices</span></a>
                                                </li>
                                            @endcan
                                            @can('view-invoice-with-balance-submenu')
                                                <li class="text-capitalize {{ Route::is('invoice_with_balance.index') ? 'active' : '' }}">
                                                    <a href="{{ route('invoice_with_balance.index') }}"><i style="font-size:20px" class="icon-calculator"></i> <span class="text-bold">Invoice With Balance</span></a>
                                                </li>
                                            @endcan
                                        </ul>
                                    </li>
                                @endcanany
                            @endcan

                            @can('view-badge-menu')
                                @canany([
                                    'view-exhibitor-badge-submenu',
                                    'view-badge-group-submenu',
                                    'view-prepare-badge-submenu',
                                    'view-print-badge-submenu',
                                    'view-reuse-badge-submenu',
                                    'view-emergency-badge-submenu',
                                ])
                                    <li>
                                        <a href="#"><i style="font-size:25px" class="icon-vcard"></i> <span class="text-bold">Badges</span></a>
                                        <ul>
                                            @can('view-exhibitor-badge-submenu')
                                                <li class="text-capitalize {{ Route::is('exhibitors_list.index') ? 'active' : '' }}">
                                                    <a href="{{ route('exhibitors_list.index') }}"><i style="font-size:20px" class="icon-vcard"></i> <span class="text-bold">Exhibitor Badges</span></a>
                                                </li>
                                            @endcan
                                            @can('view-badge-group-submenu')
                                                <li class="text-capitalize {{ Route::is('badge_groups.index') ? 'active' : '' }}">
                                                    <a href="{{ route('badge_groups.index') }}"><i style="font-size:20px" class="icon-vcard"></i> <span class="text-bold">Badge Groups</span></a>
                                                </li>
                                            @endcan
                                            @can('view-prepare-badge-submenu')
                                                <li class="text-capitalize {{ Route::is('prepare_badges.index') ? 'active' : '' }}">
                                                    <a href="{{ route('prepare_badges.index') }}"><i style="font-size:20px" class="icon-vcard"></i> <span class="text-bold">Prepare Badges</span></a>
                                                </li>
                                            @endcan
                                            @can('view-print-badge-submenu')
                                                <li class="text-capitalize {{ Route::is('print_badges.index') ? 'active' : '' }}">
                                                    <a href="{{ route('print_badges.index') }}"><i style="font-size:20px" class="icon-vcard"></i> <span class="text-bold">Print Badges</span></a>
                                                </li>
                                            @endcan
                                            @can('view-reuse-badge-submenu')
                                                <li class="text-capitalize {{ Route::is('reuse_badges.index') ? 'active' : '' }}">
                                                    <a href="{{ route('reuse_badges.index') }}"><i style="font-size:20px" class="icon-vcard"></i> <span class="text-bold">Reuse Badges</span></a>
                                                </li>
                                            @endcan
                                            @can('view-emergency-badge-submenu')
                                                <li class="text-capitalize {{ Route::is('emergency_badges.index') ? 'active' : '' }}">
                                                    <a href="{{ route('emergency_badges.index') }}"><i style="font-size:20px" class="icon-vcard"></i> <span class="text-bold">Emergency Badges</span></a>
                                                </li>
                                            @endcan
                                        </ul>
                                    </li>
                                @endcanany
                            @endcan

                            @can('view-sticker-menu')
                                @canany([
                                    'view-sticker-submenu',
                                    'view-print-sticker-submenu',
                                ])
                                    <li>
                                        <a href="#"><i style="font-size:25px" class="icon-car"></i> <span class="text-bold">Vehicle Stickers</span></a>
                                        <ul>
                                            @can('view-sticker-submenu')
                                                <li class="text-capitalize {{ Route::is('stickers.index') ? 'active' : '' }}">
                                                    <a href="{{ route('stickers.index') }}"><i style="font-size:20px" class="icon-car"></i> <span class="text-bold">Stickers</span></a>
                                                </li>
                                            @endcan
                                            @can('view-print-sticker-submenu')
                                                <li class="text-capitalize {{ Route::is('print_stickers.index') ? 'active' : '' }}">
                                                    <a href="{{ route('print_stickers.index') }}"><i style="font-size:20px" class="icon-car"></i> <span class="text-bold">Print Stickers</span></a>
                                                </li>
                                            @endcan
                                        </ul>
                                    </li>
                                @endcanany
                            @endcan

                            @can('view-sponsorship-menu')
                                @canany([
                                    'view-sponsorship-package-submenu',
                                    'view-sponsorship-booking-submenu',
                                    'view-sponsorship-benefit-submenu',
                                    'view-sponsorship-space-submenu',
                                    'view-package-group-submenu',
                                    'view-customer-package-submenu',
                                    'view-recognized-sponsor-submenu',
                                ])
                                    <li>
                                        <a href="#"><i style="font-size:25px" class="icon-trophy2"></i> <span class="text-bold">Sponsorship</span></a>
                                        <ul>
                                            @can('view-sponsorship-package-submenu')
                                                <li class="text-capitalize {{ Route::is('sponsorships.index') ? 'active' : '' }}">
                                                    <a href="{{ route('sponsorships.index') }}"><i style="font-size:20px" class="icon-trophy2"></i> <span class="text-bold">Sponsorships</span></a>
                                                </li>
                                            @endcan
                                            @can('view-sponsorship-booking-submenu')
                                                <li class="text-capitalize {{ Route::is('sponsorship-bookings.index') ? 'active' : '' }}">
                                                    <a href="{{ route('sponsorship-bookings.index') }}"><i style="font-size:20px" class="icon-trophy2"></i> <span class="text-bold">Sponsorship Bookings</span></a>
                                                </li>
                                            @endcan
                                            @can('view-sponsorship-benefit-submenu')
                                                <li class="text-capitalize {{ Route::is('sponsorship_benefits.index') ? 'active' : '' }}">
                                                    <a href="{{ route('sponsorship_benefits.index') }}"><i style="font-size:20px" class="icon-trophy2"></i> <span class="text-bold">Sponsorship Benefits</span></a>
                                                </li>
                                            @endcan
                                            @can('view-sponsorship-space-submenu')
                                                <li class="text-capitalize {{ Route::is('sponsorship_spaces.index') ? 'active' : '' }}">
                                                    <a href="{{ route('sponsorship_spaces.index') }}"><i style="font-size:20px" class="icon-trophy2"></i> <span class="text-bold">Sponsorship Spaces</span></a>
                                                </li>
                                            @endcan
                                            @can('view-package-group-submenu')
                                                <li class="text-capitalize {{ Route::is('package_groups.index') ? 'active' : '' }}">
                                                    <a href="{{ route('package_groups.index') }}"><i style="font-size:20px" class="icon-trophy2"></i> <span class="text-bold">Package Groups</span></a>
                                                </li>
                                            @endcan
                                            @can('view-customer-package-submenu')
                                                <li class="text-capitalize {{ Route::is('customer_packages.index') ? 'active' : '' }}">
                                                    <a href="{{ route('customer_packages.index') }}"><i style="font-size:20px" class="icon-trophy2"></i> <span class="text-bold">Customer Packages</span></a>
                                                </li>
                                            @endcan
                                            @can('view-recognized-sponsor-submenu')
                                                <li class="text-capitalize {{ Route::is('recoginized_sponsors.index') ? 'active' : '' }}">
                                                    <a href="{{ route('recoginized_sponsors.index') }}"><i style="font-size:20px" class="icon-trophy2"></i> <span class="text-bold">Recognized Sponsors</span></a>
                                                </li>
                                            @endcan
                                        </ul>
                                    </li>
                                @endcanany
                            @endcan

                            @can('view-communication-menu')
                                @canany([
                                    'view-bulk-sms-submenu',
                                    'view-customer-group-submenu',
                                    'view-messaging-submenu',
                                    'view-text-advertisement-submenu',
                                ])
                                    <li>
                                        <a href="#"><i style="font-size:25px" class="icon-envelop"></i> <span class="text-bold">Communication</span></a>
                                        <ul>
                                            @can('view-bulk-sms-submenu')
                                                <li class="text-capitalize {{ Route::is('bulk_sms.index') ? 'active' : '' }}">
                                                    <a href="{{ route('bulk_sms.index') }}"><i style="font-size:20px" class="icon-envelop"></i> <span class="text-bold">Bulk Sms</span></a>
                                                </li>
                                            @endcan
                                            @can('view-customer-group-submenu')
                                                <li class="text-capitalize {{ Route::is('customer_groups.index') ? 'active' : '' }}">
                                                    <a href="{{ route('customer_groups.index') }}"><i style="font-size:20px" class="icon-envelop"></i> <span class="text-bold">Customer Groups</span></a>
                                                </li>
                                            @endcan
                                            @can('view-messaging-submenu')
                                                <li class="text-capitalize {{ Route::is('messaging.index') ? 'active' : '' }}">
                                                    <a href="{{ route('messaging.index') }}"><i style="font-size:20px" class="icon-envelop"></i> <span class="text-bold">Messaging</span></a>
                                                </li>
                                            @endcan
                                            @can('view-text-advertisement-submenu')
                                                <li class="text-capitalize {{ Route::is('text_advertisements.index') ? 'active' : '' }}">
                                                    <a href="{{ route('text_advertisements.index') }}"><i style="font-size:20px" class="icon-envelop"></i> <span class="text-bold">Text Advertisements</span></a>
                                                </li>
                                            @endcan
                                        </ul>
                                    </li>
                                @endcanany
                            @endcan

                            @can('view-report-menu')
                                @canany([
                                    'view-invoice-report-submenu',
                                    'view-advice-note-report-submenu',
                                    'view-space-booking-report-submenu',
                                    'view-collection-report-submenu',
                                    'view-pavilion-report-submenu',
                                    'view-ground-visitor-submenu',
                                ])
                                    <li>
                                        <a href="#"><i style="font-size:25px" class="icon-stats-growth"></i> <span class="text-bold">Reports</span></a>
                                        <ul>
                                            @can('view-invoice-report-submenu')
                                                <li class="text-capitalize {{ Route::is('invoice-reports.index') ? 'active' : '' }}">
                                                    <a href="{{ route('invoice-reports.index') }}"><i style="font-size:20px" class="icon-stats-growth"></i> <span class="text-bold">Invoice Reports</span></a>
                                                </li>
                                            @endcan
                                            @can('view-advice-note-report-submenu')
                                                <li class="text-capitalize {{ Route::is('adviceNote-reports.index') ? 'active' : '' }}">
                                                    <a href="{{ route('adviceNote-reports.index') }}"><i style="font-size:20px" class="icon-stats-growth"></i> <span class="text-bold">Advice Note Reports</span></a>
                                                </li>
                                            @endcan
                                            @can('view-space-booking-report-submenu')
                                                <li class="text-capitalize {{ Route::is('space-booking-report.index') ? 'active' : '' }}">
                                                    <a href="{{ route('space-booking-report.index') }}"><i style="font-size:20px" class="icon-stats-growth"></i> <span class="text-bold">Space Booking Report</span></a>
                                                </li>
                                            @endcan
                                            @can('view-collection-report-submenu')
                                                <li class="text-capitalize {{ Route::is('collection_reports.index') ? 'active' : '' }}">
                                                    <a href="{{ route('collection_reports.index') }}"><i style="font-size:20px" class="icon-stats-growth"></i> <span class="text-bold">Collection Reports</span></a>
                                                </li>
                                            @endcan
                                            @can('view-pavilion-report-submenu')
                                                <li class="text-capitalize {{ Route::is('pavilionReports.index') ? 'active' : '' }}">
                                                    <a href="{{ route('pavilionReports.index') }}"><i style="font-size:20px" class="icon-stats-growth"></i> <span class="text-bold">Pavilion Reports</span></a>
                                                </li>
                                            @endcan
                                            @can('view-ground-visitor-submenu')
                                                <li class="text-capitalize {{ Route::is('ground_visitors.index') ? 'active' : '' }}">
                                                    <a href="{{ route('ground_visitors.index') }}"><i style="font-size:20px" class="icon-stats-growth"></i> <span class="text-bold">Ground Visitors</span></a>
                                                </li>
                                            @endcan
                                        </ul>
                                    </li>
                                @endcanany
                            @endcan
                        @endif

                        @if ((int) session('moduleNo', 1) === 2)

                            @can('view-trade-promotion-menu')
                                @canany([
                                    'view-promotion-event-submenu',
                                    'view-event-participant-submenu',
                                ])
                                    <li>
                                        <a href="#"><i style="font-size:25px" class="icon-megaphone"></i> <span class="text-bold">Trade Promotion</span></a>
                                        <ul>
                                            @can('view-promotion-event-submenu')
                                                <li class="text-capitalize {{ Route::is('promotion_events.index') ? 'active' : '' }}">
                                                    <a href="{{ route('promotion_events.index') }}"><i style="font-size:20px" class="icon-megaphone"></i> <span class="text-bold">Promotion Events</span></a>
                                                </li>
                                            @endcan
                                            @can('view-event-participant-submenu')
                                                <li class="text-capitalize {{ Route::is('event_participants.index') ? 'active' : '' }}">
                                                    <a href="{{ route('event_participants.index') }}"><i style="font-size:20px" class="icon-megaphone"></i> <span class="text-bold">Event Participants</span></a>
                                                </li>
                                            @endcan
                                        </ul>
                                    </li>
                                @endcanany
                            @endcan
                        @endif

                        <li class="navigation-header "><span class=" text-muted text-small"></span> <i class="icon-menu" title="Main pages" ></i>
                    </ul>
                </div>
            </div>
            <!-- /main navigation -->
        </div>
    </div>
    <!-- /main sidebar -->
    @endauth
