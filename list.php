
<?php
session_start();
if(!isset($_SESSION["user_id"])){
    header("location:login.php");
}
    include("shared/header.php");
    include("shared/connection.php");
    try{
        $stmt=$conn->prepare("SELECT * FROM tb_Artwork;");
        $stmt->execute();
        $result= $stmt->fetchAll();
        // print_r($result);
        // exit;
    }
     catch(PDOException $e) {
        echo "Error: " .$e->getMessage();
        $conn =null;
        exit;
       }
?>



<style>
        .action-icon {
            color: #015f79;
            background-color: transparent;
            border: none;
            text-decoration: none;
        }

        .action-icon:hover {
            color: #009aa2;
        }
    </style>
     <!-- list -->
    <div class="container">
        <h1 class="text-center my-5">All Artworks</h1>
        <div class="table-responsive">
            <table class="table table-bordered table-sm align-middle">
                <thead class="table-dark">
                    <tr>
                        <th scope="col">Image</th>
                        <th scope="col">Artwork name</th>
                        <th scope="col">Price</th>
                        <th scope="col">Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                foreach($result as $row) 
                {
                    ?>

                    <tr>
                        <th scope="row"><img src="logo.png" width="50"></th>
                        <td><?php echo $row["artwork_name"]; ?></td>
                        <td><?php echo $row["price"]; ?></td>
                        <td class="">
                            <!-- edit -->
                            <a href="edit.php?id=<?php echo $row["artwork_id"]; ?>" class="mx-2 action-icon"><i class="fa-solid fa-pen-to-square"></i></a>
                            <!-- delete -->
                            <button class="mx-2 action-icon"><i class="fa-solid fa-trash" 
                                    onclick="deleteArtwork('id', 'title')"></i></button>
                                    <!-- view -->
                            <a href="view.html" class="mx-2 action-icon"><i class="fa-solid fa-eye"></i></a>
                        </td>
                    </tr>
                 <?php
                }
                 ?>


                </tbody> 
            </table>
        </div>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="deleteModalLabel">Delete Artwork</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Are you sure you want to delete <span id="delete_Artwork_title"></span>?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>

                    <button type="button" class="btn btn-primary">Delete</button>
                </div>
            </div>
        </div>
    </div>
<?php
    include("shared/footer.php");
?>