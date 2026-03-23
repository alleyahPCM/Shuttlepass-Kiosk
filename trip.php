<?php
$conn = mysqli_connect("localhost", "jamora", "sulpher45", "jamora");
$rows = mysqli_query($conn, "SELECT tripID FROM TripHistory WHERE accountID = '" . $_GET['accID'] . "' AND status = 'Available' ORDER BY timestamp DESC LIMIT 1");
$row = mysqli_fetch_assoc($rows);
$tripID = $row["tripID"];
if (isset($_GET['accID'])) {

    ?>
    <html>

    <head>
        <!-- Required meta tags -->
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

        <!-- Bootstrap CSS -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/css/bootstrap.min.css"
            integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">

        <script src="jquery-3.6.4.min.js"></script>

        <style>
            .my-custom-scrollbar {
                position: relative;
                height: 400px;
                overflow: auto;
            }

            .table-wrapper-scroll-y {
                display: block;
            }

            .button, .button:focus, .button:active, .button:hover {
                color: #FFFFFF; 
                font-size: 15px; 
                font-weight: 600;
		border: none;
		outline: none;
		box-shadow: none;
            }

            .t-header {
                width: 50%;
                color: #4B4237;
            }

            .t-container {
                border-radius: 10px;
                background-color: #FFFFFF; 
            }

            .label {
                color: #4B4237;
            }

	    .dim {
		color: #736B60;
	    }

	    .cancel-btn {
	    	background-color: #A49694; 
		border: none;
	    }

	    .yes-btn {
	    	background-color: #D5A021; 
		border: none;
	    }
        </style>

    </head>

    <body style="background-color: #EDE7D9;" onload="init()">
        <div class="container" style="padding: 10px;">
            <div class="container">

                <button type="button" class="btn btn-lg btn-block button" style="background-color: #D5A021; margin-top: 30px;"
                    data-toggle="modal" data-target="#departModal">DEPART</button>

                <button type="button" class="btn btn-lg btn-block button" style="background-color: #9B111E; margin-top: 15px;"
                    data-toggle="modal" data-target="#cancelModal">CANCEL TRIP</button>
            </div>
            <div id="cap" class="container label" style="text-align: center; margin-top: 20px;">

            </div>
            <div class="t-container">
                <div class="table-wrapper-scroll-y my-custom-scrollbar">
                    <table class="table table-striped overflow-auto" style="text-align: center; margin-top: 20px;">
                        <thead>
                            <tr>
                                <th class="t-header">Quantity</th>
                                <th class="t-header">Ticket Code</th>
                            </tr>
                        </thead>

                        <tbody id="table" class="overflow-auto dim">

                        </tbody>
                </div>
            </div>

        </div>

        <div class="modal fade" id="departModal" tabindex="-1" role="dialog" aria-labelledby="departModalTitle"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title label" id="departModalTitle">Ready To Depart?</h5>
                    </div>
                    <div class="modal-body dim">
                        Are you sure?
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary cancel-btn" data-dismiss="modal">Cancel</button>
                        <button type="button" class="btn btn-primary yes-btn" onclick='depart("<?php echo $tripID; ?>")'>Depart</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="cancelModal" tabindex="-1" role="dialog" aria-labelledby="cancelModalTitle"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title label" id="cancelModalTitle">Cancel Trip?</h5>
                    </div>
                    <div class="modal-body dim">
                        WARNING: The terminal fee will not be refunded if you cancel the job. Are you sure you want to cancel?
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary cancel-btn" data-dismiss="modal">No</button>
                        <button type="button" class="btn btn-primary yes-btn" onclick='refund("<?php echo $tripID; ?>")'>Yes, I'm sure</button>
                    </div>
                </div>
            </div>
        </div>

    </body>
    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"
        integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN"
        crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js"
        integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q"
        crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js"
        integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl"
        crossorigin="anonymous"></script>

    <script>
        function table() {
            const xhttp = new XMLHttpRequest();
            xhttp.onload = function () {
                document.getElementById("table").innerHTML = this.responseText;
            }
            xhttp.open("GET", "getCustomer.php?accid=<?php echo $_GET['accID']; ?>");
            xhttp.send();
        }

        function capacity() {
            const xhttp = new XMLHttpRequest();
            xhttp.onload = function () {
                document.getElementById("cap").innerHTML = this.responseText;
            }
            xhttp.open("GET", "getCapacity.php?accid=<?php echo $_GET['accID']; ?>");
            xhttp.send();
        }

        function init() {
            table();
            capacity()
        }

        setInterval(function () {
            init();
        }, 1000);

        function depart(id) {
            window.location.href = "depart.php?accID=<?php echo $_GET['accID']; ?>&tripID=<?php echo $tripID; ?>";
        }

        function refund(id) {
            window.location.href = "refund.php?accID=<?php echo $_GET['accID']; ?>&tripID=<?php echo $tripID; ?>";
        }

    </script>

    </html>

    <?php

} else {
    echo 'Error: account ID not found, try logging in';
}

?>