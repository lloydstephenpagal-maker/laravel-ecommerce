<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Storefront Catalog</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 24px; background: #f7f7f7; color: #222; }
        .top-bar { display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 12px; margin-bottom: 20px; }
        .btn { display: inline-block; padding: 8px 14px; background: #111; color: #fff; text-decoration: none; border-radius: 6px; border: none; cursor: pointer; font-size: 14px; }
        .btn-secondary { background: #e5e7eb; color: #111; }
        .btn-danger { background: #dc2626; color: #fff; }
        .alert-success { padding: 12px 16px; background: #dcfce7; color: #166534; border-radius: 6px; margin-bottom: 16px; }
        .filters { display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 24px; background: #fff; padding: 14px; border-radius: 8px; }
        .filters input, .filters select { padding: 8px 10px; border: 1px solid #ccc; border-radius: 6px; }
        .grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(230px, 1fr)); gap: 18px; }
        .card { background: #fff; border-radius: 8px; padding: 14px; box-shadow: 0 1px 4px rgba(0,0,0,0.08); display: flex; flex-direction: column; justify-content: space-between; }
        .card img { width: 100%; height: 160px; object-fit: cover; border-radius: 6px; background: #eee; margin-bottom: 10px; }
        .no-img { width: 100%; height: 160px; display: flex; align-items: center; justify-content: center; background: #eee; color: #666; border-radius: 6px; margin-bottom: 10px; font-size: 13px; }
        .category { font-size: 12px; color: #666; margin-bottom: 4px; }
        .title { font-size: 16px; font-weight: bold; margin: 0 0 6px; }
        .title a { color: inherit; text-decoration: none; }
        .price { font-weight: bold; margin-bottom: 4px; }
        .stock { font-size: 13px; color: #444; margin-bottom: 12px; }
        .actions { display: flex; gap: 8px; align-items: center; }
        .actions form { margin: 0; }
        .pagination-wrap { margin-top: 24px; }
        svg { max-width: 20px !important; max-height: 20px !important; width: 20px !important; height: 20px !important; display: inline-block; }
        .pagination-wrap { margin-top: 24px; }
        .pagination-wrap nav { display: flex; align-items: center; justify-content: center; flex-wrap: wrap; gap: 6px; }
        .pagination-wrap nav svg { width: 16px; height: 16px; display: inline-block; }
        .pagination-wrap nav a,
        .pagination-wrap nav span[aria-current="page"] > span,
        .pagination-wrap nav span[aria-disabled="true"] > span { display: inline-flex; align-items: center; justify-content: center; min-width: 34px; height: 34px; padding: 0 10px; border: 1px solid #d1d5db; border-radius: 6px; background: #ffffff; color: #1f2937; text-decoration: none; font-size: 14px; }
        .pagination-wrap nav a:hover { background: #f3f4f6; }
        .pagination-wrap nav span[aria-current="page"] > span { background: #111827; color: #ffffff; border-color: #111827; font-weight: bold; }
        .pagination-wrap nav span[aria-disabled="true"] > span { color: #9ca3af; background: #f9fafb; }
        .pagination-wrap nav > div:first-child { display: none; }
    </style>
</head>
<body>
    <div class="top-bar">
        <h1>Storefront Catalog</h1>
        <a href="{{ route('products.create') }}" class="btn">+ Add New Product</a>
    </div>

    @if (session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    <form method="GET" action="{{ route('products.index') }}" class="filters">
        <input
            type="text"
            name="search"
            value="{{ request('search') }}"
            placeholder="Search products..."
        >

        <select name="category">
            <option value="">All Categories</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected((string) request('category') === (string) $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>

        <button type="submit" class="btn">Filter</button>
        <a href="{{ route('products.index') }}" class="btn btn-secondary">Reset</a>
    </form>

    @if ($products->count())
        <div class="grid">
            @foreach ($products as $product)
                <div class="card">
                    <div>
                        @if ($product->image)
                            <a href="{{ route('products.show', $product) }}">
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                            </a>
                        @else
                            <div class="no-img">No Image</div>
                        @endif

                        <div class="category">{{ $product->category->name ?? 'Uncategorized' }}</div>
                        <h2 class="title">
                            <a href="{{ route('products.show', $product) }}">{{ $product->name }}</a>
                        </h2>
                        <div class="price">${{ number_format($product->price, 2) }}</div>
                        <div class="stock">Stock: {{ $product->stock }}</div>
                    </div>

                    <div class="actions">
                        <a href="{{ route('products.edit', $product) }}" class="btn btn-secondary">Edit</a>

                        <form method="POST" action="{{ route('products.destroy', $product) }}" onsubmit="return confirm('Delete this product?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Delete</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="pagination-wrap">
            {{ $products->links() }}
        </div>
    @else
        <p>No products found.</p>
    @endif
</body>
</html>