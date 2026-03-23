<?php
session_start();
if (!array_key_exists('loggedIN', $_SESSION) && empty($_SESSION['loggedIN'])) {
    header('Location: ../');
    die();
}

$conn = mysqli_connect("localhost", "jamora", "sulpher45", "jamora");
$sql = mysqli_query($conn, "SELECT origin, destination, via, stops, fare FROM Destinations;");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/css/bootstrap.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@500&display=swap" rel="stylesheet">
    <title>ShuttlePass</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
    <link rel="stylesheet" href="index.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" />

</head>

<body>
    <script>
        function table() {
            const xhttp = new XMLHttpRequest();
            xhttp.onload = function() {
                document.getElementById("table").innerHTML = this.responseText;
            }
            xhttp.open("GET", "getDestinationList.php");
            xhttp.send();
        }

        function deleteDestination(desID) {
            //console.log(desID);
            var url = "deleteDestination.php";
            var urlData = url + "?desID=" + desID;
            xhttp.open("POST", urlData, true);
            xhttp.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
            xhttp.send();
            xhttp.onreadystatechange = function() {
                if (this.readyState == 4 && this.status == 200) {
                    var res = this.responseText;
                    console.log(res);
                    if (res == 200) {
                        window.location.reload();
                    } else {
                        console.log(res);
                    }
                }
            };
        }

        function editDestination(desID, origin, destination, via, stops, fare) {
            var editAccModal = document.getElementById("editAccModal");
            editAccModal.style.display = "block";

            // Populate input values with new data
	    document.getElementById("editDesID").value = desID;
            document.getElementById("editOrigin").value = origin;
            document.getElementById("editDestination").value = destination;
            document.getElementById("editVia").value = via;
            document.getElementById("editRoute").value = stops;
            document.getElementById("editFare").value = fare;

            var separatedStops = stops.split(";");
            var separatedFares = fare.split(";");

            for (var i = 0; i < separatedStops.length && separatedStops[i] !== ""; i++) {
                var stop1 = separatedStops[i];
                var fare1 = separatedFares[i];

                // Update the element IDs to have an incremented number
                var stopInputId = "editStop" + (i + 1);
                var fareInputId = "editFare" + (i + 1);

                document.getElementById(stopInputId).value = stop1;
                document.getElementById(fareInputId).value = fare1;

                addEditStop(); // Call the addEditStop function
            }
        }
    </script>

    <div id="createAccModal" class="modal create-modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <div class="modal-columns">
                <div class="modal-column">
                    <h3>Information</h3>
                    <form id="routeForm" onsubmit="createRoute(event)">
                        <div class="form-group">
                            <label for="origin">Origin:</label>
                            <input type="text" id="origin" name="origin" class="full-width">
                        </div>
                        <div class="form-group">
                            <label for="destination">Destination:</label>
                            <input type="text" id="destination" name="destination" class="full-width">
                        </div>
                        <div class="form-group">
                            <label for="via">Route Via:</label>
                            <input type="text" id="via" name="via" class="full-width">
                        </div>
                        <div class="form-group">
                            <label for="route">Stops:</label>
                            <input type="text" id="route" name="route" readonly class="full-width" disabled>
                        </div>
                        <div class="form-group">
                            <label for="fare">Fare:</label>
                            <input type="text" id="fare" name="fare" readonly class="full-width" disabled>
                        </div>
                        <div class="centered-button">
                            <input type="submit" value="Submit">
                        </div>
                    </form>
                </div>
                <div class="modal-column">
                    <h3>Route</h3>
                    <div id="stops-container">
                          <div class="stop-row">
                                <label for="stop1">Stop:</label>
                                <input type="text" id="stop1" name="stop1" class="short-input  horizontal-scrollable">
                           
                                <label for="fare1">Fare:</label>
                                <input type="text" id="fare1" name="fare1" class="short-input  horizontal-scrollable">
                           
                            <button class="remove-stop" style="display: none;"><i class="fas fa-times"></i></button>
                        </div></div>
                    <div class="centered-button">
                        <button type="button" id="addStopBtn">Add Stop</button>
                    </div>
                </div>
            </div>
        </div>
    </div>



    <!-------Edit Modal------>
    <div id="editAccModal" class="modal edit-modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <div class="modal-columns">
                <div class="modal-column">
                    <h3>Information</h3>
                    <form id="editForm">
			<div class="form-group">
				<input type="hidden" id="editDesID" name="editDesID" disabled>
			</div>
                        <div class="form-group">
                            <label for="editOrigin">Origin:</label>
                            <input type="text" id="editOrigin" name="editOrigin" class="full-width">
                        </div>
                        <div class="form-group">
                            <label for="editDestination">Destination:</label>
                            <input type="text" id="editDestination" name="editDestination" class="full-width">
                        </div>
                        <div class="form-group">
                            <label for="via">Route Via:</label>
                            <input type="text" id="editVia" name="editVia" class="full-width">
                        </div>
                        <div class="form-group">
                            <label for="editRoute">Stops:</label>
                            <input type="text" id="editRoute" name="editRoute" readonly class="full-width horizontal-scrollable " disabled>
                        </div>
                        <div class="form-group">
                            <label for="editFare">Fare:</label>
                            <input type="text" id="editFare" name="editFare" readonly class="full-width horizontal-scrollable" disabled>
                        </div>
                        <div class="centered-button">
                            <input type="submit" value="Save Changes">
                        </div>
                    </form>
                </div>
                <div class="modal-column">
                    <h3>Route</h3>
                    <div id="editStopsContainer">
                          <div class="stop-row">
                            
                                <label for="editStop1">Stop: </label>
                                <input type="text" id="editStop1" name="editStop1" class="short-input full-width">
                            
                            
                                <label for="editFare1">Fare: </label>
                                <input type="text" id="editFare1" name="editFare1" class="short-input full-width">
                            
                            <button class="remove-stop" style="display: none;"><i class="fas fa-times"></i></button>
                        </div>                    </div>
                    <div class="centered-button">
                        <button type="button" id="EditaddStopBtn">Add Stop</button>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <div class="background-img"> </div>
    <div class="greetings">
        <?php include "../navbar.php" ?>

        <div class="content-main">
            <div class="card card-outline rounded-0 card-navy">
                <div class="card-header">
                    <h3 class="card-title">Destination List</h3>
                    <button id="CreateAccModal">Create</button>
                </div>

                <table class="table table-striped table-bordered" id="list">
                    <thead>
                        <tr>
                            <th>Origin</th>
                            <th>Destination</th>
                            <th>Route</th>
                            <th>Stops</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody id="table">
                        <?php include "getDestinationList.php" ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!------------View STops Modal-------------------->
        <div id="stopsModal" class="modal">
            <div class="modal-content">
                <span class="close-modal">&times;</span>
                <div class="stops-prices-container">
                    <div class="stops-column">
                        <h3>Stops</h3>
                        <ul id="stops-list"></ul>
                    </div>
                    <div class="prices-column">
                        <h3>Prices</h3>
                        <ul id="prices-list"></ul>
                    </div>
                </div>
            </div>
        </div>

