@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 p-4">
        <div class="bg-blue-100 p-4 shadow-md rounded-lg">
            <h3 class="font-bold text-lg sm:text-xl">
                <i class="ri-user-fill"></i> Total users
            </h3>
            <p class="text-3xl sm:text-4xl text-right font-bold">{{ $totalusers }}</p>
        </div>

        <div class="bg-yellow-100 p-4 shadow-md rounded-lg">
            <h3 class="font-bold text-lg sm:text-xl">
                <i class="ri-restaurant-2-fill"></i> Total foods
            </h3>
            <p class="text-3xl sm:text-4xl text-right font-bold">{{ $totalfoods }}</p>
        </div>

        <div class="bg-pink-100 p-4 shadow-md rounded-lg">
            <h3 class="font-bold text-lg sm:text-xl">
                <i class="ri-order-play-fill"></i> Total orders
            </h3>
            <p class="text-3xl sm:text-4xl text-right font-bold">{{ $totalorders }}</p>
        </div>

        <div class="bg-green-200 p-4 shadow-md rounded-lg">
            <h3 class="font-bold text-lg sm:text-xl">
                <i class="ri-currency-fill"></i> Total revenue
            </h3>
            <p class="text-3xl sm:text-4xl text-right font-bold">Rs.{{ $totalrevenue }}</p>
        </div>

        <div class="bg-violet-100 p-4 shadow-md rounded-lg">
            <h3 class="font-bold text-lg sm:text-xl">
                <i class="ri-menu-search-fill"></i> Total categories
            </h3>
            <p class="text-3xl sm:text-4xl text-right font-bold">{{ $totalcategories }}</p>
        </div>

        <div class="bg-orange-200 p-4 shadow-md rounded-lg">
            <h3 class="font-bold text-lg sm:text-xl">
                <i class="ri-hourglass-fill"></i> Pending orders
            </h3>
            <p class="text-3xl sm:text-4xl text-right font-bold">{{ $totalpendingorders }}</p>
        </div>

        {{-- Pie Chart --}}
        <div class="col-span-1 bg-white p-4 shadow-md rounded-lg">
            <h3 class="font-bold text-lg sm:text-xl mb-2">Food Category Distribution</h3>
            <div class="relative h-64 sm:h-80">
                <canvas id="myChart"></canvas>
            </div>
        </div>

        {{-- Bar Chart --}}
        <div class="col-span-1 sm:col-span-2 bg-white p-4 shadow-md rounded-lg">
            <h3 class="font-bold text-lg sm:text-xl mb-2">Top Selling Foods</h3>
            <div class="relative h-64 sm:h-80">
                <canvas id="topSellingChart"></canvas>
            </div>
        </div>

        {{-- Stacked Bar Chart --}}
        <div class="col-span-1 sm:col-span-2 lg:col-span-3 bg-white p-4 shadow-md rounded-lg">
            <h3 class="font-bold text-lg sm:text-xl mb-2">Monthly Revenue by Category</h3>
            <div class="relative h-64 sm:h-80">
                <canvas id="monthlyRevenueChart"></canvas>
            </div>
        </div>
    </div>

    {{-- Scripts --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2.0.0"></script>
    <script>
        // Pie Chart: Food Category Distribution
        const ctx = document.getElementById('myChart').getContext('2d');
        new Chart(ctx, {
            type: 'pie',
            data: {
                labels: {!! $allcategories !!},
                datasets: [{
                    label: 'Foods per Category',
                    data: {!! $allfoods !!}.filter(val => val > 0),
                    backgroundColor: ['#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0', '#9966FF', '#FF9F40'],
                    borderColor: '#fff',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    title: {
                        display: true,
                        text: 'Distribution of Food Categories',
                        font: {
                            size: window.innerWidth < 640 ? 14 : 16
                        }
                    },
                    legend: {
                        position: window.innerWidth < 640 ? 'bottom' : 'right',
                        labels: {
                            font: {
                                size: window.innerWidth < 640 ? 12 : 14
                            }
                        }
                    },
                    datalabels: {
                        formatter: (value, ctx) => {
                            let sum = ctx.dataset.data.reduce((a, b) => a + b, 0);
                            let percentage = (value * 100 / sum).toFixed(1) + '%';
                            return percentage;
                        },
                        color: '#fff',
                        font: {
                            weight: 'bold',
                            size: window.innerWidth < 640 ? 10 : 12
                        }
                    }
                }
            },
            plugins: [ChartDataLabels]
        });

        // Bar Chart: Top Selling Foods
        const ctxBar = document.getElementById('topSellingChart').getContext('2d');
        new Chart(ctxBar, {
            type: 'bar',
            data: {
                labels: {!! $topFoodNames !!},
                datasets: [{
                    label: 'Quantity Sold',
                    data: {!! $topFoodSales !!},
                    backgroundColor: '#36A2EB',
                    borderColor: '#1F78B4',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    title: {
                        display: true,
                        text: 'Top Selling Foods',
                        font: {
                            size: window.innerWidth < 640 ? 14 : 16
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'Quantity Sold',
                            font: {
                                size: window.innerWidth < 640 ? 12 : 14
                            }
                        },
                        ticks: {
                            font: {
                                size: window.innerWidth < 640 ? 10 : 12
                            }
                        }
                    },
                    x: {
                        title: {
                            display: true,
                            text: 'Food Items',
                            font: {
                                size: window.innerWidth < 640 ? 12 : 14
                            }
                        },
                        ticks: {
                            font: {
                                size: window.innerWidth < 640 ? 10 : 12
                            }
                        }
                    }
                }
            }
        });

        // Stacked Bar Chart: Monthly Revenue by Category
        const ctxMonthly = document.getElementById('monthlyRevenueChart').getContext('2d');
        const categories = {!! $categoriesJson !!};
        const months = {!! $monthsJson !!};
        const dataMatrix = {!! $dataMatrixJson !!};

        const datasets = categories.map((category, index) => ({
            label: category,
            data: dataMatrix[category],
            backgroundColor: [
                '#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0', '#9966FF', '#FF9F40'
            ][index % 6],
            borderColor: '#fff',
            borderWidth: 1
        }));

        new Chart(ctxMonthly, {
            type: 'bar',
            data: {
                labels: months,
                datasets: datasets
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: window.innerWidth < 640 ? 'bottom' : 'top',
                        labels: {
                            font: {
                                size: window.innerWidth < 640 ? 12 : 14
                            }
                        }
                    },
                    title: {
                        display: true,
                        text: 'Monthly Revenue by Category ({{ date('Y') }})',
                        font: {
                            size: window.innerWidth < 640 ? 14 : 16
                        }
                    }
                },
                scales: {
                    x: {
                        stacked: true,
                        title: {
                            display: true,
                            text: 'Month',
                            font: {
                                size: window.innerWidth < 640 ? 12 : 14
                            }
                        },
                        ticks: {
                            font: {
                                size: window.innerWidth < 640 ? 10 : 12
                            }
                        }
                    },
                    y: {
                        stacked: true,
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'Revenue (Rs.)',
                            font: {
                                size: window.innerWidth < 640 ? 12 : 14
                            }
                        },
                        ticks: {
                            font: {
                                size: window.innerWidth < 640 ? 10 : 12
                            }
                        }
                    }
                }
            }
        });
    </script>
@endsection
