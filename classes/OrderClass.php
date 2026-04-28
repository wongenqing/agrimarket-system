<?php
class Order
{
  private $conn;
  private $customerID;

  public function __construct($conn, $customerID)
  {
    $this->conn = $conn;
    $this->customerID = $customerID;
  }

  public function getOrders()
  {
    $query = "
            SELECT 
                o.orderID,
                o.customerID,
                oi.status,
                p.vendorID,
                p.pname,
                p.image1,
                oi.quantity,
                oi.totalPrice,
                oi.productID,
                v.name as vendorName
            FROM ordereditems oi
            JOIN product p ON oi.productID = p.productID
            JOIN `order` o ON oi.orderID = o.orderID
            JOIN vendor v ON p.vendorID = v.vendorID
            WHERE o.customerID = ?
        ";

    $stmt = $this->conn->prepare($query);
    $stmt->bind_param("i", $this->customerID);
    $stmt->execute();
    return $stmt->get_result();
  }

  public function updateOrderStatus($orderID, $vendorID)
  {
    $updateStmt = $this->conn->prepare("
            UPDATE ordereditems 
            SET status = 'Completed' 
            WHERE orderID = ? AND productID IN (
                SELECT productID FROM product WHERE vendorID = ?
            )
        ");
    $updateStmt->bind_param("ii", $orderID, $vendorID);
    return $updateStmt->execute();
  }
}
