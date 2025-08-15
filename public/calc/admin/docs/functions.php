<?php
include("config.php");

function adminLogin($inputUsername, $inputPassword) {
    global $pdo;
    
    // Prepare SQL query to check if the user exists
    $sql = "SELECT * FROM admin_login WHERE username = :username";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':username', $inputUsername, PDO::PARAM_STR);
    $stmt->execute();
    
    // Fetch the result
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    // Check if the user exists and if the password is correct
    if ($user && password_verify($inputPassword, $user['password'])) {
            // Set session variable to indicate that the admin is logged in
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['username'] = $user['username'];
            
            return true; // Login successful
        
    } else {
        return "Invalid username or password.";
    }
}

// Function to insert data into international_details table
function insertInternationalDetails($data) {
    global $pdo;
    // print_r($data); die();
    // Extract values from the passed $data array
    $pickupState = $data['pickupState'];
    $destinationCountry = $data['destinationCountry'];
    $destinationState = $data['destinationState'];
    $documents = $data['documents'];
    $career = $data['career'];
    $fromWeightRange = $data['fromWeightRange'];
    $toWeightRange = $data['toWeightRange'];
    $eachUnit = $data['eachUnit'];
    $unitPrice = $data['unitPrice'];

        // Prepare SQL query with named placeholders
        $sql = "INSERT INTO international_details 
                (pickup_state, destination_country, destination_state, document, career, 
                weight_range_from, weight_range_to, each_unit, unit_price) 
                VALUES 
                (:pickup_state, :destination_country, :destination_state, :document, :career, 
                 :weight_range_from, :weight_range_to, :each_unit, :unit_price)";

        // Prepare the statement
        $stmt = $pdo->prepare($sql);

        // Bind the parameters to the query
        $stmt->bindParam(':pickup_state', $pickupState);
        $stmt->bindParam(':destination_country', $destinationCountry);
        $stmt->bindParam(':destination_state', $destinationState);
        $stmt->bindParam(':document', $documents);
        $stmt->bindParam(':career', $career);
        $stmt->bindParam(':weight_range_from', $fromWeightRange);
        $stmt->bindParam(':weight_range_to', $toWeightRange);
        $stmt->bindParam(':each_unit', $eachUnit);
        $stmt->bindParam(':unit_price', $unitPrice);

        // Execute the query
        $stmt->execute();
        echo "Data inserted successfully!";
        die();
}
// Function to update data in international_details table
function updateInternationalDetails($data) {
    global $pdo;
    
    // Extract values from the passed $data array
    $id = $data['international_details_update']; // assuming the unique identifier is passed in the data array
    $pickupState = $data['pickupState'];
    $destinationCountry = $data['destinationCountry'];
    $destinationState = $data['destinationState'];
    $documents = $data['documents'];
    $career = $data['career'];
    $fromWeightRange = $data['fromWeightRange'];
    $toWeightRange = $data['toWeightRange'];
    $eachUnit = $data['eachUnit'];
    $unitPrice = $data['unitPrice'];

    try {
        // Prepare SQL query with named placeholders for the update operation
        $sql = "UPDATE international_details 
                SET pickup_state = :pickup_state,
                    destination_country = :destination_country,
                    destination_state = :destination_state,
                    document = :document,
                    career = :career,
                    weight_range_from = :weight_range_from,
                    weight_range_to = :weight_range_to,
                    each_unit = :each_unit,
                    unit_price = :unit_price
                WHERE id = :id"; // Assuming 'id' is the unique identifier

        // Prepare the statement
        $stmt = $pdo->prepare($sql);

        // Bind the parameters to the query
        $stmt->bindParam(':pickup_state', $pickupState);
        $stmt->bindParam(':destination_country', $destinationCountry);
        $stmt->bindParam(':destination_state', $destinationState);
        $stmt->bindParam(':document', $documents);
        $stmt->bindParam(':career', $career);
        $stmt->bindParam(':weight_range_from', $fromWeightRange);
        $stmt->bindParam(':weight_range_to', $toWeightRange);
        $stmt->bindParam(':each_unit', $eachUnit);
        $stmt->bindParam(':unit_price', $unitPrice);
        $stmt->bindParam(':id', $id); // Bind the id to ensure the correct row is updated

        // Execute the query
        $stmt->execute();
        echo "Data updated successfully!";
        
    } catch (Exception $e) {
        echo "Error updating data: " . $e->getMessage();
    }
}

