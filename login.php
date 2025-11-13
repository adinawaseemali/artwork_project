<?php
session_start();
if(isset($_SESSION["user_id"])){
    header("location:index.php");
}
include("shared/header.php");
if (isset($_POST["btn_login"])) {
    $email = $_POST["email"];
    $pw = $_POST["password"];

    include("shared/connection.php");
    try {
        $stmt = $conn->prepare("SELECT * FROM tb_user WHERE email=:email;");
        $stmt->bindParam(":email", $email);
        $stmt->execute();
        $db_user = $stmt->fetch();
        if ($db_user) {
            if (password_verify($pw, $db_user["password"])) {
                $_SESSION["user_id"] = $db_user["user_id"];
                $_SESSION["user_name"] = $db_user["user_name"];

                header("location: index.php");
                exit;
            } else {
                 $error =  "invalid pw";
            }
        } else {
            $error = "EMAIL NOT FOUND!";
        }
    } catch (PDOException $e) {
          $error= $e->getMessage();
        $conn = null;
        // exit;
    }
}

?>

<!-- add Artwork form -->
<div class="container">
   <?php
    if(isset($error)){
     ?>
    <div class="my-3 alert alert-danger alert-dismissible fade show" role="alert">
        <strong>Error:</strong> <?php echo $error;?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php }?>
    <h1 class="text-center my-5">Login</h1>

    <form class="px-5" method="POST" action="login.php">
        <div class="row mb-3">
            <label for="" class="col-sm-2 col-form-label">Email Name</label>
            <div class="col-sm-10">
                <input type="email " value="<?php if (isset($_POST["btn_login"])) echo $email; ?>" name="email" class="form-control" placeholder="Email Name">
            </div>
        </div>
        <div class="row mb-3">
            <label for="" class="col-sm-2 col-form-label">Password</label>
            <div class="col-sm-10">
                <input type="password"  value="<?php if (isset($_POST["btn_login"])) echo $pw; ?>" name="password" class="form-control" placeholder="Password">
            </div>
        </div>
        <div class="text-end">
            <button type="submit" name="btn_login" class="btn btn-secondary">login</button>
        </div>
    </form>
</div>

<?php
include("shared/footer.php");
?>