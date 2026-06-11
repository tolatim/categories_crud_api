<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

    <ul>
        <li>
            <a href="{{ route('movie.index') }}">Movie</a>
        </li>
        <li>
            <a href="{{ route('customers.index') }}">Customer</a>
        </li>
        <li>
            <a href="{{ route('category.index') }}">Category</a>
        </li>
        <li>
            <a href="{{ route('product.index') }}">Product</a>
        </li>
    </ul>

</body>
</html>