@extends('admin_panel.include.header_include')

<style>
/* ================= DASHBOARD FIXES ================= */

/* 🔥 REMOVE PAGE LOAD ANIMATION (DASHBOARD ONLY) */
.bodywrapper__inner {
    animation: none !important;
    transition: none !important;
}

/* DASHBOARD TITLE */
.dashboard-title {
    font-size: 22px;
    font-weight: 700;
    margin-bottom: 20px;
}

/* STAT CARDS */
.stat-card {
    border-radius: 16px;
    padding: 22px;
    color: #fff;
    position: relative;
    overflow: hidden;
    box-shadow: 0 12px 30px rgba(0,0,0,0.15);
}

.stat-card h6 {
    font-size: 13px;
    opacity: 0.85;
    margin-bottom: 6px;
}

.stat-card h3 {
    font-size: 28px;
    font-weight: 700;
    margin: 0;
}

.stat-icon {
    position: absolute;
    right: 18px;
    bottom: 18px;
    font-size: 48px;
    opacity: 0.25;
}

/* CARD COLORS */
.bg-customers { background: linear-gradient(135deg, #4e73df, #224abe); }
.bg-sales     { background: linear-gradient(135deg, #1cc88a, #13855c); }
.bg-today     { background: linear-gradient(135deg, #f6c23e, #dda20a); }
.bg-payment   { background: linear-gradient(135deg, #e74a3b, #be2617); }

/* GRAPH CARD */
.graph-card {
    border-radius: 16px;
    box-shadow: 0 12px 30px rgba(0,0,0,0.12);
}

.graph-header {
    font-weight: 600;
    font-size: 16px;
}

/* 🔴 REMOVE PAGE LOAD ANIMATION */
.page-wrapper,
.body-wrapper,
.bodywrapper__inner {
    animation: none !important;
    transition: none !important;
}

</style>

<!-- PAGE WRAPPER -->
<div class="page-wrapper default-version">

    @include('admin_panel.include.sidebar_include')
    @include('admin_panel.include.navbar_include')

    <div class="body-wrapper">
        <div class="bodywrapper__inner">

            <div class="dashboard-title">
                Dashboard
            </div>

            <!-- ================= STATS ================= -->
            <div class="row g-4">

                <div class="col-md-3">
                    <div class="stat-card bg-customers">
                        <h6>Total Customers</h6>
                        <h3>{{ $totalCustomers }}</h3>
                        <i class="la la-users stat-icon"></i>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="stat-card bg-sales">
                        <h6>Total Sales</h6>
                        <h3>Rs {{ number_format($totalSales) }}</h3>
                        <i class="la la-chart-line stat-icon"></i>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="stat-card bg-today">
                        <h6>Today Sales</h6>
                        <h3>Rs {{ number_format($todaySales) }}</h3>
                        <i class="la la-shopping-cart stat-icon"></i>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="stat-card bg-payment">
                        <h6>Today Payments</h6>
                        <h3>Rs {{ number_format($todayPayments) }}</h3>
                        <i class="la la-money-bill stat-icon"></i>
                    </div>
                </div>

            </div>

            <!-- ================= GRAPH ================= -->
            <div class="card graph-card mt-4">
                <div class="card-header graph-header">
                    Weekly Sales Overview
                </div>
                <div class="card-body">
                    <canvas id="salesChart" height="90"></canvas>
                </div>
            </div>

        </div>
    </div>

</div>

@include('admin_panel.include.footer_include')

<!-- CHART JS -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
const ctx = document.getElementById('salesChart').getContext('2d');

new Chart(ctx, {
    type: 'line',
    data: {
        labels: ['Mon','Tue','Wed','Thu','Fri','Sat','Sun'],
        datasets: [{
            label: 'Sales',
            data: [12000, 15000, 9000, 18000, 22000, 16000, 19000],

            /* 🔥 AITEMAAD THEME COLORS */
            borderColor: '#14B8A6',
            backgroundColor: 'rgba(20, 184, 166, 0.25)',
            pointBackgroundColor: '#0F766E',
            pointBorderColor: '#ffffff',

            borderWidth: 3,
            tension: 0.45,
            fill: true,
            pointRadius: 5,
            pointHoverRadius: 7
        }]
        
    },
    options: {
        responsive: true,
        animation: false,

        plugins: {
            legend: { display: false }
        },

        scales: {
            x: {
                grid: {
                    color: 'rgba(0,0,0,0.05)'
                },
                ticks: {
                    color: '#6B7280'
                }
            },
            y: {
                grid: {
                    color: 'rgba(0,0,0,0.05)'
                },
                ticks: {
                    color: '#6B7280',
                    callback: function(value) {
                        return 'Rs ' + value;
                    }
                }
            }
        }
    }
});
</script>