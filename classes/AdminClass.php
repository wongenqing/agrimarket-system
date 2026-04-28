<?php
class AdminProfile
{
  private $conn;
  private $adminID;
  private $name;
  private $email;

  public function __construct($conn, $adminID)
  {
    $this->conn = $conn;
    $this->adminID = $adminID;
  }

  // Fetch current admin details
  public function fetchAdminDetails()
  {
    $sql = "SELECT email, name FROM admin WHERE adminID = ?";
    $stmt = $this->conn->prepare($sql);
    $stmt->bind_param("i", $this->adminID);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    $this->name = $user['name'];
    $this->email = $user['email'];
  }

  // Update admin profile
  public function updateProfile($name, $email)
  {
    $name = htmlspecialchars($name);
    $email = filter_var($email, FILTER_SANITIZE_EMAIL);

    $updateSql = "UPDATE admin SET name = ?, email = ? WHERE adminID = ?";
    $stmt = $this->conn->prepare($updateSql);
    $stmt->bind_param("ssi", $name, $email, $this->adminID);
    $stmt->execute();
  }

  // Getters for the admin details
  public function getName()
  {
    return $this->name;
  }

  public function getEmail()
  {
    return $this->email;
  }
}
