<?php
class Customer
{
  private $conn;
  public $customerID, $name, $email, $phone, $address, $postcode, $city, $state, $password, $confirmPassword, $image;

  public function __construct($conn, $customerID = null)
  {
    $this->conn = $conn;
    $this->customerID = $customerID;
  }

  public function getUnreadNotificationsCount()
  {
    $notification = new Notification($this->conn, $this->customerID);
    return $notification->getUnreadCount();
  }

  // Registration data setter
  public function setData($data)
  {
    $this->name = trim($data["fullname"]);
    $this->email = trim($data["email"]);
    $this->phone = trim($data["phone"]);
    $this->address = trim($data["address"]);
    $this->postcode = trim($data["postcode"]);
    $this->city = trim($data["city"]);
    $this->state = trim($data["state"]);
    $this->password = trim($data["password"]);
    $this->confirmPassword = trim($data["confirm_password"]);
  }

  // Registration validation
  public function validate()
  {
    if (!preg_match('/^[0-9]{10,}$/', $this->phone)) {
      return "Phone number must be at least 10 digits long and contain only numbers.";
    }

    if (strlen($this->password) < 8) {
      return "Password must be at least 8 characters long.";
    }

    if ($this->password !== $this->confirmPassword) {
      return "Passwords do not match.";
    }

    if ($this->emailExists()) {
      return "Email already exists! Please use a different email.";
    }

    return true;
  }

  private function emailExists()
  {
    $stmt = $this->conn->prepare("SELECT customerID FROM customer WHERE email = ?");
    $stmt->bind_param("s", $this->email);
    $stmt->execute();
    $stmt->store_result();
    $exists = $stmt->num_rows > 0;
    $stmt->close();
    return $exists;
  }

  // Register new customer
  public function register()
  {
    $stmt = $this->conn->prepare("INSERT INTO customer (name, email, phone, address, postcode, city, state, password) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssssss", $this->name, $this->email, $this->phone, $this->address, $this->postcode, $this->city, $this->state, $this->password);

    if ($stmt->execute()) {
      $this->customerID = $stmt->insert_id;
      $stmt->close();

      $role = "Customer";
      $stmt = $this->conn->prepare("INSERT INTO user (customerID, role) VALUES (?, ?)");
      $stmt->bind_param("is", $this->customerID, $role);

      if ($stmt->execute()) {
        $stmt->close();
        return true;
      } else {
        return "Error: " . $stmt->error;
      }
    } else {
      return "Error: " . $stmt->error;
    }
  }

  // Fetch profile details
  public function getDetails()
  {
    $stmt = $this->conn->prepare("SELECT name, email, phone, address, postcode, city, state, image FROM customer WHERE customerID = ?");
    $stmt->bind_param("i", $this->customerID);
    $stmt->execute();
    $result = $stmt->get_result();
    $details = $result->fetch_assoc();
    $stmt->close();
    return $details;
  }

  // Update profile info
  public function updateProfile($data, $imageFileName)
  {
    $sql = "UPDATE customer SET 
              name = ?, 
              email = ?, 
              phone = ?, 
              address = ?, 
              postcode = ?, 
              city = ?, 
              state = ?";

    if (!empty($imageFileName)) {
      $sql .= ", image = ?";
    }

    $sql .= " WHERE customerID = ?";

    $stmt = $this->conn->prepare($sql);

    if (!empty($imageFileName)) {
      $stmt->bind_param(
        "ssssssssi",
        $data['name'],
        $data['email'],
        $data['phone'],
        $data['address'],
        $data['postcode'],
        $data['city'],
        $data['state'],
        $imageFileName,
        $this->customerID
      );
    } else {
      $stmt->bind_param(
        "sssssssi",
        $data['name'],
        $data['email'],
        $data['phone'],
        $data['address'],
        $data['postcode'],
        $data['city'],
        $data['state'],
        $this->customerID
      );
    }

    $stmt->execute();
    $stmt->close();
  }


  public function uploadProfileImage($file)
  {
    if (empty($file['name'])) {
      return null;
    }

    $imageFileName = basename($file['name']);
    $targetDir = 'uploads/';
    $targetFile = $targetDir . $imageFileName;
    $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));

    $check = getimagesize($file['tmp_name']);
    if ($check === false) {
      return false;
    }

    if ($file['size'] > 2000000) {
      return false;
    }

    if (!in_array($imageFileType, ['jpg', 'jpeg', 'png'])) {
      return false;
    }

    if (move_uploaded_file($file['tmp_name'], $targetFile)) {
      // Return the full relative path
      return './' . $targetFile;
    } else {
      return false;
    }
  }
}
