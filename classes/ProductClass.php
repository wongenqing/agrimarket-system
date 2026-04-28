<?php
class Product
{
  private $conn;
  private $upload_dir = './product_images/';

  public function __construct($db)
  {
    $this->conn = $db;
    if (!is_dir($this->upload_dir)) {
      mkdir($this->upload_dir, 0777, true);
    }
  }

  // Function to get all products
  public function getAllProducts()
  {
    $query = "SELECT * FROM product";
    return $this->conn->query($query);
  }

  // Function to update product status
  public function updateProductStatus($productID, $status)
  {
    $query = "UPDATE product SET status = ? WHERE productID = ?";
    $stmt = $this->conn->prepare($query);
    $stmt->bind_param("si", $status, $productID);
    return $stmt->execute();
  }

  // Function to add a new product
  public function addProduct($vendor_id, $category, $product_name, $description, $unit_price, $stock, $product_images)
  {
    // Validate image count
    if (count($product_images['name']) != 3) {
      throw new Exception("Please upload exactly 3 images.");
    }

    $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];
    $image_paths = [];

    for ($i = 0; $i < 3; $i++) {
      $tmp_name = $product_images['tmp_name'][$i];
      $file_name = $product_images['name'][$i];
      $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

      if (!in_array($file_ext, $allowed_extensions)) {
        throw new Exception("Only image files (jpg, jpeg, png, gif) are allowed.");
      }

      $new_file_name = 'v' . $vendor_id . '_product_' . uniqid() . '_image' . ($i + 1) . '.' . $file_ext;
      $destination = $this->upload_dir . $new_file_name;

      if (move_uploaded_file($tmp_name, $destination)) {
        $image_paths[] = $destination;
      } else {
        throw new Exception("Failed to move uploaded file.");
      }
    }

    // Insert into DB
    $status = 'Pending';
    $sql = "INSERT INTO product (vendorID, categoryID, image1, image2, image3, pname, description, unitPrice, stock, status)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $this->conn->prepare($sql);
    if (!$stmt) {
      throw new Exception("Prepare failed: " . $this->conn->error);
    }

    $stmt->bind_param(
      "iisssssdis",
      $vendor_id,
      $category,
      $image_paths[0],
      $image_paths[1],
      $image_paths[2],
      $product_name,
      $description,
      $unit_price,
      $stock,
      $status
    );

    if (!$stmt->execute()) {
      throw new Exception("Execute failed: " . $stmt->error);
    }

