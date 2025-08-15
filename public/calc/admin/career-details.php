<?php
include("docs/config.php");
 if(isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] && $_SESSION['username']){

 }
 else{  header('Location: index.php');
}


$sql = "SELECT * From career";
$stmt = $pdo->prepare($sql);
$stmt->execute();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shipping Details</title>
    <!-- Link to Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-light fixed-top">
    <div class="container-fluid">
      <a class="navbar-brand" href="#">My Website</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item">
            <a class="nav-link" href="int-details.php">International Details</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="career-details.php">Careers</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="docs/logout.php">Logout</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>
  <br>
  <br>
  <br>
  <br>
<div class="container my-5">
    <h2 class="mb-4 mt-4">Career Details</h2>
    <table border="1" class="table">
  <thead>
    <tr>
      <th>id</th>
      <th>Image</th>
      <th>Name</th>
      <th>Action</th>
    </tr>
  </thead>
  <tbody>
  <?php
  $i=1;
            // Assuming $stmt is a PDO statement that has executed a query and fetched data
            while ($detail = $stmt->fetch()) {
            ?>
    <tr>
      <td><?php echo $i;?></td>
      <td><img style="width: 40px;" src="docs/<?php echo $detail["image_path"];?>" ></td>
      <td><?php echo $detail["career_name"];?></td>
      <td><!-- Buttons -->
<div class="d-flex gap-2">

  <!-- Delete Button -->
  <a class="btn btn-danger delete-btn" data-id="<?php echo $detail["id"];?>">
    <i class="bi bi-trash"></i> Delete
  </a>
</div></td>
    </tr>
    <?php
        }
    ?>
  </tbody>
</table>

</div>

<!-- Bootstrap JS (optional for dropdown functionality) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
  // Event listener for the delete button
  $(".delete-btn").click(function() {
    var itemId = $(this).data("id"); // Get the ID of the item to delete

    // Confirm before deletion
    if (confirm("Are you sure you want to delete international details will also be delete related to this ?")) {
      // Make AJAX request to the delete PHP function
      $.ajax({
        url: 'docs/functions.php', // The PHP file that will handle the delete
        type: 'POST', // Sending POST data
        data: { career_int_id: itemId }, // Sending the item ID to delete
        success: function(response) {
          if (response === 'success') {
            alert('Item deleted successfully');
            // Optionally, you can remove the item from the DOM if needed
            location.reload(); // Reload the page to reflect changes
          } else {
            alert('Failed to delete item');
          }
        },
        error: function() {
          alert('There was an error while processing your request.');
        }
      });
    }
  });
});
</script>

</body>
</html>
