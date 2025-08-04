<x-app-layout>
    <x-slot name="header">
        {{ __('Dashboard') }}
    </x-slot>

    <div class="py-12" style="background-color:rgb(174, 174, 174);">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('status'))
                <div class="mb-6 bg-green-50 border border-green-200 text-green-700 font-semibold p-4 rounded-xl">{{ session('status') }}</div>
            @endif
            <div class="bg-white overflow-hidden shadow-elegant rounded-2xl border border-elegant-200">
                <div class="p-8 text-elegant-800">
                    <div class="flex flex-row gap-8">
                        <div class="mb-6" style="width: 50%; min-width: 350px;">
                            <div class="flex items-center justify-between mb-4">
                                <h3 class="text-xl font-serif font-semibold text-elegant-800">{{ __('Trending Reservation Package Types') }}
                                    <span id="month-label" class="text-gold-600"> ({{ \Carbon\Carbon::createFromFormat('Y-m', $currentMonth)->format('F Y') }})</span>
                                </h3>
                                <div class="flex items-center gap-2">
                                    @php
                                        $prevMonth = \Carbon\Carbon::createFromFormat('Y-m', $currentMonth)->subMonth()->format('Y-m');
                                        $nextMonth = \Carbon\Carbon::createFromFormat('Y-m', $currentMonth)->addMonth()->format('Y-m');
                                    @endphp
                                    <a href="{{ route('dashboard', ['month' => $prevMonth]) }}" class="px-3 py-2 text-xl font-bold hover:bg-elegant-100 hover:text-gold-600 rounded-lg transition-all duration-300">&#8592;</a>
                                    <a href="{{ route('dashboard', ['month' => $nextMonth]) }}" class="px-3 py-2 text-xl font-bold hover:bg-elegant-100 hover:text-gold-600 rounded-lg transition-all duration-300">&#8594;</a>
                                </div>
                            </div>
                            <canvas id="trendingChart" height="100"></canvas>
                            <canvas id="revenueTypeChart" height="100"></canvas>
                        </div>
                        <div style="width: 40%; min-width: 300px; padding-left: 30px;">
                            <!-- Email Notification Area -->
                            <div class="mb-6 p-6 bg-gradient-to-br from-elegant-50 to-cream-100 border border-elegant-200 rounded-2xl shadow-soft" style="padding-left: 30px;">
                                <div class="flex items-center justify-between mb-4">
                                    <h3 class="text-xl font-serif font-semibold text-elegant-800">{{ __('Email Notifications') }}</h3>
                                    <div class="text-sm text-elegant-600 bg-white/60 px-3 py-1 rounded-lg">
                                        <i class="fas fa-envelope mr-1 text-gold-600"></i>
                                        {{ __('Notifications sent to') }}: nurathirahzainuri22@gmail.com
                                    </div>
                                </div>
                                <div class="space-y-4">
                                    <div class="flex items-center justify-between p-4 bg-white border border-elegant-200 rounded-xl shadow-soft">
                                        <div class="flex items-center">
                                            <div class="w-4 h-4 bg-gold-500 rounded-full mr-4 shadow-sm"></div>
                                            <div>
                                                <p class="font-medium text-elegant-800">{{ __('Reservation Reminder') }}</p>
                                                <p class="text-sm text-elegant-600">{{ __('Weekly reminder notifications sent 7 days before event date') }}</p>
                                            </div>
                                        </div>
                                        <div class="text-right">
                                            <p class="text-sm font-medium text-elegant-800">{{ __('Next Notification') }}</p>
                                            <p class="text-sm text-gold-600 font-semibold" id="nextNotificationDate">{{ __('Loading...') }}</p>
                                        </div>
                                    </div>
                                    <div class="flex items-center justify-between p-4 bg-white border border-elegant-200 rounded-xl shadow-soft">
                                        <div class="flex items-center">
                                            <div class="w-4 h-4 bg-green-500 rounded-full mr-4 shadow-sm"></div>
                                            <div>
                                                <p class="font-medium text-elegant-800">{{ __('Reservation Details') }}</p>
                                                <p class="text-sm text-elegant-600">{{ __('Complete reservation information sent upon booking') }}</p>
                                            </div>
                                        </div>
                                        <div class="text-right">
                                            <p class="text-sm font-medium text-elegant-800">{{ __('Status') }}</p>
                                            <p class="text-sm text-green-600 font-semibold">{{ __('Active') }}</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="mt-6 p-4 bg-gradient-to-r from-gold-50 to-yellow-50 border border-gold-200 rounded-xl">
                                    <div class="flex items-center">
                                        <i class="fas fa-bell text-gold-600 mr-3 text-lg"></i>
                                        <p class="text-sm text-elegant-800">
                                            <strong class="text-elegant-900">{{ __('Upcoming Reminders') }}:</strong> 
                                            <span id="upcomingReminders" class="text-gold-700 font-medium">{{ __('Loading upcoming reservations...') }}</span>
                                        </p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mb-6" id="financial-report" style="padding-left: 30px;">
                            <div class="flex items-center justify-between mb-6">
                                <h2 class="text-2xl font-serif font-bold text-elegant-800">{{ __('Financial Report') }}</h2>
                                <div class="flex items-center space-x-2">
                                    <a href="{{ route('dashboard', ['month' => $prevMonth]) }}" class="px-3 py-2 text-xl font-bold hover:bg-elegant-100 hover:text-gold-600 rounded-lg transition-all duration-300">&#8592;</a>
                                    <span class="text-lg font-semibold text-gold-600">{{ \Carbon\Carbon::createFromFormat('Y-m', $currentMonth)->format('F Y') }}</span>
                                    <a href="{{ route('dashboard', ['month' => $nextMonth]) }}" class="px-3 py-2 text-xl font-bold hover:bg-elegant-100 hover:text-gold-600 rounded-lg transition-all duration-300">&#8594;</a>
                                </div>
                            </div>
                            <div class="flex flex-wrap gap-6 mb-4">
                                <div class="bg-gradient-to-br from-blue-50 to-blue-100 text-blue-800 rounded-2xl p-6 min-w-[200px] shadow-soft border border-blue-200">
                                    <div class="flex items-center mb-2">
                                        <i class="fas fa-chart-line text-blue-600 mr-2"></i>
                                        <div class="font-bold text-lg">{{ __('Total Revenue') }}</div>
                                    </div>
                                    <div class="text-3xl font-bold">RM {{ number_format($totalRevenue, 2) }}</div>
                                </div>
                                <div class="bg-gradient-to-br from-green-50 to-green-100 text-green-800 rounded-2xl p-6 min-w-[200px] shadow-soft border border-green-200">
                                    <div class="flex items-center mb-2">
                                        <i class="fas fa-piggy-bank text-green-600 mr-2"></i>
                                        <div class="font-bold text-lg">{{ __('Total Deposit') }}</div>
                                    </div>
                                    <div class="text-3xl font-bold">RM {{ number_format($totalDeposit, 2) }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
                    <script>
                        // Function to load upcoming reminders
                        function loadUpcomingReminders() {
                            fetch('/calendar/upcoming-reminders')
                                .then(response => response.json())
                                .then(data => {
                                    const upcomingRemindersEl = document.getElementById('upcomingReminders');
                                    const nextNotificationEl = document.getElementById('nextNotificationDate');
                                    
                                    if (data.upcoming_reminders && data.upcoming_reminders.length > 0) {
                                        upcomingRemindersEl.innerHTML = data.upcoming_reminders.map(reservation => 
                                            `${reservation.customer_name} - ${reservation.package_name} (${reservation.days_until_event} days)`
                                        ).join(', ');
                                    } else {
                                        upcomingRemindersEl.innerHTML = '{{ __("No upcoming reminders") }}';
                                    }
                                    
                                    if (data.next_notification_date) {
                                        nextNotificationEl.innerHTML = data.next_notification_date;
                                    } else {
                                        nextNotificationEl.innerHTML = '{{ __("No upcoming notifications") }}';
                                    }
                                })
                                .catch(error => {
                                    console.error('Error loading upcoming reminders:', error);
                                    document.getElementById('upcomingReminders').innerHTML = '{{ __("Error loading reminders") }}';
                                    document.getElementById('nextNotificationDate').innerHTML = '{{ __("Error loading date") }}';
                                });
                        }

                        // Load upcoming reminders when page loads
                        document.addEventListener('DOMContentLoaded', function() {
                            loadUpcomingReminders();
                        });

                        // Trending chart
                        const trendingData = @json($trendingData);
                        const labels = trendingData.map(item => item.package_type_translated);
                        const data = trendingData.map(item => item.count);
                        const ctx = document.getElementById('trendingChart').getContext('2d');
                        new Chart(ctx, {
                            type: 'bar',
                            data: {
                                labels: labels,
                                datasets: [{
                                    label: '{{ __("Reservations") }}',
                                    data: data,
                                    backgroundColor: 'rgba(37, 99, 235, 0.7)',
                                    borderColor: 'rgba(37, 99, 235, 1)',
                                    borderWidth: 1
                                }]
                            },
                            options: {
                                responsive: true,
                                plugins: {
                                    legend: { display: false },
                                    title: { display: false }
                                },
                                scales: {
                                    y: { beginAtZero: true, ticks: { stepSize: 1 } }
                                }
                            }
                        });
                        // Revenue per package type chart
                        const revenueTypeData = @json($revenuePerType);
                        const revenueLabels = revenueTypeData.map(item => item.package_type_translated);
                        const revenueData = revenueTypeData.map(item => item.revenue);
                        const ctx2 = document.getElementById('revenueTypeChart').getContext('2d');
                        new Chart(ctx2, {
                            type: 'bar',
                            data: {
                                labels: revenueLabels,
                                datasets: [{
                                    label: '{{ __("Revenue (RM)") }}',
                                    data: revenueData,
                                    backgroundColor: 'rgba(16, 185, 129, 0.7)',
                                    borderColor: 'rgba(16, 185, 129, 1)',
                                    borderWidth: 1
                                }]
                            },
                            options: {
                                responsive: true,
                                plugins: {
                                    legend: { display: false },
                                    title: { display: false }
                                },
                                scales: {
                                    y: { beginAtZero: true }
                                }
                            }
                        });
                    </script>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
