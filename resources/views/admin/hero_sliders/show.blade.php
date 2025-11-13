@extends('admin.layouts.app')

@section('dashboard')
    <div class="p-6">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold text-gray-800">Hero Slider Details</h1>
            <a href="{{ route('admin.hero_sliders.index') }}" 
               class="bg-gray-400 hover:bg-gray-500 text-white px-4 py-2 rounded-lg transition duration-200">
                Back to List
            </a>
        </div>

        <div class="bg-white rounded-lg shadow-md p-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="md:col-span-1">
                    <img src="{{ $heroSlider->image_url }}" alt="{{ $heroSlider->title }}" class="w-full h-auto object-cover rounded-lg shadow-md">
                </div>
                <div class="md:col-span-2">
                    <h2 class="text-2xl font-bold mb-2">{{ $heroSlider->title }}</h2>
                    <h3 class="text-xl text-gray-600 mb-4">{{ $heroSlider->subtitle }}</h3>
                    <p class="text-gray-700 mb-4">{{ $heroSlider->description }}</p>

                    <div class="grid grid-cols-2 gap-4 text-sm">
                        <div>
                            <span class="font-semibold">Order:</span>
                            <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded-full">{{ $heroSlider->order }}</span>
                        </div>
                        <div>
                            <span class="font-semibold">Status:</span>
                            <span class="px-2 py-1 rounded-full {{ $heroSlider->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                {{ $heroSlider->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </div>
                        <div>
                            <span class="font-semibold">Button 1 Text:</span>
                            <span>{{ $heroSlider->button_text }}</span>
                        </div>
                        <div>
                            <span class="font-semibold">Button 1 Link:</span>
                            <a href="{{ $heroSlider->button_link }}" class="text-blue-500 hover:underline">{{ $heroSlider->button_link }}</a>
                        </div>
                        <div>
                            <span class="font-semibold">Button 2 Text:</span>
                            <span>{{ $heroSlider->button_text_2 }}</span>
                        </div>
                        <div>
                            <span class="font-semibold">Button 2 Link:</span>
                            <a href="{{ $heroSlider->button_link_2 }}" class="text-blue-500 hover:underline">{{ $heroSlider->button_link_2 }}</a>
                        </div>
                    </div>

                    <div class="mt-6 flex space-x-3">
                        <a href="{{ route('admin.hero_sliders.edit', $heroSlider) }}" 
                           class="bg-indigo-500 hover:bg-indigo-600 text-white px-4 py-2 rounded-lg transition duration-200">Edit</a>
                        <form action="{{ route('admin.hero_sliders.destroy', $heroSlider) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg transition duration-200"
                                    onclick="return confirm('Are you sure you want to delete this slider?')">
                                Delete
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
