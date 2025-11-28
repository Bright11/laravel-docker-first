@extends("backend.adminlayouts.admibased")


@section('admincontent')
  <div>
    <table class="table">
  <thead>
    <tr>
      <th scope="col">Nmae</th>
      <th scope="col">Image</th>
      <th scope="col">Price</th>
      <th scope="col">Stock</th>
      <th scope="col">Update</th>
      <th scope="col">Delete</th>
    </tr>
  </thead>
  <tbody>
    @forelse ($products as $item)
        <tr>

      <td>{{ $item->productname }}</td>
      <td><img width="100" height="100" src="{{ asset('storage/products/' . $item->image) }}" alt="{{ $item->productname }}">
</td>
<th >{{ $item->price }}</th>
<th >{{ $item->stock }}</th>
<th ><a href="{{ route("editproductpage", $item->id) }}">Update</a></th>
<th ><a href="{{ route("deleteproduct", $item->id) }}">Delete</a></th>
    </tr>
    @empty

    @endforelse


  </tbody>
</table>
  </div>
@endsection
