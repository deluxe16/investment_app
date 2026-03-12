// dashboard-api.js - jQuery API calls for dashboard

$(document).ready(function() {
    
    // Base URL for API - adjust if needed
    const apiBaseUrl = 'http://localhost:8000/api'; // Change port if yours is different
    
    // Load customers data
    function loadCustomers() {
        $.ajax({
            url: apiBaseUrl + '/customers',
            method: 'GET',
            data: {
                per_page: 10
            },
            success: function(response) {
                console.log('Customers loaded:', response);
                updateCustomersTable(response.data);
            },
            error: function(xhr, status, error) {
                console.error('Error loading customers:', error);
                $('#customers-table-body').html('<tr><td colspan="6" class="text-center text-danger">Failed to load customers</td></tr>');
            }
        });
    }
    
    // Load investments data
    function loadInvestments() {
        $.ajax({
            url: apiBaseUrl + '/investments',
            method: 'GET',
            success: function(response) {
                console.log('Investments loaded:', response);
                updateRecentInvestments(response.data);
            },
            error: function(xhr, status, error) {
                console.error('Error loading investments:', error);
                $('#recent-investments-list').html('<p class="text-danger">Failed to load investments</p>');
            }
        });
    }
    
    // Load investment summary
    function loadInvestmentSummary() {
        $.ajax({
            url: apiBaseUrl + '/investments/summary',
            method: 'GET',
            success: function(response) {
                console.log('Summary loaded:', response);
                updateSummaryCards(response);
            },
            error: function(xhr, status, error) {
                console.error('Error loading summary:', error);
            }
        });
    }
    
    // Load equities
    function loadEquities() {
        $.ajax({
            url: apiBaseUrl + '/equities',
            method: 'GET',
            success: function(response) {
                console.log('Equities loaded:', response);
                updateSectorDistribution(response.data);
            },
            error: function(xhr, status, error) {
                console.error('Error loading equities:', error);
            }
        });
    }
    
    // Update customers table
    function updateCustomersTable(customers) {
        let html = '';
        if (customers && customers.length > 0) {
            customers.forEach(customer => {
                html += `
                    <tr>
                        <td>
                            <strong>${customer.name}</strong><br>
                            <small class="text-muted">${customer.email}</small>
                        </td>
                        <td class="text-end">${customer.investments_count || 0}</td>
                        <td class="text-end">$${calculateTotalHolding(customer).toFixed(2)}</td>
                        <td class="text-end">$${calculateMarketValue(customer).toFixed(2)}</td>
                        <td class="text-end ${calculateGainLoss(customer) >= 0 ? 'positive' : 'negative'}">
                            $${calculateGainLoss(customer).toFixed(2)}
                        </td>
                        <td class="text-end">
                            <span class="${calculatePerformance(customer) >= 0 ? 'positive' : 'negative'}">
                                ${calculatePerformance(customer)}%
                            </span>
                            <div class="progress mt-2">
                                <div class="progress-bar ${calculatePerformance(customer) >= 0 ? 'bg-success' : 'bg-danger'}" 
                                     style="width: ${Math.min(Math.abs(calculatePerformance(customer)), 100)}%"></div>
                            </div>
                        </td>
                    </tr>
                `;
            });
        } else {
            html = '<tr><td colspan="6" class="text-center">No customers found</td></tr>';
        }
        $('#customers-table-body').html(html);
    }
    
    // Update recent investments
    function updateRecentInvestments(investments) {
        let html = '';
        if (investments && investments.length > 0) {
            investments.slice(0, 5).forEach(investment => {
                html += `
                    <div class="mb-3">
                        <div class="d-flex justify-content-between">
                            <div>
                                <strong>${investment.equity?.symbol || 'N/A'}</strong><br>
                                <small>${investment.customer?.name || 'N/A'}</small>
                            </div>
                            <div class="text-end">
                                <strong>$${(investment.quantity * investment.purchase_price).toFixed(2)}</strong><br>
                                <small>${new Date(investment.created_at).toLocaleDateString()}</small>
                            </div>
                        </div>
                        ${!investment.last ? '<hr class="my-2">' : ''}
                    </div>
                `;
            });
        } else {
            html = '<p class="text-muted">No recent investments</p>';
        }
        $('#recent-investments-list').html(html);
    }
    
    // Update summary cards
    function updateSummaryCards(summary) {
        $('#total-portfolio-value').text('$' + (summary.total_portfolio_value || 0).toFixed(2));
        $('#total-investments').text(summary.total_investments || 0);
        $('#total-customers').text(summary.total_customers || 0);
        // Calculate gain/loss (you'll need to implement this based on your data)
        $('#total-gain-loss').text('$' + (summary.total_gain_loss || 0).toFixed(2));
    }
    
    // Update sector distribution
    function updateSectorDistribution(equities) {
        // Group by sector and calculate totals
        const sectors = {};
        if (equities && equities.length > 0) {
            equities.forEach(equity => {
                if (!sectors[equity.sector]) {
                    sectors[equity.sector] = {
                        count: 0,
                        value: 0
                    };
                }
                sectors[equity.sector].count++;
                sectors[equity.sector].value += equity.current_market_price || 0;
            });
        }
        
        let html = '';
        const totalValue = Object.values(sectors).reduce((sum, sector) => sum + sector.value, 0);
        
        for (const [sector, data] of Object.entries(sectors)) {
            const percentage = totalValue > 0 ? (data.value / totalValue * 100).toFixed(1) : 0;
            html += `
                <div class="mb-2">
                    <div class="d-flex justify-content-between">
                        <span>${sector}</span>
                        <span class="text-primary">$${data.value.toFixed(2)}</span>
                    </div>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: ${percentage}%"></div>
                    </div>
                </div>
            `;
        }
        
        if (html === '') {
            html = '<p class="text-muted">No sector data available</p>';
        }
        
        $('#sector-distribution').html(html);
    }
    
    // Helper functions for calculations
    function calculateTotalHolding(customer) {
        if (!customer.investments) return 0;
        return customer.investments.reduce((total, inv) => {
            return total + (inv.quantity * inv.purchase_price);
        }, 0);
    }
    
    function calculateMarketValue(customer) {
        if (!customer.investments) return 0;
        return customer.investments.reduce((total, inv) => {
            return total + (inv.quantity * (inv.equity?.current_market_price || inv.purchase_price));
        }, 0);
    }
    
    function calculateGainLoss(customer) {
        return calculateMarketValue(customer) - calculateTotalHolding(customer);
    }
    
    function calculatePerformance(customer) {
        const holding = calculateTotalHolding(customer);
        if (holding === 0) return 0;
        return ((calculateMarketValue(customer) - holding) / holding * 100).toFixed(2);
    }
    
    // Load all data on page ready
    loadCustomers();
    loadInvestments();
    loadInvestmentSummary();
    loadEquities();
    
    // Refresh data every 30 seconds
    setInterval(function() {
        loadCustomers();
        loadInvestments();
        loadInvestmentSummary();
        loadEquities();
    }, 30000);
});