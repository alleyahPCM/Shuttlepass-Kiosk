//-----------Create Modal--------------------//

var createAccModal = document.getElementById("createAccModal");
var editAccModal = document.getElementById("editAccModal");
var openCreateAccModalBtn = document.getElementById("CreateAccModal");
var closeModalBtn = document.querySelector("#createAccModal .close"); // Update this line
var addStopBtn = document.getElementById("addStopBtn");
var stopsContainer = document.getElementById("stops-container");
var routeInput = document.getElementById("route");

openCreateAccModalBtn.addEventListener("click", function () {
  createAccModal.style.display = "block";
});

closeModalBtn.addEventListener("click", function () {
  createAccModal.style.display = "none";
});

window.addEventListener("click", function(event) {
  if (event.target === createAccModal) {
    createAccModal.style.display = "none";
  } else if (event.target === editAccModal) {
    editAccModal.style.display = "none";
  }
});

var stopCounter = 1;

addStopBtn.addEventListener("click", function () {
  addStop();
});

function addStop() {
  var stopRow = document.createElement("div");
  stopRow.classList.add("stop-row");

  var stopLabel = document.createElement("label");
  stopLabel.setAttribute("for", "stop" + stopCounter);
  stopLabel.textContent = "Stop:";
  stopRow.appendChild(stopLabel);

  var stopInput = document.createElement("input");
  stopInput.setAttribute("type", "text");
  stopInput.setAttribute("id", "stop" + stopCounter);
  stopInput.setAttribute("name", "stop" + stopCounter);
  stopInput.classList.add("short-input");
  stopInput.addEventListener("input", function () {
    validateStopInput(stopInput);
    updateRoutes();
  });
  stopRow.appendChild(stopInput);

  var fareLabel = document.createElement("label");
  fareLabel.setAttribute("for", "fare" + stopCounter);
  fareLabel.textContent = "Fare:";
  stopRow.appendChild(fareLabel);

  var fareInput = document.createElement("input");
  fareInput.setAttribute("type", "text");
  fareInput.setAttribute("id", "fare" + stopCounter);
  fareInput.setAttribute("name", "fare" + stopCounter);
  fareInput.classList.add("short-input");
  fareInput.addEventListener("input", function () {
    validateFareInput(fareInput);
    updateRoutes();
  });
  stopRow.appendChild(fareInput);

  var removeBtn = document.createElement("button");
  removeBtn.classList.add("remove-stop");
  removeBtn.innerHTML = '<i class="fas fa-times"></i>';
  removeBtn.addEventListener("click", function () {
    stopsContainer.removeChild(stopRow);
    if (stopCounter > 1) {
      stopCounter--;
    }
    if (stopCounter === 1) {
      removeBtn.style.display = "none";
    }
    updateRoutes();
  });
  stopRow.appendChild(removeBtn);

  stopsContainer.appendChild(stopRow);

  stopCounter++;
  removeBtn.style.display = "inline-block";

  updateRoutes();
}

// Validate stop input to allow only letters
function validateStopInput(stopInput) {
  var inputValue = stopInput.value;
  var sanitizedValue = inputValue.replace(/[^a-zA-Z\s]/g, "");

  if (inputValue !== sanitizedValue) {
    window.alert("Invalid input! Only letters are allowed.");
    stopInput.value = sanitizedValue;
  }
}

// Validate fare input to allow only numbers
function validateFareInput(fareInput) {
  var inputValue = fareInput.value;
  var sanitizedValue = inputValue.replace(/[^0-9]/g, "");

  if (inputValue !== sanitizedValue) {
    window.alert("Invalid input! Only numbers are allowed.");
    fareInput.value = sanitizedValue;
  }
}

function updateRoutes() {
  var stops = Array.from(
    document.querySelectorAll(".stop-row input[name^='stop']")
  )
    .map((input) => input.value)
    .filter(Boolean);
  var fares = Array.from(
    document.querySelectorAll(".stop-row input[name^='fare']")
  )
    .map((input) => input.value)
    .filter(Boolean);

  var fareInput = document.getElementById("fare"); // Add this line to define fareInput variable

  routeInput.value = stops.join(";");
  fareInput.value = fares.join(";");
}

