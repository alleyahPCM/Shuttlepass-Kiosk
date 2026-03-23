<style>
nav{
margin-right:5%;
}
</style>
<nav class="navbar navbar-custom">
  <div class="dropdown custom-dropdown">
    <a class="btn dropdown-toggle" href="#" role="button" id="profileDropdown" data-bs-toggle="dropdown"
      aria-expanded="false">
      <i class="fas fa-user"></i>
    </a>

    <ul class="dropdown-menu dropdown-menu-start" aria-labelledby="profileDropdown">
      <li><a class="dropdown-item" href="../logout.php">Logout</a></li>
    </ul>
  </div>

  <ul class="nav nav-tabs justify-content-evenly">
    <li class="nav-item">
      <a class="nav-link active" aria-current="page" href="/kiosk/admin/pages/driverApproval">Driver Details</a>
    </li>
    <li class="nav-item">
      <a class="nav-link" href="/kiosk/admin/pages/destinationList">Destinations</a>
    </li>
    <li class="nav-item">
      <a class="nav-link" href="/kiosk/admin/pages/userList">Users</a>
    </li> 
 </ul>
</nav>

<script>
  document.addEventListener('DOMContentLoaded', function() {
  var currentURL = window.location.href;
  var navLinks = document.querySelectorAll('.nav-tabs .nav-link');

  // Remove active class from all navigation links
  navLinks.forEach(function(link) {
    link.classList.remove('active');
  });

  for (var i = 0; i < navLinks.length; i++) {
    var linkURL = navLinks[i].getAttribute('href');

    if (currentURL.indexOf(linkURL) !== -1) {
      navLinks[i].classList.add('active');
      break;
    }

  }
});
  
</script>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>