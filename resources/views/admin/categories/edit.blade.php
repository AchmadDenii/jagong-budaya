@extends('layouts.admin')

@section('title', 'Edit Kategori')
@section('page-heading', 'Edit Kategori')

@section('content')
<div class="mx-auto max-w-3xl space-y-6">
    <div>
        <a href="{{ route('admin.categories.index') }}"
            class="text-sm font-medium text-[#45634F] hover:underline">
            &larr; Kembali ke Kategori
        </a>
        <h2 class="mt-3 font-display text-2xl font-semibold text-[#263D35]">
            Edit Kategori
        </h2>
        <p class="mt-1 text-sm text-[#59645D]">
            Perbarui informasi kategori {{ $category->name }}.
        </p>
    </div>

    <form method="POST" action="{{ route('admin.categories.update', $category) }}"
        class="rounded-xl border border-[#E8E1D3] bg-white p-5 sm:p-7">
        @csrf
        @method('PUT')
        @include('admin.categories._form')
    </form>
</div>
@endsection
