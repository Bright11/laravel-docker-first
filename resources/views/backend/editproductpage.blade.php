@extends('backend.adminlayouts.admibased')
@section('title')
    Add Products
@endsection

@section('admincontent')

    <form  action="{{ route("updateproduct",$product->id) }}" class="adminform"  enctype="multipart/form-data" method="POST">

        @csrf
           <h1>Add products</h1>
        <div>
            <label for="">Product name</label>
            <input type="text" value="{{ $product->productname }}" name="productname" >
        </div>
        <div>
            <label for="">Product price</label>
            <input type="text" value="{{ $product->price }}" name="price" >
        </div>
        <div>
            <label for="">Product stock</label>
            <input type="text" value="{{ $product->stock }}" name="stock" >
        </div>
        <div>
            <label for="">Product description</label>
            <input type="text" value="{{ $product->description }}" name="description" >
        </div>
         <div>
            <label for="">Product Image</label>
            <input type="file" name="image" >
            @if($product->image)
              <img width="100" height="100" src="{{ asset('storage/products/' . $product->image) }}" alt="{{ $product->productname }}">
            @endif
        </div>
         <div>
            <button>Save</button>
        </div>
    </form>
@endsection
