
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Incident Report</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f4f8fc;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
    }

    .container {
      background: #fff;
      padding: 25px 30px;
      border-radius: 12px;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
      width: 420px;
    }

    .container h2 {
      text-align: center;
      color: #0056b3;
      margin-bottom: 20px;
    }

    .form-group {
      margin-bottom: 18px;
    }

    .form-group label {
      display: block;
      font-weight: bold;
      margin-bottom: 6px;
      color: #333;
    }

    .form-group input,
    .form-group select,
    .form-group textarea {
      width: 100%;
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 14px;
    }

    .form-group textarea {
      resize: none;
      height: 80px;
    }

    .button-group {
      display: flex;
      justify-content: space-between;
    }

    button {
      width: 32%;
      padding: 10px;
      font-size: 15px;
      font-weight: bold;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      transition: 0.3s;
    }

    button[type="submit"] {
      background-color: #007bff;
      color: white;
    }

    button[type="submit"]:hover {
      background-color: #0056b3;
    }

    button[type="reset"] {
      background-color: #dc3545;
      color: white;
    }

    button[type="reset"]:hover {
      background-color: #a71d2a;
    }

    .close-btn {
      background-color: #6c757d;
      color: white;
    }

    .close-btn:hover {
      background-color: #4b5257;
    }

    .location-btn {
      background-color: #28a745;
      color: white;
      width: 100%;
    }

    .location-btn:hover {
      background-color: #218838;
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>Report Incident</h2>
	<form id="incidentForm" action="IncidentPhp.php" method="POST" enctype="multipart/form-data">
     <div class="form-group">
        <label for="category">Incident Category</label> 
        <select id="category" name="category" required>
          <option value="">-- Select Category --</option>
          <option value="suspicious">Suspicious Activities</option>
          <option value="crime">Crimes</option>
          <option value="emergency">Emergencies</option>
        </select>
      </div>

      <div class="form-group">
        <label for="description">Description</label>
        <textarea id="description" name="description" placeholder="Describe the incident..." required></textarea>
      </div>

       <!-- New Incident Place input -->
      <div class="form-group">
       <label for="incidentPlace">Incident Place</label>
       <input type="text" id="incidentPlace" name="incidentPlace" placeholder="Enter the place of incident" required>
       </div>
	  
	  <div class="form-group">
        <label for="location">Location</label>
        <input type="text" id="location" name="location" placeholder="Enter location" required>
        <button type="button" class="location-btn" onclick="getLocation()">Use My Location</button>
      </div>

      <div class="form-group">
        <label for="media">Media (Photo/Video)</label>
        <input type="file" id="media" name="media" accept="image/*,video/*">
      </div>

      <div class="button-group">
        <button type="submit">Submit</button>
        <button type="reset">Reset</button>
        <button type="button" class="close-btn" onclick="window.location.href='Community_Member.php'">Close</button>
      </div>
    </form>
  </div>

  <script>
    function getLocation() {
      if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(showPosition, showError);
      } else {
        alert("Geolocation is not supported by this browser.");
      }
    }

    function showPosition(position) {
      const latitude = position.coords.latitude;
      const longitude = position.coords.longitude;
      const locationInput = document.getElementById('location');
      // Formatting the location as needed
      locationInput.value = `Lat: ${latitude}, Lon: ${longitude}`;
    }

    function showError(error) {
      switch(error.code) {
        case error.PERMISSION_DENIED:
          alert("User denied the request for Geolocation.");
          break;
        case error.POSITION_UNAVAILABLE:
          alert("Location information is unavailable.");
          break;
        case error.TIMEOUT:
          alert("The request to get user location timed out.");
          break;
        case error.UNKNOWN_ERROR:
          alert("An unknown error occurred.");
          break;
      }
    }
  </script>
</body>
</html>