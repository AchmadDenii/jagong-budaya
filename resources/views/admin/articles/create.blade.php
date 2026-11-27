@extends('layouts.admin')

@section('title', 'Tambah Artikel')
@section('page-heading', 'Tambah Artikel')

@section('content')
    <div class="mb-6">
        <a href="{{ route('admin.articles.index') }}"
            class="text-sm font-medium text-[#45634F] hover:text-[#263D35]">
            &larr; Kembali ke daftar artikel
        </a>
    </div>

    <div class="mx-auto max-w-4xl rounded-xl border border-[#E8E1D3] bg-white p-5 shadow-sm sm:p-8">
        <div class="mb-7 border-b border-[#E8E1D3] pb-5">
            <h2 class="font-display text-xl font-semibold text-[#263D35]">
                Informasi Artikel
            </h2>
            <p class="mt-1 text-sm text-[#59645D]">
                Isi informasi dokumentasi sejarah yang akan disimpan.
            </p>
        </div>

        <form method="POST" action="{{ route('admin.articles.store') }}" enctype="multipart/form-data">
            @csrf
            @include('admin.articles._form')
        </form>
    </div>
@endsection