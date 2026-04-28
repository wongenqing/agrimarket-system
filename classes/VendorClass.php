<?php
class Vendor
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

  public function getAllVendors()
  {
    $query = "SELECT * FROM vendor";
    return $this->conn->query($query);
  }

  public function updateVendorStatus($vendorID, $status)
  {
    $query = "UPDATE vendor SET status = ? WHERE vendorID = ?";
    $stmt = $this->conn->prepare($query);
    $stmt->bind_param("si", $status, $vendorID);
    return $stmt->execute();
  }

  public function getApprovedVendors()
  {
    $sql = "SELECT * FROM vendor WHERE status = 'Approved'";
    $result = $this->conn->query($sql);

    if ($result->num_rows > 0) {
      return $result->fetch_all(MYSQLI_ASSOC);
    } else {
      return [];
    }
  }

  public function registerVendor($name, $email, $password, $destination, $contact, $address, $postcode, $state, $city, $destination_registration, $destination_bank_info)
  {
    // Prepare the INSERT statement
    $sql = "INSERT INTO vendor (name, email, password, image, company_contact, address,
            postcode, state, city, company_registration, bank_information, status) 
            VALUES (?, ?, ?, ?, ?, 
            ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $this->conn->prepare($sql);

    if ($stmt === false) {
      // If the statement preparation failed, display the error
      die('MySQL prepare error: ' . $this->conn->error);
    }
    $status = "Pending";
    $stmt->bind_param(
      "ssssisisssss",
      $name,
      $email,
      $password,
      $destination,
      $contact,
      $address,
      $postcode,
      $state,
      $city,
      $destination_registration,
      $destination_bank_info,
      $status
    );
    // After successful insert
    if ($stmt->execute()) {
      // Get the last inserted vendorID
      $vendorID = $this->conn->insert_id;
      // Insert into user table
      $role = "Vendor";
      $userInsertSql = "INSERT INTO user (vendorID, role) VALUES (?, ?)";
      $userStmt = $this->conn->prepare($userInsertSql);
      $userStmt->bind_param("is", $vendorID, $role);
      if ($userStmt->execute()) {
        echo "<script>alert('Vendor registered successfully!'); window.location.href = 'login.php';</script>";
      } else {
        echo "Error inserting into user table: " . $userStmt->error;
      }
    } else {
      echo "Error inserting into vendor table: " . $stmt->error;
    }
  }

  public function updateProfile($vendor_id, $name, $email, $password, $image_path)
  {
    // Prepare the SQL query for updating the vendor data
    $sql = "UPDATE vendor SET name = ?, email = ?, password = ?, image = ? WHERE vendorID = ?";

    // Initialize prepared statement
    $stmt = $this->conn->prepare($sql);

    // Bind parameters to the prepared statement
    $stmt->bind_param("ssssi", $name, $email, $password, $image_path, $vendor_id);

    // Execute the query
    if ($stmt->execute()) {
      echo "<script>alert('Your profile has been updated successfully!'); window.location.href = 'vendor_profile.php';</script>";
    } else {
      echo "<script>alert('There was an error updating your profile.');</script>";
    }
  }

  public function updateCompanyProfile($contact, $address, $postcode, $state, $city, $vendor_id)
  {
    $sql = "UPDATE vendor SET company_contact = ?, address = ?, postcode = ?, state = ?, city = ? WHERE vendorID = ?";

    // Initialize prepared statement
    $stmt = $this->conn->prepare($sql);

    // Bind parameters to the prepared statement
    $stmt->bind_param("isissi", $contact, $address, $postcode, $state, $city, $vendor_id);

    // Execute the query
    if ($stmt->execute()) {
      echo "<script>alert('Your profile has been updated successfully!'); window.location.href = 'vendor_company_profile.php';</script>";
    } else {
      echo "<script>alert('There was an error updating your profile.');</script>";
    }

    // Close the statement
    $stmt->close();
  }
}
