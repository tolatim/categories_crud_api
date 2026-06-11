@extends("layouts.app")
@section('content')
<div class="container">
    <a href="{{route('category.create')}}" class="btn btn-info">create+</a>
    <table class="table">

        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Description</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($categories as $index => $category)
            <tr>
                <td>{{$index + 1}}</td>
                <td>{{ $category->name }}</td>
                <td>{{ $category->dec }}</td>
                <td>
                    <a href="" data-bs-toggle="modal" data-bs-target="#category{{$category->id}}">
                        view
                    </a>
                    |
                    <a href="{{route('category.edit',$category->id)}}">
                        Update
                    </a>
                    |
                    <a href="#"
                        onclick="event.preventDefault();
   if(confirm('Are you sure you want to delete this category?')) {
       document.getElementById('delete-form-{{ $category->id }}').submit();
   }">
                        Delete
                    </a>

                    <form id="delete-form-{{ $category->id }}"
                        action="{{ route('category.delete', $category->id) }}"
                        method="POST"
                        style="display:none;">
                        @csrf
                        @method('DELETE')
                    </form>

                    @include('category.show')
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
