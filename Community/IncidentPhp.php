<?php
// ✅ DB connection
require_once "../DbConnection/DataBaseConnection.php";

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $category = $conn->real_escape_string($_POST['category']);
    $description = $conn->real_escape_string($_POST['description']);
    $incidentPlace = $conn->real_escape_string($_POST['incidentPlace']); 

    // Extract latitude and longitude from the location input
    $locationData = $_POST['location']; // Directly get the location input

    // Debugging output
    echo "Location data received: " . $locationData . "<br>";

    if (preg_match('/Lat:\s*(-?[0-9.]+),\s*Lon:\s*(-?[0-9.]+)/', $locationData, $matches)) {
        $latitude = (float)$matches[1];  // First captured group
        $longitude = (float)$matches[2]; // Second captured group

        // Debugging output
        echo "Extracted Latitude: " . $latitude . ", Longitude: " . $longitude . "<br>";
    } else {
        die("Error: Invalid location coordinates. Please enter valid latitude and longitude.");
    }

    // Prepare for the optional media upload
    $media = null;
    if (isset($_FILES['media'])) {
        // Check for upload errors
        if ($_FILES['media']['error'] == UPLOAD_ERR_OK) {
            $media = file_get_contents($_FILES['media']['tmp_name']);
            // Debugging output
            echo "Media uploaded successfully. Size: " . strlen($media) . " bytes.<br>";
        } else {
            echo "Error uploading file. Error code: " . $_FILES['media']['error'] . "<br>";
        }
    } else {
        echo "No media file uploaded.<br>";
    }

    // Debugging before SQL execution
    echo "Preparing to insert: <br>";
    echo "Category: $category <br>";
    echo "Description: $description <br>";
    echo "Incident Place: $incidentPlace <br>";
    echo "Latitude: $latitude, Longitude: $longitude <br>";

    // Prepare the SQL statement
    $sql = "INSERT INTO Incident (Category, Description, Incident_Place, Latitude, Longitude, Media) VALUES (?, ?, ?, ?, ?, ?)";

    // Prepare the statement
    $stmt = $conn->prepare($sql);
    if ($stmt) {
        $stmt->bind_param("sssdsi", $category, $description, $incidentPlace, $latitude, $longitude, $media);

        // Execute the statement
        if ($stmt->execute()) {
            echo "Incident reported successfully!";
        } else {
            echo "Error: " . $stmt->error;
        }

        // Close the statement
        $stmt->close();
    } else {
        echo "Error preparing statement: " . $conn->error;
    }
}

// Closing the connection
$conn->close();
?>
