@extends('backend.layouts.app')

@section('main')
<main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
          <!--begin::Container-->
          <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
              <div class="col-sm-6">
                <h1 class="mb-0 fs-3">Product Update</h1>
              </div>
              <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="#">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Product update</li>
                  </ol>
                </nav>
              </div>
            </div>
            <!--end::Row-->
          </div>
          <!--end::Container-->
        </div>
        <!--end::App Content Header-->
        <!--begin::App Content-->
        <div class="app-content">
          <!--begin::Container-->
          <div class="container-fluid">
            <div class="row">
              <div class="col-lg-8">
                <div class="card card-success card-outline mb-4">
                  <div class="card-header">
                    <div class="card-title">New Product &amp; Entry</div>
                  </div>
                  <div class="card-body">
                    <form method="POST" action="{{route('products.update', $product->id)}}" enctype="multipart/form-data">
                      @csrf
                      @method('PUT')
                      <div class="mb-3">
                        <label class="form-label" for="defaultEmail">Product Name</label>
                        <input type="text" name="name" value="{{$product->name}}" class="form-control" id="defaultEmail" required />
                      </div>
                      <div class="mb-3">
                        <label class="form-label" for="defaultEmail">Product Details</label>
                        <textarea name="details" rows="6" class="form-control" required>{{$product->description}}</textarea>
                      </div>
                      <div class="mb-3">
                        <label class="form-label" for="defaultUrl">Price</label>
                        <input type="number" value="{{$product->price}}" name="price" class="form-control" id="defaultUrl" required />
                      </div>
                      <div class="mb-3">
                        <label class="form-label" for="defaultUrl">Quantity</label>
                        <input type="number" name="quantity" value="{{$product->quantity}}" class="form-control" id="defaultUrl" required />
                      </div>
                      <div class="mb-3">
                        <div class="mb-3">
    <label class="form-label">Featured Photo</label>

    <input type="file" name="photo" class="form-control" />

    @if($product->photo)
        <img src="{{ asset('product_featured_photos/'.$product->photo) }}"
             width="100" class="mt-2">
    @endif
</div>
                      </div>
                      <button class="btn btn-success" type="submit">
                        Update Product
                      </button>
                    </form>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <!--end::Container-->
        </div>
        <!--end::App Content-->
      </main>
@endsection