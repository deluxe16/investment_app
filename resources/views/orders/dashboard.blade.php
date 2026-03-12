@extends('layouts.app')

@section('title', 'Dashboard')

@push('styles')
<style>
    .stat-card {
        transition: transform 0.3s;
        border: none;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    }
    .stat-card:hover {
        transform: translateY(-5px);
    }
    .positive {
        color: #28a745;
    }
    .negative {
        color: #dc3545;
    }
    .progress {
        height: 8px;
    }
    .loading-spinner {
        text-align: center;
        padding: 20px;
    }
    .error-message {
        color: #dc3545;
        text-align: center;
        padding: 20px;
    }
</style>
@endpush

@section('content')
<div class="row mb-4">
    <div class="col">
        <h2><i class="bi bi-speedometer2"></i> Portfolio Dashboard</h2>
        <p class="text-muted">Real-time portfolio performance overview</p>
    </div>
    <div class="col text-end">
        <button class="btn btn-primary" onclick="refreshDashboard()">
            <i class="bi bi-arrow-repeat"></i> Refresh Data
        </button>
    </div>
</div>

<!-- Error Alert (hidden by default) -->
<div id="errorAlert" class="alert alert-danger" style="display: none;"></div>

<!-- Summary Cards -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card stat-card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title">Total Portfolio Value</h6>
                        <h3 id="totalPortfolioValue">$0.00</h3>
                    </div>
                    <i class="bi bi-briefcase-fill fs-1"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title">Total Gain/Loss</h6>
                        <h3 id="totalGainLoss" class="text-white">$0.00</h3>
                    </div>
                    <i class="bi bi-graph-up-arrow fs-1"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card bg-info text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title">Total Investments</h6>
                        <h3 id="totalInvestments">0</h3>
                    </div>
                    <i class="bi bi-pie-chart-fill fs-1"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card bg-warning text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title">Active Customers</h6>
                        <h3 id="totalCustomers">0</h3>
                    </div>
                    <i class="bi bi-people-fill fs-1"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Customer Portfolio Performance -->
<div class="row mb-4">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="bi bi-bar-chart"></i> Customer Portfolio Performance</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Customer</th>
                                <th class="text-end">Investments</th>
                                <th class="text-end">Total Holding</th>
                                <th class="text-end">Market Value</th>
                                <th class="text-end">Gain/Loss</th>
                                <th class="text-end">Performance</th>
                            </tr>
                        </thead>
                        <tbody id="customersTableBody">
                            <tr>
                                <td colspan="6" class="text-center">
                                    <div class="loading-spinner">
                                        <div class="spinner-border text-primary" role="status">
                                            <span class="visually-hidden">Loading...</span>
                                        </div>
                                        <p class="mt-2">Loading customers...</p>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card mb-3">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="bi bi-clock-history"></i> Recent Investments</h5>
            </div>
            <div class="card-body" id="recentInvestmentsList">
                <div class="loading-spinner">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p class="mt-2">Loading investments...</p>
                </div>
            </div>
        </div>
        
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="bi bi-pie-chart"></i> Sector Distribution</h5>
            </div>
            <div class="card-body" id="sectorDistributionList">
                <div class="loading-spinner">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p class="mt-2">Loading sector data...</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Portfolio Distribution -->
<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="bi bi-pie-chart"></i> Portfolio Distribution by Customer</h5>
            </div>
            <div class="card-body">
                <canvas id="portfolioChart" style="max-height: 300px;"></canvas>
                <div id="portfolioChartNoData" class="text-center text-muted mt-3" style="display: none;">
                    No customer data available for chart
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="bi bi-graph-up"></i> Portfolio Performance Trend</h5>
            </div>
            <div class="card-body">
                <canvas id="performanceChart" style="max-height: 300px;"></canvas>
                <div id="performanceChartNoData" class="text-center text-muted mt-3" style="display: none;">
                    No performance data available for chart
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Auto-refresh indicator -->
<div class="row mt-3">
    <div class="col-12 text-center text-muted">
        <small id="lastUpdated">Loading data...</small>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Global variables for charts
let portfolioChart = null;
let performanceChart = null;

$(document).ready(function() {
    // Load all data on page load
    loadDashboardData();
    
    // Auto-refresh every 30 seconds
    setInterval(function() {
        loadDashboardData();
    }, 30000);
});

// Main function to load all dashboard data
function loadDashboardData() {
    loadSummary();
    loadCustomers();
    loadRecentInvestments();
    loadSectorDistribution();
    loadPortfolioTrend();
}

// Refresh function for button
function refreshDashboard() {
    $('#errorAlert').hide();
    loadDashboardData();
}

// Load summary statistics
function loadSummary() {
    $.ajax({
        url: '/api/investments/summary',
        method: 'GET',
        success: function(response) {
            $('#totalPortfolioValue').text('$' + (response.total_portfolio_value || 0).toFixed(2));
            $('#totalGainLoss').text('$' + (response.total_gain_loss || 0).toFixed(2));
            $('#totalInvestments').text(response.total_investments || 0);
            $('#totalCustomers').text(response.total_customers || 0);
            $('#lastUpdated').text('Last updated: ' + new Date().toLocaleTimeString());
        },
        error: function(xhr, status, error) {
            console.error('Error loading summary:', error);
            showError('Failed to load summary data');
        }
    });
}

// Load customers data
function loadCustomers() {
    $.ajax({
        url: '/api/customers',
        method: 'GET',
        data: { per_page: 100 },
        success: function(response) {
            updateCustomersTable(response.data || response);
            updatePortfolioChart(response.data || response);
        },
        error: function(xhr, status, error) {
            console.error('Error loading customers:', error);
            $('#customersTableBody').html(`
                <tr>
                    <td colspan="6" class="text-center text-danger">
                        Failed to load customers. Please try again.
                    </td>
                </tr>
            `);
        }
    });
}

// Load recent investments
function loadRecentInvestments() {
    $.ajax({
        url: '/api/investments',
        method: 'GET',
        data: { per_page: 5 },
        success: function(response) {
            updateRecentInvestments(response.data || response);
        },
        error: function(xhr, status, error) {
            console.error('Error loading investments:', error);
            $('#recentInvestmentsList').html(`
                <p class="text-danger text-center">Failed to load investments</p>
            `);
        }
    });
}

// Load sector distribution
function loadSectorDistribution() {
    $.ajax({
        url: '/api/equities',
        method: 'GET',
        success: function(response) {
            updateSectorDistribution(response.data || response);
        },
        error: function(xhr, status, error) {
            console.error('Error loading equities:', error);
            $('#sectorDistributionList').html(`
                <p class="text-danger text-center">Failed to load sector data</p>
            `);
        }
    });
}

// Load portfolio trend data
function loadPortfolioTrend() {
    // This is sample data - you might want to create a dedicated API endpoint for this
    const sampleTrend = {
        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
        data: [65000, 72000, 68000, 75000, 82000, parseFloat($('#totalPortfolioValue').text().replace('$', '') || 0)]
    };
    updatePerformanceChart(sampleTrend);
}

// Update customers table
function updateCustomersTable(customers) {
    if (!customers || customers.length === 0) {
        $('#customersTableBody').html(`
            <tr>
                <td colspan="6" class="text-center">No customers found</td>
            </tr>
        `);
        return;
    }

    let html = '';
    customers.forEach(customer => {
        const investments = customer.investments || [];
        const investmentCount = investments.length;
        
        let totalHolding = 0;
        let totalMarket = 0;
        
        investments.forEach(inv => {
            totalHolding += inv.quantity * inv.purchase_price;
            if (inv.equity) {
                totalMarket += inv.quantity * (inv.equity.current_market_price || inv.purchase_price);
            }
        });
        
        const gainLoss = totalMarket - totalHolding;
        const performance = totalHolding > 0 ? ((gainLoss / totalHolding) * 100).toFixed(2) : 0;
        
        html += `
            <tr>
                <td>
                    <strong>${escapeHtml(customer.name)}</strong><br>
                    <small class="text-muted">${escapeHtml(customer.email)}</small>
                </td>
                <td class="text-end">${investmentCount}</td>
                <td class="text-end">$${totalHolding.toFixed(2)}</td>
                <td class="text-end">$${totalMarket.toFixed(2)}</td>
                <td class="text-end ${gainLoss >= 0 ? 'positive' : 'negative'}">
                    $${gainLoss.toFixed(2)}
                </td>
                <td class="text-end">
                    <span class="${performance >= 0 ? 'positive' : 'negative'}">
                        ${performance}%
                    </span>
                    <div class="progress mt-2">
                        <div class="progress-bar ${performance >= 0 ? 'bg-success' : 'bg-danger'}" 
                             style="width: ${Math.min(Math.abs(performance), 100)}%"></div>
                    </div>
                </td>
            </tr>
        `;
    });
    
    $('#customersTableBody').html(html);
}

