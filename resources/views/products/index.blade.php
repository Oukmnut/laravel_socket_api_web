@extends('layout')

@section('title', 'Product List')

@section('content')
    <a href="{{ route('products.create') }}" class="btn btn-primary mb-3">Add New Product</a>

    @if($products->count())
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th><th>Name</th><th>Description</th><th>Price</th><th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($products as $product)
                    <tr id="product-row-{{ $product->id }}">
                        <td>{{ $product->id }}</td>
                        <td>{{ $product->name }}</td>
                        <td>{{ $product->description }}</td>
                        <td>${{ $product->price }}</td>
                        <td>
                            <a href="{{ route('products.edit', $product) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('products.destroy', $product) }}" method="POST" style="display:inline-block;">
                                @csrf @method('DELETE')
                                <button onclick="return confirm('Are you sure?')" class="btn btn-sm btn-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p>No products found.</p>
    @endif


        {{-- <script src="https://cdn.socket.io/4.5.4/socket.io.min.js"></script> --}}
        <script src="{{ asset('js/socket.js') }}"></script>
        <script>
            const socket = io('http://192.168.10.61:3000');
            // const socket = io('http://127.0.0.1:3000');

            // socket.on('connect', () => {
            //     console.log('🟢 Connected to Socket.IO');
            // });

            socket.on('product-event', function(data) {
                const product = data.product;
                const rowId = `product-row-${product.id}`;

                if (data.type === 'created') {
                    const row = `
                        <tr id="${rowId}">
                            <td>${product.id}</td>
                            <td>${product.name}</td>
                            <td>${product.description}</td>
                            <td>$${product.price}</td>
                            <td>
                                <a href="/products/${product.id}/edit" class="btn btn-sm btn-warning">Edit</a>
                                <form action="/products/${product.id}" method="POST" style="display:inline-block;">
                                    <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                    <input type="hidden" name="_method" value="DELETE">
                                    <button class="btn btn-sm btn-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    `;
                    document.querySelector('table tbody').insertAdjacentHTML('beforeend', row);
                }

                else if (data.type === 'updated') {
                    const row = document.getElementById(rowId);
                    if (row) {
                        row.innerHTML = `
                            <td>${product.id}</td>
                            <td>${product.name}</td>
                            <td>${product.description}</td>
                            <td>$${product.price}</td>
                            <td>
                                <a href="/products/${product.id}/edit" class="btn btn-sm btn-warning">Edit</a>
                                <form action="/products/${product.id}" method="POST" style="display:inline-block;">
                                    <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                    <input type="hidden" name="_method" value="DELETE">
                                    <button class="btn btn-sm btn-danger">Delete</button>
                                </form>
                            </td>
                        `;
                        // Highlight updated row
                        row.style.backgroundColor = 'yellow';
                        setTimeout(() => {
                            row.style.backgroundColor = ''; // Remove highlight after 2 seconds
                        }, 2000);
                    }
                }

                else if (data.type === 'deleted') {
                    const row = document.getElementById(rowId);
                    if (row) {
                        row.remove();
                    }
                }
            });
        </script>


@endsection
