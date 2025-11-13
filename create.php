<?php
session_start();
if(!isset($_SESSION["user_id"])){
    header("location:login.php");
}
    include("shared/header.php");

    if(isset($_POST["btn_submit"]))
    {
        $artname = $_POST["art_name"];
        $price = $_POST["price"];
        $desc = $_POST["desc"];

       include("shared/connection.php");
       try
       {
        $stmt=$conn->prepare("INSERT INTO tb_artwork(artwork_name,price,description)VALUES(:artwork_name,:price, :description);");
        $stmt->bindparam(":artwork_name", $artname);
         $stmt->bindparam(":price", $price);
          $stmt->bindparam(":description", $desc);
          $stmt->execute();
          header("location: list.php");
          exit;
        
       }
       catch(PDOException $e) {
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
<?php
    if(isset($error)){
     ?>
    <div class="my-3 alert alert-danger alert-dismissible fade show" role="alert">
        <strong>Error:</strong> <?php echo $error;?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php }?>
    <h1 class="text-center my-5">Add Artwork</h1>

    <form class="px-5" method="post" action="create.php">
        <div class="row mb-3">
            <label for="" class="col-sm-2 col-form-label">Artwork Name</label>
            <div class="col-sm-10">
                <input type="text" value="<?php if (isset($_POST["btn_submit"])) echo $artname; ?>" class="form-control" name="art_name" placeholder="Artwork name">
            </div>
        </div>
        <div class="row mb-3">
            <label for="" class="col-sm-2 col-form-label">Price</label>
            <div class="col-sm-10">
                <input type="number" value="<?php if (isset($_POST["btn_submit"])) echo $price; ?>" name="price" class="form-control" placeholder="Price">
            </div>
        </div>
        <div class="row mb-3">
            <label for="" class="col-sm-2 col-form-label">Description</label>
            <div class="col-sm-10">
                <textarea  value="<?php if (isset($_POST["btn_submit"])) echo $desc; ?>" name="desc" class="form-control" placeholder="Description"></textarea>
            </div>
        </div>
        <div class="text-end">
            <button type="submit" name="btn_submit" class="btn btn-secondary">Add Artwork</button>
        </div>
    </form>
</div>

<?php
    include("shared/footer.php");
?>