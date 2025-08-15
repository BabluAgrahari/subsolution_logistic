<?php
include("admin/docs/config.php");

$sql = "SELECT DISTINCT destination_country FROM international_details";
$stmt = $pdo->prepare($sql);
$stmt->execute();


$sql = "SELECT * FROM career";
$stmt1 = $pdo->prepare($sql);
$stmt1->execute();

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <title>Bootstrap Example</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>
<!-- Topbar (Navigation Bar) -->
<nav class="navbar navbar-expand-lg navbar-light bg-light fixed-top">
    <div class="container-fluid">
      <a class="navbar-brand" href="#">My Website</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <!-- <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item">
            <a class="nav-link active" aria-current="page" href="#">Home</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#">Features</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#">Pricing</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#">Contact</a>
          </li>
        </ul>
      </div> -->
    </div>
  </nav>
<div class="container mt-8 shadow-sm p-sm-8 p-md-8 p-lg-8">
  <ul class="nav nav-tabs mb-4 mt-4" role="tablist" style="border-bottom: 0px;">
    <li class="nav-item mx-4">
        <div class="active " data-bs-toggle="tab" href="#menu1">
            <h2 >International</h2>
        </div>
    </li>
  </ul>

  <!-- Tab panes -->
  <div class="tab-content">
    <div id="home" class="container tab-pane active">
    <form id="shippingForm">
            <div class="row g-3">
                <!-- Pickup State -->
                <div class="col-12 col-lg-3">
                    <label for="pickupState" class="form-label">Pickup State</label>
                    <input type="text" class="form-control" readonly id="pickupState" value="Delhi (India)" placeholder="Delhi (India)">
                </div>

                <input type="hidden" class="form-control" value="1" name="front_data">
                <!-- Destination Country -->
                <div class="col-12 col-lg-3">
                    <label for="destinationCountry" class="form-label">Destination Country</label>
                    <select class="form-select" name="destinationCountry" id="destinationCountry">
                        <option selected>Choose Country</option>
                        <?php
            // Assuming $stmt is a PDO statement that has executed a query and fetched data
            while ($country = $stmt->fetch()) {
            ?>
                <option value="<?php echo $country['destination_country']; ?>"><?php echo $country['destination_country']; ?></option>
            <?php
            }
            ?>
                    </select>
                </div>

                <!-- Destination State -->
                <div class="col-12 col-lg-3">
                    <label for="destinationState" class="form-label">Destination State</label>
                    <select class="form-select" name="destinationState"  id="destinationState">
                        <option selected>Choose State</option>
                    </select>
                </div>

                <!-- Actual Weight -->
                <div class="col-12 col-lg-3">
                    <label for="actualWeight" class="form-label">Actual Weight (kg)</label>
                    <input type="number" step="any" class="form-control" name="actualWeight" id="actualWeight" placeholder="Actual Weight">
                </div>
            </div>

            <!-- Buttons Section -->
            <div class="d-flex justify-content-between mt-4">
                <!-- Submit Button -->
                <button type="submit" class="btn btn-primary">Submit</button>
            </div>
        </form><div id="data" class="text-center"></div>
    </div>
  </div>
</div>

<script src="admin/assets/js/jquery-3.6.3.min.js"></script>
    <script src="admin/assets/js/slick.min.js"></script>
    <script src="admin/assets/js/bootstrap.bundle.min.js"></script>
    <script src="admin/assets/js/custom.js"></script>
<script>
        $(document).ready(function () {
            // Handle form submission via AJAX using FormData
            $('#shippingForm').on('submit', function (e) {
                e.preventDefault(); // Prevent default form submission

                // Create a new FormData object from the form
                var formData = new FormData($('#shippingForm')[0]);

                // Optional: You can append additional data to FormData if needed
                // formData.append('key', 'value'); // Example if you need to add custom data

                // Send AJAX request
                $.ajax({
                    url: 'admin/docs/functions.php', // Replace with your server endpoint
                    type: 'POST',
                    data: formData,
                    processData: false,  // Don't process the data (important for FormData)
                    contentType: false,  // Don't set content type (important for FormData)
                    dataType: 'json',    // Expected response type
                    success: function (response) {
                        console.log(response); // Log the response from the server
                        if (response.status) {
                            $("#data").html(response.data);
                        } else {
                          $("#data").html(response.message);
                        }
                    },
                    error: function (jqXHR, textStatus, errorThrown) {
                        console.error('AJAX Error: ' + textStatus + ' ' + errorThrown);
                        alert('There was an error submitting the form.');
                    }
                });
            });
        });

        $(document).ready(function() {
    // Listen for changes in the country select box
    $('#destinationCountry').change(function() {
        var countryId = $(this).val();  // Get selected country ID

        // Clear the state dropdown
        $('#destinationState').html('<option selected>Choose State</option>');

        if (countryId) {  // Check if a valid country is selected
            // Send AJAX request to fetch states
            $.ajax({
                url: 'admin/docs/functions.php',  // Path to your PHP file that will fetch states
                method: 'GET',
                data: { countryId: countryId },
                success: function(response) {
                    // Append returned states to the destinationState select box
                    $('#destinationState').html(response);
                },
                error: function() {
                    alert('Error fetching states.');
                }
            });
        }
    });
});
    </script>
</body>
</html>
