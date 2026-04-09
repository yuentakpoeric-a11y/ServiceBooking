let bookings = [];

function loadBookings() {
  fetch("getbooking.php")
    .then(function (response) {
      return response.json();
    })
    .then(function (data) {
      if (data.error) {
        console.error("Database error:", data.error);
        document.getElementById("bookingsList").innerHTML =
          '<div class="empty-message">Database error: ' + data.error + "</div>";
      } else {
        bookings = data;
        displayBookings();
      }
    })
    .catch(function (error) {
      console.error("Failed to load bookings:", error);
      document.getElementById("bookingsList").innerHTML =
        '<div class="empty-message">Error loading bookings</div>';
    });
}

function displayBookings() {
  var listDiv = document.getElementById("bookingsList");

  if (!bookings || bookings.length === 0) {
    listDiv.innerHTML = '<div class="empty-message">No bookings yet</div>';
    return;
  }

  var html = "";
  for (var i = 0; i < bookings.length; i++) {
    var b = bookings[i];
    html += '<div class="booking-item">';
    html += "<div>👤 " + escapeHtml(b.name) + "</div>";
    html += "<div>📧 " + escapeHtml(b.email) + "</div>";
    html += "<div>📋 " + escapeHtml(b.service) + "</div>";
    html +=
      "<div>📅 " + escapeHtml(b.date) + " ⏰ " + escapeHtml(b.time) + "</div>";

    if (b.booking_id) {
      html +=
        '<button class="cancel-btn" onclick="cancelBooking(' +
        b.booking_id +
        ')">Cancel</button>';
    } else {
      html +=
        '<button class="cancel-btn" onclick="cancelSessionBooking(' +
        i +
        ')">Cancel</button>';
    }
    html += "</div>";
  }
  listDiv.innerHTML = html;
}

function escapeHtml(text) {
  if (!text) return "";
  var div = document.createElement("div");
  div.textContent = text;
  return div.innerHTML;
}

function cancelBooking(bookingId) {
  if (confirm("Cancel this booking?")) {
    var formData = new FormData();
    formData.append("booking_id", bookingId);

    fetch("cancelbooking.php", {
      method: "POST",
      body: formData,
    })
      .then(function (response) {
        return response.json();
      })
      .then(function (result) {
        if (result.success) {
          alert(result.message);
          loadBookings();
        } else {
          alert("Error: " + result.message);
        }
      })
      .catch(function (error) {
        alert("Failed to cancel: " + error.message);
      });
  }
}

function cancelSessionBooking(index) {
  if (confirm("Cancel this booking?")) {
    bookings.splice(index, 1);
    displayBookings();
    alert("Booking cancelled");
  }
}

function setMinDate() {
  var dateInput = document.getElementById("date");
  var today = new Date().toISOString().split("T")[0];
  dateInput.min = today;
}

function setupFormHandler() {
  var form = document.getElementById("bookingForm");
  if (form) {
    form.addEventListener("submit", function (event) {
      event.preventDefault();

      var formData = new FormData(form);

      fetch("savebooking.php", {
        method: "POST",
        body: formData,
      })
        .then(function (response) {
          return response.json();
        })
        .then(function (result) {
          if (result.success) {
            alert(result.message);
            form.reset();
            setMinDate();
            loadBookings();
          } else {
            alert("Error: " + result.message);
          }
        })
        .catch(function (error) {
          alert("Booking failed: " + error.message);
        });
    });
  }
}

// Initialize
setMinDate();
loadBookings();
setupFormHandler();
