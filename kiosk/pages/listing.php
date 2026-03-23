<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
    <link href="https://fonts.googleapis.com/css?family=Roboto:400,700" rel="stylesheet">
    <title>ShuttlePass</title>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
    <link href="//netdna.bootstrapcdn.com/font-awesome/4.0.3/css/font-awesome.min.css" rel="stylesheet"type="text/css" />
    <link rel="stylesheet" href="../css/listing.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" />
</head>

<body onload="table();">
    <script>
        function table() {
            const xhttp = new XMLHttpRequest();
            xhttp.onload = function () {
                document.getElementById("table").innerHTML = this.responseText;
            }
            xhttp.open("GET", "getListing.php");
            xhttp.send();
        }
    </script>
    <div class="background-img"> </div>
    <div class="content-main">
        <div class="head-title">
            <button id="go-back" onclick="goBack()"><i class="fas fa-arrow-left"></i></button>
            <h1><b>LISTING</b></h1>
        </div>
        <div class="overflow-no">
        <table class="content-table ">
            <thead>
                <tr>
                    <th>Capacity</th>
                    <th>Bus Code</th>
                    <th>Departure Time</th>
                    <th>Destination</th>
                    <th>Route</th>
                </tr>
            </thead>

            <tbody id="table">

            </tbody>
        </table>
        </div>
      
            <h5 style="margin-top: 30px;">&copy;ShuttlePass</h5>
        
    </div>

    <script>
        setInterval(function () {
            table();
        }, 1000);
        function toDetails(url) {
            window.location.href = url;
        }
    </script>
    <script src="../js/page.js"></script>
</body>

</html>