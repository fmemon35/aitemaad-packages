<div class="sidebar bg--dark">
    <button class="res-sidebar-close-btn"><i class="la la-times"></i></button>

    <div class="sidebar__inner">
        <div class="sidebar__logo">
            <a href="#" class="sidebar__main-logo">
                <img src="{{ asset('sg_logo.png') }}" alt="image">
            </a>
        </div>

        <div class="sidebar__menu-wrapper" id="sidebar__menuWrapper">

            <ul class="sidebar__menu">

                <!-- Dashboard -->
                <li class="sidebar-menu-item">
                    <a href="{{ url ('/') }}" class="nav-link">
                        <i class="menu-icon la la-home"></i>
                        <span class="menu-title">Dashboard</span>
                    </a>
                </li>

                <!-- Customers -->
                <li class="sidebar-menu-item sidebar-dropdown">
                    <a href="javascript:void(0)">
                        <i class="menu-icon fas fa-users"></i>
                        <span class="menu-title">Customers</span>
                    </a>
                    <div class="sidebar-submenu">
                        <ul>
                            <li class="sidebar-menu-item">
                                <a class="nav-link" href="{{ route('customer') }}">
                                    <i class="menu-icon las la-dot-circle"></i> All Customers
                                </a>
                            </li>

                            <li class="sidebar-menu-item">
                                <a class="nav-link" href="{{ route('customer-ledger') }}">
                                    <i class="menu-icon las la-dot-circle"></i> Customer Ledger
                                </a>
                            </li>

                            <li class="sidebar-menu-item">
                                <a class="nav-link" href="{{ route('customer-recovery') }}">
                                    <i class="menu-icon las la-dot-circle"></i> Recoveries
                                </a>
                            </li>

                            <li class="sidebar-menu-item">
                                <a class="nav-link" href="{{ route('customer.receivable.report') }}">
                                    <i class="menu-icon las la-dot-circle"></i> Monthly Receivable Report
                                </a>
                            </li>

                            <li class="sidebar-menu-item">
                                <a class="nav-link" href="{{ route('customers.current.balance.report') }}">
                                    <i class="menu-icon las la-dot-circle"></i> Current Balance Report
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>

                <!-- Products -->
                <li class="sidebar-menu-item sidebar-dropdown">
                    <a href="javascript:void(0)">
                        <i class="menu-icon fas fa-box"></i>
                        <span class="menu-title">Products</span>
                    </a>
                    <div class="sidebar-submenu">
                        <ul>
                            <li class="sidebar-menu-item">
                                <a class="nav-link" href="{{ route('category') }}">
                                    <i class="menu-icon las la-dot-circle"></i> Product List
                                </a>
                            </li>
                            <li class="sidebar-menu-item">
                                <a class="nav-link" href="{{ route('unit') }}">
                                    <i class="menu-icon las la-dot-circle"></i> Units
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>

                <!-- Sale -->
                <li class="sidebar-menu-item sidebar-dropdown">
                    <a href="javascript:void(0)">
                        <i class="menu-icon fas fa-shopping-cart"></i>
                        <span class="menu-title">Sale</span>
                    </a>
                    <div class="sidebar-submenu">
                        <ul>
                            <li class="sidebar-menu-item">
                                <a class="nav-link" href="{{ route('sale.create') }}">
                                    <i class="menu-icon las la-dot-circle"></i> New Sale
                                </a>
                            </li>

                            <li class="sidebar-menu-item">
                                <a class="nav-link" href="{{ route('daily-sale') }}">
                                    <i class="menu-icon las la-dot-circle"></i> Daily Sale Report
                                </a>
                            </li>

                            <li class="sidebar-menu-item">
                                <a class="nav-link" href="{{ route('daily-recovery') }}">
                                    <i class="menu-icon las la-dot-circle"></i> Daily Recoveries
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>

                <!-- Gate Pass -->
                <li class="sidebar-menu-item sidebar-dropdown">
                    <a href="javascript:void(0)">
                        <i class="menu-icon fas fa-file-alt"></i>
                        <span class="menu-title">Gate Pass</span>
                    </a>

                    <div class="sidebar-submenu">
                        <ul>
                            <li class="sidebar-menu-item">
                                <a class="nav-link" href="{{ route('show-trucks') }}">
                                    <i class="menu-icon las la-dot-circle"></i> Create Gate Pass
                                </a>
                            </li>
                            <li class="sidebar-menu-item">
                                <a class="nav-link" href="{{ route('trucks-sold') }}">
                                    <i class="menu-icon las la-dot-circle"></i> Gate Pass List
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>

                <!-- Ledger -->
                <li class="sidebar-menu-item">
                    <a href="{{ route('customer-ledger') }}" class="nav-link">
                        <i class="menu-icon fas fa-book"></i>
                        <span class="menu-title">Ledger</span>
                    </a>
                </li>
            </ul>

            <!-- Footer Branding -->
            <div class="text-center mb-3 text-uppercase">
                <span class="text--warning">Shoukat</span>
                <span class="text--primary">Glass</span>
                <span class="text--warning">Works</span>
            </div>

        </div>
    </div>
</div>
