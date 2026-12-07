<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $product->name }}</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 24px; background: #f7f7f7; color: #222; }
        .container { max-width: 720px; background: #fff; padding: 24px; border-radius: 8px; box-shadow: 0 1px 4px rgba(0,0,0,0.08); }
        .product-img { max-width: 100%; max-height: 360px; object-fit: cover; border-radius: 8px; margin-bottom: 16px; }
        .no-img { width: 100%; height: 220px; display: flex; align-items: center; justify-content: center; background: #eee; color: #666; border-radius: 8px; margin-bottom: 16px; }
        .meta { color: #666; font-size: 14px; margin-bottom: 10px; }
        .price { font-size: 22px; font-weight: bold; margin-bottom: 8px; }
        .stock { margin-bottom: 16px; }
        .desc { line-height: 1.6; white-space: pre-line; margin-bottom: 22px; }
        .actions { display: flex; gap: 10px; align-items: center; }
        .actions form { margin: 0; }
        .btn { display: inline-block; padding: 9px 16px; background: #111; color: #fff; text-decoration: none; border-radius: 6px; border: none; cursor: pointer; font-size: 14px; }
        .btn-secondary { background: #e5e7eb; color: #111; }
        .btn-danger { background: #dc2626; color: #fff; }
    </style>
</head>
<body>
    <div class="container">
        @if ($product->image)
            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="product-img">
        @else
            <div class="no-img">No Image Uploaded</div>
        @endif

        <div class="meta">Category: {{ $product->category->name ?? 'Uncategorized' }}</div>
        <h1>{{ $product->name }}</h1>
        <div class="price">${{ number_format($product->price, 2) }}</div>
        <div class="stock">Available Stock: {{ $product->stock }}</div>
        <div class="desc">{{ $product->description ?: 'No description provided.' }}</div>

        <div class="actions">
            <a href="{{ route('products.index') }}" class="btn btn-secondary">Back to Catalog</a>
            <a href="{{ route('products.edit', $product) }}" class="btn">Edit Product</a>

            <form method="POST" action="{{ route('products.destroy', $product) }}" onsubmit="return confirm('Delete this product?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">Delete</button>
            </form>
        </div>
    </div>
</body>
</html>