@extends('admin.layouts.app')

@section('dashboard')
    <div class="p-6">
        <h1 class="text-3xl font-bold text-gray-800 mb-6">{{ isset($slider) ? 'Edit Hero Slider' : 'Create Hero Slider' }}</h1>

        <div class="bg-white rounded-lg shadow-md p-8">
            <form action="{{ isset($slider) ? route('admin.hero_sliders.update', $slider) : route('admin.hero_sliders.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @if(isset($slider))
                    @method('PUT')
                @endif

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Title -->
                    <div>
                        <label for="title" class="block text-sm font-medium text-gray-700 mb-1">Title</label>
                        <input type="text" id="title" name="title" value="{{ old('title', $slider->title ?? '') }}" 
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                        @error('title')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Subtitle -->
                    <div>
                        <label for="subtitle" class="block text-sm font-medium text-gray-700 mb-1">Subtitle</label>
                        <input type="text" id="subtitle" name="subtitle" value="{{ old('subtitle', $slider->subtitle ?? '') }}" 
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                    </div>

                    <!-- Description -->
                    <div class="md:col-span-2">
                        <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                        <textarea id="description" name="description" rows="4" 
                                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">{{ old('description', $slider->description ?? '') }}</textarea>
                    </div>

                    <!-- Image -->
                    <div class="md:col-span-2">
                        <label for="image" class="block text-sm font-medium text-gray-700 mb-1">Image</label>
                        <input type="file" id="image" name="image" class="w-full">
                        @if(isset($slider) && $slider->image_url)
                            <img src="{{ $slider->image_url }}" alt="{{ $slider->title }}" class="h-24 w-auto object-cover mt-4 rounded-lg">
                        @endif
                        @error('image')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Button 1 -->
                    <div>
                        <label for="button_text" class="block text-sm font-medium text-gray-700 mb-1">Button Text 1</label>
                        <input type="text" id="button_text" name="button_text" value="{{ old('button_text', $slider->button_text ?? '') }}" 
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label for="button_link" class="block text-sm font-medium text-gray-700 mb-1">Button Link 1</label>
                        <input type="text" id="button_link" name="button_link" value="{{ old('button_link', $slider->button_link ?? '') }}" 
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                    </div>

                    <!-- Button 2 -->
                    <div>
                        <label for="button_text_2" class="block text-sm font-medium text-gray-700 mb-1">Button Text 2</label>
                        <input type="text" id="button_text_2" name="button_text_2" value="{{ old('button_text_2', $slider->button_text_2 ?? '') }}" 
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label for="button_link_2" class="block text-sm font-medium text-gray-700 mb-1">Button Link 2</label>
                        <input type="text" id="button_link_2" name="button_link_2" value="{{ old('button_link_2', $slider->button_link_2 ?? '') }}" 
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                    </div>

                    <!-- Order & Status -->
                    <div>
                        <label for="order" class="block text-sm font-medium text-gray-700 mb-1">Order</label>
                        <input type="number" id="order" name="order" value="{{ old('order', $slider->order ?? 0) }}" 
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label for="is_active" class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                        <select id="is_active" name="is_active" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                            <option value="1" {{ old('is_active', $slider->is_active ?? 1) == 1 ? 'selected' : '' }}>Active</option>
                            <option value="0" {{ old('is_active', $slider->is_active ?? 1) == 0 ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>
                </div>

                <div class="mt-6">
                    <button type="submit" 
                            class="bg-teal-500 hover:bg-teal-600 text-white px-6 py-2 rounded-lg transition duration-200">
                        {{ isset($slider) ? 'Update Slider' : 'Create Slider' }}
                    </button>
                    <a href="{{ route('admin.hero_sliders.index') }}" class="ml-4 text-gray-600 hover:text-gray-900">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection
