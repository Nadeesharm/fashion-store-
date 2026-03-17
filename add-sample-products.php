<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/db.php';

$sample_products = [
    [
        'category_id' => 1,
        'name' => 'Classic Cotton T-Shirt',
        'description' => 'A comfortable and stylish cotton t-shirt perfect for everyday wear. Made from 100% organic cotton for ultimate comfort.',
        'price' => 29.99,
        'discount_price' => 19.99,
        'stock' => 50,
        'sizes' => 'S,M,L,XL',
        'colors' => 'White,Black,Navy',
        'featured' => 'yes'
    ],
    [
        'category_id' => 1,
        'name' => 'Slim Fit Jeans',
        'description' => 'Modern slim fit jeans with a comfortable stretch. Perfect for casual and semi-formal occasions.',
        'price' => 79.99,
        'discount_price' => 59.99,
        'stock' => 30,
        'sizes' => '28,30,32,34,36',
        'colors' => 'Blue,Black',
        'featured' => 'yes'
    ],
    [
        'category_id' => 2,
        'name' => 'Floral Summer Dress',
        'description' => 'Beautiful floral print summer dress. Lightweight and perfect for warm weather.',
        'price' => 89.99,
        'discount_price' => 69.99,
        'stock' => 25,
        'sizes' => 'S,M,L,XL',
        'colors' => 'Pink,Blue,Yellow',
        'featured' => 'yes'
    ],
    [
        'category_id' => 2,
        'name' => 'Elegant Blouse',
        'description' => 'Elegant blouse suitable for both office and casual wear. Made from premium fabric.',
        'price' => 49.99,
        'discount_price' => NULL,
        'stock' => 40,
        'sizes' => 'S,M,L,XL',
        'colors' => 'White,Black,Beige',
        'featured' => 'no'
    ],
    [
        'category_id' => 3,
        'name' => 'Kids Cartoon T-Shirt',
        'description' => 'Cute and comfortable t-shirt for kids. Features fun cartoon prints.',
        'price' => 15.99,
        'discount_price' => 12.99,
        'stock' => 100,
        'sizes' => '2-3Y,3-4Y,4-5Y,5-6Y',
        'colors' => 'Red,Blue,Green',
        'featured' => 'no'
    ],
    [
        'category_id' => 4,
        'name' => 'Running Sneakers',
        'description' => 'Lightweight and comfortable running sneakers. Perfect for sports and daily wear.',
        'price' => 99.99,
        'discount_price' => 79.99,
        'stock' => 35,
        'sizes' => '7,8,9,10,11,12',
        'colors' => 'Black,White,Gray',
        'featured' => 'yes'
    ],
    [
        'category_id' => 5,
        'name' => 'Leather Belt',
        'description' => 'Premium quality leather belt. Classic design that complements any outfit.',
        'price' => 34.99,
        'discount_price' => NULL,
        'stock' => 60,
        'sizes' => 'S,M,L,XL',
        'colors' => 'Brown,Black',
        'featured' => 'no'
    ],
    [
        'category_id' => 1,
        'name' => 'Casual Hoodie',
        'description' => 'Warm and cozy hoodie for casual wear. Features a kangaroo pocket.',
        'price' => 59.99,
        'discount_price' => 45.99,
        'stock' => 40,
        'sizes' => 'S,M,L,XL',
        'colors' => 'Gray,Navy,Black',
        'featured' => 'yes'
    ]
];

function createSlug($text) {
    $text = strtolower($text);
    $text = preg_replace('/[^a-z0-9-]/', '-', $text);
    $text = preg_replace('/-+/', '-', $text);
    return trim($text, '-');
}

foreach ($sample_products as $product) {
    $slug = createSlug($product['name']);
    
    $db->query("INSERT INTO products (category_id, name, slug, description, price, discount_price, stock, sizes, colors, featured, status) 
                VALUES (:category_id, :name, :slug, :description, :price, :discount_price, :stock, :sizes, :colors, :featured, 'active')");
    
    $db->bind(':category_id', $product['category_id']);
    $db->bind(':name', $product['name']);
    $db->bind(':slug', $slug);
    $db->bind(':description', $product['description']);
    $db->bind(':price', $product['price']);
    $db->bind(':discount_price', $product['discount_price']);
    $db->bind(':stock', $product['stock']);
    $db->bind(':sizes', $product['sizes']);
    $db->bind(':colors', $product['colors']);
    $db->bind(':featured', $product['featured']);
    
    if ($db->execute()) {
        echo "Added: " . $product['name'] . "<br>";
    }
}

echo "Sample products added successfully!";
