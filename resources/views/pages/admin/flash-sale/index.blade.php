@extends('layouts.admin.main')
@section('title', 'Flash Sale')
@section('content')
<div class="main-content">
    <section class="section">
        <div class="section-header">
            <h1>Flash Sale</h1>
            <div class="section-header-breadcrumb">
                <div class="breadcrumb-item active"><a href="{{ route('admin.dashboard') }}">Dashboard</a></div>
                <div class="breadcrumb-item">Flash Sale</div>
            </div>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-md">
                    <tr>
                        <th>#</th>
                        <th>Nama Produk</th>
                        <th>Harga Normal</th>
                        <th>Harga Flash Sale</th>
                        <th>Action</th>
                    </tr>
                    @php $no = 0 @endphp
                    @forelse ($products as $item)
                        <tr>
                            <td>{{ $no += 1 }}</td>
                            <td>{{ $item->name }}</td>
                            <td>{{ $item->price }} Points</td>
                            <td>{{ $item->flash_sale_price ?? '-' }} Points</td>
                            <td>
                                <a href="{{ route('product.edit', $item->id) }}" class="badge badge-warning">Edit</a>
                            </td>
                        </tr>
                    @empty
                        <td colspan="5" class="text-center">Belum ada produk flash sale</td>
                    @endforelse
                </table>
            </div>
        </div>
    </section>
</div>
@endsection
