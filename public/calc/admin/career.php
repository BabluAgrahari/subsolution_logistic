<?php
include("docs/config.php");
 if(isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] && $_SESSION['username']){

 }
 else{  header('Location: index.php');
}

$pickupState = '';
$destinationCountry = '';
$destinationState = '';
$documents = '';
$carrier = '';
$fromWeightRange = '';
$toWeightRange = '';
$eachUnit = '';
$unitPrice = '';

if(isset($_GET["id"]) && $_GET["id"] > 0){
  $sql = "SELECT * From international_details";
  $stmt = $pdo->prepare($sql);
  $stmt->execute();
  $detail = $stmt->fetch();

// Set default values if no result is found, or use the fetched values
$pickupState = $detail['pickup_state'] ?? '';
$destinationCountry = $detail['destination_country'] ?? '';
$destinationState = $detail['destination_state'] ?? '';
$documents = $detail['document'] ?? '';
$carrier = $detail['career'] ?? '';
$fromWeightRange = $detail['weight_range_from'] ?? '';
$toWeightRange = $detail['weight_range_to'] ?? '';
$eachUnit = $detail['each_unit'] ?? '';
$unitPrice = $detail['unit_price'] ?? '';
}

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
  <title>International</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body style="margin: 80px;">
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
<div class="container mt-3 shadow-sm" style="padding: 30px;">
  <ul class="nav nav-tabs mb-4" role="tablist" style="border-bottom: 0px;">
  <li class="nav-item mx-4 d-flex justify-content-between align-items-center" style="width: 100%;">
    <div class="active" data-bs-toggle="tab" href="#menu1">
        <h2 for="inlineRadio2">International</h2>
    </div>
    <div class="d-flex ms-auto">
        <!-- Download CSV Button -->
        <a href="file.csv" download class="btn btn-primary me-2" id="downloadCsvBtn">
            Download CSV
        </a>
        <!-- Upload CSV Button -->
        <button class="btn btn-secondary" id="uploadCsvBtn" data-bs-toggle="modal" data-bs-target="#uploadCsvModal">
            Upload CSV
        </button>
    </div>
</li>
  </ul>

  <!-- Tab panes -->
  <div class="tab-content">
    <div id="home" class="container tab-pane active">
    <form id="myForm">
  <div class="row g-3">
    <!-- Pickup State -->
    <div class="col-3">
      <label for="pickupState" class="form-label">Pickup State</label>
      <input type="text" class="form-control bg-light"  id="pickupState" name="pickupState" placeholder="Delhi (India)" value="Delhi (India)" readonly>
    </div>
