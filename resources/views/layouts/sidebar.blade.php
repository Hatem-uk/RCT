<!-- Main Sidebar Container -->
<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="{{ url('/') }}" class="brand-link">
        <img src="https://vemto.app/favicon.png" alt="شعار Vemto" class="brand-image bg-white img-circle">
        <span class="brand-text font-weight-light">rct2</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">

        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column nav-child-indent" data-widget="treeview" role="menu">

                @auth
                <li class="nav-item">
                    <a href="{{ route('home') }}" class="nav-link">
                        <i class="nav-icon icon ion-md-pulse"></i>
                        <p>
                            لوحة التحكم
                        </p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="nav-icon icon ion-md-apps"></i>
                        <p>
                            التطبيقات
                            <i class="nav-icon right icon ion-md-arrow-round-back"></i>
                        </p>
                    </a>

                    <ul class="nav nav-treeview">
                             <li class="nav-item">
                                <a href="{{ route('users.index') }}" class="nav-link">
                                    <i class="nav-icon icon ion-md-radio-button-off"></i>
                                    <p>المستخدمون</p>
                                </a>
                            </li>
                             <li class="nav-item">
                                <a href="{{ route('all-terms.index') }}" class="nav-link">
                                    <i class="nav-icon icon ion-md-radio-button-off"></i>
                                    <p>جميع الشروط</p>
                                </a>
                            </li>
                             <li class="nav-item">
                                <a href="{{ route('sketches.index') }}" class="nav-link">
                                    <i class="nav-icon icon ion-md-radio-button-off"></i>
                                    <p>التصاميم الأولية</p>
                                </a>
                            </li>
                             <li class="nav-item">
                                <a href="{{ route('receipts.index') }}" class="nav-link">
                                    <i class="nav-icon icon ion-md-radio-button-off"></i>
                                    <p>الإيصالات</p>
                                </a>
                            </li>
                             <li class="nav-item">
                                <a href="{{ route('preferables.index') }}" class="nav-link">
                                    <i class="nav-icon icon ion-md-radio-button-off"></i>
                                    <p>التفضيلات</p>
                                </a>
                            </li>
                             <li class="nav-item">
                                <a href="{{ route('orders.index') }}" class="nav-link">
                                    <i class="nav-icon icon ion-md-radio-button-off"></i>
                                    <p>الطلبات</p>
                                </a>
                            </li>
                             <li class="nav-item">
                                <a href="{{ route('notifications.index') }}" class="nav-link">
                                    <i class="nav-icon icon ion-md-radio-button-off"></i>
                                    <p>الإشعارات</p>
                                </a>
                            </li>
                             <li class="nav-item">
                                <a href="{{ route('designs.index') }}" class="nav-link">
                                    <i class="nav-icon icon ion-md-radio-button-off"></i>
                                    <p>التصاميم</p>
                                </a>
                            </li>
                             <li class="nav-item">
                                <a href="{{ route('conditions.index') }}" class="nav-link">
                                    <i class="nav-icon icon ion-md-radio-button-off"></i>
                                    <p>الشروط</p>
                                </a>
                            </li>
                             <li class="nav-item">
                                <a href="{{ route('complexes.index') }}" class="nav-link">
                                    <i class="nav-icon icon ion-md-radio-button-off"></i>
                                    <p>المجمعات</p>
                                </a>
                            </li>
                             <li class="nav-item">
                                <a href="{{ route('clients.index') }}" class="nav-link">
                                    <i class="nav-icon icon ion-md-radio-button-off"></i>
                                    <p>العملاء</p>
                                </a>
                            </li>
                             <li class="nav-item">
                                <a href="{{ route('buildtypes.index') }}" class="nav-link">
                                    <i class="nav-icon icon ion-md-radio-button-off"></i>
                                    <p>أنواع البناء</p>
                                </a>
                            </li>
                             <li class="nav-item">
                                <a href="{{ route('all-app-data.index') }}" class="nav-link">
                                    <i class="nav-icon icon ion-md-radio-button-off"></i>
                                    <p>All App Data</p>
                                </a>
                            </li>
                             <li class="nav-item">
                                <a href="{{ route('areaspaces.index') }}" class="nav-link">
                                    <i class="nav-icon icon ion-md-radio-button-off"></i>
                                    <p>مساحات المناطق</p>
                                </a>
                            </li>
                             <li class="nav-item">
                                <a href="{{ route('builds.index') }}" class="nav-link">
                                    <i class="nav-icon icon ion-md-radio-button-off"></i>
                                    <p>المباني</p>
                                </a>
                            </li>
                              <li class="nav-item">
                                <a href="{{ route('floors.index') }}" class="nav-link">
                                    <i class="nav-icon icon ion-md-radio-button-off"></i>
                                    <p>الأدوار</p>
                                </a>
                            </li>
                     </ul>
                </li>

                @if (Auth::user()->can('view-any', Spatie\Permission\Models\Role::class) ||
                    Auth::user()->can('view-any', Spatie\Permission\Models\Permission::class))
                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="nav-icon icon ion-md-key"></i>
                        <p>
                            إدارة الصلاحيات
                            <i class="nav-icon right icon ion-md-arrow-round-back"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                         <li class="nav-item">
                            <a href="{{ route('roles.index') }}" class="nav-link">
                                <i class="nav-icon icon ion-md-radio-button-off"></i>
                                <p>الأدوار</p>
                            </a>
                        </li>

                         <li class="nav-item">
                            <a href="{{ route('permissions.index') }}" class="nav-link">
                                <i class="nav-icon icon ion-md-radio-button-off"></i>
                                <p>الصلاحيات</p>
                            </a>
                        </li>
                     </ul>
                </li>
                @endif
                @endauth

                <li class="nav-item">
                    <a href="https://adminlte.io/docs/3.1//index.html" target="_blank" class="nav-link">
                        <i class="nav-icon icon ion-md-help-circle-outline"></i>
                        <p>الدليل</p>
                    </a>
                </li>

                @auth
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="nav-icon icon ion-md-exit"></i>
                        <p>{{ __('تسجيل الخروج') }}</p>
                    </a>

                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                        @csrf
                    </form>
                </li>
                @endauth
            </ul>
        </nav>
        <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
</aside>
