<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online Shop Storefront</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 20px; background: #f9f9f9; text-align: center; }
        h1 { color: #333; }
        .shop-container { display: flex; flex-wrap: wrap; justify-content: center; gap: 20px; margin-top: 30px; }
        .product-card { background: white; border: 1px solid #ddd; padding: 20px; border-radius: 8px; width: 200px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); }
        .price { color: #2ecc71; font-weight: bold; font-size: 1.1em; }
    </style>
</head>
<body>

    <h1>Welcome to Our Online Shop!</h1>
    <p>Discover our amazing products below.</p>

    <div class="shop-container" id="products-list">
        <!-- Dev1's database data will flow into these cards later -->
        <div class="product-card">
            <h3>Sample Item</h3>
            <p class="price">15,000 UGX</p>
        </div>
    </div>

</body>
</html>