function getStatesByCountry($countryId) {
    global $pdo;

    try {
        // Query to fetch states based on country_id
        $stmt = $pdo->prepare("SELECT DISTINCT destination_state FROM international_details WHERE destination_country = '".$countryId."'");
        $stmt->execute();
// die();
        // Initialize an empty array to hold the options
        $options = "<option value=''>Choose State</option>"; // Default option

        // Fetch the results and construct the <option> tags
        while ($state = $stmt->fetch()) {
            $options .= "<option value='" . $state['destination_state'] . "'>" . htmlspecialchars($state['destination_state']) . "</option>";
        }

        // Return the constructed options
        return $options;
    } catch (Exception $e) {
        // Handle database error
        return "<option>Error fetching states</option>";
    }
}

function career($carr, $file){
    global $pdo;

     $career = $carr;
     $_FILES['image'] =  $file;
        // Check if the image is uploaded
        if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
            $image = $_FILES['image'];

            // Validate image file type (e.g., only allow JPG, PNG, GIF)
            $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
            if (!in_array($image['type'], $allowedTypes)) {
                return json_encode(['status' => false, 'message' => 'Invalid image type. Only JPG, PNG, and GIF are allowed.']);
            }

            // Check if the image file size is within the limit (e.g., 2MB)
            $maxFileSize = 10 * 1024 * 1024;  // 2MB
            if ($image['size'] > $maxFileSize) {
                return json_encode(['status' => false, 'message' => 'Image file is too large. Maximum size is 2MB.']);
            }

            // Move the uploaded image to the desired directory
            $uploadDir = 'uploads/';  // Directory where the image will be stored
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);  // Create the directory if it doesn't exist
            }
            $uploadFile = $uploadDir . basename($image['name']);
            if (move_uploaded_file($image['tmp_name'], $uploadFile)) {
                // Insert career data and image path into the database
                $stmt = $pdo->prepare("INSERT INTO career (career_name, image_path) VALUES (:career_name, :image_path)");
                $stmt->bindParam(':career_name', $career);
                $stmt->bindParam(':image_path', $uploadFile);

                if ($stmt->execute()) {
                    $sql = "SELECT * FROM career";
                    $stmt = $pdo->prepare($sql);
                    $stmt->execute();
                     // Initialize an empty array to hold the options
                    $options = "<option value=''>Choose Career</option>"; // Default option

                    // Fetch the results and construct the <option> tags
                    while ($career = $stmt->fetch()) {
                        $options .= "<option value='" . $career['id'] . "'>" . htmlspecialchars($career['career_name']) . "</option>";
                    }

                    // Return the constructed options
                    echo json_encode(["status"=>true,"data"=>$options]);
                    die();
                } else {
                    echo json_encode(['status' => false, 'message' => 'Failed to insert data into the database.']);
                }
            } else {
                echo json_encode(['status' => false, 'message' => 'Failed to upload the image.']);
            }
        } else {
               // Insert career data and image path into the database
               $stmt = $pdo->prepare("INSERT INTO career (career_name) VALUES (:career_name)");
               $stmt->bindParam(':career_name', $career);
               $stmt->execute();
            echo json_encode(['status' => true, 'message' => 'Career added succesfully']);
        }
}

// Function to fetch data from the international_details table
function processFormData($actualWeight, $cr, $st) {
    global $pdo; // Use the PDO object from the config.php
    $wgt=ceil($actualWeight);
    $query = "SELECT * 
    FROM international_details 
    WHERE destination_country = '".$cr."' 
      AND destination_state = '".$st."'
      AND  weight_range_from < $wgt AND  weight_range_to > $wgt ";

    try {
        // Prepare the SQL statement
        
        $stmt = $pdo->prepare($query);
        $data="";
        // Execute the query
        $stmt->execute();
        while($fetch=$stmt->fetch()){
            $sql3 = "SELECT * From career WHERE career_name='".$fetch["career"]."' OR id='".$fetch["career"]."'";
            $stmt3 = $pdo->prepare($sql3);
            $stmt3->execute();
            $fetchs = $stmt3->fetch();
            $img = $fetchs["image_path"] ? 'admin/docs/'.$fetchs["image_path"] : "https://via.placeholder.com/80";
            if(is_numeric($fetch['each_unit']) && $fetch['each_unit'] > 0){
                $price = ($actualWeight/$fetch['each_unit'])*(float)$fetch['unit_price'];
            
                $data.=' <div class="card shadow-sm w-100 w-sm-75 w-md-50 w-lg-40 mt-4 mb-4">

                <div class="p-2 d-flex align-items-center">
                
                <img src="'.$img.'" alt="Image" class=" me-3" style="width: 40px; height: 40px; object-fit: cover;">
                <div class="d-flex justify-content-between w-100">
                    <div class="fw-bold">'.$fetchs["career_name"].'</div>
                    <div class="text-muted">Total Weight: '.$wgt.'</div>
                    <div class="text-success fw-bold">Total Charges: '.$price.'</div>
                    </div>  
                    </div>
                    </div>
                ';
            }
        }
        if($data==""){
            return ["status"=>false,"message"=>"No data found"];
        }
        else{
            return ["status"=>true,"data"=>$data];
        }
      
    } catch (PDOException $e) {
        // In case of an error, return false and the error message
        return [
            'success' => false,
            'message' => 'Error fetching data: ' . $e->getMessage()
        ];
    }
}

