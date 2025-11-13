<?php
session_start();
if(!isset($_SESSION["user_id"])){
    header("location:login.php");
}
include("shared/header.php");
include("shared/connection.php");

if (isset($_GET["id"])) {
    try {
        $stmt = $conn->prepare("SELECT * FROM tb_Artwork WHERE artwork_id =:artwork_id;");
        $stmt->bindParam(":artwork_id", $_GET["id"]);
        $stmt->execute();
        $result = $stmt->fetch();
        // print_r($result);
        // exit;
    } catch (PDOException $e) {
            $error = $e->getMessage();
            $conn = null;
            // exit;
        }
    }

 else if (isset($_POST["btn_submit"])) { 
    $id = $_POST["art_id"];
    $artname = $_POST["art_name"];
    $price = $_POST["price"];
    $description = $_POST["desc"];
    try {
        $stmt = $conn->prepare("UPDATE tb_artwork SET artwork_name =:artwork_name, price=:price , description=:description WHERE artwork_id=:artwork_id;");
        $stmt->bindParam(":artwork_id", $id);
        $stmt->bindParam(":artwork_name", $artname);
        $stmt->bindParam(":price", $price);
        $stmt->bindParam(":description", $desc);
        $stmt->execute();
        header("location:list.php");
        exit;
    } catch (PDOException $e) {
       if($e->errorInfo[1] == 1062)
        {
            $error = "Artwork name already exist!";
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
    <h1 class="text-center my-5">Edit Artwork</h1>

    <form class="px-5" method="post" action="edit.php">
        <input type="hidden" value="<?php echo $result["artwork_id"]; ?>" name="art_id">
        <div class="row mb-3">
            <label for="" class="col-sm-2 col-form-label">Artwork Name</label>
            <div class="col-sm-10">
                <input type="text" class="form-control" name="art_name" value="<?php  if (isset($_POST["btn_submit"])) echo $artname; else echo $result["artwork_name"]; ?>">
            </div>
        </div>
        <div class="row mb-3">
            <label for="" class="col-sm-2 col-form-label">Price</label>
            <div class="col-sm-10">
                <input type="number" class="form-control" name="price" value="<?php  if (isset($_POST["btn_submit"])) echo $price; else echo $result["price"]; ?>" placeholder="Price">
            </div>
        </div>
        <div class="row mb-3">
            <label for="" class="col-sm-2 col-form-label">Description</label>
            <div class="col-sm-10">
                <textarea class="form-control" name="desc" placeholder="Description"><?php if (isset($_POST["btn_submit"])) echo $desc; else echo $result["description"]; ?></textarea>
            </div>
        </div>
        <div class="text-end">
            <button type="submit"name="btn_submit" class="btn btn-secondary">Update Artwork</button>
        </div>
    </form>
</div>

<?php
include("shared/footer.php");
?>