    $stmt->close();
  }

  // Function to edit a product
  public function editProduct($product_id, $product_name, $description, $unit_price, $stock, $category_id, $product_images1, $product_images2, $product_images3, $status)
  {
    // Prepare the SQL query for updating the product data
    $sql = "UPDATE product SET pname = ?, description = ?, unitPrice = ?, stock = ?, categoryID = ?, image1 = ?, image2 = ?, image3 = ?, status = ? 
                WHERE productID = ?";

    // Initialize prepared statement
    $stmt = $this->conn->prepare($sql);

    // Bind parameters to the prepared statement
    $stmt->bind_param(
      "ssdiissssi",
      $product_name,
      $description,
      $unit_price,
      $stock,
      $category_id,
      $product_images1,
      $product_images2,
      $product_images3,
      $status,
      $product_id
    );

    // Execute the query
    if ($stmt->execute()) {
      echo "<script> alert('Product Edited Successfully!'); window.location.href='vendor_dashboard.php'; </script>";
    } else {
      echo "Error: " . $stmt->error;
    }
  }

  // Function to delete a product
  public function deleteProduct($product_id, $vendor_id)
  {
    // Prepare the SQL query for deletion
    $sql = "DELETE FROM product WHERE productID = ? AND vendorID = ?";
    // Initialize prepared statement
    $stmt = $this->conn->prepare($sql);
    // Bind parameters to the prepared statement
    $stmt->bind_param("ii", $product_id, $vendor_id);

    // Execute the query
    if ($stmt->execute()) {
      echo "<script> alert('Product Deleted Successfully!'); window.location.href='vendor_dashboard.php'; </script>";
    } else {
      echo "Error: " . $stmt->error;
    }
  }

  // Function to update search count
  public function updateSearchCount($searchQuery)
  {
    $sqlUpdateCount = "UPDATE product SET searchCount = searchCount + 1 WHERE pname LIKE ?";
    $stmt = $this->conn->prepare($sqlUpdateCount);
    $searchTerm = "%" . $searchQuery . "%";
    $stmt->bind_param("s", $searchTerm);
    $stmt->execute();
  }

  // Function to fetch products based on search query
  public function fetchProducts($searchQuery = '')
  {
    if (!empty($searchQuery)) {
      $sql = "SELECT p.productID, p.pname, p.unitPrice, p.image1, c.cname 
                   FROM product p
                   JOIN category c ON p.categoryID = c.categoryID
                   WHERE p.status = 'Approved' AND p.pname LIKE ?";
      $stmt = $this->conn->prepare($sql);
      $searchTerm = "%" . $searchQuery . "%";
      $stmt->bind_param("s", $searchTerm);
      $stmt->execute();
      return $stmt->get_result();
    } else {
      $sql = "SELECT p.productID, p.pname, p.unitPrice, p.image1, c.cname 
                   FROM product p
                   JOIN category c ON p.categoryID = c.categoryID
                   WHERE p.status = 'Approved'";
      return $this->conn->query($sql);
    }
  }

  // Function to fetch products based on category filter
  public function fetchProductsByCategory($category)
  {
    $sql = "SELECT p.productID, p.pname, p.unitPrice, p.image1, c.cname 
               FROM product p
               JOIN category c ON p.categoryID = c.categoryID
               WHERE p.status = 'Approved' AND c.cname = ?";
    $stmt = $this->conn->prepare($sql);
    $stmt->bind_param("s", $category);
    $stmt->execute();
    return $stmt->get_result();
  }

  // Function to generate product card HTML
  public function generateProductCard($product)
  {
    // Check if the user is logged in (assuming session stores user info)
    $isLoggedIn = isset($_SESSION['customerID']); // Adjust according to your session logic

    return '
         <div class="col-md-3 mb-4">
             <div class="card h-100 shadow-sm product-card">
                 ' . ($isLoggedIn ? '
                     <form method="post" class="position-absolute top-0 end-0 m-2">
                         <input type="hidden" name="productID" value="' . $product['productID'] . '">
                         <button type="submit" name="addToWishlist" class="btn btn-link p-0">
                             <i class="bi bi-heart-fill wishlist-icon"></i>
                         </button>
                     </form>' : '
                     <div class="position-absolute top-0 end-0 m-2">
                         <button class="btn btn-link p-0" disabled>
                             <i class="bi bi-heart-fill wishlist-icon" style="opacity: 0.5;"></i>
                         </button>
                     </div>') . '
                 <a href="product_details.php?id=' . $product['productID'] . '" class="text-decoration-none text-dark">
                     <div class="image-wrapper">
                         <img src="' . ltrim($product['image1'], './') . '" alt="' . htmlspecialchars($product['pname']) . '">
                     </div>
                     <div class="card-body text-center">
                         <h5 class="card-title">' . htmlspecialchars($product['pname']) . '</h5>
                         <p class="card-text category">' . htmlspecialchars($product['cname']) . '</p>
                         <p class="card-text price">RM ' . number_format($product['unitPrice'], 2) . '</p>
                     </div>
                 </a>
             </div>
         </div>';
  }


  // Increment Visit Count
  public function incrementVisitCount($productID)
  {
    $query = "UPDATE product SET visitCount = visitCount + 1 WHERE productID = ?";
    $stmt = $this->conn->prepare($query);
    $stmt->bind_param("i", $productID);
    $stmt->execute();
    $stmt->close();
  }

  //Get Product Details
  public function getProductDetails($productID)
  {
    $query = "
        SELECT p.*, v.name AS vendor_name, c.cname AS category_name
        FROM product p
        JOIN vendor v ON p.vendorID = v.vendorID
        JOIN category c ON p.categoryID = c.categoryID
        WHERE p.productID = ?
      ";
    $stmt = $this->conn->prepare($query);
    $stmt->bind_param("i", $productID);
    $stmt->execute();
    $result = $stmt->get_result();
    $product = $result->fetch_assoc();
    $stmt->close();
    return $product;
  }
}
