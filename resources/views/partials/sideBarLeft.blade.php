<!-- Left Sidebar Menu -->
<div class="fixed-sidebar-left">
	<ul class="nav navbar-nav side-nav nicescroll-bar">

		<!-- User Profile -->
		<li>
			<div class="user-profile text-center">
				<img src="{{(Auth::user()->profile_pic)?url(Storage::url(Auth::user()->profile_pic)):asset('img/profile.jpg')}}" alt="user_auth" class="user-auth-img img-circle"/>
				<div class="dropdown mt-5">
					<a href="#" class="dropdown-toggle pr-0 bg-transparent" data-toggle="dropdown">{{ Auth::user()->name }} <span class="caret"></span></a>
					<ul class="dropdown-menu user-auth-dropdown" data-dropdown-in="flipInX" data-dropdown-out="flipOutX">
						{{--<li>
							<a href="profile.html"><i class="zmdi zmdi-account"></i><span>Profile</span></a>
						</li>
						<li>
							<a href="#"><i class="zmdi zmdi-card"></i><span>my balance</span></a>
						</li>
						<li>
							<a href="inbox.html"><i class="zmdi zmdi-email"></i><span>Inbox</span></a>
						</li>
						<li>
							<a href="#"><i class="zmdi zmdi-settings"></i><span>Settings</span></a>
						</li>
						<li class="divider"></li>
						<li class="sub-menu show-on-hover">
							<a href="#" class="dropdown-toggle pr-0 level-2-drp"><i class="zmdi zmdi-check text-success"></i> available</a>
							<ul class="dropdown-menu open-left-side">
								<li>
									<a href="#"><i class="zmdi zmdi-check text-success"></i><span>available</span></a>
								</li>
								<li>
									<a href="#"><i class="zmdi zmdi-circle-o text-warning"></i><span>busy</span></a>
								</li>
								<li>
									<a href="#"><i class="zmdi zmdi-minus-circle-outline text-danger"></i><span>offline</span></a>
								</li>
							</ul>
						</li>
						<li class="divider"></li>--}}
                        <li>
                            <a href="{{url('management/profile')}}"><i class="zmdi zmdi-account"></i><span>Profile</span></a>
                        </li>
                        <li class="divider">
						<li>
							<a href="{{ route('logout') }}" onclick="event.preventDefault();document.getElementById('logout-form').submit();"><i class="zmdi zmdi-power"></i><span>{{ __('Logout') }}</span></a>
						</li>
					</ul>
				</div>
			</div>
		</li>
        <li>
            <a href="{{url('/')}}" data-toggle="collapse" data-target="#dashboard_dr"><div class="pull-left"><i class="fa fa-home mr-20"></i><span class="right-nav-text">Home</span></div><div class="clearfix"></div></a>
        </li>
        <li><hr class="light-grey-hr mb-10"/></li>
        <li class="navigation-header">
            <span>System Modules</span>
            <i class="zmdi zmdi-more"></i>
        </li>
        @foreach($modules_items as $modules_item)
            {{--<li>
                <a href="{{url('/'.strtolower($modules_item->module_name))}}" data-toggle="collapse" data-target="#dashboard_dr"><div class="pull-left"><i class="fa {{$modules_item->module_icon_class}} mr-20"></i><span class="right-nav-text">{{$modules_item->module_name}}</span></div><div class="pull-right"><i class="zmdi zmdi-caret-down"></i></div><div class="clearfix"></div></a>
            </li>
--}}
            <li>
                <a href="javascript:void(0);" data-toggle="collapse" data-target="#dashboard_{{$modules_item->module_name}}" @if(strtolower(request()->segment(1)) == strtolower($modules_item->module_name)) class="active" aria-expanded="true" @endif><div class="pull-left"><i class="fa {{$modules_item->module_icon_class}} mr-20"></i><span class="right-nav-text">@lang($modules_item->module_name){{--{{$modules_item->module_name}}--}}</span></div><div class="pull-right"><i class="zmdi zmdi-caret-down"></i></div><div class="clearfix"></div></a>
                <ul id="dashboard_{{$modules_item->module_name}}" class="collapse collapse-level-1 @if(strtolower(request()->segment(1)) == strtolower($modules_item->module_name)) {{'in'}} @endif" @if(strtolower(request()->segment(1)) == strtolower($modules_item->module_name)) aria-expanded="true" @endif>
                    <li>
                        <a href="{{url('/'.strtolower($modules_item->module_name))}}">@lang('Home'){{--{{$modules_item->module_name}} Home--}}</a>
                    </li>
                    @foreach($modules_item->units as $unit)
                        @if(count($unit->pages()->whereHas('sections.groups',function($query){
                            $query->whereIn('group_id',Auth::user()->groupsIds());
                        })->get()))
                            @if(count($unit->pages) == 1)
                                @if(count($unit->pages->first()->sections()->whereHas('groups',function($query){
                                    $query->whereIn('group_id',Auth::user()->groupsIds());
                                })->get()) && ! empty($unit->pages->first()->page_url))
                                    <li>
                                        <a href="{{(empty($unit->pages->first()->page_url))?'#':url($unit->pages->first()->page_url)}}">@lang($unit->pages->first()->page_name){{--{{$unit->pages->first()->page_name}}--}}</a>
                                    </li>
                                @endif
                            @elseif(count($unit->pages) > 1)
                                <li>
                                    <a href="javascript:void(0);" data-toggle="collapse" data-target="#unit_{{$unit->id}}_ul">@lang($unit->unit_name){{--{{$unit->unit_name}}--}}<div class="pull-right"><i class="zmdi zmdi-caret-down"></i></div><div class="clearfix"></div></a>
                                    <ul id="unit_{{$unit->id}}_ul" class="collapse collapse-level-2">
                                        @foreach($unit->pages as $page)
                                            @if(count($page->sections()->whereHas('groups',function($query){
                                                $query->whereIn('group_id',Auth::user()->groupsIds());
                                            })->get()) && !empty($page->page_url))
                                            <li>
                                                <a href="{{(empty($page->page_url))?'#':url($page->page_url)}}">@lang($page->page_name){{--{{$page->page_name}}--}}</a>
                                            </li>
                                            @endif
                                        @endforeach
                                    </ul>
                                </li>
                            @endif
                        @endif
                    @endforeach
                </ul>
            </li>
            @endforeach

        {{--<li>
            <a href="javascript:void(0);" data-toggle="collapse" data-target="#dashboard_vms"><div class="pull-left"><i class="fa fa-car mr-20"></i><span class="right-nav-text">إدارة المركبات</span></div><div class="pull-right"><i class="zmdi zmdi-caret-down"></i></div><div class="clearfix"></div></a>
            <ul id="dashboard_vms" class="collapse collapse-level-1">
                <li>
                    <a href="{{url('/vms')}}">الرئيسية</a>
                </li>
                @if(Auth::user()->id != 5)
                <li>
                    <a href="javascript:void(0);" data-toggle="collapse" data-target="#vehicles_data_requirements">مدخلات المركبات<div class="pull-right"><i class="zmdi zmdi-caret-down"></i></div><div class="clearfix"></div></a>
                    <ul id="vehicles_data_requirements" class="collapse collapse-level-2">
                        <li>
                            <a href="/vms/VehicleClassifications">تصنيفات المركبات</a>
                        </li>
                        <li>
                            <a href="/vms/VehicleTypes">انواع المركبات</a>
                        </li>
                        <li>
                            <a href="/vms/VehicleTrademarks">العلامات التجارية</a>
                        </li>
                        <li>
                            <a href="/vms/VehicleModels">طرازات المركبات</a>
                        </li>
                        <li>
                            <a href="/vms/VehicleColors">ألوان المركبات</a>
                        </li>
                        <li>
                            <a href="/vms/VehicleServiceLocations">أماكن الخدمة</a>
                        </li>
                        <li>
                            <a href="/vms/VehicleStatuses">حالات المركبات</a>
                        </li>
                        <li>
                            <a href="/vms/VehicleInsuranceTypes">أنواع التأمين</a>
                        </li>
                        <li>
                            <a href="/vms/VehicleInsuranceCompanies">شركات التأمين</a>
                        </li>
                        <li>
                            <a href="/vms/VehicleInsurancePolicies">بوليصات التأمين</a>
                        </li>
                        <li>
                            <a href="/vms/VehicleOwners">مالكى المركبات</a>
                        </li>
                        <li>
                            <a href="/vms/VehicleOwnershipStatuses">حالات الملكية</a>
                        </li>
                        <li>
                            <a href="/vms/VehicleDrivers">سائقى المركبات</a>
                        </li>
                        <li>
                            <a href="/vms/VehicleAttachmentTypes">أنواع المرفقات</a>
                        </li>
                        <li>
                            <a href="/vms/VehicleAccessoryTypes">أنواع الملحقات</a>
                        </li>
                        <li>
                            <a href="/vms/VehicleKeyTypes">أنواع المفاتيح</a>
                        </li>
                    </ul>
                </li>
                @endif
                <li>
                    <a href="/vms/Vehicles">بيانات المركبات</a>
                </li>
                <li>
                    <a href="/vms/EditVehicles">تعديل بيانات المركبات</a>
                </li>
                <li>
                    <a href="/vms/Authorizations">تفاويض المركبات</a>
                </li>
                <li>
                    <a href="/vms/PurchaseRequests">طلبات الشراء</a>
                </li>
                <li>
                    <a href="/vms/PurchaseInvoices">فواتير المشتريات</a>
                </li>
                <li>
                    <a href="javascript:void(0);" data-toggle="collapse" data-target="#vehicles_workshop_store">مستودع الورشة<div class="pull-right"><i class="zmdi zmdi-caret-down"></i></div><div class="clearfix"></div></a>
                    <ul id="vehicles_workshop_store" class="collapse collapse-level-2">
                        <li>
                            <a href="/vms/StoreItemClassifications">تصنيفات المواد</a>
                        </li>
                        <li>
                            <a href="/vms/StoreItemTypes">أنواع المواد</a>
                        </li>
                        <li>
                            <a href="/vms/StoreItemUnits">وحدات المواد</a>
                        </li>
                        <li>
                            <a href="/vms/StoreItemTrademarks">العلامات التجارية</a>
                        </li>
                        <li>
                            <a href="/vms/StorePurchaseRequesters">جهات الشراء</a>
                        </li>
                        <li>
                            <a href="/vms/StoreSuppliers">الموردين</a>
                        </li>
                        <li>
                            <a href="/vms/StoreItems">أصناف المواد</a>
                        </li>
                        <li>
                            <a href="/vms/StoreItemEntries">إدخالات المستودع</a>
                        </li>
                        <li>
                            <a href="/vms/StoreItemQuantities">مستوى المخزون</a>
                        </li>
                        <li>
                            <a href="/vms/StoreItemIssues">إخراجات المستودع</a>
                        </li>
                    </ul>
                </li>
                <li>
                    <a href="javascript:void(0);" data-toggle="collapse" data-target="#traffic_violations">صيانة المركبات<div class="pull-right"><i class="zmdi zmdi-caret-down"></i></div><div class="clearfix"></div></a>
                    <ul id="traffic_violations" class="collapse collapse-level-2">
                        <li>
                            <a href="/vms/ExternalMaintenance">الصيانة الخارجية</a>
                        </li>
                    </ul>
                </li>
                <li>
                    <a href="javascript:void(0);" data-toggle="collapse" data-target="#traffic_violations">المخالفات المرورية<div class="pull-right"><i class="zmdi zmdi-caret-down"></i></div><div class="clearfix"></div></a>
                    <ul id="traffic_violations" class="collapse collapse-level-2">
                        <li>
                            <a href="/vms/TrafficViolationTypes">أنواع المخالفات المرورية</a>
                        </li>
                        <li>
                            <a href="/vms/TrafficViolations">مخالفات المركبات</a>
                        </li>
                    </ul>
                </li>
                <li>
                    <a href="javascript:void(0);" data-toggle="collapse" data-target="#vehicles_reports">تقارير المركبات<div class="pull-right"><i class="zmdi zmdi-caret-down"></i></div><div class="clearfix"></div></a>
                    <ul id="vehicles_reports" class="collapse collapse-level-2">
                        <li>
                            <a href="/vms/VehiclesReport">تقرير بيانات المركبات</a>
                        </li>
                    </ul>
                </li>
            </ul>
        </li>--}}
		@yield('customLeftMenu')
		{{--<!-- /User Profile -->
		<li class="navigation-header">
			<span>Main</span>
			<i class="zmdi zmdi-more"></i>
		</li>
		<li>
			<a href="javascript:void(0);" data-toggle="collapse" data-target="#dashboard_dr"><div class="pull-left"><i class="zmdi zmdi-landscape mr-20"></i><span class="right-nav-text">Dashboard</span></div><div class="pull-right"><i class="zmdi zmdi-caret-down"></i></div><div class="clearfix"></div></a>
			<ul id="dashboard_dr" class="collapse collapse-level-1">
				<li>
					<a href="index.html">Analytical</a>
				</li>
				<li>
					<a href="index2.html">Demographic</a>
				</li>
				<li>
					<a href="index3.html">Project</a>
				</li>
				<li>
					<a href="index4.html">Hospital</a>
				</li>
				<li>
					<a href="index5.html">HRM</a>
				</li>
				<li>
					<a href="index6.html">Real Estate</a>
				</li>
				<li>
					<a href="profile.html">profile</a>
				</li>
			</ul>
		</li>
		<li>
			<a href="javascript:void(0);" data-toggle="collapse" data-target="#ecom_dr"><div class="pull-left"><i class="zmdi zmdi-shopping-basket mr-20"></i><span class="right-nav-text">E-Commerce</span></div><div class="pull-right"><span class="label label-success">7</span></div><div class="clearfix"></div></a>
			<ul id="ecom_dr" class="collapse collapse-level-1">
				<li>
					<a href="e-commerce.html">Dashboard</a>
				</li>
				<li>
					<a href="product.html">Products</a>
				</li>
				<li>
					<a href="product-detail.html">Product Detail</a>
				</li>
				<li>
					<a href="add-products.html">Add Product</a>
				</li>
				<li>
					<a href="product-orders.html">Orders</a>
				</li>
				<li>
					<a href="product-cart.html">Cart</a>
				</li>
				<li>
					<a href="product-checkout.html">Checkout</a>
				</li>
			</ul>
		</li>
		<li>
			<a href="javascript:void(0);" data-toggle="collapse" data-target="#app_dr"><div class="pull-left"><i class="zmdi zmdi-apps mr-20"></i><span class="right-nav-text">Apps </span></div><div class="pull-right"><i class="zmdi zmdi-caret-down"></i></div><div class="clearfix"></div></a>
			<ul id="app_dr" class="collapse collapse-level-1">
				<li>
					<a href="chats.html">chats</a>
				</li>
				<li>
					<a href="calendar.html">calendar</a>
				</li>
				<li>
					<a href="weather.html">weather</a>
				</li>
				<li>
					<a href="javascript:void(0);" data-toggle="collapse" data-target="#email_dr">Email<div class="pull-right"><i class="zmdi zmdi-caret-down"></i></div><div class="clearfix"></div></a>
					<ul id="email_dr" class="collapse collapse-level-2">
						<li>
							<a href="inbox.html">inbox</a>
						</li>
						<li>
							<a href="inbox-detail.html">detail email</a>
						</li>
					</ul>
				</li>
				<li>
					<a href="javascript:void(0);" data-toggle="collapse" data-target="#contact_dr">Contacts<div class="pull-right"><i class="zmdi zmdi-caret-down"></i></div><div class="clearfix"></div></a>
					<ul id="contact_dr" class="collapse collapse-level-2">
						<li>
							<a href="contact-list.html">list</a>
						</li>
						<li>
							<a href="contact-card.html">cards</a>
						</li>
					</ul>
				</li>
				<li>
					<a href="file-manager.html">File Manager</a>
				</li>
				<li>
					<a href="todo-tasklist.html">To Do/Tasklist</a>
				</li>
			</ul>
		</li>
		<li>
			<a href="widgets.html"><div class="pull-left"><i class="zmdi zmdi-flag mr-20"></i><span class="right-nav-text">widgets</span></div><div class="pull-right"><span class="label label-warning">8</span></div><div class="clearfix"></div></a>
		</li>
		<li><hr class="light-grey-hr mb-10"/></li>
		<li class="navigation-header">
			<span>component</span>
			<i class="zmdi zmdi-more"></i>
		</li>
		<li>
			<a href="javascript:void(0);" data-toggle="collapse" data-target="#ui_dr"><div class="pull-left"><i class="zmdi zmdi-smartphone-setup mr-20"></i><span class="right-nav-text">UI Elements</span></div><div class="pull-right"><i class="zmdi zmdi-caret-down"></i></div><div class="clearfix"></div></a>
			<ul id="ui_dr" class="collapse collapse-level-1 two-col-list">
				<li>
					<a href="panels-wells.html">Panels & Wells</a>
				</li>
				<li>
					<a href="modals.html">Modals</a>
				</li>
				<li>
					<a href="sweetalert.html">Sweet Alerts</a>
				</li>
				<li>
					<a href="notifications.html">notifications</a>
				</li>
				<li>
					<a href="typography.html">Typography</a>
				</li>
				<li>
					<a href="buttons.html">Buttons</a>
				</li>
				<li>
					<a href="accordion-toggle.html">Accordion / Toggles</a>
				</li>
				<li>
					<a href="tabs.html">Tabs</a>
				</li>
				<li>
					<a href="progressbars.html">Progress bars</a>
				</li>
				<li>
					<a href="skills-counter.html">Skills & Counters</a>
				</li>
				<li>
					<a href="pricing.html">Pricing Tables</a>
				</li>
				<li>
					<a href="nestable.html">Nestables</a>
				</li>
				<li>
					<a href="dorpdown.html">Dropdowns</a>
				</li>
				<li>
					<a href="bootstrap-treeview.html">Tree View</a>
				</li>
				<li>
					<a href="carousel.html">Carousel</a>
				</li>
				<li>
					<a href="range-slider.html">Range Slider</a>
				</li>
				<li>
					<a href="grid-styles.html">Grid</a>
				</li>
				<li>
					<a href="bootstrap-ui.html">Bootstrap UI</a>
				</li>
			</ul>
		</li>
		<li>
			<a href="javascript:void(0);" data-toggle="collapse" data-target="#form_dr"><div class="pull-left"><i class="zmdi zmdi-edit mr-20"></i><span class="right-nav-text">Forms</span></div><div class="pull-right"><i class="zmdi zmdi-caret-down"></i></div><div class="clearfix"></div></a>
			<ul id="form_dr" class="collapse collapse-level-1 two-col-list">
				<li>
					<a href="form-element.html">Basic Forms</a>
				</li>
				<li>
					<a href="form-layout.html">form Layout</a>
				</li>
				<li>
					<a href="form-advanced.html">Form Advanced</a>
				</li>
				<li>
					<a href="form-mask.html">Form Mask</a>
				</li>
				<li>
					<a href="form-picker.html">Form Picker</a>
				</li>
				<li>
					<a href="form-validation.html">form Validation</a>
				</li>
				<li>
					<a href="form-wizard.html">Form Wizard</a>
				</li>
				<li>
					<a href="form-x-editable.html">X-Editable</a>
				</li>
				<li>
					<a href="cropperjs.html">Cropperjs</a>
				</li>
				<li>
					<a href="form-file-upload.html">File Upload</a>
				</li>
				<li>
					<a href="dropzone.html">Dropzone</a>
				</li>
				<li>
					<a href="bootstrap-wysihtml5.html">Bootstrap Wysihtml5</a>
				</li>
				<li>
					<a href="tinymce-wysihtml5.html">Tinymce Wysihtml5</a>
				</li>
				<li>
					<a href="summernote-wysihtml5.html">summernote</a>
				</li>
				<li>
					<a href="typeahead-js.html">typeahead</a>
				</li>
			</ul>
		</li>
		<li>
			<a href="javascript:void(0);" data-toggle="collapse" data-target="#chart_dr"><div class="pull-left"><i class="zmdi zmdi-chart-donut mr-20"></i><span class="right-nav-text">Charts </span></div><div class="pull-right"><i class="zmdi zmdi-caret-down"></i></div><div class="clearfix"></div></a>
			<ul id="chart_dr" class="collapse collapse-level-1 two-col-list">
				<li>
					<a href="flot-chart.html">Flot Chart</a>
				</li>
				<li>
					<a href="echart.html">Echart Chart</a>
				</li>
				<li>
					<a href="morris-chart.html">Morris Chart</a>
				</li>
				<li>
					<a href="chart.js.html">chartjs</a>
				</li>
				<li>
					<a href="chartist.html">chartist</a>
				</li>
				<li>
					<a href="easy-pie-chart.html">Easy Pie Chart</a>
				</li>
				<li>
					<a href="sparkline.html">Sparkline</a>
				</li>
				<li>
					<a href="peity-chart.html">Peity Chart</a>
				</li>
			</ul>
		</li>
		<li>
			<a href="javascript:void(0);" data-toggle="collapse" data-target="#table_dr"><div class="pull-left"><i class="zmdi zmdi-format-size mr-20"></i><span class="right-nav-text">Tables</span></div><div class="pull-right"><i class="zmdi zmdi-caret-down"></i></div><div class="clearfix"></div></a>
			<ul id="table_dr" class="collapse collapse-level-1 two-col-list">
				<li>
					<a href="basic-table.html">Basic Table</a>
				</li>
				<li>
					<a href="bootstrap-table.html">Bootstrap Table</a>
				</li>
				<li>
					<a href="data-table.html">Data Table</a>
				</li>
				<li>
					<a href="export-table.html">Export Table</a>
				</li>
				<li>
					<a href="responsive-data-table.html">RSPV DataTable</a>
				</li>
				<li>
					<a href="responsive-table.html">Responsive Table</a>
				</li>
				<li>
					<a href="editable-table.html">Editable Table</a>
				</li>
				<li>
					<a href="foo-table.html">Foo Table</a>
				</li>
				<li>
					<a href="jsgrid-table.html">Jsgrid Table</a>
				</li>
			</ul>
		</li>
		<li>
			<a href="javascript:void(0);" data-toggle="collapse" data-target="#icon_dr"><div class="pull-left"><i class="zmdi zmdi-iridescent mr-20"></i><span class="right-nav-text">Icons</span></div><div class="pull-right"><i class="zmdi zmdi-caret-down"></i></div><div class="clearfix"></div></a>
			<ul id="icon_dr" class="collapse collapse-level-1">
				<li>
					<a href="fontawesome.html">Fontawesome</a>
				</li>
				<li>
					<a href="themify.html">Themify</a>
				</li>
				<li>
					<a href="linea-icon.html">Linea</a>
				</li>
				<li>
					<a href="simple-line-icons.html">Simple Line</a>
				</li>
				<li>
					<a href="pe-icon-7.html">Pe-icon-7</a>
				</li>
				<li>
					<a href="glyphicons.html">Glyphicons</a>
				</li>
			</ul>
		</li>
		<li>
			<a href="javascript:void(0);" data-toggle="collapse" data-target="#maps_dr"><div class="pull-left"><i class="zmdi zmdi-map mr-20"></i><span class="right-nav-text">maps</span></div><div class="pull-right"><i class="zmdi zmdi-caret-down"></i></div><div class="clearfix"></div></a>
			<ul id="maps_dr" class="collapse collapse-level-1">
				<li>
					<a href="vector-map.html">Vector Map</a>
				</li>
				<li>
					<a href="google-map.html">Google Map</a>
				</li>
			</ul>
		</li>
		<li><hr class="light-grey-hr mb-10"/></li>
		<li class="navigation-header">
			<span>featured</span>
			<i class="zmdi zmdi-more"></i>
		</li>
		<li>
			<a class="active" href="javascript:void(0);" data-toggle="collapse" data-target="#pages_dr"><div class="pull-left"><i class="zmdi zmdi-google-pages mr-20"></i><span class="right-nav-text">Special Pages</span></div><div class="pull-right"><i class="zmdi zmdi-caret-down"></i></div><div class="clearfix"></div></a>
			<ul id="pages_dr" class="collapse collapse-level-1 two-col-list">
				<li>
					<a class="active-page" href="blank.html">Blank Page</a>
				</li>
				<li>
					<a href="javascript:void(0);" data-toggle="collapse" data-target="#auth_dr">Auth pages<div class="pull-right"><i class="zmdi zmdi-caret-down"></i></div><div class="clearfix"></div></a>
					<ul id="auth_dr" class="collapse collapse-level-2">
						<li>
							<a href="login.html">Login</a>
						</li>
						<li>
							<a href="signup.html">Register</a>
						</li>
						<li>
							<a href="forgot-password.html">Recover Password</a>
						</li>
						<li>
							<a href="reset-password.html">reset Password</a>
						</li>
						<li>
							<a href="locked.html">Lock Screen</a>
						</li>
					</ul>
				</li>
				<li>
					<a href="javascript:void(0);" data-toggle="collapse" data-target="#invoice_dr">Invoice<div class="pull-right"><i class="zmdi zmdi-caret-down"></i></div><div class="clearfix"></div></a>
					<ul id="invoice_dr" class="collapse collapse-level-2">
						<li>
							<a href="invoice.html">Invoice</a>
						</li>
						<li>
							<a href="invoice-archive.html">Invoice Archive</a>
						</li>
					</ul>
				</li>
				<li>
					<a href="javascript:void(0);" data-toggle="collapse" data-target="#error_dr">error pages<div class="pull-right"><i class="zmdi zmdi-caret-down"></i></div><div class="clearfix"></div></a>
					<ul id="error_dr" class="collapse collapse-level-2">
						<li>
							<a href="404.html">Error 404</a>
						</li>
						<li>
							<a href="500.html">Error 500</a>
						</li>
					</ul>
				</li>
				<li>
					<a href="gallery.html">Gallery</a>
				</li>
				<li>
					<a href="timeline.html">Timeline</a>
				</li>
				<li>
					<a href="faq.html">FAQ</a>
				</li>
			</ul>
		</li>
		<li>
			<a href="documentation.html"><div class="pull-left"><i class="zmdi zmdi-book mr-20"></i><span class="right-nav-text">documentation</span></div><div class="clearfix"></div></a>
		</li>
		<li>
			<a href="javascript:void(0);" data-toggle="collapse" data-target="#dropdown_dr_lv1"><div class="pull-left"><i class="zmdi zmdi-filter-list mr-20"></i><span class="right-nav-text">multilevel</span></div><div class="pull-right"><i class="zmdi zmdi-caret-down"></i></div><div class="clearfix"></div></a>
			<ul id="dropdown_dr_lv1" class="collapse collapse-level-1">
				<li>
					<a href="#">Item level 1</a>
				</li>
				<li>
					<a href="javascript:void(0);" data-toggle="collapse" data-target="#dropdown_dr_lv2">Dropdown level 2<div class="pull-right"><i class="zmdi zmdi-caret-down"></i></div><div class="clearfix"></div></a>
					<ul id="dropdown_dr_lv2" class="collapse collapse-level-2">
						<li>
							<a href="#">Item level 2</a>
						</li>
						<li>
							<a href="#">Item level 2</a>
						</li>
					</ul>
				</li>
			</ul>
		</li>--}}
	</ul>
</div>
<!-- /Left Sidebar Menu -->
