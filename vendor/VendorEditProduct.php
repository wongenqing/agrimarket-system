<?php
//start session
session_start();

// Include the database connection
include('database.php');
include('ProductClass.php');

// Initialize Product object
$productManager = new Product($conn);
?>
<?php
//vendor id for testing
$vendor_id = $_SESSION['vendor_id'];
$product_id = $_GET['id'];  // This will contain the productID passed in the URL
//read all product for the vendor with id and status is completed
$sql = "SELECT * 
            FROM product
            WHERE vendorID = ? 
            AND productID = ?";

//prepare and execute
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $vendor_id, $product_id);
$stmt->execute();
$result = $stmt->get_result();

//assign all suitable data into array
$products = [];
while ($row = $result->fetch_assoc()) {
  $row['categoryName'] = id2Category($conn, $row['categoryID']);
  $products[] = $row;
}

//function
function id2Category($conn, $category_id)
{
  $sql = "SELECT *
            FROM category
            WHERE categoryID = ?";

  //prepare and execute
  $stmt = $conn->prepare($sql);
  $stmt->bind_param("i", $category_id);
  $stmt->execute();
  $result = $stmt->get_result();

  // Fetch the result as an associative array
  $row = $result->fetch_assoc();

  // Return the category name 
  return $row['cname'];
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Product</title>
  <!-- Bootstarp CDN -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 0;
      padding: 0;
      background-color: #ffec96;
      display: flex;
      flex-direction: column;
      align-items: center;
      min-height: 100vh;
      overflow-x: hidden;
    }

    .container {
      width: 50%;
      background: white;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
      margin-top: 50px;
      border: 3px;
      text-align: center;
      margin-bottom: 100px;
    }

    .image-group {
      display: flex;
      justify-content: center;
      gap: 20px;
      margin-bottom: 25px;
    }

    .image-placeholder {
      width: 150px;
      height: 150px;
      background: #f0f0f0;
      border: 2px dashed #ccc;
      border-radius: 12px;
      overflow: hidden;
      transition: all 0.3s ease;
    }

    .image-placeholder img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      object-position: center;
    }

    .upload-btn {
      display: block;
      margin: 5px auto;
      background: #24527a;
      color: white;
      border: none;
      padding: 5px;
      cursor: pointer;
      border-radius: 5px;
    }

    .upload-file {
      display: none;
      /* Hide the default file input */
    }

    .upload-label {
      display: inline-block;
      background: #24527a;
      color: white;
      padding: 5px 10px;
      border-radius: 5px;
      cursor: pointer;
    }

    .form-group {
      margin-bottom: 15px;
    }

    .form-group input,
    .form-group textarea,
    .form-group select {
      width: 80%;
      padding: 12px;
      border: 1px solid #ccc;
      border-radius: 10px;
      font-size: 16px;
      background-color: #fdfdfd;
      color: #333;
    }

    .form-group label {
      text-align: left;
      display: block;
      margin-left: 80px;
      font-weight: bold;
    }

    textarea {
      resize: vertical;
    }

    /* Footer Styles */
    .footer {
      background-color: #969FAA;
      text-align: center;
      font-size: 14px;
      color: #ffffff;
      position: fixed;
      width: 100%;
      bottom: 0;
      left: 0;
      height: 40px;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .footer p {
      margin: 0;
      font-size: 13px;
      color: #374151;
    }
  </style>
</head>

<body>
  <form method="POST" class="container" enctype="multipart/form-data">
    <h1>Edit Product</h1>
    <div class="image-group">
      <div>
        <div class="image-placeholder">
          <?php echo '<img src=' . $products[0]['image1'] . ' alt="' . $products[0]['pname'] . '"' . '> ' ?>
        </div>
        <label>Image 1</label><br />
        <label for="file-upload-1" class="upload-label">Upload</label>
        <input type="file" id="file-upload-1" name="image1" class="upload-file">
      </div>
      <div>
        <div class="image-placeholder">
          <?php echo '<img src=' . $products[0]['image2'] . ' alt="' . $products[0]['pname'] . '"' . '> ' ?>
        </div>
        <label>Image 2</label><br />
        <label for="file-upload-2" class="upload-label">Upload</label>
        <input type="file" id="file-upload-2" name="image2" class="upload-file">
      </div>
      <div>
        <div class="image-placeholder">
          <?php echo '<img src=' . $products[0]['image3'] . ' alt="' . $products[0]['pname'] . '"' . '> ' ?>
        </div>
        <label>Image 3</label><br />
        <label for="file-upload-3" class="upload-label">Upload</label>
        <input type="file" id="file-upload-3" name="image3" class="upload-file">
      </div>
    </div>
    <div class="form-group">
      <label>Prodcut Name:</label>
      <input type="text" name="pname" placeholder="Product Name" <?php echo 'value="' . $products[0]['pname'] . '"'; ?>>
    </div>
    <div class="form-group">
      <label>Prodcut Description:</label>
      <textarea rows="4" name="description" placeholder="Product description"><?php echo $products[0]['description']; ?></textarea>
    </div>
    <div class="form-group">
      <label>Unit Price:</label>
      <input type="number" name="unitPrice" placeholder="Unit Price" <?php echo 'value="' . $products[0]['unitPrice'] . '"'; ?>>
    </div>
    <div class="form-group">
      <label>Stock:</label>
      <input type="number" name="stock" placeholder="Stock" <?php echo 'value="' . $products[0]['stock'] . '"'; ?>>
    </div>
    <div class="form-group">
      <label for="category">Category:</label>
      <select name="category" id="category">
        <option value="1" <?php echo ($products[0]['categoryName'] == 'Livestock') ? 'selected' : ''; ?>>Livestock</option>
        <option value="2" <?php echo ($products[0]['categoryName'] == 'Crops') ? 'selected' : ''; ?>>Crops</option>
        <option value="3" <?php echo ($products[0]['categoryName'] == 'Dairy Products') ? 'selected' : ''; ?>>Dairy Products</option>
        <option value="4" <?php echo ($products[0]['categoryName'] == 'Edible Forestry Products') ? 'selected' : ''; ?>>Edible Forestry Products</option>
        <option value="5" <?php echo ($products[0]['categoryName'] == 'Fish Farming & Miscellaneous') ? 'selected' : ''; ?>>Fish Farming & Miscellaneous</option>
        <!-- Add more categories as needed -->
      </select>
    </div>
    <br /><br />
    <div style="display:flex; width: 100%;">
      <div style="flex: 1; display: flex; justify-content: center;">
        <a class="btn btn-secondary" href="./Vendor_Dashboard.php" style="text-decoration:none; color:white;">Cancel</a>
      </div>
      <div style="flex: 1; display: flex; justify-content: center;">
        <button class="btn btn-success" type="submit">Update</button>
      </div>
      <div style="flex: 1; display: flex; justify-content: center;">
        <!-- Add this section just before the closing </form> tag -->
        <button class="btn btn-danger" type="submit" name="delete" value="1">Delete Product</button>
      </div>
    </div>
  </form>
  <?php
  if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve form values
    $productName = $_POST['pname'];
    $description = $_POST['description'];
    $unitPrice = $_POST['unitPrice'];
    $stock = $_POST['stock'];
    $categoryId = $_POST['category'];
    $product_id = $_GET['id'];  // Assuming productID is passed in the URL

    // Old image paths from the database (before the update)
    $old_image1 = $products[0]['image1']; // Path
    $old_image2 = $products[0]['image2'];
    $old_image3 = $products[0]['image3'];

    // Initialize variables for the images (start with the old images)
    $image1 = $old_image1;
    $image2 = $old_image2;
    $image3 = $old_image3;

    if (isset($_POST['delete']) && $_POST['delete'] == 1) {
      $productManager->deleteProduct($product_id, $vendor_id);
      // Close the statement
      $stmt->close();
    }

    // Handle file uploads (images)
    if (isset($_FILES['image1']) && $_FILES['image1']['error'] == 0) {
      // Handle image1 upload
      $image1 = uploadImage($_FILES['image1'], $vendor_id, $product_id, 1);
    }
    if (isset($_FILES['image2']) && $_FILES['image2']['error'] == 0) {
      // Handle image2 upload
      $image2 = uploadImage($_FILES['image2'], $vendor_id, $product_id, 2);
    }
    if (isset($_FILES['image3']) && $_FILES['image3']['error'] == 0) {
      // Handle image3 upload
      $image3 = uploadImage($_FILES['image3'], $vendor_id, $product_id, 3);
    }

    // If any images were uploaded, set status to "Pending"
    $status = ($image1 !== $old_image1 || $image2 !== $old_image2 || $image3 !== $old_image3) ? "Pending" : "Approved";

    $productManager->editProduct($product_id, $productName, $description, $unitPrice, $stock, $categoryId, $image1, $image2, $image3, $status);

    // Close the statement
    $stmt->close();
  }

  // Function to handle file upload and return the file path
  function uploadImage($file, $vendor_id, $product_id, $i)
  {
    $uploadDirectory = "./product_images/";  // Define your uploads directory
    $fileTmpPath = $file['tmp_name'];
    $fileName = $file['name'];
    $fileSize = $file['size'];
    $fileType = $file['type'];
    $file_ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

    // Define the target file path
    $new_file_name = 'v' . $vendor_id . '_product' . $product_id . '_image' . ($i) . '.' . $file_ext;
    $dest_path = $uploadDirectory . $new_file_name;

    // Move the uploaded file to the designated folder
    if (move_uploaded_file($fileTmpPath, $dest_path)) {
      //echo "<script> alert('called Function!'); </script>";
      return $dest_path;  // Return the new file path to be stored in the database

    } else {
      echo "There was an error uploading the image.";
      echo "<script> alert('Wrong Function!'); </script>";
      return "";  // Return an empty string if the file upload failed
    }
  }
  ?>


  <!-- Footer -->
  <footer class="footer">
    <p>&copy;2025 AgriMarket Solutions. This is a fictitious business created for a university course.</p>
  </footer>
</body>

</html>