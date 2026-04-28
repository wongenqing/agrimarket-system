<?php

class Wishlist
{
  private $conn;
  private $customerID;

  public function __construct($conn, $customerID)
  {
    $this->conn = $conn;
    $this->customerID = $customerID;
  }

  // Add product to wishlist (only if it's not already in)
  public function addProduct($productID)
  {
    if (!$this->isInWishlist($productID)) {
      // Use transactions for consistency
      $this->conn->begin_transaction();

      try {
        $stmt = $this->conn->prepare("INSERT INTO wishlist (customerID, productID) VALUES (?, ?)");
        if ($stmt === false) {
          throw new Exception("Failed to prepare the SQL query.");
        }

        $stmt->bind_param("ii", $this->customerID, $productID);
        if (!$stmt->execute()) {
          throw new Exception("Failed to execute the query.");
        }

        $this->conn->commit();
        return true;
      } catch (Exception $e) {
        // Rollback on error
        $this->conn->rollback();
        return ['error' => $e->getMessage()];
      }
    }
    return false; // already exists
  }

  // Remove product from wishlist
  public function removeProduct($productID)
  {
    $this->conn->begin_transaction();

    try {
      $stmt = $this->conn->prepare("DELETE FROM wishlist WHERE productID = ? AND customerID = ?");
      if ($stmt === false) {
        throw new Exception("Failed to prepare the SQL query.");
      }

      $stmt->bind_param("ii", $productID, $this->customerID);
      if (!$stmt->execute()) {
        throw new Exception("Failed to execute the query.");
      }

      $this->conn->commit();
      return true;
    } catch (Exception $e) {
      // Rollback on error
      $this->conn->rollback();
      return ['error' => $e->getMessage()];
    }
  }

  // Check if a product is already in the wishlist
  public function isInWishlist($productID)
  {
    $stmt = $this->conn->prepare("SELECT wishlistID FROM wishlist WHERE customerID = ? AND productID = ?");
    if ($stmt === false) {
      return ['error' => 'Failed to prepare the query.'];
    }

    $stmt->bind_param("ii", $this->customerID, $productID);
    if (!$stmt->execute()) {
      return ['error' => 'Failed to execute the query.'];
    }

    $result = $stmt->get_result();
    return $result->num_rows > 0;
  }

  // Get all wishlist items for the customer
  public function viewWishlist()
  {
    $stmt = $this->conn->prepare("
      SELECT p.* 
      FROM wishlist w
      JOIN product p ON w.productID = p.productID
      WHERE w.customerID = ?
    ");
    if ($stmt === false) {
      return ['error' => 'Failed to prepare the query.'];
    }

    $stmt->bind_param("i", $this->customerID);
    if (!$stmt->execute()) {
      return ['error' => 'Failed to execute the query.'];
    }

    return $stmt->get_result();
  }
}
