<?php
session_start();
if(isset($_SESSION["user_id"])){
    header("location:index.php");
}
include("shared/header.php");
if (isset($_POST["btn_submit"])) {
    $full_name = $_POST["full_name"];
    // echo $full_name;
    // exit;
    $email = $_POST["email"];

    $form_password = $_POST["password"];
    $hashed_password = password_hash($form_password, PASSWORD_BCRYPT);
    
include("shared/connection.php");
try {
    $stmt = $conn->prepare("INSERT INTO tb_user(user_name,email,password)VALUES(:user_name,:email,:password);");
    $stmt->bindparam(":user_name", $full_name);
    $stmt->bindparam(":email", $email);
    $stmt->bindparam(":password", $hashed_password);
    $stmt->execute();
    header("location: login.php");
    exit;
} catch (PDOException $e) {
    if($e->errorInfo[1] == 1062)
        {
            $error = "Email already exists!";
        }
        else
        {
            $error = $e->getMessage();
            $conn = null;
            // exit;
        }
}
}
?>

<div class="container">
    <?php
    if(isset($error)){
     ?>
    <div class="my-3 alert alert-danger alert-dismissible fade show" role="alert">
        <strong>Error:</strong> <?php echo $error;?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php }?>
    <h1 class="text-center my-5">Sign Up</h1>

    <form class="px-5" method="post" action="signup.php">
        <div class="row mb-3">
            <label for="" class="col-sm-2 col-form-label">Full Name</label>
            <div class="col-sm-10">
                <input type="text" value="<?php if (isset($_POST["btn_submit"])) echo $full_name;?>" name="full_name" class="form-control" placeholder="Full name">
            </div>
        </div>
        <div class="row mb-3">
            <label for="" class="col-sm-2 col-form-label">Email</label>
            <div class="col-sm-10">
                <input type="email"  value="<?php if (isset($_POST["btn_submit"])) echo $email;?>" name="email" class="form-control" placeholder="Email">
            </div>
        </div>
        <div class="row mb-3">
            <label for="" class="col-sm-2 col-form-label">Password</label>
            <div class="col-sm-10">
                <input type="password"  value="<?php if (isset($_POST["btn_submit"])) echo $form_password;?>" name="password" class="form-control" placeholder="Password">
            </div>
        </div>
        <div class="text-end">
            <button type="submit" name="btn_submit" class="btn btn-secondary">Sign Up</button>
        </div>
    </form>
</div>
<?php
include("shared/footer.php");
?>