<?php
if(isset($_GET["id"]) && $_GET["id"] > 0){
  ?>
    <input type="hidden" name="international_details_update" value="<?php echo $_GET["id"];?>" />
  <?php
}
else{
?>
<input type="hidden" name="international_details" value="1">
<?php 
}
?>

    <!-- Destination Country -->
    <div class="col-3">
      <label for="destinationCountry" class="form-label">Destination Country</label>
      <select required class="form-select" id="destinationCountry" name="destinationCountry">
        <option value="">Choose Country</option>
        <?php
            // Assuming $stmt is a PDO statement that has executed a query and fetched data
            while ($country = $stmt->fetch()) {
            ?>
                <option <?php echo $destinationCountry==$country['destination_country'] ? "selected" : "" ?> value="<?php echo $country['destination_country']; ?>"><?php echo $country['destination_country']; ?></option>
            <?php
            }
            ?>
      </select>
    </div>

    <!-- Destination State -->
    <div class="col-3">
      <label for="destinationState" class="form-label">Destination State</label>
      <select required class="form-select" id="destinationState" name="destinationState">
        <option value="">Choose State</option>
      </select>
    </div>

    <div class="col-3">
      <label for="documents" class="form-label">Documents</label>
      <select required class="form-select" id="documents" name="documents">
        <option value="">Choose Document</option>
        <option <?php echo $documents=="Documents" ? "selected" : "" ?> value="Documents">Documents</option>
        <option <?php echo $documents=="Non Documents" ? "selected" : "" ?> value="Non Documents">Non Documents</option>
      </select>
    </div>

    <div class="col-3">
      <label for="career" class="form-label">Carrier</label>
      <div class="d-flex">
      <select required class="form-select career_inp" id="career" name="career">
        <option value="">Choose Carrier</option>
        <?php
            // Assuming $stmt is a PDO statement that has executed a query and fetched data
            while ($carr = $stmt1->fetch()) {
            ?>
                <option <?php echo $carrier==$carr['id'] ? "selected" : "" ?>  value="<?php echo $carr['id']; ?>"><?php echo $carr['career_name']; ?></option>
            <?php
            }
            ?>
      </select>
      <button type="button" data-bs-toggle="modal" data-bs-target="#myModal" class="btn btn-primary">+</button>
          </div>
    </div>
    
    <div class="col-3"><label for="eachUnit" class="form-label"> Weight Range From</label>
      <input required type="number" value="<?php echo $fromWeightRange;?>" step="any" class="form-control"  id="fromWeightRange" name="fromWeightRange" placeholder="Weight Range From">
    </div>

    <div class="col-3">
      <label for="eachUnit" class="form-label"> Weight Range To</label>
      <input required type="number" value="<?php echo $toWeightRange;?>" step="any" class="form-control"  id="toWeightRange" name="toWeightRange" placeholder="Weight Range To">
    </div>

    <!-- Each Unit -->
    <div class="col-3">
      <label for="eachUnit" class="form-label">Each Unit</label>
      <input required type="number" value="<?php echo $eachUnit;?>" step="any" class="form-control" id="eachUnit" name="eachUnit" placeholder="Each Unit">
    </div>

    <!-- Unit Price -->
    <div class="col-3">
      <label for="unitPrice" class="form-label">Unit Price</label>
      <input required type="number" value="<?php echo $unitPrice;?>" step="any" class="form-control" id="unitPrice" name="unitPrice" placeholder="Unit Price">
    </div>
  </div>

<!-- Buttons Section -->
<div class="d-flex justify-content-center mt-4">
    <!-- Reset Button -->
    
    <!-- Submit Button -->
    <button type="button" id="submitButton" class="btn btn-primary"><?php
if(isset($_GET["id"]) && $_GET["id"] > 0){
  ?>Update<?php } else{?> Submit <?php } ?></button>
</div>

</form>


    </div>
  </div>
</div>

<script src="assets/js/jquery-3.6.3.min.js"></script>
    <script src="assets/js/slick.min.js"></script>
    <script src="assets/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/custom.js"></script>
<script>
 $(document).ready(function() {
    $('#submitButton').on('click', function(event) {
        event.preventDefault();  // Prevent form submission to allow AJAX

        // Get the form element
        var form = $('#myForm');
        
        // Check if all required fields are filled
        var isValid = true;
        form.find('input[required], select[required]').each(function() {
            if ($(this).val() === '') {
                isValid = false;
                $(this).addClass('border-danger');  // Add an error class for styling
               
            } else {
                $(this).removeClass('border-danger');  // Remove error class if field is valid
            }
        });

        // If validation failed, do not send the form data
        if (!isValid) {
            return;
        }
        // Get the form data
        var form = $('#myForm')[0];  // Get the DOM element (not jQuery object) to pass to FormData
        var formData = new FormData(form);  // Collect form data

        // Send the AJAX request
        $.ajax({
            url: 'docs/functions.php',  // Adjust URL as needed
            type: 'POST',
            data: formData,
            processData: false,  // Don't process the data
            contentType: false,  // Don't set content type, FormData will set it
            success: function(response) {
                alert(response);
                location.reload(true);
                // // Parse and display the response
                // var data = JSON.parse(response);  // Assuming response is JSON
                // console.log(data);
                // alert(data.message);  // Display a message from the response
            },
            error: function(xhr, status, error) {
            }
        });
    });
});

