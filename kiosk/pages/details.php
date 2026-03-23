<?php
$id = $_GET["tripCode"];
$conn = mysqli_connect("localhost", "jamora", "sulpher45", "jamora");
$rows = mysqli_query($conn, "SELECT * FROM TripHistory t, Destinations d WHERE t.tripID = " . $id . " AND d.tripCode = t.tripCode AND t.status = 'Available'");
$row = mysqli_fetch_assoc($rows);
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
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
  <link rel="stylesheet" href="../css/details.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" />
</head>

<body>


  <div class="background-img"> </div>
  <div class="content-main">
    <div class="head-title">
      <button id="go-back" onclick="goBack()"><i class="fas fa-arrow-left"></i></button>
      <h1><b>DETAILS</b></h1>
    </div>
    <div class="content-info">
      <div class="main-details">
        <div class="col">
          <div class="irow">
            <h3><b>Bus Code</b> </h3>
            <div class="irow-detail">
              <h3>
                <?php echo $row['busCode']; ?>
              </h3>
            </div>
          </div>
          <div class="irow">

            <h3><b>Capacity</b></h3>
            <h3>
              <div class="irow-detail">
                <?php echo $row["availableSeats"]; ?> / <?php echo $row["capacity"]; ?>
            </h3>
          </div>
        </div>

        <div class="col">
          <div class="irow">
            <h3><b>Pick-up Point</b></h3>
            <div class="irow-detail">
              <h3>
                <?php echo $row['origin']; ?>
              </h3>
            </div>
          </div>

          <div class="irow">
            <h3><b>Destination<b></h3>
            <div class="irow-detail">
              <h3>
                <?php echo $row["destination"]; ?>
              </h3>
            </div>
          </div>
        </div>
      </div>

      <div class="irow" style="margin-left: 15px;">
        <h3><b>Route</b>
          <h3>
          
              <button class="Stopbutton" id="openModalButton">View Stops</button>
           
      </div>


      <div id="stopsModal" class="modal">
        <div class="modal-content">
          <span class="close-modal">&times;</span>

          <div class="stops-prices-container">
            <div class="stops-column">
              <h2><b>Stops</b></h2>
              <ul id="stops-list"></ul>
            </div>
            <div class="prices-column">
              <h2><b>Prices</b></h2>
              <ul id="prices-list"></ul>
            </div>
          </div>
        </div>
      </div>


      <div class="forms">
        <div class="input-boxes">
          <div class="form-group">
            <label for="purchase-for">
              <h3><b>Purchase for:</b></h3>
            </label>
            <input type="text" id="numPeople" name="numPeople" class="number-input" placeholder="Individual/s">
            <div id="numPad" class="num-pad">
              <div id="liveInput"></div>
              <div class="row">
                <div class="num">1</div>
                <div class="num">2</div>
                <div class="num">3
                </div>
              </div>
              <div class="row">
                <div class="num">4</div>
                <div class="num">5</div>
                <div class="num">6</div>
              </div>
              <div class="row">
                <div class="num">7</div>
                <div class="num">8</div>
                <div class="num">9</div>
              </div>
              <div class="row">
                <div class="num clear"><i class="glyphicon glyphicon-remove"></i></div>
                <div class="num">0</div>
                <div class="num submit">OK</div>
              </div>
            </div>
            <div id="overlay"></div>
          </div>
        </div>

        <div class="form-group">
          <label for="stop-at">
            <h3><b>Stop at:</b></h3>
          </label>
          <input type="text" id="stop-at" class="form-control clickable-column" placeholder="Select a Stop" value="" readonly>
        </div>

        <div id="purchase-group" class="purchase-group" style="display: none;">
          <div class="price">
            <h2><b>Price: <span id="ticket-price"></span></b></h2>
          </div>
          <br>

          <div class="button">
            <a href="qr.php?price=<?php echo $ticketPrice; ?>" id="purchase-ticket-link">Purchase Ticket</a>
          </div>
        </div>


      </div>
    </div>

    <footer>
      <h4 style="margin-top: 40px; text-align:center;">&copy;ShuttlePass</h4>
    </footer>
  </div>


  <div id="locationModal" class="modal">
    <div class="modal-content">
      <span class="close">&times;</span>
      <h3>Select Stop:</h3>
      <div class="clickable-columns">
        <?php
        $fare = explode(";", $row['fare']);
        $loc = explode(";", $row['stops']);
        $i = 0;
        foreach ($fare as $price) :
        ?>
          <div class="clickable-column" data-price="<?php echo $price; ?>"><?php echo $loc[$i]; ?></div>
          <?php $i++; ?>
        <?php endforeach; ?>
      </div>
    </div>
  </div>



</body>




<script>
 const numInput = document.getElementById("numPeople");
const numPad = document.getElementById("numPad");
const overlay = document.getElementById("overlay");
const clickableColumns = document.querySelectorAll('.clickable-column');
const purchaseGroup = document.getElementById("purchase-group");
const priceGroup = document.getElementById("ticket-price");
const purchaseButton = document.getElementById("purchase-ticket-link");
const liveInput = document.getElementById("liveInput");
const stopAtInput = document.getElementById("stop-at");

