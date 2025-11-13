@extends('admin.layouts.app')

@section('dashboard')
    @include('admin.hero_sliders.form', ['slider' => $heroSlider])
@endsection
