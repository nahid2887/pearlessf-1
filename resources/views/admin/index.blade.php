@extends('admin.admin_dashboard')
@section('title')
    Dashboard
@endsection

@section('admin')

    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Dashboard</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{route('admin.dashboard')}}">Home</a></li>
                        <li class="breadcrumb-item active">Dashboard</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <!-- Small boxes (Stat box) -->
            <div class="row">
                <!-- Total Users -->
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-info">
                        <div class="inner">
                            <h3>{{ $totalUsers }}</h3>
                            <p>Total Users</p>
                        </div>
                        <div class="icon">
                            <i class="ion ion-person-stalker"></i>
                        </div>
                        <a href="{{ route('users.index') }}" class="small-box-footer">
                            More info <i class="fas fa-arrow-circle-right"></i>
                        </a>
                    </div>
                </div>

                <!-- Total Companies -->
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-success">
                        <div class="inner">
                            <h3>{{ $totalCompanies }}</h3>
                            <p>Total Companies</p>
                        </div>
                        <div class="icon">
                            <i class="ion ion-building"></i>
                        </div>
                        <a href="{{ route('companies.index') }}" class="small-box-footer">
                            More info <i class="fas fa-arrow-circle-right"></i>
                        </a>
                    </div>
                </div>

                <!-- Total Orders -->
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-warning">
                        <div class="inner">
                            <h3>{{ $totalOrders }}</h3>
                            <p>Total Orders</p>
                        </div>
                        <div class="icon">
                            <i class="ion ion-bag"></i>
                        </div>
                        <a href="{{ route('orders.index') }}" class="small-box-footer">
                            More info <i class="fas fa-arrow-circle-right"></i>
                        </a>
                    </div>
                </div>

                <!-- Ongoing Tasks -->
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-danger">
                        <div class="inner">
                            <h3>{{ $ongoingTasks }}</h3>
                            <p>Ongoing Tasks</p>
                        </div>
                        <div class="icon">
                            <i class="ion ion-clipboard"></i>
                        </div>
                        <a href="{{ route('tasks.index', ['status' => 'open']) }}" class="small-box-footer">
                            More info <i class="fas fa-arrow-circle-right"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Certificate Statistics Row -->
            <div class="row">
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-primary">
                        <div class="inner">
                            <h3>{{ $totalCertificates }}</h3>
                            <p>Total Certificates</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-certificate"></i>
                        </div>
                        <a href="{{ route('certificates.index') }}" class="small-box-footer">
                            More info <i class="fas fa-arrow-circle-right"></i>
                        </a>
                    </div>
                </div>

                <div class="col-lg-3 col-6">
                    <div class="small-box bg-success">
                        <div class="inner">
                            <h3>{{ $issuedCertificates }}</h3>
                            <p>Issued Certificates</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <a href="{{ route('certificates.index', ['status' => 'issued']) }}" class="small-box-footer">
                            More info <i class="fas fa-arrow-circle-right"></i>
                        </a>
                    </div>
                </div>

                <div class="col-lg-3 col-6">
                    <div class="small-box bg-warning">
                        <div class="inner">
                            <h3>{{ $draftCertificates }}</h3>
                            <p>Draft Certificates</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-pen"></i>
                        </div>
                        <a href="{{ route('certificates.index', ['status' => 'draft']) }}" class="small-box-footer">
                            More info <i class="fas fa-arrow-circle-right"></i>
                        </a>
                    </div>
                </div>

                <div class="col-lg-3 col-6">
                    <div class="small-box bg-secondary">
                        <div class="inner">
                            <h3>{{ $expiredCertificates }}</h3>
                            <p>Expired Certificates</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-calendar-times"></i>
                        </div>
                        <a href="{{ route('certificates.index', ['status' => 'expired']) }}" class="small-box-footer">
                            More info <i class="fas fa-arrow-circle-right"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Charts Row -->
            <div class="row">
                <div class="col-lg-7">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-chart-bar mr-1"></i> Company vs Orders
                            </h3>
                            <div class="card-tools">
                                <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                    <i class="fas fa-minus"></i>
                                </button>
                            </div>
                        </div>
                        <div class="card-body">
                            <canvas id="companyOrdersChart" style="min-height: 300px; height: 300px;"></canvas>
                        </div>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-chart-pie mr-1"></i> User Distribution
                            </h3>
                            <div class="card-tools">
                                <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                    <i class="fas fa-minus"></i>
                                </button>
                            </div>
                        </div>
                        <div class="card-body">
                            <canvas id="userDistributionChart" style="min-height: 300px; height: 300px;"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Certificate Status Pie Chart and Monthly Certificates Chart -->
            <div class="row">
                <div class="col-lg-6">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-chart-pie mr-1"></i> Certificate Status Distribution
                            </h3>
                            <div class="card-tools">
                                <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                    <i class="fas fa-minus"></i>
                                </button>
                            </div>
                        </div>
                        <div class="card-body">
                            <canvas id="certificateStatusChart" style="min-height: 300px; height: 300px;"></canvas>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-chart-line mr-1"></i> Monthly Certificates Issued
                            </h3>
                            <div class="card-tools">
                                <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                    <i class="fas fa-minus"></i>
                                </button>
                            </div>
                        </div>
                        <div class="card-body">
                            <canvas id="monthlyCertificatesChart" style="min-height: 300px; height: 300px;"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Monthly Orders Chart -->
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-chart-line mr-1"></i> Monthly Orders Overview
                            </h3>
                            <div class="card-tools">
                                <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                    <i class="fas fa-minus"></i>
                                </button>
                            </div>
                        </div>
                        <div class="card-body">
                            <canvas id="monthlyOrdersChart" style="min-height: 300px; height: 300px;"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Activity & Audit Log Section -->
            <div class="row">
                <!-- Recent Certificates Table (Left Column) -->
                <div class="col-lg-7">
                    <div class="card shadow-sm" style="min-height: 460px;">
                        <div class="card-header bg-white border-bottom">
                            <h3 class="card-title font-weight-bold text-dark">
                                <i class="fas fa-certificate text-primary mr-1"></i> Recent Certificates
                            </h3>
                            <div class="card-tools">
                                <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                    <i class="fas fa-minus"></i>
                                </button>
                                <a href="{{ route('certificates.index') }}" class="btn btn-tool text-primary" title="View All Certificates">
                                    <i class="fas fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                        <div class="card-body table-responsive p-0">
                            <table class="table table-hover text-nowrap align-middle mb-0">
                                <thead class="bg-light" style="font-size: 12px;">
                                <tr>
                                    <th>Certificate No</th>
                                    <th>Company</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                    <th class="text-right">Actions</th>
                                </tr>
                                </thead>
                                <tbody>
                                @forelse($recentCertificates as $cert)
                                    <tr>
                                        <td>
                                            <span class="font-weight-bold text-primary" style="font-size: 13px;">
                                                {{ $cert->certificate_number ?? '--' }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="text-truncate" style="max-width: 140px; font-size: 13px;" title="{{ $cert->company->name ?? '--' }}">
                                                {{ $cert->company->name ?? '--' }}
                                            </div>
                                        </td>
                                        <td style="font-size: 12px;">{{ $cert->certificate_date ? \Carbon\Carbon::parse($cert->certificate_date)->format('d-M-Y') : '--' }}</td>
                                        <td>
                                            @if($cert->status == 'issued')
                                                <span class="badge badge-success px-2 py-1">Issued</span>
                                            @elseif($cert->status == 'draft')
                                                <span class="badge badge-warning px-2 py-1">Draft</span>
                                            @elseif($cert->status == 'expired')
                                                <span class="badge badge-danger px-2 py-1">Expired</span>
                                            @elseif($cert->status == 'cancelled')
                                                <span class="badge badge-secondary px-2 py-1">Cancelled</span>
                                            @else
                                                <span class="badge badge-info px-2 py-1">{{ ucfirst($cert->status) }}</span>
                                            @endif
                                        </td>
                                        <td class="text-right">
                                            <a href="{{ route('certificates.show', $cert->id) }}" class="btn btn-xs btn-info" title="View">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('certificates.download', $cert->id) }}" class="btn btn-xs btn-danger" title="Download PDF">
                                                <i class="fas fa-file-pdf"></i>
                                            </a>
                                            <a href="{{ route('certificates.print', $cert->id) }}" class="btn btn-xs btn-secondary" title="Print" target="_blank">
                                                <i class="fas fa-print"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-4 text-muted">No certificates found</td>
                                    </tr>
                                @endforelse
                                </tbody>
                            </table>
                        </div>
                        <div class="card-footer bg-white text-center py-2 border-top mt-auto">
                            <a href="{{ route('certificates.index') }}" class="text-primary font-weight-bold small">
                                View All Certificates <i class="fas fa-arrow-right ml-1"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Mini Audit Log (Right Column) -->
                <div class="col-lg-5">
                    <div class="card shadow-sm" style="min-height: 460px;">
                        <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
                            <h3 class="card-title font-weight-bold text-dark mb-0">
                                <i class="fas fa-history text-danger mr-1"></i> Mini Audit Log
                            </h3>
                            <div class="card-tools">
                                <a href="{{ route('audit-logs.index') }}" class="btn btn-sm btn-outline-primary py-0 px-2 font-weight-bold" style="font-size: 12px;">
                                    View All <i class="fas fa-external-link-alt ml-1" style="font-size: 10px;"></i>
                                </a>
                                <button type="button" class="btn btn-tool ml-1" data-card-widget="collapse">
                                    <i class="fas fa-minus"></i>
                                </button>
                            </div>
                        </div>
                        <div class="card-body p-0" style="max-height: 360px; overflow-y: auto;">
                            <ul class="list-group list-group-flush">
                                @forelse($recentAuditLogs ?? [] as $log)
                                    @php
                                        $modIcons = [
                                            'Certificates' => ['icon' => 'fa-certificate', 'color' => 'success', 'bg' => '#d4edda'],
                                            'Orders' => ['icon' => 'fa-shopping-cart', 'color' => 'primary', 'bg' => '#cce5ff'],
                                            'Tasks' => ['icon' => 'fa-tasks', 'color' => 'warning', 'bg' => '#fff3cd'],
                                            'Companies' => ['icon' => 'fa-building', 'color' => 'info', 'bg' => '#d1ecf1'],
                                            'Users' => ['icon' => 'fa-user', 'color' => 'purple', 'bg' => '#e2d9f3'],
                                            'Permissions' => ['icon' => 'fa-shield-alt', 'color' => 'danger', 'bg' => '#f8d7da'],
                                        ];
                                        $meta = $modIcons[$log->module] ?? ['icon' => 'fa-bell', 'color' => 'secondary', 'bg' => '#e9ecef'];
                                    @endphp
                                    <li class="list-group-item px-3 py-2 border-bottom hover-bg-light" style="transition: background 0.2s;">
                                        <div class="d-flex w-100 justify-content-between align-items-start">
                                            <div class="d-flex align-items-start">
                                                <div class="rounded-circle d-flex align-items-center justify-content-center mr-2 mt-1 flex-shrink-0" style="width: 28px; height: 28px; background: {{ $meta['bg'] }};">
                                                    <i class="fas {{ $meta['icon'] }} text-{{ $meta['color'] }}" style="font-size: 12px;"></i>
                                                </div>
                                                <div>
                                                    <div class="text-dark font-weight-600" style="font-size: 12.5px; line-height: 1.3;">
                                                        {{ Str::limit($log->description, 60) }}
                                                    </div>
                                                    <div class="text-muted small mt-1" style="font-size: 11px;">
                                                        <span class="font-weight-bold text-dark">{{ $log->user_name ?: 'System' }}</span>
                                                        &bull; <span class="badge badge-light border text-muted px-1">{{ $log->module }}</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <small class="text-muted text-nowrap ml-2 flex-shrink-0" style="font-size: 11px;">
                                                {{ $log->created_at ? $log->created_at->diffForHumans(null, true) : 'recent' }}
                                            </small>
                                        </div>
                                    </li>
                                @empty
                                    <li class="list-group-item text-center py-4 text-muted">
                                        <i class="fas fa-history fa-2x mb-2 text-secondary d-block"></i>
                                        No recent audit activity logged.
                                    </li>
                                @endforelse
                            </ul>
                        </div>
                        <div class="card-footer bg-light text-center py-2 border-top mt-auto">
                            <a href="{{ route('audit-logs.index') }}" class="btn btn-sm btn-primary btn-block font-weight-bold">
                                <i class="fas fa-list mr-1"></i> View All Audit Logs <i class="fas fa-arrow-circle-right ml-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Company vs Orders Bar Chart
                @php
                    $topCompanies = \App\Models\Company::withCount('orders')
                        ->orderBy('orders_count', 'desc')
                        ->limit(5)
                        ->get();
                    $companyNames = $topCompanies->pluck('name')->toArray();
                    $companyOrders = $topCompanies->pluck('orders_count')->toArray();
                @endphp

            const companyOrdersCtx = document.getElementById('companyOrdersChart').getContext('2d');
            new Chart(companyOrdersCtx, {
                type: 'bar',
                data: {
                    labels: {{ Js::from($companyNames) }},
                    datasets: [{
                        label: 'Number of Orders',
                        data: {{ Js::from($companyOrders) }},
                        backgroundColor: 'rgba(54, 162, 235, 0.6)',
                        borderColor: 'rgba(54, 162, 235, 1)',
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    scales: {
                        y: { beginAtZero: true, title: { display: true, text: 'Number of Orders' } },
                        x: { title: { display: true, text: 'Company Name' } }
                    }
                }
            });

            // User Distribution Pie Chart
                @php
                    $adminCount = \App\Models\User::where('role', 'admin')->count();
                    $agentCount = \App\Models\User::where('role', 'agent')->count();
                    $userCount = \App\Models\User::where('role', 'user')->count();
                    $totalUsersChart = $adminCount + $agentCount + $userCount;
                @endphp

            const userDistributionCtx = document.getElementById('userDistributionChart').getContext('2d');
            new Chart(userDistributionCtx, {
                type: 'pie',
                data: {
                    labels: ['Admin', 'Agent', 'User'],
                    datasets: [{
                        data: [{{ $adminCount }}, {{ $agentCount }}, {{ $userCount }}],
                        backgroundColor: ['rgba(255, 99, 132, 0.6)', 'rgba(54, 162, 235, 0.6)', 'rgba(255, 206, 86, 0.6)'],
                        borderColor: ['rgba(255, 99, 132, 1)', 'rgba(54, 162, 235, 1)', 'rgba(255, 206, 86, 1)'],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    plugins: {
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    const label = context.label || '';
                                    const value = context.raw || 0;
                                    const percentage = ((value / {{ $totalUsersChart }}) * 100).toFixed(1);
                                    return `${label}: ${value} (${percentage}%)`;
                                }
                            }
                        }
                    }
                }
            });

            // Certificate Status Pie Chart
                @php
                    $issuedCount = \App\Models\StandardCertificate::where('status', 'issued')->count();
                    $draftCount = \App\Models\StandardCertificate::where('status', 'draft')->count();
                    $expiredCount = \App\Models\StandardCertificate::where('status', 'expired')->count();
                    $cancelledCount = \App\Models\StandardCertificate::where('status', 'cancelled')->count();
                @endphp

            const certificateStatusCtx = document.getElementById('certificateStatusChart').getContext('2d');
            new Chart(certificateStatusCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Issued', 'Draft', 'Expired', 'Cancelled'],
                    datasets: [{
                        data: [{{ $issuedCount }}, {{ $draftCount }}, {{ $expiredCount }}, {{ $cancelledCount }}],
                        backgroundColor: ['rgba(40, 167, 69, 0.6)', 'rgba(255, 193, 7, 0.6)', 'rgba(220, 53, 69, 0.6)', 'rgba(108, 117, 125, 0.6)'],
                        borderColor: ['rgba(40, 167, 69, 1)', 'rgba(255, 193, 7, 1)', 'rgba(220, 53, 69, 1)', 'rgba(108, 117, 125, 1)'],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    plugins: {
                        legend: { position: 'bottom' }
                    }
                }
            });

            // Monthly Certificates Line Chart
                @php
                    $monthlyCertificates = [];
                    $certMonths = [];
                    for ($i = 5; $i >= 0; $i--) {
                        $month = now()->subMonths($i);
                        $certMonths[] = $month->format('M Y');
                        $monthlyCertificates[] = \App\Models\StandardCertificate::whereYear('certificate_date', $month->year)
                            ->whereMonth('certificate_date', $month->month)
                            ->count();
                    }
                @endphp

            const monthlyCertificatesCtx = document.getElementById('monthlyCertificatesChart').getContext('2d');
            new Chart(monthlyCertificatesCtx, {
                type: 'line',
                data: {
                    labels: {{ Js::from($certMonths) }},
                    datasets: [{
                        label: 'Certificates Issued',
                        data: {{ Js::from($monthlyCertificates) }},
                        fill: false,
                        borderColor: 'rgba(153, 102, 255, 1)',
                        backgroundColor: 'rgba(153, 102, 255, 0.2)',
                        tension: 0.4,
                        pointBackgroundColor: 'rgba(153, 102, 255, 1)',
                        pointBorderColor: '#fff',
                        pointRadius: 5,
                        pointHoverRadius: 7
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    scales: {
                        y: { beginAtZero: true, title: { display: true, text: 'Number of Certificates' } },
                        x: { title: { display: true, text: 'Month' } }
                    }
                }
            });

            // Monthly Orders Line Chart
                @php
                    $monthlyOrders = [];
                    $months = [];
                    for ($i = 5; $i >= 0; $i--) {
                        $month = now()->subMonths($i);
                        $months[] = $month->format('M Y');
                        $monthlyOrders[] = \App\Models\Order::whereYear('created_at', $month->year)
                            ->whereMonth('created_at', $month->month)
                            ->count();
                    }
                @endphp

            const monthlyOrdersCtx = document.getElementById('monthlyOrdersChart').getContext('2d');
            new Chart(monthlyOrdersCtx, {
                type: 'line',
                data: {
                    labels: {{ Js::from($months) }},
                    datasets: [{
                        label: 'Orders',
                        data: {{ Js::from($monthlyOrders) }},
                        fill: false,
                        borderColor: 'rgba(75, 192, 192, 1)',
                        backgroundColor: 'rgba(75, 192, 192, 0.2)',
                        tension: 0.4,
                        pointBackgroundColor: 'rgba(75, 192, 192, 1)',
                        pointBorderColor: '#fff',
                        pointRadius: 5,
                        pointHoverRadius: 7
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    scales: {
                        y: { beginAtZero: true, title: { display: true, text: 'Number of Orders' } },
                        x: { title: { display: true, text: 'Month' } }
                    }
                }
            });
        });
    </script>

    <style>
        .small-box {
            border-radius: 5px;
            margin-bottom: 20px;
            transition: all 0.3s ease;
        }
        .small-box:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .card {
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }
        .card-header {
            background-color: #f8f9fa;
            border-bottom: 1px solid #e9ecef;
        }
        .table td, .table th {
            vertical-align: middle;
        }
    </style>

@endsection
