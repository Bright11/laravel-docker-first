@extends('backend.adminlayouts.admibased')
@section('title')
    Add Products
@endsection

@section('admincontent')

    <form  action="{{ route("stroeproduct") }}" class="adminform"  enctype="multipart/form-data" method="POST">
        @csrf
           <h1>Add products</h1>
        <div>
            <label for="">Product name</label>
            <input type="text" name="productname" >
        </div>
        <div>
            <label for="">Product price</label>
            <input type="text" name="price" >
        </div>
        <div>
            <label for="">Product stock</label>
            <input type="text" name="stock" >
        </div>
        <div>
            <label for="">Product description</label>
            <input type="text" name="description" >
        </div>
         <div>
            <label for="">Product Image</label>
            <input type="file" name="image" >
        </div>
         <div>
            <button>Save</button>
        </div>
    </form>
@endsection