function updateTicketPrice() {
  const numPeople = parseInt(numInput.value);
  const price = parseFloat(stopAtInput.dataset.price);
  const to = stopAtInput.value;

  if (numPeople && price) {
    purchaseGroup.style.display = "block";
    const ticketPrice = numPeople * price;
    priceGroup.innerText = "Php " + ticketPrice.toFixed(2);

    if (purchaseButton) {
      purchaseButton.href = `qr.php?price=${ticketPrice}&tripID=<?php echo $id; ?>&origin=<?php echo $row['origin']; ?>&stop=${to}&quantity=${numInput.value}`;
      purchaseButton.disabled = false;
    }
  } else {
    purchaseGroup.style.display = "none";
  }
  console.log("updateTicketPrice() called");
  console.log(price,numPeople);
}


//----------------NUMPAD-----------------//
function updateInputField(value) {
  numInput.value = value;
  liveInput.textContent = value;
  updateTicketPrice();
}

function addToInput(value) {
  const currentValue = numInput.value;
  updateInputField(currentValue + value);
}

function clearInput() {
  updateInputField("");
  liveInput.textContent = "";
}

function closeNumPad() {
  numPad.style.display = "none";
  overlay.classList.remove("show");
}

function handleNumPadClick(event) {
  const target = event.target;
  if (target.classList.contains("num")) {
    if (target.textContent === "C") {
      clearInput();
    } else if (target.textContent === "OK") {
      closeNumPad();
    } else {
      addToInput(target.textContent);
    }
  }
}

function handleInputChange() {
  updateTicketPrice();
}

numInput.addEventListener("input", handleInputChange);

numPad.addEventListener("click", handleNumPadClick);

numInput.addEventListener("click", function() {
  numPad.style.display = "block";
  overlay.classList.add("show");
});

const clearButton = document.querySelector(".clear");
clearButton.addEventListener("click", clearInput);

overlay.addEventListener("click", closeNumPad);

//----------------------LOCATION MODAL-------------------//
var locationModal = document.getElementById("locationModal");

clickableColumns.forEach(function(column) {
  column.addEventListener('click', function() {
    var price = parseFloat(this.getAttribute('data-price'));
    var location = this.textContent.trim(); 
    stopAtInput.setAttribute('value', location); // Set the location as the value of the input field
    stopAtInput.setAttribute('data-price', price); // Store the price as a data attribute

    locationModal.style.display = "none";

    // Additional code to perform actions based on the clicked column
    console.log(price, location);
    
    // Update the ticket price based on the selected location
    updateTicketPrice();
  });
});

// Add event listener to open the locationModal when the input field is clicked
stopAtInput.addEventListener("click", function() {
  locationModal.style.display = "block";
});

// Get the close button
var closeBtn = locationModal.querySelector(".close");

// Add event listener to close the locationModal when the close button is clicked
closeBtn.addEventListener("click", function() {
  locationModal.style.display = "none";
});








  
  //-------------------ROUTE----------------------------//

  var openModalButton = document.getElementById("openModalButton");

  // Add click event listener to open modal and populate stops and prices
  openModalButton.addEventListener("click", function() {
    populateStopsAndPrices();
    openModal();
  });

  // Function to populate stops and prices
  function populateStopsAndPrices() {
    // Get the stops and prices data from PHP variables
    var field3name = "<?php echo $row['stops']; ?>";
    var field4name = "<?php echo $row['fare']; ?>";
    var stops = field3name.split(";");
    var prices = field4name.split(";");

    // Get the <ul> elements for stops and prices
    var stopsList = document.getElementById("stops-list");
    var pricesList = document.getElementById("prices-list");

    // Clear the previous list items
    stopsList.innerHTML = "";
    pricesList.innerHTML = "";

    // Populate the stops and prices lists
    for (var i = 0; i < stops.length; i++) {
      var stopItem = document.createElement("li");
      stopItem.textContent = "Stop " + (i + 1) + ": " + stops[i];
      stopsList.appendChild(stopItem);

      var priceItem = document.createElement("li");
      priceItem.textContent = "\u20B1 " + prices[i];
      pricesList.appendChild(priceItem);
    }
  }

  // Function to open the modal
  function openModal() {
    var stopsModal = document.getElementById("stopsModal");
    stopsModal.style.display = "block";
  }

  // Function to close the modal
  function closeModal() {
    var stopsModal = document.getElementById("stopsModal");
    stopsModal.style.display = "none";
  }

  // Get the close modal button
  var closeModalButton = document.getElementsByClassName("close-modal")[0];

  // Attach click event listener to close modal button
  closeModalButton.addEventListener("click", function() {
    closeModal();
  });

  // Attach click event listener to close modal when clicking outside the modal content
  window.addEventListener("click", function(event) {
    var stopsModal = document.getElementById("stopsModal");
    if (event.target == stopsModal) {
      closeModal();
    }
  });
</script>


<script src="../js/page.js"></script>

</html>


