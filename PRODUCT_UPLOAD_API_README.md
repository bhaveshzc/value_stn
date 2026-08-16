# VALUE STATION Product Upload API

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

```json
{
    "success": true,
    "data": {
        "product_id": 123,
        "message": "Product created successfully"
    },
    "demo_mode": false
}
```

Error:

```json
{
    "success": false,
    "message": "Error message here"
}
```
