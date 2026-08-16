# VALUE STATION Product Upload API

<<<<<<< HEAD
This document explains the product upload endpoints for the VALUE STATION e-commerce platform.

## Authentication

Product write endpoints require admin authorization outside localhost.

Send the token configured in `ADMIN_API_TOKEN` with either header:

```http
X-Admin-Token: your-admin-token
```

or:

```http
Authorization: Bearer your-admin-token
```

Do not commit real tokens or database credentials.

## API Endpoints

### Create New Product

`POST /api/products/create.php`

Creates a product with images and variants.

### Update Existing Product

`POST /api/products/update.php`

Updates an existing product. Only provided fields are changed.

### Upload Images Only

`POST /api/products/upload_images.php`

Adds images to an existing product.

### Save Variants Only

`POST /api/products/save_variants.php`

Replaces variants for an existing product.

## Create Product Request

```javascript
const formData = new FormData();
formData.append("product_name", "Classic Cotton Tee");
formData.append("description", "Premium cotton t-shirt");
formData.append("price", "1299.00");
formData.append("category", "T-Shirts");

formData.append("images[]", imageFile1);
formData.append("images[]", imageFile2);

formData.append(
    "variants",
    JSON.stringify([
        { size: "S", color: "Black", stock: 10 },
        { size: "M", color: "Black", stock: 15 },
        { size: "L", color: "Black", stock: 8 },
    ])
);

fetch("/api/products/create.php", {
    method: "POST",
    headers: {
        "X-Admin-Token": adminToken,
    },
    body: formData,
});
```

## Update Product Request

```javascript
const formData = new FormData();
formData.append("product_id", "123");
formData.append("product_name", "Updated Product Name");
formData.append("price", "1499.00");
formData.append("images[]", newImageFile);
formData.append(
    "variants",
    JSON.stringify([
        { size: "S", stock: 5 },
        { size: "M", stock: 10 },
    ])
);

fetch("/api/products/update.php", {
    method: "POST",
    headers: {
        "X-Admin-Token": adminToken,
    },
    body: formData,
});
```

## Validation Rules

- `product_name`, `description`, `price`, and `category` are required when creating a product.
- Image uploads must be JPEG, PNG, or WebP.
- Each image must be 5 MB or smaller.
- Uploaded images are stored in `assets/uploads/products/`, which is ignored by Git.
- Variants can be sent as a JSON string or array and should include `size`, optional `color`, and optional `stock`.

## Response Format

Success:

=======
This document explains how to use the product upload system for the VALUE STATION e-commerce platform.

## 📁 API Endpoints

### Create New Product
**Endpoint:** `POST /api/products/create.php`

Creates a new product with images and variants.

### Update Existing Product
**Endpoint:** `POST /api/products/update.php`

Updates an existing product. Only provided fields will be updated.

### Upload Images Only
**Endpoint:** `POST /api/products/upload_images.php`

Adds additional images to an existing product.

### Save Variants Only
**Endpoint:** `POST /api/products/save_variants.php`

Updates variants for an existing product (replaces existing variants).

## 📝 Request Format

All endpoints accept `multipart/form-data` for file uploads and JSON data.

### Create Product Request

```javascript
const formData = new FormData();
formData.append('product_name', 'Classic Cotton Tee');
formData.append('description', 'Premium cotton t-shirt');
formData.append('price', '1299.00');
formData.append('category', 'T-Shirts');

// Multiple image files
formData.append('images[]', imageFile1);
formData.append('images[]', imageFile2);

// Variants as JSON string
formData.append('variants', JSON.stringify([
    { size: 'S', color: 'Black', stock: 10 },
    { size: 'M', color: 'Black', stock: 15 },
    { size: 'L', color: 'Black', stock: 8 }
]));

fetch('/value_S/api/products/create.php', {
    method: 'POST',
    body: formData
});
```

### Update Product Request

```javascript
const formData = new FormData();
formData.append('product_id', '123'); // Required for updates
formData.append('product_name', 'Updated Product Name'); // Optional
formData.append('price', '1499.00'); // Optional

// Add new images (appends to existing)
formData.append('images[]', newImageFile);

// Update variants (replaces existing)
formData.append('variants', JSON.stringify([
    { size: 'S', stock: 5 },
    { size: 'M', stock: 10 }
]));

fetch('/value_S/api/products/update.php', {
    method: 'POST',
    body: formData
});
```

## 📤 Response Format

### Success Response
>>>>>>> 07aa59bcdd454c678f4d61ff069149614ffb26b8
```json
{
    "success": true,
    "data": {
        "product_id": 123,
        "message": "Product created successfully"
    },
<<<<<<< HEAD
    "demo_mode": false
}
```

Error:

=======
    "meta": {
        "demo_mode": false
    }
}
```

### Error Response
>>>>>>> 07aa59bcdd454c678f4d61ff069149614ffb26b8
```json
{
    "success": false,
    "message": "Error message here"
}
```
<<<<<<< HEAD
=======

## 🔐 Validation Rules

### Required Fields (Create)
- `product_name`: Non-empty string
- `description`: Non-empty string
- `price`: Positive number
- `category`: Non-empty string
- `images[]`: At least one valid image file

### Image Validation
- **Allowed types:** JPG, PNG, WebP
- **Max size:** 5MB per file
- **First image:** Automatically set as primary
- **Storage:** `/assets/uploads/products/`

### Variant Validation
- `size`: Required, non-empty string
- `color`: Optional string
- `stock`: Optional integer (defaults to 0)

## 🧪 Testing

1. Open `test_product_upload.html` in your browser
2. Fill out the form with test data
3. Submit to test the API endpoints
4. Check the database and uploads folder for results

## 🗄️ Database Tables

### products
- `id`: Auto-increment primary key
- `name`: Product name
- `price`: Decimal price
- `description`: Product description
- `category`: Product category
- `created_at`: Timestamp

### product_images
- `id`: Auto-increment primary key
- `product_id`: Foreign key to products
- `image_url`: Path to uploaded image
- `is_primary`: Boolean (1 = primary image)
- `sort_order`: Display order
- `created_at`: Timestamp

### product_variants
- `id`: Auto-increment primary key
- `product_id`: Foreign key to products
- `size`: Size (S, M, L, etc.)
- `color`: Color (optional)
- `stock`: Available stock
- `created_at`: Timestamp

## 🔄 Transaction Safety

All operations use database transactions:
- If any step fails, all changes are rolled back
- Ensures data consistency between products, images, and variants

## 📊 File Structure

```
/api/products/
├── create.php          # Create new products
├── update.php          # Update existing products
├── upload_images.php   # Add images to products
└── save_variants.php   # Update product variants

/assets/uploads/products/
└── [uploaded images]
```

## 🚨 Security Features

- Prepared statements prevent SQL injection
- File type validation prevents malicious uploads
- File size limits prevent abuse
- Unique filenames prevent overwrites
- Input sanitization and validation

## 🔧 Integration with Admin Panel

To integrate with your existing admin panel:

1. Create a form with the required fields
2. Use `FormData` API for multipart uploads
3. Handle JSON responses for success/error states
4. Update your product listing after successful operations

## 📝 Notes

- Images are stored in `/assets/uploads/products/` directory
- First uploaded image is automatically marked as primary
- Variants are completely replaced on update (not merged)
- All operations are logged via the existing API logging system
>>>>>>> 07aa59bcdd454c678f4d61ff069149614ffb26b8