// Get the stops input field
var stopInput1 = document.getElementById("stop1");
var fareInput1 = document.getElementById("fare1");

// Add event listener to stop input fields for input event
stopInput1.addEventListener("input", function () {
  validateStopInput(stopInput1);
  updateRoutes();
});

fareInput1.addEventListener("input", function () {
  validateFareInput(fareInput1);
  updateRoutes();
});

// Get the "Stops" and "Fare" input fields
var stopsInput = document.getElementById("route");
var fareInput = document.getElementById("fare");

// Add event listeners to the input fields
stopsInput.addEventListener("click", function() {
  promptToAddRoutes();
});

fareInput.addEventListener("click", function() {
  promptToAddRoutes();
});

// Function to prompt the user to add information in the "Routes" column
function promptToAddRoutes() {
  window.alert("Please add information in the Routes column.");
}


function closeModal() {
  createAccModal.style.display = "none";
}


function showAlert(message) {
  alert(message);
}






//-----------------Edit Modal-------------------//

  var editAccModal = document.getElementById("editAccModal");
  var closeEditModalBtn = document.querySelector("#editAccModal .close");
  var editAddStopBtn = document.getElementById("EditaddStopBtn");
  var editStopsContainer = document.getElementById("editStopsContainer");
  var editRouteInput = document.getElementById("editRoute");
  var editFareInput = document.getElementById("editFare");

  // Open Edit Modal when Edit button is clicked
  var editButtons = document.getElementsByClassName("edit-btn");
  for (var i = 0; i < editButtons.length; i++) {
    editButtons[i].onclick = function () {
      editAccModal.style.display = "block";
    };
  }

  closeEditModalBtn.onclick = function () {
    editAccModal.style.display = "none";
    clearEditModal();
  };
  
  window.onclick = function (event) {
    if (event.target == editAccModal) {
      editAccModal.style.display = "none";
      clearEditModal();
    }
  };
  
  function clearEditModal() {
    // Clear input values
    document.getElementById("editOrigin").value = "";
    document.getElementById("editDestination").value = "";
    document.getElementById("editVia").value = "";
    document.getElementById("editRoute").value = "";
    document.getElementById("editFare").value = "";
  
    // Remove all additional stops except the first one
    var stopRows = document.querySelectorAll("#editStopsContainer .stop-row");
    for (var i = stopRows.length - 1; i >= 1; i--) {
      editStopsContainer.removeChild(stopRows[i]);
    }
  
    // Reset stop counter
    editStopCounter = 2;
  
    // Reset validation messages
    clearValidationMessages();
  }
  
  var editStopCounter = 2;



  function addEditStop() {
    var editStopRow = document.createElement("div");
    editStopRow.classList.add("stop-row");

    var editStopLabel = document.createElement("label");
    editStopLabel.setAttribute("for", "editStop" + editStopCounter);
    editStopLabel.textContent = "Stop:";
    editStopRow.appendChild(editStopLabel);

    var editStopInput = createInput("text", "editStop" + editStopCounter);
    editStopInput.addEventListener("input", function () {
      validateStopInput(editStopInput);
      updateEditRoutes();
    });
    editStopRow.appendChild(editStopInput);

    var editFareLabel = document.createElement("label");
    editFareLabel.setAttribute("for", "editFare" + editStopCounter);
    editFareLabel.textContent = "Fare:";
    editStopRow.appendChild(editFareLabel);

    var editFareInput = createInput("text", "editFare" + editStopCounter);
    editFareInput.addEventListener("input", function () {
      validateFareInput(editFareInput);
      updateEditRoutes();
    });
    editStopRow.appendChild(editFareInput);

    var removeBtn = document.createElement("button");
    removeBtn.classList.add("remove-stop");
    removeBtn.innerHTML = '<i class="fas fa-times"></i>';
    removeBtn.addEventListener("click", function () {
      editStopsContainer.removeChild(editStopRow);
      if (editStopCounter > 1) {
        editStopCounter--;
      }
      if (editStopCounter === 1) {
        removeBtn.style.display = "none";
      }
      updateEditRoutes();
    });
    editStopRow.appendChild(removeBtn);

    editStopsContainer.appendChild(editStopRow);

    editStopCounter++;
    removeBtn.style.display = "inline-block";

    updateEditRoutes();
  }

  editAddStopBtn.addEventListener("click", function () {
    addEditStop();
  });

  function createInput(type, id) {
    var input = document.createElement("input");
    input.setAttribute("type", type);
    input.setAttribute("id", id);
    input.setAttribute("name", id);
    input.classList.add("short-input", "full-width");
    return input;
  }




  function updateEditRoutes() {
    var stops = Array.from(
      document.querySelectorAll("#editStopsContainer .stop-row input[name^='editStop']")
    )
      .map((input) => input.value)
      .filter(Boolean);
  
    var fares = Array.from(
      document.querySelectorAll("#editStopsContainer .stop-row input[name^='editFare']")
    )
      .map((input) => input.value)
      .filter(Boolean);
  
    editRouteInput.value = stops.join(";");
    editFareInput.value = fares.join(";");
  
    // Check if there is only one stop and fare value available
    if (stops.length === 1 && fares.length === 1) {
      // Set the value of editStop1 and editFare1
      document.getElementById("editStop1").value = stops[0];
      document.getElementById("editFare1").value = fares[0];
    }
  }