$(document).ready(function() {
  setTimeout(function(){
  $('#destinationCountry').change();
  },1000);

  setTimeout(function(){
  $('#destinationState').val("<?php echo $destinationState;?>").change();
  },1500);
    // Listen for changes in the country select box
    $('#destinationCountry').change(function() {
        var countryId = $(this).val();  // Get selected country ID

        // Clear the state dropdown
        $('#destinationState').html('<option selected>Choose State</option>');

        if (countryId) {  // Check if a valid country is selected
            // Send AJAX request to fetch states
            $.ajax({
                url: 'docs/functions.php',  // Path to your PHP file that will fetch states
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

$(document).ready(function() {
    // Handle form submission using jQuery
    $('#careerForm').on('submit', function(event) {
        event.preventDefault();  // Prevent the default form submission

        // Create a FormData object to capture the form data (including file)
        var formData = new FormData(this);  // 'this' refers to the form element

        // Send the form data via AJAX
        $.ajax({
            url: 'docs/functions.php',  // Replace with the server script that will process the data
            type: 'POST',
            data: formData,
            contentType: false,  // Let the browser handle the content type for FormData
            processData: false,  // Don't process the data (important for file uploads)
            dataType: "json",
            success: function(response) {
                if(response.status){
                  alert('Data submitted successfully!');
                  $(".career_inp").html(response.data);
                  // Optionally, you can reset the form here
                  $('#careerForm')[0].reset();
                  $(".btn-close").click();
                }
                else{
                  alert(response.message);
                }
            },
            error: function(xhr, status, error) {
                // Handle errors
                console.error('Error submitting form:', error);
                alert('There was an error submitting the form. Please try again.');
            }
        });
    });
});

$(document).ready(function () {
    $('#csvUploadForm').on('submit', function (e) {
        e.preventDefault(); // Prevent the form from submitting the default way

        var formData = new FormData(this);

        // Perform AJAX request to upload the file
        $.ajax({
            url: 'docs/csv.php',  // Replace with your actual endpoint
            type: 'POST',
            data: formData,
            contentType: false,  // Do not set content type
            processData: false,  // Do not process data as string
            success: function (data) {
                console.log(data);  // Handle success response
                alert('File uploaded successfully!');
                
                // Optionally, close the modal after successful upload
                $('.btn-close').click();
            },
            error: function (error) {
                console.error(error);
                alert('Error uploading file!');
            }
        });
    });
});

</script>
<div class="modal fade" id="myModal" tabindex="-1" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog custom-modal">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="myModalLabel">Submit Your Career Information</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <!-- Form Start -->
        <form id="careerForm">
          <!-- Career Field -->
          <div class="mb-3">
            <label for="career" class="form-label">Career</label>
            <input type="text" class="form-control" id="career" name="career_name" placeholder="Enter your career" required>
          </div>
            <input type="hidden" name="career_btn" value="1">
          <!-- Image Field -->
          <div class="mb-3">
            <label for="image" class="form-label">Upload Image</label>
            <input class="form-control" type="file" id="image" name="image" accept="image/*" required>
          </div>

          <!-- Submit Button -->
          <button type="submit" class="btn btn-primary">Submit</button>
        </form>
        <!-- Form End -->
      </div>
    </div>
  </div>
</div>


<!-- Modal for Upload CSV -->
<div class="modal fade" id="uploadCsvModal" tabindex="-1" aria-labelledby="uploadCsvModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="uploadCsvModalLabel">Upload CSV File</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="csvUploadForm" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="csvFile" class="form-label">Choose CSV file</label>
                        <input type="file" class="form-control" id="csvFile" name="csvFile" accept=".csv" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Upload</button>
                </form>
            </div>
        </div>
    </div>
</div>

</body>
</html>
