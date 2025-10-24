<?php
session_start();

// Clear all session data (log the user out)
session_unset();
session_destroy();

// Show message and redirect to login page
echo "<script>
  document.body.classList.add('fade-out');
  alert('You have been logged out successfully.');
  window.location.href = 'loginpage.html';
</script>";
exit();
?>
