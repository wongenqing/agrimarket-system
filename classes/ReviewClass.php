<?php
class Review
{
  private $conn;

  // Constructor to accept the database connection
  public function __construct($db)
  {
    $this->conn = $db;
  }

  // Method to get all reviews by product, ordered by rating descending
  public function getReviewsByProduct($productID)
  {
    $query = "
            SELECT r.*, c.name 
            FROM review r
            JOIN customer c ON r.customerID = c.customerID
            WHERE r.productID = ? 
            ORDER BY r.rate DESC
        ";

    $stmt = $this->conn->prepare($query);
    $stmt->bind_param("i", $productID);
    $stmt->execute();
    $result = $stmt->get_result();

    $reviews = [];
    while ($row = $result->fetch_assoc()) {
      $reviews[] = $row;
    }

    $stmt->close();
    return $reviews;
  }

  // Method to get total review count for a product
  public function getReviewCountByProduct($productID)
  {
    $query = "SELECT COUNT(*) AS total_reviews FROM review WHERE productID = ?";

    $stmt = $this->conn->prepare($query);
    $stmt->bind_param("i", $productID);
    $stmt->execute();
    $result = $stmt->get_result();
    $count = $result->fetch_assoc()['total_reviews'];

    $stmt->close();
    return $count;
  }

  // Add a new review
  public function addReview($customerID, $vendorID, $productID, $rating, $comment)
  {
    try {
      $stmt = $this->conn->prepare("INSERT INTO review (customerID, vendorID, productID, rate, comment) VALUES (?, ?, ?, ?, ?)");
      $stmt->bind_param("iiiss", $customerID, $vendorID, $productID, $rating, $comment);

      if ($stmt->execute()) {
        $stmt->close();
        return true;
      } else {
        $error = $stmt->error;
        $stmt->close();
        return ['error' => $error];
      }
    } catch (Exception $e) {
      return ['error' => $e->getMessage()];
    }
  }

  // Method to fetch all reviews for a vendor
  public function getReviewsByVendor($vendorID)
  {
    if (isset($vendorID)) {
      $sql = "SELECT * 
              FROM review
              WHERE vendorID = ? 
              ORDER BY (reply IS NULL OR reply = '') DESC, reviewID ASC";
      $stmt = $this->conn->prepare($sql);
      $stmt->bind_param("i", $vendorID);
      $stmt->execute();
      return $stmt->get_result();
    }
    return null;
  }

  // Method to reply to a review
  public function replyToReview($reviewID, $reply)
  {
    $reply = trim($reply);
    if (!empty($reply)) {
      $sql = "UPDATE review 
              SET reply = ? 
              WHERE reviewID = ?";
      $stmt = $this->conn->prepare($sql);
      $stmt->bind_param("si", $reply, $reviewID);
      return $stmt->execute();
    }
    return false;
  }
}
