@extends('admin.layouts.app')

@section('title', 'Frame')
@section('page-title', 'Frame')
@section('page-subtitle', 'Kelola file frame, kategori, layout, dan status aktif.')

@section('page-actions')
    <button type="button" id="btn-open-create"
        class="inline-flex items-center gap-1.5 rounded-lg bg-[#071f57] px-3.5 py-2.5 text-xs font-semibold text-white shadow-sm transition hover:bg-[#102d68] focus:outline-none focus:ring-2 focus:ring-blue-900/25 focus:ring-offset-2 cursor-pointer">
        <span>+ Tambah Frame</span>
    </button>
@endsection

@section('content')
    @include('admin.partials.asset-crud', ['assetType' => 'frames'])
@endsection
