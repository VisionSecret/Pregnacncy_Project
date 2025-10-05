@extends('layout.app')

@section('title', 'Doctors Management')

@section('content')
    <main class="flex-1 overflow-auto bg-gray-50 p-6" x-data="{ open: false }">
        <div class="max-w-7xl mx-auto space-y-8">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <h1 class="text-3xl font-bold text-gray-900">Doctors Management</h1>
                @can('edit-doctors')
                    <button @click="open = true"
                        class="flex items-center gap-2 px-4 py-2 text-sm font-medium text-white bg-gradient-to-r from-purple-600 to-pink-500 rounded-md hover:from-purple-700 hover:to-pink-600">
                        Add Doctor
                    </button>
                @endcan
            </div>

            <!-- Doctors Table -->
            <div class="bg-white border border-gray-200 rounded-lg shadow">
                <div class="p-6">
                    <h3 class="text-xl font-semibold text-gray-900 mb-4">Doctors List</h3>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left">
                            <thead class="bg-gray-100 border-b">
                                <tr>
                                    <th class="p-3">ID</th>
                                    <th class="p-3">Name</th>
                                    <th class="p-3">Email</th>
                                    <th class="p-3">Hospital</th>
                                    <th class="p-3">Designation</th>
                                    <th class="p-3">Experience</th>
                                    <th class="p-3">Status</th>
                                    <th class="p-3">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($doctors as $doctor)
                                    <tr class="border-b hover:bg-gray-50">
                                        <td class="p-3">{{ $doctor->id }}</td>
                                        <td class="p-3">{{ $doctor->first_name }} {{ $doctor->last_name }}</td>
                                        <td class="p-3">{{ $doctor->email }}</td>
                                        <td class="p-3">{{ $doctor->hospital }}</td>
                                        <td class="p-3">{{ $doctor->designation }}</td>
                                        <td class="p-3">{{ $doctor->experience_years }} yrs</td>
                                        <td class="p-3">
                                            <span
                                                class="px-2 py-1 rounded-full text-xs font-medium {{ $doctor->status == 'Active' ? 'bg-green-100 text-green-700' : 'bg-gray-200 text-gray-600' }}">
                                                {{ $doctor->status }}
                                            </span>
                                        </td>
                                        <td class="p-3 flex gap-2">
                                            <a href="" class="text-blue-600 hover:underline">Edit</a>
                                            <form action="" method="POST"
                                                onsubmit="return confirm('Delete this doctor?')">
                                                @csrf
                                                @method('DELETE')
                                                <button class="text-red-600 hover:underline">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="p-6 text-center text-gray-500">No doctors found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    {{-- <div class="mt-4">{{ $doctors->links() }}</div> --}}
                </div>
            </div>
        </div>

        <!-- Add Doctor Modal -->
        <div x-show="open" x-cloak class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
            <div
                class="bg-white rounded-lg shadow-lg w-full max-w-lg sm:max-w-xl md:max-w-2xl p-6 relative max-h-[90vh] overflow-y-auto">
                <!-- Header -->
                <div class="flex justify-between items-center border-b pb-3 mb-4">
                    <h2 class="text-lg font-semibold">Add New Doctor</h2>
                    <button @click="open = false" class="text-gray-400 hover:text-gray-600">✕</button>
                </div>

                <!-- Form -->
                <form action="{{ route('doctors.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium">First Name</label>
                            <input type="text" name="first_name" required
                                class="mt-1 block w-full border rounded-md p-2">
                        </div>
                        <div>
                            <label class="block text-sm font-medium">Last Name</label>
                            <input type="text" name="last_name" class="mt-1 block w-full border rounded-md p-2">
                        </div>
                        <div>
                            <label class="block text-sm font-medium">Username</label>
                            <input type="text" name="username" required class="mt-1 block w-full border rounded-md p-2">
                        </div>
                        <div>
                            <label class="block text-sm font-medium">Email</label>
                            <input type="email" name="email" required class="mt-1 block w-full border rounded-md p-2">
                        </div>
                        <div>
                            <label class="block text-sm font-medium">Hospital</label>
                            <input type="text" name="hospital" class="mt-1 block w-full border rounded-md p-2">
                        </div>
                        <div>
                            <label class="block text-sm font-medium">Designation</label>
                            <input type="text" name="designation" class="mt-1 block w-full border rounded-md p-2">
                        </div>
                        <div>
                            <label class="block text-sm font-medium">Experience (Years)</label>
                            <input type="number" name="experience_years" min="0"
                                class="mt-1 block w-full border rounded-md p-2">
                        </div>
                        <div>
                            <label class="block text-sm font-medium">Joined Date</label>
                            <input type="date" name="joined_date" class="mt-1 block w-full border rounded-md p-2">
                        </div>
                        <div>
                            <label class="block text-sm font-medium">Status</label>
                            <select name="status" class="mt-1 block w-full border rounded-md p-2">
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>
                    </div>

                    <!-- Bio -->
                    <div>
                        <label class="block text-sm font-medium">Bio Data</label>
                        <textarea name="bio_data" rows="3" class="mt-1 block w-full border rounded-md p-2"></textarea>
                    </div>

                    <!-- Availability -->
                    <div>
                        <label class="block text-sm font-medium mb-2">Availability</label>
                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-2">
                            @foreach (['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'] as $day)
                                <label class="flex items-center space-x-2">
                                    <input type="checkbox" name="availability[]" value="{{ $day }}"
                                        class="rounded border-gray-300">
                                    <span>{{ $day }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <!-- Photo -->
                    <div>
                        <label class="block text-sm font-medium">Photo</label>
                        <input type="file" name="photo" accept="image/*"
                            class="mt-1 block w-full border rounded-md p-2">
                    </div>

                    <!-- Actions -->
                    <div class="flex justify-end gap-2 mt-4">
                        <button type="button" @click="open = false" class="px-4 py-2 border rounded-md">Cancel</button>
                        <button type="submit"
                            class="px-4 py-2 text-white bg-gradient-to-r from-purple-600 to-pink-500 rounded-md hover:from-purple-700 hover:to-pink-600">
                            Save Doctor
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </main>
@endsection
