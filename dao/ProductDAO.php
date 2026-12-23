<?php
require_once __DIR__ . "/../config/DatabasePDO.php";
require_once __DIR__ . "/../models/Product.php";

class ProductDAO
{
    private PDO $conn;

    public function __construct()
    {
        $this->conn = DatabasePDO::getConnection();
    }

    public function getAll(): array
    {
        $sql = "SELECT * FROM products ORDER BY id DESC";
        $stmt = $this->conn->query($sql);
        $products = [];

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $product = new Product(
                (int)$row["category_id"],
                $row["name"],
                (float)$row["price"]
            );
            $product->id = (int)$row["id"];
            $product->brandId = $row["brand_id"] !== null ? (int)$row["brand_id"] : null;
            $product->sku = $row["sku"];
            $product->slug = $row["slug"];
            $product->salePrice = $row["sale_price"] !== null ? (float)$row["sale_price"] : null;
            $product->quantity = (int)$row["quantity"];
            $product->image = $row["image"];
            $product->description = $row["description"];
            $product->isFeatured = (int)$row["is_featured"];
            $product->status = (int)$row["status"];
            $product->createdAt = $row["created_at"];
            $product->updatedAt = $row["updated_at"];
            $products[] = $product;
        }
        return $products;
    }

    public function getById(int $id): ?Product
    {
        $sql = "SELECT * FROM products WHERE id = :id LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(["id" => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$row) {
            return null;
        }

        $product = new Product(
            (int)$row["category_id"],
            $row["name"],
            (float)$row["price"]
        );
        $product->id = (int)$row["id"];
        $product->brandId = $row["brand_id"] !== null ? (int)$row["brand_id"] : null;
        $product->sku = $row["sku"];
        $product->slug = $row["slug"];
        $product->salePrice = $row["sale_price"] !== null ? (float)$row["sale_price"] : null;
        $product->quantity = (int)$row["quantity"];
        $product->image = $row["image"];
        $product->description = $row["description"];
        $product->isFeatured = (int)$row["is_featured"];
        $product->status = (int)$row["status"];
        $product->createdAt = $row["created_at"];
        $product->updatedAt = $row["updated_at"];
        return $product;
    }

    public function insert(Product $product): bool
    {
        $sql = "INSERT INTO products (category_id, brand_id, sku, name, slug, price, sale_price, quantity, image, description, is_featured, status)
                VALUES (:category_id, :brand_id, :sku, :name, :slug, :price, :sale_price, :quantity, :image, :description, :is_featured, :status)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            "category_id" => $product->categoryId,
            "brand_id" => $product->brandId,
            "sku" => $product->sku,
            "name" => $product->name,
            "slug" => $product->slug,
            "price" => $product->price,
            "sale_price" => $product->salePrice,
            "quantity" => $product->quantity,
            "image" => $product->image,
            "description" => $product->description,
            "is_featured" => $product->isFeatured,
            "status" => $product->status
        ]);
    }

    public function update(Product $product): bool
    {
        $sql = "UPDATE products 
                SET category_id = :category_id, brand_id = :brand_id, sku = :sku, name = :name, 
                    slug = :slug, price = :price, sale_price = :sale_price, quantity = :quantity, 
                    image = :image, description = :description, is_featured = :is_featured, status = :status
                WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            "category_id" => $product->categoryId,
            "brand_id" => $product->brandId,
            "sku" => $product->sku,
            "name" => $product->name,
            "slug" => $product->slug,
            "price" => $product->price,
            "sale_price" => $product->salePrice,
            "quantity" => $product->quantity,
            "image" => $product->image,
            "description" => $product->description,
            "is_featured" => $product->isFeatured,
            "status" => $product->status,
            "id" => $product->id
        ]);
    }

    public function delete(int $id): bool
    {
        $sql = "DELETE FROM products WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(["id" => $id]);
        return $stmt->rowCount() > 0;
    }
}
