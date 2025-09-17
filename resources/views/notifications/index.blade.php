<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Notifications') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-medium text-gray-900">All Notifications</h3>
                            <p class="text-sm text-gray-600">Manage your notifications and stay updated</p>
                        </div>
                        <div class="flex space-x-3">
                            <button onclick="markAllAsRead()" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                <i class="fas fa-check-double mr-2"></i>
                                Mark All Read
                            </button>
                        </div>
                    </div>
                </div>

                <div class="bg-white">
                    @if($notifications->count() > 0)
                        <div class="divide-y divide-gray-200">
                            @foreach($notifications as $notification)
                                <div class="p-6 hover:bg-gray-50 transition-colors duration-200 {{ $notification->isRead() ? 'bg-gray-50' : 'bg-white' }}">
                                    <div class="flex items-start">
                                        <div class="flex-shrink-0">
                                            <div class="w-10 h-10 rounded-full flex items-center justify-center {{ $notification->isRead() ? 'bg-gray-100' : getNotificationIconBgClass($notification->type) }}">
                                                <i class="fas {{ getNotificationIcon($notification->type) }} {{ $notification->isRead() ? 'text-gray-400' : getNotificationIconColorClass($notification->type) }}"></i>
                                            </div>
                                        </div>
                                        <div class="ml-4 flex-1">
                                            <div class="flex items-center justify-between">
                                                <h4 class="text-sm font-medium text-gray-900 {{ $notification->isRead() ? 'text-gray-600' : 'text-gray-900' }}">
                                                    {{ $notification->title }}
                                                </h4>
                                                <div class="flex items-center space-x-2">
                                                    @if(!$notification->isRead())
                                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                                            New
                                                        </span>
                                                    @endif
                                                    <span class="text-sm text-gray-500">
                                                        {{ $notification->created_at->diffForHumans() }}
                                                    </span>
                                                </div>
                                            </div>
                                            <p class="mt-1 text-sm text-gray-600 {{ $notification->isRead() ? 'text-gray-500' : 'text-gray-700' }}">
                                                {{ $notification->message }}
                                            </p>
                                            @if($notification->data && isset($notification->data['assignment_id']))
                                                <div class="mt-2">
                                                    <a href="{{ route('student.assignments.show', $notification->data['assignment_id']) }}" class="inline-flex items-center px-3 py-1 border border-transparent text-sm leading-4 font-medium rounded-md text-blue-700 bg-blue-100 hover:bg-blue-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition ease-in-out duration-150">
                                                        View Assignment
                                                    </a>
                                                </div>
                                            @elseif($notification->data && isset($notification->data['exam_id']))
                                                <div class="mt-2">
                                                    <a href="{{ route('student.exams.show', $notification->data['exam_id']) }}" class="inline-flex items-center px-3 py-1 border border-transparent text-sm leading-4 font-medium rounded-md text-purple-700 bg-purple-100 hover:bg-purple-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500 transition ease-in-out duration-150">
                                                        View Exam
                                                    </a>
                                                </div>
                                            @endif
                                        </div>
                                        <div class="flex-shrink-0 ml-4">
                                            <div class="flex space-x-2">
                                                @if(!$notification->isRead())
                                                    <button onclick="markAsRead({{ $notification->id }})" class="text-blue-600 hover:text-blue-900 text-sm font-medium">
                                                        Mark Read
                                                    </button>
                                                @endif
                                                <button onclick="deleteNotification({{ $notification->id }})" class="text-red-600 hover:text-red-900 text-sm font-medium">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Pagination -->
                        <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
                            {{ $notifications->links() }}
                        </div>
                    @else
                        <div class="text-center py-12">
                            <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                <i class="fas fa-bell-slash text-gray-400 text-3xl"></i>
                            </div>
                            <h3 class="text-lg font-medium text-gray-900 mb-2">No notifications yet</h3>
                            <p class="text-gray-600">You'll receive notifications for assignments, exams, and other important updates here.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <script>
        function getNotificationIcon(type) {
            const icons = {
                'assignment': 'fa-tasks',
                'exam': 'fa-file-alt',
                'grade': 'fa-star',
                'info': 'fa-info-circle',
                'warning': 'fa-exclamation-triangle',
                'success': 'fa-check-circle'
            };
            return icons[type] || 'fa-bell';
        }

        function getNotificationIconBgClass(type) {
            const classes = {
                'assignment': 'bg-orange-100',
                'exam': 'bg-purple-100',
                'grade': 'bg-green-100',
                'info': 'bg-blue-100',
                'warning': 'bg-yellow-100',
                'success': 'bg-green-100'
            };
            return classes[type] || 'bg-gray-100';
        }

        function getNotificationIconColorClass(type) {
            const classes = {
                'assignment': 'text-orange-600',
                'exam': 'text-purple-600',
                'grade': 'text-green-600',
                'info': 'text-blue-600',
                'warning': 'text-yellow-600',
                'success': 'text-green-600'
            };
            return classes[type] || 'text-gray-600';
        }

        function markAsRead(notificationId) {
            fetch(`/notifications/${notificationId}/read`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Content-Type': 'application/json',
                },
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                }
            });
        }

        function markAllAsRead() {
            fetch('/notifications/mark-all-read', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Content-Type': 'application/json',
                },
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                }
            });
        }

        function deleteNotification(notificationId) {
            if (confirm('Are you sure you want to delete this notification?')) {
                fetch(`/notifications/${notificationId}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Content-Type': 'application/json',
                    },
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    }
                });
            }
        }
    </script>
</x-app-layout>