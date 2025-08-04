<x-app-layout>
    <x-slot name="header">
        <h2 class="page-title">
            {{ __('User Account') }}
        </h2>
    </x-slot>
    @if(!auth()->user()->canManageUsers())
        <div x-data="{ show: true }" x-show="show" class="fixed inset-0 flex items-center justify-center z-50 bg-black bg-opacity-40">
            <div class="bg-white rounded-lg shadow-lg w-full max-w-md p-6 relative">
                <button @click="show = false" class="absolute top-2 right-2 text-gray-500 hover:text-gray-700">&times;</button>
                <h2 class="text-xl font-semibold mb-4 text-center text-red-600">{{ __('You do not have access to this page') }}</h2>
            </div>
        </div>
    @else
    <div class="py-12" style="background-color:rgb(174, 174, 174);" x-data="userEditModal()">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900" style="background-color:rgb(255, 236, 199);">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h3 class="section-title">{{ __('Registered User Accounts') }}</h3>
                            @if(auth()->user()->isSuperAdmin())
                                <p class="text-caption text-green-600 mt-1">{{ __('Super Admin: Full access to all users') }}</p>
                            @elseif(auth()->user()->isAdmin())
                                <p class="text-caption text-blue-600 mt-1">{{ __('Admin: Can manage non-admin users only') }}</p>
                            @endif
                        </div>
                        
                        
                        <form method="GET" action="{{ route('user.accounts') }}" class="flex items-center gap-3" id="userFilterForm">
                            <!-- Search Input with Search Icon -->
                            <div class="flex items-center">
                                <input 
                                    type="text" 
                                    name="search" 
                                    placeholder="{{ __('Search...') }}" 
                                    value="{{ request('search') ?? '' }}"
                                    class="px-2 py-1 border border-gray-300 rounded-l-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm form-input"
                                    style="width: 180px;"
                                >
                                <button 
                                    type="submit" 
                                    class="px-2 py-1 bg-gray-100 border border-gray-300 border-l-0 rounded-r-md hover:bg-gray-200 transition-colors"
                                >
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                    </svg>
                                </button>
                            </div>
                            
                            <!-- Role Filter -->
                            <div class="flex items-center">
                                <select 
                                    name="role_filter" 
                                    class="px-2 py-1 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm form-input"
                                    style="width: 140px;"
                                    onchange="document.getElementById('userFilterForm').submit()"
                                >
                                    <option value="all" {{ (request('role_filter') ?? 'all') === 'all' ? 'selected' : '' }}>{{ __('All Roles') }}</option>
                                    <option value="super_admin" {{ (request('role_filter') ?? '') === 'super_admin' ? 'selected' : '' }}>{{ __('Super Admin') }}</option>
                                    <option value="admin" {{ (request('role_filter') ?? '') === 'admin' ? 'selected' : '' }}>{{ __('Admin') }}</option>
                                    <option value="sales_manager" {{ (request('role_filter') ?? '') === 'sales_manager' ? 'selected' : '' }}>{{ __('Sales Manager') }}</option>
                                    <option value="operations_manager" {{ (request('role_filter') ?? '') === 'operations_manager' ? 'selected' : '' }}>{{ __('Operations Manager') }}</option>
                                </select>
                            </div>
                            
                            <!-- Clear Filters -->
                            @if(request('search') || (request('role_filter') && request('role_filter') !== 'all'))
                                <a 
                                    href="{{ route('user.accounts') }}" 
                                    class="px-2 py-1 bg-red-600 text-white rounded-md hover:bg-red-700 font-semibold flex items-center gap-1 text-sm button-text"
                                >
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                    <span>{{ __('Clear') }}</span>
                                </a>
                            @endif
                        </form>
                        
                        <button @click="openCreate()" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 font-semibold flex items-center gap-2 button-text" style="background-color:#2563eb;">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                            <span>{{ __('Create New User Account') }}</span>
                        </button>
                    </div>
                    
                    <!-- Results Counter -->
                    @if(request('search') || (request('role_filter') && request('role_filter') !== 'all'))
                        <div class="mb-4 p-3 bg-blue-50 border border-blue-200 rounded-md">
                            <p class="text-sm text-blue-800">
                                <strong>{{ $users->count() }}</strong> {{ __('user(s) found') }}
                                @if(request('search'))
                                    {{ __('matching') }} "<strong>{{ request('search') }}</strong>"
                                @endif
                                @if(request('role_filter') && request('role_filter') !== 'all')
                                    @php
                                        $roleMapping = [
                                            'super_admin' => 'Super Admin',
                                            'admin' => 'Admin',
                                            'sales_manager' => 'Sales Manager',
                                            'operations_manager' => 'Operations Manager'
                                        ];
                                        $displayRole = $roleMapping[request('role_filter')] ?? ucfirst(str_replace('_', ' ', request('role_filter')));
                                    @endphp
                                    {{ __('with role') }} "<strong>{{ $displayRole }}</strong>"
                                @endif
                            </p>
                        </div>
                    @endif
                    <table class="min-w-full bg-white border border-gray-200">
                        <thead>
                            <tr>
                                <th class="py-2 px-4 border-b table-header">{{ __('ID') }}</th>
                                <th class="py-2 px-4 border-b table-header">{{ __('Name') }}</th>
                                <th class="py-2 px-4 border-b table-header">{{ __('Email') }}</th>
                                <th class="py-2 px-4 border-b table-header">{{ __('Role') }}</th>
                                <th class="py-2 px-4 border-b table-header">{{ __('Registered At') }}</th>
                                <th class="py-2 px-4 border-b table-header">{{ __('Actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if($users->count() > 0)
                                @foreach($users as $user)
                                    <tr class="{{ $user->id === auth()->id() ? 'bg-yellow-50' : '' }}">
                                                                            <td class="py-2 px-4 border-b table-cell">{{ $user->id }}</td>
                                    <td class="py-2 px-4 border-b table-cell">
                                        {{ $user->name }}
                                        @if($user->id === auth()->id())
                                            <span class="text-xs bg-yellow-200 text-yellow-800 px-2 py-1 rounded ml-2 badge-text">You</span>
                                        @endif
                                    </td>
                                    <td class="py-2 px-4 border-b table-cell">{{ $user->email }}</td>
                                        <td class="py-2 px-4 border-b table-cell">
                                            @if($user->isSuperAdmin())
                                                <span class="text-xs bg-red-100 text-red-800 px-2 py-1 rounded font-semibold badge-text">{{ __('Super Admin') }}</span>
                                            @elseif($user->isAdmin())
                                                <span class="text-xs bg-blue-100 text-blue-800 px-2 py-1 rounded font-semibold badge-text">{{ __('Admin') }}</span>
                                            @else
                                                <span class="text-xs bg-gray-100 text-gray-800 px-2 py-1 rounded badge-text">{{ ucfirst($user->role) }}</span>
                                            @endif
                                        </td>
                                        <td class="py-2 px-4 border-b table-cell">{{ $user->created_at->format('Y-m-d H:i') }}</td>
                                        <td class="py-2 px-4 border-b table-cell">
                                            @if(auth()->user()->canManageUser($user) && $user->id !== auth()->id())
                                                <button type="button" @click="openEdit({{ $user->id }}, '{{ addslashes($user->name) }}', '{{ addslashes($user->email) }}', '{{ $user->role }}')" class="inline-flex items-center px-3 py-1 bg-yellow-400 text-black rounded hover:bg-yellow-500 font-semibold mr-2 button-text" style="background-color:#facc15;">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536M9 13l6-6m2 2l-6 6m-2 2h2v2h-2z" /></svg>
                                                    <span>{{ __('Edit') }}</span>
                                                </button>
                                                <form action="/user-accounts/{{ $user->id }}/delete" method="POST" style="display:inline;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="inline-flex items-center px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700 gap-1 font-semibold button-text" onclick="return confirm('{{ __('Are you sure you want to delete this user?') }}')">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                                                        <span>{{ __('Delete') }}</span>
                                                    </button>
                                                </form>
                                            @else
                                                <span class="text-gray-400 text-sm text-caption">{{ __('No actions available') }}</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="6" class="py-8 px-4 text-center text-gray-500">
                                        <div class="flex flex-col items-center">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-gray-300 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 12h6m-6-4h6m2 5.291A7.962 7.962 0 0112 15c-2.34 0-4.47-.881-6.08-2.33" />
                                            </svg>
                                            <p class="text-lg font-medium">{{ __('No users found') }}</p>
                                            <p class="text-sm">{{ __('Try adjusting your search criteria or filters') }}</p>
                                        </div>
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>

                    <!-- Edit User Modal -->
                    <div x-show="showEdit" style="display: none;" class="fixed inset-0 flex items-center justify-center z-50 bg-black bg-opacity-40">
                        <div class="bg-white rounded-lg shadow-lg w-full max-w-md p-6 relative">
                            <button @click="closeEdit" class="absolute top-2 right-2 text-gray-500 hover:text-gray-700">&times;</button>
                            <h2 class="modal-title mb-4">Edit User Account</h2>
                            <form x-bind:action="'/user-accounts/' + editUser.id + '/update'" method="POST">
                                @csrf
                                @method('PUT')
                                <div class="mb-4">
                                    <label class="form-label">Name</label>
                                    <input type="text" name="name" x-model="editUser.name" class="w-full border rounded px-3 py-2 mt-1 form-input" required />
                                </div>
                                <div class="mb-4">
                                    <label class="form-label">Email</label>
                                    <input type="email" name="email" x-model="editUser.email" class="w-full border rounded px-3 py-2 mt-1 form-input" required />
                                </div>
                                <div class="mb-4">
                                    <label class="form-label">Role</label>
                                    <select name="role" x-model="editUser.role" class="w-full border rounded px-3 py-2 mt-1 form-input" required>
                                        @foreach(auth()->user()->getAvailableRoles() as $role)
                                            <option value="{{ $role }}">{{ ucfirst($role) }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="flex justify-end">
                                    <button type="button" @click="closeEdit" class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700 font-semibold mr-2 button-text">Cancel</button>
                                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 font-semibold button-text" style="background-color:#2563eb;">Update</button>
                                </div>
                            </form>
                        </div>
                    </div>
                    <!-- End Edit User Modal -->

                    <!-- Create User Modal -->
                    <div x-show="showCreate" style="display: none;" class="fixed inset-0 flex items-center justify-center z-50 bg-black bg-opacity-40">
                        <div class="bg-white rounded-lg shadow-lg w-full max-w-md p-6 relative">
                            <button @click="closeCreate" class="absolute top-2 right-2 text-gray-500 hover:text-gray-700">&times;</button>
                            <h2 class="modal-title mb-4">Create New User Account</h2>
                            <form action="/user-accounts/create" method="POST">
                                @csrf
                                <div class="mb-4">
                                    <label class="form-label">Name</label>
                                    <span class="text-red-600">*</span>
                                    <input type="text" name="name" class="w-full border rounded px-3 py-2 mt-1 form-input" required />
                                </div>
                                <div class="mb-4">
                                    <label class="form-label">Email</label>
                                    <span class="text-red-600">*</span>
                                    <input type="email" name="email" class="w-full border rounded px-3 py-2 mt-1 form-input" required />
                                </div>
                                <div class="mb-4">
                                    <label class="form-label">Password</label>
                                    <span class="text-red-600">*</span>
                                    <input type="password" name="password" class="w-full border rounded px-3 py-2 mt-1 form-input" required />
                                </div>
                                <div class="mb-4">
                                    <label class="form-label">Confirm Password</label>
                                    <span class="text-red-600">*</span>
                                    <input type="password" name="password_confirmation" class="w-full border rounded px-3 py-2 mt-1 form-input" required />
                                </div>
                                <div class="mb-4">
                                    <label class="form-label">Role</label>
                                    <span class="text-red-600">*</span>
                                    <select name="role" class="w-full border rounded px-3 py-2 mt-1 form-input" required>
                                        @foreach(auth()->user()->getAvailableRoles() as $role)
                                            <option value="{{ $role }}">{{ ucfirst($role) }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="flex justify-end gap-2">
                                    <button type="button" @click="closeCreate" class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700 font-semibold button-text">Cancel</button>
                                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 font-semibold button-text" style="background-color:#2563eb;">Create</button>
                                </div>
                            </form>
                        </div>
                    </div>
                    <!-- End Create User Modal -->
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <script>
        function userEditModal() {
            return {
                showEdit: false,
                editUser: { id: '', name: '', email: '', role: '' },
                showCreate: false,
                openCreate() { this.showCreate = true; },
                closeCreate() { this.showCreate = false; },
                openEdit(id, name, email, role) {
                    this.editUser = { id, name, email, role };
                    this.showEdit = true;
                },
                closeEdit() {
                    this.showEdit = false;
                }
            }
        }
    </script>
    @endif
</x-app-layout> 