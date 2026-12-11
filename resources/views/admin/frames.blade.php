@extends('admin.layouts.app')

@section('title', 'Frame')
@section('page-title', 'Frame')
@section('page-subtitle', 'Kelola file frame, kategori, layout, dan status aktif.')

@section('page-actions')
    <button type="button" id="btn-open-create"
        class="inline-flex items-center gap-1.5 bg-slate-900 hover:bg-slate-800 text-white text-xs font-medium px-3.5 py-2 rounded-lg transition cursor-pointer">
        <span>+ Tambah Frame</span>
    </button>
@endsection

@section('content')
    @include('admin.partials.asset-crud', ['assetType' => 'frames'])
@endsection
