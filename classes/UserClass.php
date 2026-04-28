<?php
class User
{
  private $conn;
  public $id;
  public $name;
  public $role;
  public $status;
  public $subscription;

  public function __construct($db)
  {
    $this->conn = $db;
  }

  // Login method
  public function login($email, $password)
  {
    $stmt = $this->conn->prepare("
      SELECT customerID AS id, 'Customer' AS role, name, password, status, NULL AS subscription FROM customer WHERE email = ?
      UNION
      SELECT vendorID AS id, 'Vendor' AS role, name, password, status, subscription FROM vendor WHERE email = ?
      UNION
      SELECT adminID AS id, 'Admin' AS role, name, password, NULL AS status, NULL AS subscription FROM admin WHERE email = ?
    ");
    $stmt->bind_param("sss", $email, $email, $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
      $user = $result->fetch_assoc();

      // Proper password check here
      if ($password === $user['password']) {
        $this->id = $user['id'];
        $this->name = $user['name'];
        $this->role = $user['role'];
        $this->status = $user['status'];
        $this->subscription = $user['subscription'];
        return true;
      }
    }
    return false;
  }
}
