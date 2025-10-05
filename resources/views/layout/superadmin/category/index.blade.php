@extends('layout.app')

@section('title', 'Categories Management')

@section('content')
<main class="bg-gray-50">
    <div class="max-w-7xl mx-auto space-y-8">

        <!-- Header -->
        <div class="flex justify-between items-center">
            <h1 class="text-3xl font-bold">Categories Management</h1>
            <button onclick="openModal('addModal')" class="px-4 py-2 text-sm text-white bg-purple-600 rounded-md">+ Add Category</button>
        </div>

        <!-- Table -->
        <div class="bg-white shadow border rounded">
            <div class="p-6">
                <h3 class="text-xl font-semibold mb-4">Category List</h3>
                <table class="w-full text-sm text-left">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="p-3">ID</th>
                            <th class="p-3">Image</th>
                            <th class="p-3">Title</th>
                            <th class="p-3">Description</th>
                            <th class="p-3">Status</th>
                            <th class="p-3">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($categories as $cat)
                        <tr class="border-b">
                            <td class="p-3">{{ $cat->id }}</td>
                            <td class="p-3">
                                @if($cat->image)
                                <img src="{{ asset($cat->image) }}" class="w-12 h-12 object-cover rounded">
                                @else
                                <span class="text-gray-400">No image</span>
                                @endif
                            </td>
                            <td class="p-3">{{ $cat->title }}</td>
                            <td class="p-3">{{ $cat->description }}</td>
                            <td class="p-3">
                                <span class="{{ $cat->status == 'active' ? 'text-green-600' : 'text-gray-600' }}">
                                    {{ ucfirst($cat->status) }}
                                </span>
                            </td>
                            <td class="p-3 space-x-2">
                                <button onclick="openModal('editModal{{ $cat->id }}')" class="text-blue-600">Edit</button>
                                <form action="{{ route('categories.destroy', $cat->id) }}" method="POST"
                                    style="display:inline-block;" onsubmit="return confirm('Delete this category?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600">Delete</button>
                                </form>
                            </td>
                        </tr>

                        <!-- Edit Modal -->
                        <div id="editModal{{ $cat->id }}" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
                            <div class="bg-white p-6 rounded shadow-lg w-full max-w-lg relative">
                                <button onclick="closeModal('editModal{{ $cat->id }}')" class="absolute top-2 right-3 text-xl text-gray-600">&times;</button>
                                <h2 class="text-lg font-semibold mb-4">Edit Category</h2>
                                <form action="{{ route('categories.update', $cat->id) }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    @method('PUT')
                                    <input type="text" name="title" value="{{ $cat->title }}" class="w-full border p-2 mb-2" required>
                                    <textarea name="description" class="w-full border p-2 mb-2">{{ $cat->description }}</textarea>
                                    <select name="status" class="w-full border p-2 mb-2">
                                        <option value="active" {{ $cat->status == 'active' ? 'selected' : '' }}>Active</option>
                                        <option value="inactive" {{ $cat->status == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                    </select>
                                    <input type="file" name="image" class="w-full border p-2 mb-2">
                                    @if($cat->image)
                                    <img src="{{ asset($cat->image) }}" class="h-16 w-16 object-cover mb-2">
                                    @endif
                                    <div class="text-right">
                                        <button type="submit" class="bg-purple-600 text-white px-4 py-2 rounded">Update</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center text-gray-500 py-4">No categories found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Add Modal -->
        <div id="addModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
            <div class="bg-white p-6 rounded shadow-lg w-full max-w-lg relative">
                <button onclick="closeModal('addModal')" class="absolute top-2 right-3 text-xl text-gray-600">&times;</button>
                <h2 class="text-lg font-semibold mb-4">Add Category</h2>
                <form action="{{ route('categories.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="text" name="title" placeholder="Title" class="w-full border p-2 mb-2" required>
                    <textarea name="description" placeholder="Description" class="w-full border p-2 mb-2"></textarea>
                    <select name="status" class="w-full border p-2 mb-2">
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                    <input type="file" name="image" class="w-full border p-2 mb-2">
                    <div class="text-right">
                        <button type="submit" class="bg-purple-600 text-white px-4 py-2 rounded">Save</button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</main>

<!-- Simple Modal JS -->
<script>
    function openModal(id) {
        document.getElementById(id).classList.remove('hidden');
        document.getElementById(id).classList.add('flex');
    }

    function closeModal(id) {
        document.getElementById(id).classList.remove('flex');
        document.getElementById(id).classList.add('hidden');
    }
</script>
@endsection
