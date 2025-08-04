<?php if (isset($component)) { $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54 = $attributes; } ?>
<?php $component = App\View\Components\AppLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AppLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
     <?php $__env->slot('header', null, []); ?> 
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            <?php echo e(__('Calendar')); ?>

        </h2>
     <?php $__env->endSlot(); ?>
    <div class="py-8 flex justify-center bg-gray-50 min-h-screen" style="background-color:rgb(174, 174, 174);">
        <div class="w-full max-w-7xl bg-white rounded-lg shadow-md p-6" style="background-color:rgb(255, 236, 199);">
            <div class="flex gap-6">
                <!-- Calendar Section -->
                <div class="flex-1">
                    <div id="calendar" style="background-color:rgb(255, 255, 255);"></div>
                </div>
                
                <!-- Sidebar with Google Calendar Integration -->
                <div class="w-80 space-y-6" style="width: 350px;">
                    <!-- Google Calendar Integration Area -->
                    <div class="p-4 bg-green-50 border border-green-200 rounded-lg">
                        <div class="flex items-center justify-between mb-3">
                            <h3 class="text-lg font-semibold text-green-800">Google Calendar Integration</h3>
                            <div class="text-sm text-green-600">
                                <i class="fab fa-google mr-1"></i>
                                Connected to: <?php echo e(auth()->user()->email); ?>

                            </div>
                        </div>
                        
                        <?php if(auth()->user()->hasGoogleCalendarConnected()): ?>
                            <div class="space-y-3">
                                <div class="flex items-center justify-between p-3 bg-white border border-green-200 rounded">
                                    <div class="flex items-center">
                                        <div class="w-3 h-3 bg-green-500 rounded-full mr-3"></div>
                                        <div>
                                            <p class="font-medium text-gray-800">Google Calendar Sync</p>
                                            <p class="text-sm text-gray-600">All reservations are automatically synced to your Google Calendar</p>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-sm font-medium text-gray-800">Status</p>
                                        <p class="text-sm text-green-600">Connected</p>
                                    </div>
                                </div>
                                <div class="flex items-center justify-between p-3 bg-white border border-green-200 rounded">
                                    <div class="flex items-center">
                                        <div class="w-3 h-3 bg-blue-500 rounded-full mr-3"></div>
                                        <div>
                                            <p class="font-medium text-gray-800">Auto Sync</p>
                                            <p class="text-sm text-gray-600">New, updated, and deleted reservations sync automatically</p>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-sm font-medium text-gray-800">Status</p>
                                        <p class="text-sm text-blue-600">Active</p>
                                    </div>
                                </div>
                            </div>
                            <div class="mt-4 flex gap-2">
                                <form action="<?php echo e(route('google-calendar.sync')); ?>" method="POST" class="inline">
                                    <?php echo csrf_field(); ?>
                                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 font-semibold text-sm" style="background-color: #2563eb;">
                                        <i class="fas fa-sync mr-1"></i> Sync Now
                                    </button>
                                </form>
                                <form action="<?php echo e(route('google-calendar.disconnect')); ?>" method="POST" class="inline">
                                    <?php echo csrf_field(); ?>
                                    <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700 font-semibold text-sm" 
                                            onclick="return confirm('Are you sure you want to disconnect Google Calendar?')">
                                        <i class="fas fa-unlink mr-1"></i> Disconnect
                                    </button>
                                </form>
                            </div>
                        <?php else: ?>
                            <div class="space-y-3">
                                <div class="flex items-center justify-between p-3 bg-white border border-yellow-200 rounded">
                                    <div class="flex items-center">
                                        <div class="w-3 h-3 bg-yellow-500 rounded-full mr-3"></div>
                                        <div>
                                            <p class="font-medium text-gray-800">Google Calendar Not Connected</p>
                                            <p class="text-sm text-gray-600">Connect your Google Calendar to automatically sync all reservations</p>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-sm font-medium text-gray-800">Status</p>
                                        <p class="text-sm text-yellow-600">Not Connected</p>
                                    </div>
                                </div>
                            </div>
                            <div class="mt-4">
                                <a href="<?php echo e(route('google-calendar.connect')); ?>" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 font-semibold text-sm inline-flex items-center" style="background-color: #2563eb;">
                                    <i class="fab fa-google mr-1"></i> Connect Google Calendar
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- FullCalendar CSS/JS -->
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var calendarEl = document.getElementById('calendar');
            var calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'dayGridMonth',
                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'dayGridMonth,timeGridWeek,timeGridDay'
                },
                events: '/calendar/events',
                editable: true,
                eventDrop: function(info) {
                    // Send AJAX request to update event date
                    fetch('/calendar/update-date', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        },
                        body: JSON.stringify({
                            id: info.event.id,
                            event_date: info.event.startStr.substring(0, 10) // YYYY-MM-DD
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (!data.success) {
                            alert('Failed to update reservation date!');
                            info.revert();
                        }
                    })
                    .catch(() => {
                        alert('Failed to update reservation date!');
                        info.revert();
                    });
                },
                eventClick: function(info) {
                    info.jsEvent.preventDefault();
                    // Navigate to edit reservation page
                    window.location.href = '/reservation/' + info.event.id + '/edit';
                },
                dateClick: function(info) {
                    // Navigate to create reservation page with pre-filled date
                    var date = info.dateStr.substring(0, 10); // YYYY-MM-DD
                    var url = '/reservation/create?date=' + date;
                    window.location.href = url;
                }
            });
            calendar.render();
        });
    </script>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $attributes = $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $component = $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?> <?php /**PATH C:\laragon\www\FYP\resources\views/calendar.blade.php ENDPATH**/ ?>