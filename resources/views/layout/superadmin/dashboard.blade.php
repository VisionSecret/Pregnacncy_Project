
@extends('layout.app')

@section('title', 'Dashboard')

@section('content')
    <div class="container mx-auto space-y-6">
        <div class="flex justify-between items-center mb-6">
            <div>
                <h2 class="text-3xl font-bold text-gray-800 dark:text-gray-200">Dashboard</h2>
                <p class="text-sm text-gray-500 dark:text-gray-400">Overview of your pregnancy journey application</p>
            </div>
            @if (Auth::check() && Auth::user()->role === 'superadmin')
                <div class="flex items-center space-x-2">
                    <span class="text-sm text-gray-500 dark:text-gray-400">View as:</span>
                    <select
                        class="border border-gray-200 rounded-md py-1.5 px-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                        onchange="this.form.submit()">
                        <option value="superadmin"
                            {{ old('view_as', request()->input('view_as', 'superadmin')) === 'superadmin' ? 'selected' : '' }}>
                            Super Admin</option>
                        <option value="admin"
                            {{ old('view_as', request()->input('view_as')) === 'admin' ? 'selected' : '' }}>Admin</option>
                        <option value="moderator"
                            {{ old('view_as', request()->input('view_as')) === 'moderator' ? 'selected' : '' }}>Moderator
                        </option>
                    </select>
                </div>
            @endif
        </div>

        <div class="grid gap-4 grid-cols-1 md:grid-cols-2 lg:grid-cols-4">
            <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-md border border-gray-200 dark:border-gray-700">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200">Total Mothers</h3>
                <p class="text-3xl font-bold text-gray-900 dark:text-gray-100 mt-2">1847</p>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Active users who are mothers</p>
                <p class="text-sm text-green-500 mt-1">↑ 12% from last month</p>
                <span class="text-blue-500 mt-2 inline-block">View Details</span>
            </div>
            <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-md border border-gray-200 dark:border-gray-700">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200">Total Doctors</h3>
                <p class="text-3xl font-bold text-gray-900 dark:text-gray-100 mt-2">120</p>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Registered healthcare providers</p>
                <p class="text-sm text-green-500 mt-1">↑ 5% from last month</p>
                <span class="text-blue-500 mt-2 inline-block">View Details</span>
            </div>
            <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-md border border-gray-200 dark:border-gray-700">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200">Babies Tracked</h3>
                <p class="text-3xl font-bold text-gray-900 dark:text-gray-100 mt-2">753</p>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Newborns being monitored</p>
                <p class="text-sm text-green-500 mt-1">↑ 8% from last month</p>
                <span class="text-blue-500 mt-2 inline-block">View Details</span>
            </div>
            <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-md border border-gray-200 dark:border-gray-700">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200">Articles & Blogs</h3>
                <p class="text-3xl font-bold text-gray-900 dark:text-gray-100 mt-2">284</p>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Published content pieces</p>
                <p class="text-sm text-green-500 mt-1">↑ 14% from last month</p>
                <span class="text-blue-500 mt-2 inline-block">View Details</span>
            </div>
        </div>

        @if (Auth::check() && Auth::user()->role === 'superadmin')
            <div class="grid gap-6 grid-cols-1 lg:grid-cols-2">
                <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-md border border-gray-200 dark:border-gray-700">
                    <div class="flex justify-between items-center mb-2">
                        <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200 flex items-center">
                            <span class="mr-2">Revenue Overview</span>
                        </h3>
                        <span class="text-blue-500">Details</span>
                    </div>
                    <div class="h-40 bg-gray-100 dark:bg-gray-700 rounded-md mt-4 flex items-center justify-center">
                        <p class="text-gray-500 dark:text-gray-400">Bar Chart Placeholder</p>
                    </div>
                    <div class="flex justify-between mt-4 text-sm">
                        <div class="flex items-center">
                            <div class="w-3 h-3 bg-blue-500 rounded-full mr-2"></div>
                            <span>Subscriptions</span>
                        </div>
                        <div class="flex items-center">
                            <div class="w-3 h-3 bg-green-500 rounded-full mr-2"></div>
                            <span>Advertisement</span>
                        </div>
                    </div>
                </div>
                <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-md border border-gray-200 dark:border-gray-700">
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200">Health Alerts System</h3>
                    <div class="mt-4 space-y-4">
                        @foreach ($healthRecords as $record)
                            @php
                                $mother = $sampleMothers->where('id', $record->mother_id)->first();
                            @endphp
                            @if ($mother)
                                <div class="flex items-center justify-between p-4 rounded-lg bg-yellow-50">
                                    <div>
                                        <p class="text-sm font-medium text-gray-800">{{ $mother->name }}</p>
                                        <p class="text-xs text-gray-600">BP: {{ $record->blood_pressure }}</p>
                                        <p class="text-xs text-gray-500">{{ $record->created_at }}</p>
                                    </div>
                                    <span class="text-yellow-600 border border-yellow-600 px-3 py-1 rounded-md">Notify
                                        User</span>
                                </div>
                            @endif
                        @endforeach
                        <span class="text-blue-500 block text-center">Active Alerts, Go to Settings</span>
                    </div>
                </div>
            </div>
        @endif

        <div class="grid gap-6 grid-cols-1 lg:grid-cols-2">
            <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-md border border-gray-200 dark:border-gray-700">
                <div class="flex justify-between items-center mb-2">
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200">User Growth</h3>
                    <span class="text-blue-500">Details</span>
                </div>
                <div class="h-40 bg-gray-100 dark:bg-gray-700 rounded-md mt-4 flex items-center justify-center">
                    <p class="text-gray-500 dark:text-gray-400">Bar Chart Placeholder</p>
                </div>
                <div class="flex justify-between mt-4 text-sm">
                    <div class="flex items-center">
                        <div class="w-3 h-3 bg-blue-500 rounded-full mr-2"></div>
                        <span>Mothers</span>
                    </div>
                    <div class="flex items-center">
                        <div class="w-3 h-3 bg-green-500 rounded-full mr-2"></div>
                        <span>Doctors</span>
                    </div>
                </div>
            </div>
            <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-md border border-gray-200 dark:border-gray-700">
                <div class="flex justify-between items-center mb-2">
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200">Content Categories</h3>
                    <span class="text-blue-500">Details</span>
                </div>
                <div class="h-[300px] bg-gray-100 dark:bg-gray-700 rounded-md mt-4 flex items-center justify-center">
                    <p class="text-gray-500 dark:text-gray-400">Pie Chart Placeholder</p>
                </div>
            </div>
        </div>

        <div class="grid gap-6 grid-cols-1 lg:grid-cols-2">
            <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-md border border-gray-200 dark:border-gray-700">
                <div class="flex justify-between items-center mb-2">
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200">Mothers Age Distribution</h3>
                    <span class="text-blue-500">Details</span>
                </div>
                <div class="h-40 bg-gray-100 dark:bg-gray-700 rounded-md mt-4 flex items-center justify-center">
                    <p class="text-gray-500 dark:text-gray-400">Bar Chart Placeholder</p>
                </div>
            </div>
            <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-md border border-gray-200 dark:border-gray-700">
                <div class="flex justify-between items-center mb-2">
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200">Pregnancy Stage Distribution</h3>
                    <span class="text-blue-500">Details</span>
                </div>
                <div class="h-40 bg-gray-100 dark:bg-gray-700 rounded-md mt-4 flex items-center justify-center">
                    <p class="text-gray-500 dark:text-gray-400">Bar Chart Placeholder</p>
                </div>
            </div>
        </div>

        <div class="grid gap-6 grid-cols-1 lg:grid-cols-2">
            <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-md border border-gray-200 dark:border-gray-700">
                <div class="flex justify-between items-center mb-2">
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200">Weekly App Usage</h3>
                    <span class="text-blue-500">Details</span>
                </div>
                <div class="h-40 bg-gray-100 dark:bg-gray-700 rounded-md mt-4 flex items-center justify-center">
                    <p class="text-gray-500 dark:text-gray-400">Bar Chart Placeholder</p>
                </div>
            </div>
            <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-md border border-gray-200 dark:border-gray-700">
                <div class="flex justify-between items-center mb-2">
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200">Most Used Features</h3>
                    <span class="text-blue-500">Details</span>
                </div>
                <div class="h-40 bg-gray-100 dark:bg-gray-700 rounded-md mt-4 flex items-center justify-center">
                    <p class="text-gray-500 dark:text-gray-400">Bar Chart Placeholder</p>
                </div>
            </div>
        </div>

        <div class="grid gap-6 grid-cols-1 lg:grid-cols-2">
            <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-md border border-gray-200 dark:border-gray-700">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200">Recent Activities</h3>
                <p class="text-gray-500 dark:text-gray-400 mt-2">Placeholder for recent activities.</p>
            </div>
            <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-md border border-gray-200 dark:border-gray-700">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200">Popular Blogs</h3>
                <p class="text-gray-500 dark:text-gray-400 mt-2">Placeholder for popular blogs.</p>
            </div>
        </div>

        <div class="grid gap-4 grid-cols-1 md:grid-cols-2 lg:grid-cols-4">
            <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-md border border-gray-200 dark:border-gray-700">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200">Upcoming Appointments</h3>
                <p class="text-3xl font-bold text-gray-900 dark:text-gray-100 mt-2">42</p>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Next 7 days</p>
                <p class="text-sm text-green-500 mt-1">↑ 8% from last month</p>
                <span class="text-blue-500 mt-2 inline-block">View Details</span>
            </div>
            <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-md border border-gray-200 dark:border-gray-700">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200">Active Pregnancies</h3>
                <p class="text-3xl font-bold text-gray-900 dark:text-gray-100 mt-2">1243</p>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Currently tracking</p>
                <p class="text-sm text-green-500 mt-1">↑ 5% from last month</p>
                <span class="text-blue-500 mt-2 inline-block">View Details</span>
            </div>
            <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-md border border-gray-200 dark:border-gray-700">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200">Total Rewards Points</h3>
                <p class="text-3xl font-bold text-gray-900 dark:text-gray-100 mt-2">125450</p>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Earned by mothers</p>
                <p class="text-sm text-green-500 mt-1">↑ 15% from last month</p>
                <span class="text-blue-500 mt-2 inline-block">View Details</span>
            </div>
            <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-md border border-gray-200 dark:border-gray-700">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200">Healthy Babies</h3>
                <p class="text-3xl font-bold text-gray-900 dark:text-gray-100 mt-2">723</p>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Normal development</p>
                <p class="text-sm text-green-500 mt-1">↑ 98% from last month</p>
                <span class="text-blue-500 mt-2 inline-block">View Details</span>
            </div>
        </div>
    </div>
@endsection