function deleteIntRecord($id) {
    global $pdo; // Assuming you're using $conn as your database connection

    // Sanitize the input to prevent SQL injection (convert to integer)
    $id = intval($id);

    // SQL Query to delete the record based on the ID
    $sql = "DELETE FROM international_details WHERE id = :id";
    
    // Prepare the statement to avoid SQL injection
    if ($stmt = $pdo->prepare($sql)) {
        // Bind the ID parameter
        $stmt->bindParam(":id", $id);
        
        // Execute the statement
        if ($stmt->execute()) {
            return true;
        } else {
            // Error executing query
            $stmt->close();
            return false;
        }
    } else {
        // Error preparing statement
        return false;
    }
}


function deleteCareerRecord($id) {
    global $pdo; // Assuming you're using $conn as your database connection

    // Sanitize the input to prevent SQL injection (convert to integer)
    $id = intval($id);

    // SQL Query to delete the record based on the ID
    $sql = "DELETE FROM career WHERE id = :id";
    
    // Prepare the statement to avoid SQL injection
    if ($stmt = $pdo->prepare($sql)) {
        // Bind the ID parameter
        $stmt->bindParam(":id", $id);
        
        // Execute the statement
        if ($stmt->execute()) {
            
            $sql1 = "DELETE FROM international_details WHERE career = :id";
            $stmt1 = $pdo->prepare($sql);
            $stmt1->bindParam(":id", $id);
            $stmt1->execute();
            return true;
        } else {
            // Error executing query
            $stmt->close();
            return false;
        }
    } else {
        // Error preparing statement
        return false;
    }
}


// Example usage: Assuming you're processing data from a form
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST["international_details"])) {

    // Call the function to insert data
    insertInternationalDetails($_POST);
}

// Example usage: Assuming you're processing data from a form
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST["international_details_update"])) {

    // Call the function to insert data
    updateInternationalDetails($_POST);
}

// Example usage of the login function
if ($_SERVER['REQUEST_METHOD'] === 'POST' && @$_POST["admin"]) {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    // die("test");
    // Call the login function and check the result
    $loginResult = adminLogin($username, $password);

    if ($loginResult === true) {
        ?>
        <script>window.location.href="career.php"</script>
        <?php
        exit;
    } else {
        echo "<div class='alert alert-danger'>$loginResult</div>";
    }
}

// Example usage of the login function
if ($_SERVER['REQUEST_METHOD'] === 'GET' && @$_GET["countryId"]) {
    // Fetch states based on the selected country
    $countryId = $_GET['countryId'];
    
    // Call the function to get states
    $statesOptions = getStatesByCountry($countryId);
    
    // Return the options to the AJAX call
    echo $statesOptions;

}
// Example usage of the login function
if ($_SERVER['REQUEST_METHOD'] === 'POST' && @$_POST["career_btn"]) {;
    
    // Call the function to get states
    $statesOptions = career($_POST['career_name'],$_FILES['image']);
    
    // Return the options to the AJAX call
    echo $statesOptions;

}
// Example usage of the login function
if ($_SERVER['REQUEST_METHOD'] === 'POST' && @$_POST["front_data"]) {
    // Call the function to process form data
    $result = processFormData($_POST["actualWeight"],$_POST["destinationCountry"],$_POST["destinationState"]);

    // Return the result as JSON
    echo json_encode($result);
    die();
}

if (isset($_POST['delete_int_id']) && $_POST['delete_int_id'] > 0) {
    $id = $_POST['delete_int_id'];

    if (deleteIntRecord($id)) {
        echo "success";  // Return success message for AJAX
    } else {
        echo "error";    // Return error message for AJAX
    }
} else {
    echo "error";  // No ID provided
}


if (isset($_POST['career_int_id'])) {
    $id = $_POST['career_int_id'];

    if (deleteCareerRecord($id)) {
        echo "success";  // Return success message for AJAX
    } else {
        echo "error";    // Return error message for AJAX
    }
} else {
    echo "error";  // No ID provided
}
?>