<?php
session_start();
if(!isset($_SESSION["user_id"])){
    header("location:login.php");
}
    include("shared/header.php");
?>

<!-- home page -->
<div class="container text-center bg-dark text-info mt-5 p-5">
    <h1 class="display-6">Welcome to my Artworks CRUD application</h1>
</div>

<?php
    include("shared/footer.php");
?>