</body>
<script>
    var xhttp = new XMLHttpRequest();
    var editForm = document.getElementById("editForm");


    const editRoute = (e)=> { 
	e.preventDefault();;
	var editFare = document.getElementById("editFare").value;
        var editRoute = document.getElementById("editRoute").value;
   	var desID = document.getElementById("editDesID").value;
        var data = $('#editForm').serialize();
        var url = "editRoute.php";
	data = decodeURIComponent(data + "&editFare=" + editFare + "&editRoute=" + editRoute + "&desID=" + desID);
        var urlData = url + "?" + data;
        xhttp.open("POST", urlData, true);
        xhttp.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
        xhttp.send();
        xhttp.onreadystatechange = () => {
           if (xhttp.readyState === XMLHttpRequest.DONE && xhttp.status === 200) {
			window.location.reload();
                }
            };
	}


    editForm.addEventListener('submit', editRoute);

    function createRoute(e) {
        //e.preventDefault();
	console.log("help");
        var fare = document.getElementById("fare").value;
        var route = document.getElementById("route").value;
        var data = $('#routeForm').serialize();
        var url = "createRoute.php?";
        data = decodeURIComponent(data + "&fare=" + fare + "&route=" + route);
        var urlData = url + data;
        xhttp.open("POST", urlData, true);
        xhttp.send();
        xhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
                var res = this.responseText;
                alert(res);
            }
        };
    }

  
</script>
<script src="modals.js"></script>