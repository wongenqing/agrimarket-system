<?php

class Cart
{
  private $conn;
  private $customerID;
  private $cartID;

  public function __construct($conn, $customerID)
  {
    $this->conn = $conn;
    $this->customerID = $customerID;

    // Fetch the cart ID or create it if it doesn't exist
    $this->cartID = $this->fetchOrCreateCartID();
  }

  // Fetch or create the cart ID for the customer
  private function fetchOrCreateCartID()
  {
    $stmt = $this->conn->prepare("SELECT cartID FROM cart WHERE customerID = ?");
    $stmt->bind_param("i", $this->customerID);
    $stmt->execute();
    $result = $stmt->get_result();

    // If cart doesn't exist, create a new one
    if ($result->num_rows === 0) {
      $insert = $this->conn->prepare("INSERT INTO cart (customerID) VALUES (?)");
      $insert->bind_param("i", $this->customerID);
      $insert->execute();
      return $this->conn->insert_id; // Return newly created cart ID
    } else {
      $row = $result->fetch_assoc();
      return $row['cartID']; // Return existing cart ID
    }
  }

  // Get the cart ID (it is already stored as a class property)
  public function getCartID()
  {
    return $this->cartID;
  }

  // Get all items in the cart
  public function getCartItems()
  {
    $stmt = $this->conn->prepare("SELECT ci.cartItemID, p.pname, p.unitPrice, ci.quantity, ci.totalPrice, p.image1
                                  FROM cartitems ci
                                  JOIN product p ON ci.productID = p.productID
                                  WHERE ci.cartID = ?");
    $stmt->bind_param("i", $this->cartID);
    $stmt->execute();
    return $stmt->get_result();
  }

  // Add an item to the cart
  public function addItem($productID, $quantity)
  {
    $quantity = max(1, intval($quantity)); // Ensure quantity is at least 1

    // Get product info
    $stmt = $this->conn->prepare("SELECT stock, unitPrice FROM product WHERE productID = ?");
    $stmt->bind_param("i", $productID);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) throw new Exception("Product not found.");

    $product = $result->fetch_assoc();
    if ($product['stock'] < $quantity) {
      throw new Exception("Only " . $product['stock'] . " items available.");
    }

    $unitPrice = $product['unitPrice'];
    $totalPrice = $unitPrice * $quantity;

    // Check if item already exists in cart
    $check = $this->conn->prepare("SELECT * FROM cartitems WHERE cartID = ? AND productID = ?");
    $check->bind_param("ii", $this->cartID, $productID);
    $check->execute();
    $checkResult = $check->get_result();

    if ($checkResult->num_rows > 0) {
      // Update existing item quantity and total price
      $update = $this->conn->prepare("UPDATE cartitems 
                                      SET quantity = quantity + ?, totalPrice = totalPrice + (? * ?)
                                      WHERE cartID = ? AND productID = ?");
      $update->bind_param("idiii", $quantity, $unitPrice, $quantity, $this->cartID, $productID);
      $update->execute();
    } else {
      // Insert new item into the cart
      $insert = $this->conn->prepare("INSERT INTO cartitems (cartID, productID, quantity, totalPrice)
                                      VALUES (?, ?, ?, ?)");
      $insert->bind_param("iiid", $this->cartID, $productID, $quantity, $totalPrice);
      $insert->execute();
    }
  }

  // Update item quantity in the cart
  public function updateQuantity($productID, $quantity)
  {
    $quantity = max(1, intval($quantity)); // Ensure quantity is at least 1

    // Get unit price
    $stmt = $this->conn->prepare("SELECT unitPrice FROM product WHERE productID = ?");
    $stmt->bind_param("i", $productID);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) throw new Exception("Product not found.");

    $product = $result->fetch_assoc();
    $unitPrice = $product['unitPrice'];
    $totalPrice = $unitPrice * $quantity;

    // Update cart item quantity and total price
    $update = $this->conn->prepare("UPDATE cartitems 
                                    SET quantity = ?, totalPrice = ?
                                    WHERE cartID = ? AND productID = ?");
    $update->bind_param("idii", $quantity, $totalPrice, $this->cartID, $productID);
    $update->execute();
  }

  // Get the total amount for the cart
  public function getTotalAmount()
  {
    $stmt = $this->conn->prepare("SELECT SUM(totalPrice) AS totalAmount FROM cartitems WHERE cartID = ?");
    $stmt->bind_param("i", $this->cartID);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    return $row['totalAmount'] ?? 0;
  }

  // Remove an item from the cart by cartItemID
  public function removeItem($cartItemID)
  {
    $delete = $this->conn->prepare("DELETE FROM cartitems WHERE cartItemID = ? AND cartID = ?");
    $delete->bind_param("ii", $cartItemID, $this->cartID);
    $delete->execute();

    if ($delete->affected_rows === 0) {
      throw new Exception("Item not found or not owned by customer.");
    }
  }
}
