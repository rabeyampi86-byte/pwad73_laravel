@extends('backend.layouts.app')

@section('main')
<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row align-items-center">
                <div class="col-sm-6">
                    <h1 class="mb-0 fs-3">Product details</h1>
                </div>
                <div class="col-sm-6">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb float-sm-end mb-0">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('products.index') }}">Products</a></li>
                            <li class="breadcrumb-item active" aria-current="page">{{ $product->name }}</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">
            <div class="row g-4">
                <div class="col-lg-5">
                    <div class="card h-100">
                        <div class="card-body d-flex align-items-center justify-content-center bg-body-tertiary p-3">
                            @if($product->featured_photo)
                                <img
                                    src="{{ asset($product->featured_photo) }}"
                                    alt="{{ $product->name }}"
                                    class="img-fluid rounded"
                                    style="max-height: 420px; object-fit: contain;"
                                >
                            @else
                                <div class="text-center text-body-secondary py-5">
                                    <i class="bi bi-image fs-1" aria-hidden="true"></i>
                                    <p class="mb-0 mt-2">No product photo available</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="col-lg-7">
                    <div class="card h-100">
                        <div class="card-body p-4 p-xl-5">
                            <span class="badge text-bg-light border mb-3">Product #{{ $product->id }}</span>
                            <h2 class="h3 mb-3">{{ $product->name }}</h2>
                            <p class="text-body-secondary mb-4">{{ $product->description ?: 'No product description available.' }}</p>

                            <hr class="my-4">

                            <div class="row g-3">
                                <div class="col-sm-6">
                                    <div class="border rounded p-3 h-100">
                                        <div class="small text-body-secondary mb-1">Price</div>
                                        <div class="fs-4 fw-semibold">{{ $product->price }}</div>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="border rounded p-3 h-100">
                                        <div class="small text-body-secondary mb-1">Quantity in stock</div>
                                        <span class="badge {{ $product->quantity > 0 ? 'text-bg-success' : 'text-bg-danger' }} fs-6">
                                            {{ $product->quantity }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer bg-transparent d-flex flex-wrap justify-content-between gap-2">
                            <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-left me-1" aria-hidden="true"></i> Back to products
                            </a>
                            <a href="{{ route('products.edit', $product->id) }}" class="btn btn-primary">
                                <i class="bi bi-pencil me-1" aria-hidden="true"></i> Edit product
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection
