@extends('layouts.admin')

@section('header', 'Edit Product')

@section('content')
    <div class="max-w-2xl mx-auto">
        <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data"
            class="space-y-6">
            @csrf
            @method('PUT')

            <div class="space-y-4 rounded-xl border border-white/5 bg-slate-900/50 p-6">
                <!-- Name -->
                <div>
                    <label for="name" class="block text-sm font-medium text-slate-300">Product Name</label>
                    <input type="text" name="name" id="name" value="{{ old('name', $product->name) }}" required
                        class="mt-1 block w-full rounded-lg border border-white/10 bg-slate-950 px-3 py-2 text-white focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                </div>

                <!-- Description -->
                <div>
                    <label for="description" class="block text-sm font-medium text-slate-300">Description</label>
                    <textarea name="description" id="description" rows="3" required
                        class="mt-1 block w-full rounded-lg border border-white/10 bg-slate-950 px-3 py-2 text-white focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">{{ old('description', $product->description) }}</textarea>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <!-- Category -->
                    <div>
                        <label for="category_id" class="block text-sm font-medium text-slate-300">Category</label>
                        <select name="category_id" id="category_id" required
                            class="mt-1 block w-full rounded-lg border border-white/10 bg-slate-950 px-3 py-2 text-white focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                            <option value="">Select Category</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <!-- Is Official Merch -->
                    <div class="flex items-center pt-6">
                        <input type="checkbox" name="is_kulino_merch" id="is_kulino_merch" value="1"
                            {{ old('is_kulino_merch', $product->is_kulino_merch) ? 'checked' : '' }}
                            class="h-4 w-4 rounded border-slate-700 bg-slate-900 text-indigo-600 focus:ring-indigo-600 focus:ring-offset-slate-900">
                        <label for="is_kulino_merch" class="ml-2 block text-sm text-slate-300">Official Kulino Merch</label>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <!-- Price KHC -->
                    <div>
                        <label for="price_khc" class="block text-sm font-medium text-slate-300">Price (KHC)</label>
                        <input type="number" name="price_khc" id="price_khc"
                            value="{{ old('price_khc', $product->price_khc) }}" required min="0"
                            class="mt-1 block w-full rounded-lg border border-white/10 bg-slate-950 px-3 py-2 text-white focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                    </div>
                    <!-- Price (Rp) -->
                    <div>
                        <label for="price_usd" class="block text-sm font-medium text-slate-300">Price (Rp)</label>
                        <input type="number" name="price_usd" id="price_usd"
                            value="{{ old('price_usd', $product->price_usd) }}" required min="0" step="0.01"
                            class="mt-1 block w-full rounded-lg border border-white/10 bg-slate-950 px-3 py-2 text-white focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                    </div>
                </div>

                <!-- Image -->
                <div>
                    <label for="image" class="block text-sm font-medium text-slate-300">Product Image</label>
                    @if ($product->image)
                        <div class="mb-2">
                            <img src="{{ asset($product->image) }}" alt="Current Image"
                                class="h-16 w-16 rounded-lg object-cover bg-slate-800">
                        </div>
                    @endif
                    <input type="file" name="image" id="image" accept="image/*"
                        class="mt-1 block w-full text-sm text-slate-400 file:mr-4 file:rounded-full file:border-0 file:bg-indigo-500/10 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-indigo-400 hover:file:bg-indigo-500/20">
                    <p class="mt-1 text-xs text-slate-500">Leave empty to keep current image.</p>
                </div>

                <!-- Gallery Images -->
                <div>
                    <label for="gallery_images" class="block text-sm font-medium text-slate-300">Gallery Images (Popup
                        Slider)</label>

                    @if ($product->images && $product->images->count() > 0)
                        <div class="flex gap-2 mb-2 overflow-x-auto">
                            @foreach ($product->images as $galleryImage)
                                <img src="{{ asset($galleryImage->image_path) }}"
                                    class="h-16 w-16 rounded-lg object-cover bg-slate-800 border border-white/10">
                            @endforeach
                        </div>
                    @endif

                    <input type="file" name="gallery_images[]" id="gallery_images" accept="image/*" multiple
                        class="mt-1 block w-full text-sm text-slate-400 file:mr-4 file:rounded-full file:border-0 file:bg-indigo-500/10 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-indigo-400 hover:file:bg-indigo-500/20">
                    <p class="mt-1 text-xs text-slate-500">Upload new images to append to the gallery.</p>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3">
                <a href="{{ route('admin.products.index') }}"
                    class="px-4 py-2 text-sm font-medium text-slate-400 hover:text-white transition">Cancel</a>
                <button type="submit"
                    class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-500 transition">
                    Update Product
                </button>
            </div>
        </form>
    </div>
@endsection
