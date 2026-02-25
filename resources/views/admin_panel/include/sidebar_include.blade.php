<div class="sidebar bg--dark">
    <button class="res-sidebar-close-btn"><i class="la la-times"></i></button>
    <div class="sidebar__inner">

        <!-- LOGO -->
        <div class="sidebar__logo">
            <a href="#" class="sidebar__main-logo">
                <img src="{{ asset('aitemaad_logo.png') }}" alt="Aitemaad Packages">
            </a>
        </div>

        <div class="sidebar_menu-wrapper" id="sidebar_menuWrapper">
            <ul class="sidebar__menu">

                <!-- 1. DASHBOARD -->
                <li class="sidebar-menu-item">
                    <a href="{{ route('dashboard') }}" class="nav-link">
                        <i class="menu-icon la la-tachometer-alt"></i>
                        <span class="menu-title">Dashboard</span>
                    </a>
                </li>
                
                <!-- 2. PRODUCTS -->
                <li class="sidebar-menu-item sidebar-dropdown">
                    <a href="javascript:void(0)">
                        <i class="menu-icon fa fa-box-open"></i>
                        <span class="menu-title">Products</span>
                    </a>
                    <div class="sidebar-submenu">
                        <ul>
                            <li class="sidebar-menu-item">
                                <a href="{{ route('products') }}" class="nav-link">
                                    <i class="menu-icon la la-list"></i>
                                    <span class="menu-title">Products List</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
                <hr class="sidebar-divider my-2">
               


                <li class="sidebar-menu-item">
                    <a href="{{ route('vendors.index') }}" class="nav-link">
                        <i class="menu-icon la la-tachometer-alt"></i>
                        <span class="menu-title">Vendor</span>
                    </a>
                </li>

                <li class="sidebar-menu-item sidebar-dropdown">
                    <a href="javascript:void(0)">
                        <i class="menu-icon la la-user-friends"></i>
                        <span class="menu-title">Purcahse Order</span>
                    </a>
                    <div class="sidebar-submenu">
                        <ul>
                            <li class="sidebar-menu-item">
                                <a href="{{ route('vendor.po.create') }}" class="nav-link">
                                    <i class="menu-icon la la-user"></i>
                                    <span class="menu-title">Create</span>
                                </a>
                            </li>
                            <li class="sidebar-menu-item">
                                <a href="{{ route('vendor.po.index') }}" class="nav-link">
                                    <i class="menu-icon la la-balance-scale"></i>
                                    <span class="menu-title">Purcahse Orders List</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
            <li class="sidebar-menu-item sidebar-dropdown">
                    <a href="javascript:void(0)">
                        <i class="menu-icon fa fa-box-open"></i>
                        <span class="menu-title">Purchases</span>
                    </a>
                    <div class="sidebar-submenu">
                        <ul>
                            <li class="sidebar-menu-item">
                                <a href="{{ route('vendor.purchases.index') }}" class="nav-link">
                                    <i class="menu-icon la la-list"></i>
                                    <span class="menu-title">Purchases List</span>
                                </a>
                            </li>
                        
                     
                            <li class="sidebar-menu-item">
                                <a href="{{ route('vendor.purchases.create') }}" class="nav-link">
                                    <i class="menu-icon la la-list"></i>
                                    <span class="menu-title">Create Purchase</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>

                <li class="sidebar-menu-item">
                    <a href="{{ route('vendor.payments.create') }}" class="nav-link">
                        <i class="menu-icon la la-tachometer-alt"></i>
                        <span class="menu-title">Vendor Payment</span>
                    </a>
                </li>
                <li class="sidebar-menu-item">
                    <a href="{{ route('vendor.ledger.index') }}" class="nav-link">
                        <i class="menu-icon la la-tachometer-alt"></i>
                        <span class="menu-title">Vendor Ledger</span>
                    </a>
                </li>

                
                
            <hr class="sidebar-divider my-3">
                <!-- 3. CUSTOMERS -->
                <li class="sidebar-menu-item sidebar-dropdown">
                    <a href="javascript:void(0)">
                        <i class="menu-icon la la-user-friends"></i>
                        <span class="menu-title">Customers</span>
                    </a>
                    <div class="sidebar-submenu">
                        <ul>
                            <li class="sidebar-menu-item">
                                <a href="{{ route('customers') }}" class="nav-link">
                                    <i class="menu-icon la la-user"></i>
                                    <span class="menu-title">Customer List</span>
                                </a>
                            </li>
                            <li class="sidebar-menu-item">
                                <a href="{{ route('customer.balance') }}" class="nav-link">
                                    <i class="menu-icon la la-balance-scale"></i>
                                    <span class="menu-title">Customers Balance</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
                <!-- 4. Quotation -->
                <li class="sidebar-menu-item sidebar-dropdown">
                    <a href="javascript:void(0)">
                        <i class="menu-icon la la-shopping-bag"></i>
                        <span class="menu-title">Quotation</span>
                    </a>
                    <div class="sidebar-submenu">
                        <ul>
                            <li class="sidebar-menu-item">
                                <a href="{{ route('quotations.create') }}" class="nav-link">
                                    <i class="menu-icon la la-plus-circle"></i>
                                    <span class="menu-title">Create Quotation</span>
                                </a>
                            </li>
                              <li class="sidebar-menu-item">
                                <a href="{{ route('quotations.index') }}" class="nav-link">
                                    <i class="menu-icon la la-plus-circle"></i>
                                    <span class="menu-title">Quotations List</span>
                                </a>
                            </li>

                        </ul>
                    </div>
                    
                </li>
                <!-- 4. SALE -->
                <li class="sidebar-menu-item sidebar-dropdown">
                    <a href="javascript:void(0)">
                        <i class="menu-icon la la-shopping-bag"></i>
                        <span class="menu-title">Sale</span>
                    </a>
                    <div class="sidebar-submenu">
                        <ul>
                            <li class="sidebar-menu-item">
                                <a href="{{ route('sales.create') }}" class="nav-link">
                                    <i class="menu-icon la la-plus-circle"></i>
                                    <span class="menu-title">Create Sale</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>

                <!-- 5. CUSTOMER PAYMENTS -->
                <li class="sidebar-menu-item">
                    <a href="{{ route('customer-payments') }}" class="nav-link">
                        <i class="menu-icon la la-hand-holding-usd"></i>
                        <span class="menu-title">Customer Payments</span>
                    </a>
                </li>

                <!-- 6. CUSTOMER LEDGER -->
                <li class="sidebar-menu-item">
                    <a href="{{ route('customer.ledger.report') }}" class="nav-link">
                        <i class="menu-icon la la-book"></i>
                        <span class="menu-title">Customer Ledger</span>
                    </a>
                </li>

                <!-- 7. DAILY PAYMENTS -->
                <li class="sidebar-menu-item">
                    <a href="{{ route('daily.payments') }}" class="nav-link">
                        <i class="menu-icon la la-cash-register"></i>
                        <span class="menu-title">Daily Payments</span>
                    </a>
                </li>

                <!-- 8. DAILY SALES -->
                <li class="sidebar-menu-item">
                    <a href="{{ route('daily.sales') }}" class="nav-link">
                        <i class="menu-icon la la-chart-bar"></i>
                        <span class="menu-title">Daily Sales</span>
                    </a>
                </li>

                <!-- 9. EXPENSES -->
                <li class="sidebar-menu-item sidebar-dropdown">
                    <a href="javascript:void(0)">
                        <i class="menu-icon la la-file-invoice-dollar"></i>
                        <span class="menu-title">Expenses</span>
                    </a>
                    <div class="sidebar-submenu">
                        <ul>
                            <li class="sidebar-menu-item">
                                <a href="{{ route('expenses.index') }}" class="nav-link">
                                    <i class="menu-icon la la-minus-circle"></i>
                                    <span class="menu-title">Add Expense</span>
                                </a>
                            </li>
                            <li class="sidebar-menu-item">
                                <a href="{{ route('expenses.report') }}" class="nav-link">
                                    <i class="menu-icon la la-file-alt"></i>
                                    <span class="menu-title">Expense Report</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>

                <!-- 10. BACKUP -->
                <li class="sidebar-menu-item">
                    <a href="{{ route('database.backup') }}" class="nav-link">
                        <i class="menu-icon la la-database"></i>
                        <span class="menu-title">Backup Database</span>
                    </a>
                </li>

            </ul>

            <!-- BRAND FOOTER -->
            <div class="text-center mb-3 text-uppercase">
                <span class="text--warning">AITEMAAD </span>
                <span class="text--primary">PACKAGES</span>
            </div>

        </div>
    </div>
</div>