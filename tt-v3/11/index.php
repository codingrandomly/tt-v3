<?php
// UNIT I: Server-Side Execution
require_once 'auth.php'; 
// NOTE: The function require_login() has been REMOVED to allow public access.
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TrendTracker - Stock Screening & Analysis</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        /* Custom CSS to handle page visibility and active nav state */
        .page { display: none; min-height: calc(100vh - 64px); }
        .page.active { display: block; }
        .nav-menu a.active-nav { 
            color: white !important; 
            background-color: #1d4ed8 !important; /* Tailwind's blue-700 */
            box-shadow: 0 1px 2px 0 rgb(0 0 0 / 0.05); 
        }
        /* Modal visibility handled by JS adding 'is-visible' */
        .modal { display: none; }
        .modal.is-visible { display: block; }
    </style>
</head>
<body class="font-sans bg-gray-50 text-gray-800">
    <div id="loading-overlay" class="loading fixed top-0 left-0 w-full h-full bg-white z-[5000] hidden flex-col items-center justify-center space-y-4 text-lg">
        <i class="fas fa-spinner fa-3x text-blue-600 fa-spin"></i>
        <span>Loading Market Data...</span>
    </div>

    <nav class="navbar bg-white border-b border-gray-200 sticky top-0 z-10 shadow-sm">
        <div class="nav-container max-w-6xl mx-auto px-4 flex justify-between items-center h-16">
            <div class="nav-brand flex items-center space-x-2 font-bold text-xl text-blue-600 cursor-pointer transition duration-200 hover:text-blue-800" onclick="showPage('home')">
                <i class="fas fa-chart-line"></i>
                <span>TrendTracker</span>
            </div>
            
            <div class="nav-menu flex space-x-6">
                <a href="index.php" class="nav-link text-gray-600 font-medium px-3 py-2 rounded-lg transition duration-200 hover:text-blue-600 hover:bg-gray-100" onclick="showPage('home')">Home</a>
                <a href="#" class="nav-link text-gray-600 font-medium px-3 py-2 rounded-lg transition duration-200 hover:text-blue-600 hover:bg-gray-100" onclick="showPage('screens')">Screens</a>
                <a href="#" class="nav-link text-gray-600 font-medium px-3 py-2 rounded-lg transition duration-200 hover:text-blue-600 hover:bg-gray-100" onclick="showPage('portfolio')">Portfolio</a>
                <a href="#" class="nav-link text-gray-600 font-medium px-3 py-2 rounded-lg transition duration-200 hover:text-blue-600 hover:bg-gray-100" onclick="showPage('news')">News</a>
                <a href="#" class="nav-link text-gray-600 font-medium px-3 py-2 rounded-lg transition duration-200 hover:text-blue-600 hover:bg-gray-100" onclick="showPage('tools')">Tools</a>
                
                <?php
                if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
                    echo '<a href="auth.php?action=logout" class="text-gray-600 font-medium px-3 py-2 rounded-lg hover:text-red-600 hover:bg-gray-100">Logout</a>'; 
                } else {
                    // Login link now opens the modal via JavaScript
                    echo '<a href="#" onclick="openLoginModal(event)" class="text-gray-600 font-medium px-3 py-2 rounded-lg hover:text-blue-600 hover:bg-gray-100">Login</a>';
                }
                ?>
            </div>
        </div>
    </nav>

    <div id="homepage" class="page active">
        <div class="hero-section bg-gradient-to-r from-blue-600 to-blue-800 text-white py-12 text-center">
            <div class="container max-w-6xl mx-auto px-4">
                <h1 class="text-4xl font-bold mb-4 leading-tight">Stock Analysis Made Simple</h1>
                <p class="text-xl mb-12 opacity-90">Search, analyze, and screen stocks with powerful financial data.</p>
                
                <div class="search-container max-w-xl mx-auto relative mb-8">
                    <div class="search-box flex items-center bg-white p-2 rounded-xl shadow-xl focus-within:ring-4 focus-within:ring-white/40 transition duration-300">
                        <i class="fas fa-search text-gray-500 text-lg px-2"></i>
                        <input type="text" id="company-search" placeholder="Search for a company by name or ticker..." autocomplete="off" class="flex-grow border-none px-1 py-1 text-lg text-gray-800 outline-none">
                        <div id="search-dropdown" class="search-dropdown absolute top-full left-0 right-0 bg-white rounded-b-xl shadow-xl z-10 max-h-96 overflow-y-auto border-t border-gray-200">
                            </div>
                    </div>
                </div>
                
                <div class="quick-filter-container flex justify-center gap-4 mt-8 flex-wrap">
                    <button class="quick-filter-btn bg-white text-blue-600 border-none px-5 py-3 rounded-xl font-semibold text-lg cursor-pointer shadow-md transition duration-200 hover:bg-gray-100 hover:translate-y-[-2px] hover:shadow-lg flex items-center space-x-2" onclick="showPage('screens'); applyPresetFilter('low-pe')">
                        <i class="fas fa-chart-line"></i> <span>Low PE Value Stocks</span>
                    </button>
                    <button class="quick-filter-btn bg-white text-blue-600 border-none px-5 py-3 rounded-xl font-semibold text-lg cursor-pointer shadow-md transition duration-200 hover:bg-gray-100 hover:translate-y-[-2px] hover:shadow-lg flex items-center space-x-2" onclick="showPage('screens'); applyPresetFilter('high-growth')">
                        <i class="fas fa-rocket"></i> <span>High Growth Potential</span>
                    </button>
                    <button class="quick-filter-btn bg-white text-blue-600 border-none px-5 py-3 rounded-xl font-semibold text-lg cursor-pointer shadow-md transition duration-200 hover:bg-gray-100 hover:translate-y-[-2px] hover:shadow-lg flex items-center space-x-2" onclick="showPage('portfolio')">
                        <i class="fas fa-briefcase"></i> <span>View My Portfolio</span>
                    </button>
                </div>
            </div>
        </div>

        <div class="container max-w-6xl mx-auto px-4">
            <div class="market-summary-section py-8 border-b border-gray-200 mb-4">
                <h2 class="text-center text-2xl font-bold text-gray-800">Today's Market Snapshot</h2>
                <div class="market-indices-grid flex justify-center gap-8 mt-6">
                    <div class="market-card bg-white p-6 rounded-xl shadow-md text-center min-w-[200px] border border-gray-200">
                        <h4 class="text-gray-600 font-medium mb-2 uppercase text-sm">SENSEX</h4>
                        <p id="index-sensex-price" class="text-3xl font-bold text-gray-800 mb-1">0.00</p>
                        <span id="index-sensex-change" class="change font-semibold text-green-600 text-base">0.00%</span>
                    </div>
                    <div class="market-card bg-white p-6 rounded-xl shadow-md text-center min-w-[200px] border border-gray-200">
                        <h4 class="text-gray-600 font-medium mb-2 uppercase text-sm">NIFTY 50</h4>
                        <p id="index-nifty-price" class="text-3xl font-bold text-gray-800 mb-1">0.00</p>
                        <span id="index-nifty-change" class="change font-semibold text-red-600 text-base">0.00%</span>
                    </div>
                </div>
            </div>
            
            <div class="features-section py-12">
                <h2 class="text-center text-2xl font-bold text-gray-800">Powerful Stock Analysis Tools</h2>
                <div class="features-grid grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mt-8">
                    <div class="feature-card bg-white p-6 rounded-xl shadow-md text-center cursor-pointer transition duration-300 hover:translate-y-[-4px] hover:shadow-lg border border-gray-200 hover:border-blue-600" onclick="showPage('screens')">
                        <i class="fas fa-filter text-4xl text-blue-600 mb-4"></i>
                        <h3 class="text-xl font-semibold mb-1 text-gray-800">Stock Screener</h3>
                        <p class="text-gray-600">Filter stocks based on financial ratios and custom queries</p>
                    </div>
                    <div class="feature-card bg-white p-6 rounded-xl shadow-md text-center cursor-pointer transition duration-300 hover:translate-y-[-4px] hover:shadow-lg border border-gray-200 hover:border-blue-600">
                        <i class="fas fa-chart-bar text-4xl text-blue-600 mb-4"></i>
                        <h3 class="text-xl font-semibold mb-1 text-gray-800">Financial Analysis</h3>
                        <p class="text-gray-600">Comprehensive P&L, Balance Sheet, and Cash Flow analysis</p>
                    </div>
                    <div class="feature-card bg-white p-6 rounded-xl shadow-md text-center cursor-pointer transition duration-300 hover:translate-y-[-4px] hover:shadow-lg border border-gray-200 hover:border-blue-600">
                        <i class="fas fa-robot text-4xl text-blue-600 mb-4"></i>
                        <h3 class="text-xl font-semibold mb-1 text-gray-800">AI Assistant</h3>
                        <p class="text-gray-600">Get instant answers to your financial analysis questions</p>
                    </div>
                    <div class="feature-card bg-white p-6 rounded-xl shadow-md text-center cursor-pointer transition duration-300 hover:translate-y-[-4px] hover:shadow-lg border border-gray-200 hover:border-blue-600" onclick="showPage('portfolio')">
                        <i class="fas fa-briefcase text-4xl text-blue-600 mb-4"></i>
                        <h3 class="text-xl font-semibold mb-1 text-gray-800">Portfolio Tracker</h3>
                        <p class="text-gray-600">Track and analyze your investment portfolio performance</p>
                    </div>
                    <div class="feature-card bg-white p-6 rounded-xl shadow-md text-center cursor-pointer transition duration-300 hover:translate-y-[-4px] hover:shadow-lg border border-gray-200 hover:border-blue-600" onclick="showPage('news')">
                        <i class="fas fa-newspaper text-4xl text-blue-600 mb-4"></i>
                        <h3 class="text-xl font-semibold mb-1 text-gray-800">Market News</h3>
                        <p class="text-gray-600">Stay updated with latest financial news and market insights</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="company-page" class="page">
        <div class="container max-w-6xl mx-auto px-4">
            <div class="company-header bg-white p-6 rounded-xl shadow-md my-4">
                <button class="back-btn bg-gray-100 border-none px-4 py-2 rounded-lg text-gray-600 cursor-pointer transition duration-200 hover:bg-blue-600 hover:text-white mb-4" onclick="showPage('home')">
                    <i class="fas fa-arrow-left"></i> Back to Home
                </button>
                
                <div class="company-info">
                    <h1 id="company-name" class="text-3xl font-bold mb-1">Company Name</h1>
                    <div class="company-meta flex items-center space-x-4 flex-wrap">
                        <span id="company-ticker" class="px-2 py-1 rounded bg-gray-100 text-gray-600 font-medium">TICKER</span>
                        <span class="price bg-blue-600 text-white text-xl px-2 py-1 rounded font-semibold">₹0.00</span>
                        <span class="change font-semibold text-lg text-green-600" id="company-change">0.00%</span> 
                    </div>
                </div>
            </div>

            <div class="ratios-section bg-white p-6 rounded-xl shadow-md my-4">
                <h3 class="text-2xl font-semibold mb-4 text-gray-800">Key Ratios</h3>
                <div class="ratios-grid grid grid-cols-2 md:grid-cols-6 gap-4">
                    <div class="ratio-card bg-gray-100 p-4 rounded-lg text-center transition duration-200 hover:bg-gray-200 hover:translate-y-[-2px]">
                        <h4 class="text-gray-600 text-xs font-medium mb-1 uppercase tracking-wider">Market Cap</h4>
                        <p id="market-cap" class="text-xl font-bold text-gray-800">₹0 Cr</p>
                    </div>
                    <div class="ratio-card bg-gray-100 p-4 rounded-lg text-center transition duration-200 hover:bg-gray-200 hover:translate-y-[-2px]">
                        <h4 class="text-gray-600 text-xs font-medium mb-1 uppercase tracking-wider">P/E Ratio</h4>
                        <p id="pe-ratio" class="text-xl font-bold text-gray-800">0.0</p>
                    </div>
                    <div class="ratio-card bg-gray-100 p-4 rounded-lg text-center transition duration-200 hover:bg-gray-200 hover:translate-y-[-2px]">
                        <h4 class="text-gray-600 text-xs font-medium mb-1 uppercase tracking-wider">ROE</h4>
                        <p id="roe" class="text-xl font-bold text-gray-800">0.0%</p>
                    </div>
                    <div class="ratio-card bg-gray-100 p-4 rounded-lg text-center transition duration-200 hover:bg-gray-200 hover:translate-y-[-2px]">
                        <h4 class="text-gray-600 text-xs font-medium mb-1 uppercase tracking-wider">Debt/Equity</h4>
                        <p id="debt-equity" class="text-xl font-bold text-gray-800">0.0</p>
                    </div>
                    <div class="ratio-card bg-gray-100 p-4 rounded-lg text-center transition duration-200 hover:bg-gray-200 hover:translate-y-[-2px]">
                        <h4 class="text-gray-600 text-xs font-medium mb-1 uppercase tracking-wider">Revenue</h4>
                        <p id="revenue" class="text-xl font-bold text-gray-800">₹0 Cr</p>
                    </div>
                    <div class="ratio-card bg-gray-100 p-4 rounded-lg text-center transition duration-200 hover:bg-gray-200 hover:translate-y-[-2px]">
                        <h4 class="text-gray-600 text-xs font-medium mb-1 uppercase tracking-wider">Net Profit</h4>
                        <p id="net-profit" class="text-xl font-bold text-gray-800">₹0 Cr</p>
                    </div>
                </div>
            </div>

            <div class="chart-section bg-white p-6 rounded-xl shadow-md my-4">
                <h3 class="text-2xl font-semibold mb-4 text-gray-800">Price Chart</h3>
                <div class="chart-controls flex gap-2 mb-4 flex-wrap">
                    <button class="active bg-blue-600 text-white border border-blue-600 px-3 py-1.5 rounded-lg font-medium cursor-pointer transition duration-200 hover:bg-blue-800" onclick="loadChart('1Y')">1Y</button>
                    <button class="bg-gray-100 text-gray-600 border border-gray-300 px-3 py-1.5 rounded-lg font-medium cursor-pointer transition duration-200 hover:bg-gray-200 hover:border-blue-600" onclick="loadChart('1M')">1M</button>
                    <button class="bg-gray-100 text-gray-600 border border-gray-300 px-3 py-1.5 rounded-lg font-medium cursor-pointer transition duration-200 hover:bg-gray-200 hover:border-blue-600" onclick="loadChart('3M')">3M</button>
                    <button class="bg-gray-100 text-gray-600 border border-gray-300 px-3 py-1.5 rounded-lg font-medium cursor-pointer transition duration-200 hover:bg-gray-200 hover:border-blue-600" onclick="loadChart('6M')">6M</button>
                    <button class="bg-gray-100 text-gray-600 border border-gray-300 px-3 py-1.5 rounded-lg font-medium cursor-pointer transition duration-200 hover:bg-gray-200 hover:border-blue-600" onclick="loadChart('5Y')">5Y</button>
                </div>
                <div class="chart-container relative h-96 w-full">
                    <canvas id="price-chart"></canvas>
                </div>
            </div>

            <div class="chart-section bg-white p-6 rounded-xl shadow-md my-4">
                <h3 class="text-2xl font-semibold mb-4 text-gray-800">Financial Ratios Trend</h3>
                <div class="chart-container relative h-96 w-full">
                    <canvas id="ratios-chart"></canvas>
                </div>
            </div>

            <div class="peer-comparison bg-white p-6 rounded-xl shadow-md my-4">
                <h3 class="text-2xl font-semibold mb-4 text-gray-800">Peer Comparison</h3>
                <div class="peer-table-container overflow-x-auto rounded-lg border border-gray-200">
                    <table class="peer-table w-full border-collapse bg-white">
                        <thead>
                            <tr class="bg-gray-100">
                                <th class="p-3 text-left font-semibold text-gray-800 border-b-2 border-gray-200">Company</th>
                                <th class="p-3 text-left font-semibold text-gray-800 border-b-2 border-gray-200">Market Cap</th>
                                <th class="p-3 text-left font-semibold text-gray-800 border-b-2 border-gray-200">P/E</th>
                                <th class="p-3 text-left font-semibold text-gray-800 border-b-2 border-gray-200">ROE</th>
                                <th class="p-3 text-left font-semibold text-gray-800 border-b-2 border-gray-200">Revenue Growth</th>
                                <th class="p-3 text-left font-semibold text-gray-800 border-b-2 border-gray-200">Debt/Equity</th>
                            </tr>
                        </thead>
                        <tbody id="peer-comparison-data">
                            </tbody>
                    </table>
                </div>
            </div>

            <div class="tabs flex bg-white rounded-t-xl shadow-md overflow-hidden mt-4">
                <button class="tab flex-1 p-3 border-none bg-blue-600 text-white cursor-pointer transition duration-200 font-medium border-r border-gray-300 hover:bg-blue-700 active" onclick="showTab(event, 'profit-loss')">Profit & Loss</button>
                <button class="tab flex-1 p-3 border-none bg-gray-100 text-gray-600 cursor-pointer transition duration-200 font-medium border-r border-gray-300 hover:bg-gray-200 hover:text-gray-800" onclick="showTab(event, 'balance-sheet')">Balance Sheet</button>
                <button class="tab flex-1 p-3 border-none bg-gray-100 text-gray-600 cursor-pointer transition duration-200 font-medium hover:bg-gray-200 hover:text-gray-800" onclick="showTab(event, 'cash-flow')">Cash Flow</button>
            </div>

            <div id="profit-loss-tab" class="tab-content active bg-white p-6 rounded-b-xl shadow-md">
                <div class="financial-table-container overflow-x-auto rounded-lg border border-gray-200">
                    <table class="financial-table w-full border-collapse bg-white">
                        <thead>
                            <tr class="bg-gray-100">
                                <th class="p-3 text-left font-semibold text-gray-800 border-b-2 border-gray-200 sticky top-0">Particulars</th>
                                <th class="p-3 text-left font-semibold text-gray-800 border-b-2 border-gray-200 sticky top-0">2024</th>
                                <th class="p-3 text-left font-semibold text-gray-800 border-b-2 border-gray-200 sticky top-0">2023</th>
                                <th class="p-3 text-left font-semibold text-gray-800 border-b-2 border-gray-200 sticky top-0">2022</th>
                                <th class="p-3 text-left font-semibold text-gray-800 border-b-2 border-gray-200 sticky top-0">2021</th>
                                <th class="p-3 text-left font-semibold text-gray-800 border-b-2 border-gray-200 sticky top-0">2020</th>
                            </tr>
                        </thead>
                        <tbody id="profit-loss-data">
                            </tbody>
                    </table>
                </div>
            </div>

            <div id="balance-sheet-tab" class="tab-content bg-white p-6 rounded-b-xl shadow-md">
                <div class="financial-table-container overflow-x-auto rounded-lg border border-gray-200">
                    <table class="financial-table w-full border-collapse bg-white">
                        <thead>
                            <tr class="bg-gray-100">
                                <th class="p-3 text-left font-semibold text-gray-800 border-b-2 border-gray-200 sticky top-0">Particulars</th>
                                <th class="p-3 text-left font-semibold text-gray-800 border-b-2 border-gray-200 sticky top-0">2024</th>
                                <th class="p-3 text-left font-semibold text-gray-800 border-b-2 border-gray-200 sticky top-0">2023</th>
                                <th class="p-3 text-left font-semibold text-gray-800 border-b-2 border-gray-200 sticky top-0">2022</th>
                                <th class="p-3 text-left font-semibold text-gray-800 border-b-2 border-gray-200 sticky top-0">2021</th>
                                <th class="p-3 text-left font-semibold text-gray-800 border-b-2 border-gray-200 sticky top-0">2020</th>
                            </tr>
                        </thead>
                        <tbody id="balance-sheet-data">
                            </tbody>
                    </table>
                </div>
            </div>

            <div id="cash-flow-tab" class="tab-content bg-white p-6 rounded-b-xl shadow-md">
                <div class="financial-table-container overflow-x-auto rounded-lg border border-gray-200">
                    <table class="financial-table w-full border-collapse bg-white">
                        <thead>
                            <tr class="bg-gray-100">
                                <th class="p-3 text-left font-semibold text-gray-800 border-b-2 border-gray-200 sticky top-0">Particulars</th>
                                <th class="p-3 text-left font-semibold text-gray-800 border-b-2 border-gray-200 sticky top-0">2024</th>
                                <th class="p-3 text-left font-semibold text-gray-800 border-b-2 border-gray-200 sticky top-0">2023</th>
                                <th class="p-3 text-left font-semibold text-gray-800 border-b-2 border-gray-200 sticky top-0">2022</th>
                                <th class="p-3 text-left font-semibold text-gray-800 border-b-2 border-gray-200 sticky top-0">2021</th>
                                <th class="p-3 text-left font-semibold text-gray-800 border-b-2 border-gray-200 sticky top-0">2020</th>
                            </tr>
                        </thead>
                        <tbody id="cash-flow-data">
                            </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div id="screens-page" class="page">
        <div class="container max-w-6xl mx-auto px-4">
            <div class="screens-header bg-white p-6 rounded-xl shadow-md my-4">
                <button class="back-btn bg-gray-100 border-none px-4 py-2 rounded-lg text-gray-600 cursor-pointer transition duration-200 hover:bg-blue-600 hover:text-white mb-4" onclick="showPage('home')">
                    <i class="fas fa-arrow-left"></i> Back to Home
                </button>
                <h1 class="text-3xl font-bold">Stock Screener</h1>
                <p class="text-gray-600 text-lg">Filter and analyze stocks using powerful screening tools</p>
            </div>

            <div class="screens-content grid grid-cols-1 lg:grid-cols-[300px_1fr] gap-6 mb-12">
                <div class="screens-sidebar bg-white p-6 rounded-xl shadow-md h-fit">
                    <h3 class="text-xl font-semibold mb-4 text-gray-800">Pre-made Screens</h3>
                    <div class="screen-list mb-6">
                        <div class="screen-item flex items-center space-x-2 p-3 rounded-lg cursor-pointer transition duration-200 hover:bg-gray-100 hover:text-blue-600" onclick="applyPresetFilter('high-growth')">
                            <i class="fas fa-rocket text-blue-600 w-4"></i>
                            <span>High Growth Stocks</span>
                        </div>
                        <div class="screen-item flex items-center space-x-2 p-3 rounded-lg cursor-pointer transition duration-200 hover:bg-gray-100 hover:text-blue-600" onclick="applyPresetFilter('low-pe')">
                            <i class="fas fa-chart-line text-blue-600 w-4"></i>
                            <span>Low PE Stocks</span>
                        </div>
                        <div class="screen-item flex items-center space-x-2 p-3 rounded-lg cursor-pointer transition duration-200 hover:bg-gray-100 hover:text-blue-600" onclick="applyPresetFilter('high-dividend')">
                            <i class="fas fa-coins text-blue-600 w-4"></i>
                            <span>High Dividend Stocks</span>
                        </div>
                        <div class="screen-item flex items-center space-x-2 p-3 rounded-lg cursor-pointer transition duration-200 hover:bg-gray-100 hover:text-blue-600" onclick="applyPresetFilter('large-cap')">
                            <i class="fas fa-building text-blue-600 w-4"></i>
                            <span>Large Cap Stocks</span>
                        </div>
                        <div class="screen-item flex items-center space-x-2 p-3 rounded-lg cursor-pointer transition duration-200 hover:bg-gray-100 hover:text-blue-600" onclick="applyPresetFilter('all')">
                            <i class="fas fa-list text-blue-600 w-4"></i>
                            <span>All Stocks</span>
                        </div>
                    </div>

                    <h3 class="text-xl font-semibold mb-4 text-gray-800">Query Builder</h3>
                    <div class="query-builder">
                        <textarea id="custom-query" placeholder="Example: MarketCap > 500000000000 AND PE < 20 AND ROE > 15" rows="4" class="w-full p-3 border border-gray-300 rounded-lg resize-y font-mono text-sm mb-4 focus:outline-none focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10"></textarea>
                        <button class="apply-filter-btn w-full bg-blue-600 text-white border-none p-3 rounded-lg font-semibold cursor-pointer transition duration-200 hover:bg-blue-800" onclick="applyCustomFilter()">Apply Filter</button>
                        <div class="query-hint mt-4 text-sm text-gray-600 text-left leading-relaxed">
                            Use these fields: 
                            <span class="hint-tag inline-block bg-gray-100 text-blue-800 px-1.5 py-0.5 rounded text-xs font-semibold font-mono mt-1 mr-1">MarketCap</span>
                            <span class="hint-tag inline-block bg-gray-100 text-blue-800 px-1.5 py-0.5 rounded text-xs font-semibold font-mono mt-1 mr-1">PE</span>
                            <span class="hint-tag inline-block bg-gray-100 text-blue-800 px-1.5 py-0.5 rounded text-xs font-semibold font-mono mt-1 mr-1">ROE</span>
                            <span class="hint-tag inline-block bg-gray-100 text-blue-800 px-1.5 py-0.5 rounded text-xs font-semibold font-mono mt-1 mr-1">Dividend</span>
                            <span class="hint-tag inline-block bg-gray-100 text-blue-800 px-1.5 py-0.5 rounded text-xs font-semibold font-mono mt-1 mr-1">Growth</span>
                            <span class="hint-tag inline-block bg-gray-100 text-blue-800 px-1.5 py-0.5 rounded text-xs font-semibold font-mono mt-1 mr-1">SalesGrowth</span>
                            <span class="hint-tag inline-block bg-gray-100 text-blue-800 px-1.5 py-0.5 rounded text-xs font-semibold font-mono mt-1 mr-1">Price</span>
                        </div>
                        </div>
                </div>

                <div class="screens-main bg-white rounded-xl shadow-md overflow-hidden">
                    <div class="results-header p-4 border-b border-gray-200 flex justify-between items-center">
                        <h3 id="results-title" class="text-2xl font-semibold">All Stocks</h3>
                        <span id="results-count" class="text-gray-600 font-medium">0 companies found</span>
                    </div>

                    <div class="table-container overflow-x-auto">
                        <table class="stock-table w-full border-collapse">
                            <thead>
                                <tr class="bg-gray-100">
                                    <th onclick="sortTable('name')" class="p-3 text-left font-semibold text-gray-800 border-b border-gray-300 cursor-pointer hover:bg-gray-200 user-select-none transition duration-200">
                                        Company <i class="fas fa-sort text-gray-400 text-xs ml-1"></i>
                                    </th>
                                    <th onclick="sortTable('marketCap')" class="p-3 text-left font-semibold text-gray-800 border-b border-gray-300 cursor-pointer hover:bg-gray-200 user-select-none transition duration-200">
                                        Market Cap <i class="fas fa-sort text-gray-400 text-xs ml-1"></i>
                                    </th>
                                    <th onclick="sortTable('pe')" class="p-3 text-left font-semibold text-gray-800 border-b border-gray-300 cursor-pointer hover:bg-gray-200 user-select-none transition duration-200">
                                        P/E <i class="fas fa-sort text-gray-400 text-xs ml-1"></i>
                                    </th>
                                    <th onclick="sortTable('roe')" class="p-3 text-left font-semibold text-gray-800 border-b border-gray-300 cursor-pointer hover:bg-gray-200 user-select-none transition duration-200">
                                        ROE <i class="fas fa-sort text-gray-400 text-xs ml-1"></i>
                                    </th>
                                    <th onclick="sortTable('dividend')" class="p-3 text-left font-semibold text-gray-800 border-b border-gray-300 cursor-pointer hover:bg-gray-200 user-select-none transition duration-200">
                                        Dividend % <i class="fas fa-sort text-gray-400 text-xs ml-1"></i>
                                    </th>
                                    <th onclick="sortTable('growth')" class="p-3 text-left font-semibold text-gray-800 border-b border-gray-300 cursor-pointer hover:bg-gray-200 user-select-none transition duration-200">
                                        Profit Growth <i class="fas fa-sort text-gray-400 text-xs ml-1"></i>
                                    </th>
                                    <th onclick="sortTable('salesGrowth')" class="p-3 text-left font-semibold text-gray-800 border-b border-gray-300 cursor-pointer hover:bg-gray-200 user-select-none transition duration-200">
                                        Sales Growth <i class="fas fa-sort text-gray-400 text-xs ml-1"></i>
                                    </th>
                                    <th onclick="sortTable('price')" class="p-3 text-left font-semibold text-gray-800 border-b border-gray-300 cursor-pointer hover:bg-gray-200 user-select-none transition duration-200">
                                        Price <i class="fas fa-sort text-gray-400 text-xs ml-1"></i>
                                    </th>
                                </tr>
                            </thead>
                            <tbody id="stock-table-body">
                                </tbody>
                        </table>
                    </div>

                    <div class="pagination p-4 flex justify-between items-center border-t border-gray-200">
                        <button id="prev-btn" onclick="previousPage()" class="bg-blue-600 text-white border-none px-4 py-2 rounded-lg cursor-pointer transition duration-200 hover:bg-blue-800 flex items-center space-x-1 disabled:bg-gray-400" disabled>
                            <i class="fas fa-chevron-left"></i> <span>Previous</span>
                        </button>
                        <span id="page-info" class="font-medium text-gray-600">Page 1 of 1</span>
                        <button id="next-btn" onclick="nextPage()" class="bg-blue-600 text-white border-none px-4 py-2 rounded-lg cursor-pointer transition duration-200 hover:bg-blue-800 flex items-center space-x-1 disabled:bg-gray-400">
                            <span>Next</span> <i class="fas fa-chevron-right"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="portfolio-page" class="page">
        <div class="container max-w-6xl mx-auto px-4">
            <div class="page-header text-center my-8">
                <h1 class="text-3xl font-bold mb-2">Portfolio Tracker</h1>
                <p class="text-xl text-gray-600">Track and analyze your investment portfolio</p>
            </div>
            
            <div class="portfolio-summary grid grid-cols-1 md:grid-cols-3 gap-6 my-8">
                <div class="portfolio-card bg-white p-6 rounded-xl shadow-md text-center border border-gray-200">
                    <h4 class="text-gray-600 text-xs font-medium mb-2 uppercase tracking-wider">Total Value</h4>
                    <p class="portfolio-value text-3xl font-bold text-gray-800 mb-1" id="portfolio-total-value">₹0</p>
                    <span class="portfolio-change font-semibold text-base" id="portfolio-total-pnl"></span>
                </div>
                <div class="portfolio-card bg-white p-6 rounded-xl shadow-md text-center border border-gray-200">
                    <h4 class="text-gray-600 text-xs font-medium mb-2 uppercase tracking-wider">Day's Gain/Loss</h4>
                    <p class="portfolio-value text-3xl font-bold text-gray-800 mb-1" id="portfolio-day-pnl">₹+0</p>
                    <span class="portfolio-change font-semibold text-base text-green-600" id="portfolio-day-percent">0.00%</span>
                </div>
                <div class="portfolio-card bg-white p-6 rounded-xl shadow-md text-center border border-gray-200">
                    <h4 class="text-gray-600 text-xs font-medium mb-2 uppercase tracking-wider">Total Gain/Loss</h4>
                    <p class="portfolio-value text-3xl font-bold text-gray-800 mb-1" id="portfolio-absolute-pnl">₹+0</p>
                    <span class="portfolio-change font-semibold text-base text-green-600" id="portfolio-absolute-percent">0.00%</span>
                </div>
            </div>

            <div class="portfolio-chart-section bg-white p-6 rounded-xl shadow-md my-4">
                <h3 class="text-2xl font-semibold mb-4 text-gray-800">Portfolio Performance (1Y)</h3>
                <div class="chart-container relative h-96 w-full">
                    <canvas id="portfolio-chart"></canvas>
                </div>
            </div>

            <div class="holdings-section bg-white p-6 rounded-xl shadow-md my-4">
                <h3 class="text-2xl font-semibold mb-4 text-gray-800">Holdings</h3>
                <div class="table-container overflow-x-auto rounded-lg border border-gray-200">
                    <table class="stock-table w-full border-collapse">
                        <thead>
                            <tr class="bg-gray-100">
                                <th class="p-3 text-left font-semibold text-gray-800 border-b border-gray-300">Stock</th>
                                <th class="p-3 text-left font-semibold text-gray-800 border-b border-gray-300">Qty</th>
                                <th class="p-3 text-left font-semibold text-gray-800 border-b border-gray-300">Avg Price</th>
                                <th class="p-3 text-left font-semibold text-gray-800 border-b border-gray-300">Current Price</th>
                                <th class="p-3 text-left font-semibold text-gray-800 border-b border-gray-300">P&L</th>
                                <th class="p-3 text-left font-semibold text-gray-800 border-b border-gray-300">Weight</th>
                            </tr>
                        </thead>
                        <tbody id="holdings-data">
                            </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div id="news-page" class="page">
        <div class="container max-w-6xl mx-auto px-4">
            <div class="page-header text-center my-8">
                <h1 class="text-3xl font-bold mb-2">Market News</h1>
                <p class="text-xl text-gray-600">Latest financial news and market insights</p>
            </div>
            
            <div class="news-grid grid grid-cols-1 md:grid-cols-2 gap-6 mt-8">
                <div class="news-card bg-white rounded-xl shadow-md overflow-hidden transition duration-300 hover:translate-y-[-4px] hover:shadow-lg border border-gray-200">
                    <div class="news-image w-full h-52 overflow-hidden">
                        <img src="https://placehold.co/400x200/2563eb/ffffff?text=Market+Update" alt="Market News" onerror="this.onerror=null; this.src='https://placehold.co/400x200/2563eb/ffffff?text=Market+Update';" class="w-full h-full object-cover transition duration-300 hover:scale-105">
                    </div>
                    <div class="news-content p-4">
                        <h3 class="text-xl font-semibold mb-2 text-gray-800 leading-snug">Indian Markets Hit New All-Time High</h3>
                        <p class="text-gray-600 leading-relaxed mb-4">Sensex crosses 75,000 mark for the first time as banking and IT stocks lead the rally...</p>
                        <div class="news-meta flex justify-between items-center text-sm text-gray-400">
                            <span>2 hours ago</span>
                            <span class="bg-blue-600 text-white px-2 py-0.5 rounded text-xs font-medium">Market Update</span>
                        </div>
                    </div>
                </div>
                
                <div class="news-card bg-white rounded-xl shadow-md overflow-hidden transition duration-300 hover:translate-y-[-4px] hover:shadow-lg border border-gray-200">
                    <div class="news-image w-full h-52 overflow-hidden">
                         <img src="https://placehold.co/400x200/10b981/ffffff?text=Earnings+Report" alt="Tech News" onerror="this.onerror=null; this.src='https://placehold.co/400x200/10b981/ffffff?text=Earnings+Report';" class="w-full h-full object-cover transition duration-300 hover:scale-105">
                    </div>
                    <div class="news-content p-4">
                        <h3 class="text-xl font-semibold mb-2 text-gray-800 leading-snug">Tech Giants Report Strong Q4 Earnings</h3>
                        <p class="text-gray-600 leading-relaxed mb-4">Major technology companies exceed analyst expectations with robust revenue growth...</p>
                        <div class="news-meta flex justify-between items-center text-sm text-gray-400">
                            <span>4 hours ago</span>
                            <span class="bg-blue-600 text-white px-2 py-0.5 rounded text-xs font-medium">Earnings</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="tools-page" class="page">
        <div class="container max-w-6xl mx-auto px-4">
            <div class="page-header text-center my-8">
                <h1 class="text-3xl font-bold mb-2">Analysis Tools</h1>
                <p class="text-xl text-gray-600">Advanced tools for financial analysis and research</p>
            </div>
            
            <div class="tools-grid grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mt-8">
                <div class="tool-card bg-white p-6 rounded-xl shadow-md text-center transition duration-300 hover:translate-y-[-4px] hover:shadow-lg border border-gray-200">
                    <i class="fas fa-calculator text-4xl text-blue-600 mb-4"></i>
                    <h3 class="text-xl font-semibold mb-1">Ratio Calculator</h3>
                    <p class="text-gray-600">Calculate important financial ratios</p>
                </div>
                <div class="tool-card bg-white p-6 rounded-xl shadow-md text-center transition duration-300 hover:translate-y-[-4px] hover:shadow-lg border border-gray-200">
                    <i class="fas fa-chart-pie text-4xl text-blue-600 mb-4"></i>
                    <h3 class="text-xl font-semibold mb-1">Portfolio Analyzer</h3>
                    <p class="text-gray-600">Analyze your investment portfolio</p>
                </div>
            </div>
        </div>
    </div>

    <div id="about-page" class="page">
        <div class="container max-w-6xl mx-auto px-4">
            <div class="page-header text-center my-8">
                <h1 class="text-3xl font-bold mb-2">About TrendTracker</h1>
                <p class="text-xl text-gray-600">Your comprehensive stock analysis platform</p>
            </div>
            
            <div class="about-content bg-white p-8 rounded-xl shadow-md mt-6">
                <div class="about-section mb-6">
                    <h3 class="text-2xl font-semibold mb-3 text-gray-800">Our Mission</h3>
                    <p class="text-gray-600 leading-relaxed mb-4">TrendTracker provides powerful stock screening and analysis tools to help investors make informed decisions. Our platform combines comprehensive financial data with intuitive design to deliver professional-grade analysis capabilities.</p>
                </div>
                
                <div class="about-section mb-6">
                    <h3 class="text-2xl font-semibold mb-3 text-gray-800">Key Features</h3>
                    <ul class="list-none pl-0">
                        <li class="py-2 text-gray-600 relative pl-6 before:content-['✓'] before:absolute before:left-0 before:text-green-500 before:font-bold">Advanced stock screening with custom queries</li>
                        <li class="py-2 text-gray-600 relative pl-6 before:content-['✓'] before:absolute before:left-0 before:text-green-500 before:font-bold">Comprehensive financial statement analysis</li>
                        <li class="py-2 text-gray-600 relative pl-6 before:content-['✓'] before:absolute before:left-0 before:text-green-500 before:font-bold">Real-time market data and ratios</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <div id="chatbot-widget" class="chatbot-widget fixed bottom-4 right-4 w-[350px] bg-white rounded-xl shadow-2xl z-[1000] border border-gray-200">
        <div class="chatbot-header bg-blue-600 text-white p-3 rounded-t-xl cursor-pointer flex items-center space-x-2 font-semibold" onclick="toggleChatbot()">
            <i class="fas fa-robot"></i>
            <span>Financial Assistant</span>
            <i class="fas fa-chevron-up chatbot-toggle ml-auto transition duration-300"></i>
        </div>
        <div class="chatbot-body h-96 flex flex-col transition-all duration-300 overflow-hidden">
            <div class="chatbot-messages flex-1 p-3 overflow-y-auto flex flex-col space-y-3" id="chatbot-messages">
                <div class="message bot-message flex items-start space-x-2 self-start max-w-[90%]">
                    <i class="fas fa-robot bg-blue-600 text-white p-1.5 rounded-full w-6 h-6 flex items-center justify-center text-xs flex-shrink-0"></i>
                    <span class="p-2 rounded-lg text-sm leading-snug bg-gray-100">Please wait while market data is being loaded...</span>
                </div>
            </div>
            <div class="chatbot-input p-3 border-t border-gray-200 flex space-x-2">
                <input type="text" id="chatbot-input-field" placeholder="Ask about PE ratio, ROE, etc..." onkeypress="handleChatInput(event)" class="flex-1 p-2 border border-gray-300 rounded-lg outline-none focus:border-blue-600 focus:shadow-md">
                <button onclick="sendChatMessage()" class="bg-blue-600 text-white border-none p-2 rounded-lg cursor-pointer transition duration-200 hover:bg-blue-800">
                    <i class="fas fa-paper-plane"></i>
                </button>
            </div>
        </div>
    </div>
    
    <div id="login-modal" class="modal fixed z-[2000] inset-0 bg-black/40">
        <div class="modal-content bg-white m-auto p-6 rounded-xl w-11/12 max-w-md shadow-2xl">
            <div class="modal-header flex justify-between items-center border-b border-gray-200 pb-4 mb-4">
                <h2 class="text-2xl text-blue-600 font-bold">User Login</h2>
                <span class="close-btn text-gray-500 text-3xl font-bold cursor-pointer transition duration-200 hover:text-red-500" onclick="closeLoginModal()">&times;</span>
            </div>
            <p id="modal-error-message" class="error-message text-red-600 text-center mb-4" style="display: none;"></p>

            <form id="login-form">
                <div class="form-group mb-4">
                    <label for="modal-username" class="block mb-2 font-semibold text-gray-800">Username (student)</label>
                    <input type="text" id="modal-username" name="username" value="student" required class="w-full p-2 border border-gray-300 rounded-md box-border focus:border-blue-600 focus:outline-none">
                </div>
                <div class="form-group mb-4">
                    <label for="modal-password" class="block mb-2 font-semibold text-gray-800">Password (password123)</label>
                    <input type="password" id="modal-password" name="password" value="password123" required class="w-full p-2 border border-gray-300 rounded-md box-border focus:border-blue-600 focus:outline-none">
                </div>
                <button type="submit" class="btn-primary w-full p-3 bg-blue-600 text-white border-none rounded-md cursor-pointer text-base font-semibold transition duration-200 hover:bg-blue-800">Login</button>
            </form>
        </div>
    </div>
    <script src="app.js"></script>
</body>
</html>