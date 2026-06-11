@extends("layouts.app")
@section('content')
<div class="container">
    <a href="{{route('product.create')}}" class="btn btn-info">create+</a>
    <table class="table">

        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Price</th>
                <th>Qty</th>
                <th>Category name</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($products as $index => $product)
            <tr>
                <td>{{$index + 1}}</td>
                <td>{{ $product->name }}</td>
                <td>{{ $product->price }}</td>
                <td>{{ $product->qty }}</td>
                <td>{{ $product->category->name }}</td>
                <td>
                    <a href="" data-bs-toggle="modal" data-bs-target="#product{{$product->id}}">
                        view
                    </a>
                    |
                    <a href="{{route('product.edit',$product->id)}}">
                        Update
                    </a>
                    |
                    <a href="#"
                        onclick="event.preventDefault();
   if(confirm('Are you sure you want to delete this product?')) {
       document.getElementById('delete-form-{{ $product->id }}').submit();
   }">
                        Delete
                    </a>

                    <form id="delete-form-{{ $product->id }}"
                        action="{{ route('product.delete', $product->id) }}"
                        method="POST"
                        style="display:none;">
                        @csrf
                        @method('DELETE')
                    </form>

                    @include('product.show')
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
