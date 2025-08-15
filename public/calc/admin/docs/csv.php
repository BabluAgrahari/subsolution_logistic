<?php
include("config.php");

function importCsvToDb($csvFile) {
    global $pdo; // Use the $pdo object defined in config.php for database connection
    
    // Open the CSV file
    if (($handle = fopen($csvFile, 'r')) !== FALSE) {
        // Skip the header row
        $header = fgetcsv($handle);

        // Prepare the SQL query with placeholders for binding values
        $query = "INSERT INTO international_details 
                  (pickup_state, destination_country, destination_state, document, career, 
                   weight_range_from, weight_range_to, each_unit, unit_price)
                  VALUES (:pickup_state, :destination_country, :destination_state, :document, :career, 
                          :weight_range_from, :weight_range_to, :each_unit, :unit_price)";

        // Prepare the statement
        $stmt = $pdo->prepare($query);

        // print_r($stmt);
        // die();
        // Read each row of the CSV and insert into the database
        while (($data = fgetcsv($handle)) !== FALSE) {
            // Assign values to variables (assuming CSV order matches DB fields)
            $pickupState = $data[0];
            $destinationCountry = $data[1];
            $destinationState = $data[2];
            $documents = $data[3];
            $carrier = $data[4];
            $weightRangeFrom = $data[5];
            $weightRangeTo = $data[6];
            $eachUnit = $data[7];
            $unitPrice = $data[8];

            // Execute the prepared statement with bound values
            $stmt->execute([
                ':pickup_state' => $pickupState,
                ':destination_country' => $destinationCountry,
                ':destination_state' => $destinationState,
                ':document' => $documents,
                ':career' => $carrier,
                ':weight_range_from' => $weightRangeFrom,
                ':weight_range_to' => $weightRangeTo,
                ':each_unit' => $eachUnit,
                ':unit_price' => $unitPrice
            ]);
        }

        // Close the CSV file
        fclose($handle);
    } else {
        echo "Error opening file.";
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
 // Check if a file is uploaded
 if (isset($_FILES['csvFile']) && $_FILES['csvFile']['error'] === UPLOAD_ERR_OK) {
        
    // Get the file details
    $csvFile = $_FILES['csvFile']['tmp_name'];  // Temporary file path

    // Validate if the uploaded file is a CSV
    $fileType = pathinfo($_FILES['csvFile']['name'], PATHINFO_EXTENSION);
    if ($fileType !== 'csv') {
        echo "Please upload a valid CSV file.";
        exit;
    }

    // Call the import function to process the file
    importCsvToDb($csvFile);

    // Inform the user of success
    echo "CSV file uploaded and data inserted successfully!";
} else {
    echo "Error uploading file. Please try again.";
}
}
?>