// Update recent investments
function updateRecentInvestments(investments) {
    if (!investments || investments.length === 0) {
        $('#recentInvestmentsList').html('<p class="text-muted">No recent investments</p>');
        return;
    }

    let html = '';
    investments.slice(0, 5).forEach((investment, index) => {
        const total = investment.quantity * investment.purchase_price;
        html += `
            <div class="mb-3">
                <div class="d-flex justify-content-between">
                    <div>
                        <strong>${investment.equity?.symbol || 'N/A'}</strong><br>
                        <small>${investment.customer?.name || 'N/A'}</small>
                    </div>
                    <div class="text-end">
                        <strong>$${total.toFixed(2)}</strong><br>
                        <small>${new Date(investment.created_at).toLocaleDateString()}</small>
                    </div>
                </div>
                ${index < investments.length - 1 ? '<hr class="my-2">' : ''}
            </div>
        `;
    });
    
    $('#recentInvestmentsList').html(html);
}

// Update sector distribution
function updateSectorDistribution(equities) {
    if (!equities || equities.length === 0) {
        $('#sectorDistributionList').html('<p class="text-muted">No sector data available</p>');
        return;
    }

    // Group by sector
    const sectors = {};
    equities.forEach(equity => {
        const sector = equity.sector || 'Unknown';
        if (!sectors[sector]) {
            sectors[sector] = {
                count: 0,
                value: 0
            };
        }
        sectors[sector].count++;
        sectors[sector].value += equity.current_market_price || 0;
    });

    const totalValue = Object.values(sectors).reduce((sum, sector) => sum + sector.value, 0);
    
    let html = '';
    for (const [sector, data] of Object.entries(sectors)) {
        const percentage = totalValue > 0 ? (data.value / totalValue * 100).toFixed(1) : 0;
        html += `
            <div class="mb-2">
                <div class="d-flex justify-content-between">
                    <span>${escapeHtml(sector)}</span>
                    <span class="text-primary">$${data.value.toFixed(2)}</span>
                </div>
                <div class="progress">
                    <div class="progress-bar bg-info" style="width: ${percentage}%"></div>
                </div>
            </div>
        `;
    }
    
    $('#sectorDistributionList').html(html || '<p class="text-muted">No sector data available</p>');
}

// Update portfolio chart
function updatePortfolioChart(customers) {
    if (!customers || customers.length === 0) {
        $('#portfolioChart').hide();
        $('#portfolioChartNoData').show();
        return;
    }

    $('#portfolioChart').show();
    $('#portfolioChartNoData').hide();

    const labels = customers.map(c => c.name);
    const data = customers.map(customer => {
        let total = 0;
        (customer.investments || []).forEach(inv => {
            total += inv.quantity * inv.purchase_price;
        });
        return total;
    });

    if (portfolioChart) {
        portfolioChart.destroy();
    }

    const ctx = document.getElementById('portfolioChart').getContext('2d');
    portfolioChart = new Chart(ctx, {
        type: 'pie',
        data: {
            labels: labels,
            datasets: [{
                data: data,
                backgroundColor: [
                    '#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0', '#9966FF',
                    '#FF9F40', '#FF6384', '#C9CBCF', '#4BC0C0', '#FFCE56'
                ]
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });
}

// Update performance chart
function updatePerformanceChart(data) {
    if (!data || !data.labels || data.labels.length === 0) {
        $('#performanceChart').hide();
        $('#performanceChartNoData').show();
        return;
    }

    $('#performanceChart').show();
    $('#performanceChartNoData').hide();

    if (performanceChart) {
        performanceChart.destroy();
    }

    const ctx = document.getElementById('performanceChart').getContext('2d');
    performanceChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: data.labels,
            datasets: [{
                label: 'Portfolio Value',
                data: data.data,
                borderColor: '#36A2EB',
                backgroundColor: 'rgba(54, 162, 235, 0.2)',
                tension: 0.1,
                fill: true
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: false,
                    ticks: {
                        callback: function(value) {
                            return '$' + value.toLocaleString();
                        }
                    }
                }
            }
        }
    });
}

// Helper function to escape HTML
function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

// Helper function to show error
function showError(message) {
    $('#errorAlert').text(message).show();
    setTimeout(function() {
        $('#errorAlert').fadeOut();
    }, 5000);
}
</script>
@endpush