// Validate input
var editStopInput1 = document.getElementById("editStop1");
var editFareInput1 = document.getElementById("editFare1");

editStopInput1.addEventListener("input", function () {
  validateInput(editStopInput1, /[^a-zA-Z\s]/g, "Invalid input! Only letters are allowed.");
  updateEditRoutes();
});

editFareInput1.addEventListener("input", function () {
  validateInput(editFareInput1, /[^0-9]/g, "Invalid input! Only numbers are allowed.");
  updateEditRoutes();
});

function validateInput(input, regex, errorMessage) {
  var inputValue = input.value;
  var sanitizedValue = inputValue.replace(regex, "");

  if (inputValue !== sanitizedValue) {
    window.alert(errorMessage);
    input.value = sanitizedValue;
  }
}

// Call the updateEditRoutes initially
updateEditRoutes();








// Stops View Modal
var stopsModal = document.getElementById("stopsModal");

// Get the view stops buttons
var viewStopsButtons = document.getElementsByClassName("view-stops");

// Get the <ul> elements for stops and prices
var stopsList = document.getElementById("stops-list");
var pricesList = document.getElementById("prices-list");

// Get the <span> element for closing the modal
var closeModal = document.getElementsByClassName("close-modal")[0];

// Attach click event listeners to view stops buttons
for (var i = 0; i < viewStopsButtons.length; i++) {
  viewStopsButtons[i].addEventListener("click", function () {
    var stops = this.dataset.stops.split(";");
    var prices = this.dataset.prices.split(";");

    // Clear the previous list items
    stopsList.innerHTML = "";
    pricesList.innerHTML = "";

    // Populate the stops and prices lists
    for (var j = 0; j < stops.length; j++) {
      var stopItem = document.createElement("li");
      stopItem.textContent = "Stop " + (j + 1) + ": " + stops[j];
      stopsList.appendChild(stopItem);

      var priceItem = document.createElement("li");
      priceItem.textContent = "\u20B1" + prices[j];
      pricesList.appendChild(priceItem);
    }

    // Show the modal
    stopsModal.style.display = "block";
  });
}

// Attach click event listener to close modal button
closeModal.addEventListener("click", function () {
  stopsModal.style.display = "none";
});

// Attach click event listener to close modal when clicking outside the modal content
window.addEventListener("click", function (event) {
  if (event.target == stopsModal) {
    stopsModal.style.display = "none";
  }
});
