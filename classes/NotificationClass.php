<?php
class Notification
{
  private $conn;
  private $customerID;

  public function __construct($conn, $customerID)
  {
    $this->conn = $conn;
    $this->customerID = $customerID;
  }

  public function getNotifications()
  {
    $stmt = $this->conn->prepare("SELECT * FROM notification WHERE customerID = ? ORDER BY created_at DESC");
    $stmt->bind_param("i", $this->customerID);
    $stmt->execute();
    return $stmt->get_result();
  }

  public function getUnreadCount()
  {
    $stmt = $this->conn->prepare("SELECT COUNT(*) as total FROM notification WHERE customerID = ? AND isRead = 0");
    $stmt->bind_param("i", $this->customerID);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_assoc()['total'];
  }
}
