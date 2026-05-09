
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Business Listing & Rating System</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <!-- Raty Plugin -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/raty/3.1.1/jquery.raty.min.js"></script>
    <style>
        body {
            background: #f5f5f5;
        }
        .container-box {
            background: #fff;
            padding: 25px;
            border-radius: 10px;
            margin-top: 40px;
            box-shadow: 0px 0px 10px rgba(0,0,0,0.1);
        }
        .modal-header {
            background: #0d6efd;
            color: #fff;
        }
        .rating-box img {
            width: 25px;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="container-box">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Business Listing</h2>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addBusinessModal">
                Add Business
            </button>
        </div>
        <table class="table table-bordered table-hover">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Business Name</th>
                    <th>Address</th>
                    <th>Phone</th>
                    <th>Email</th>
                    <th>Average Rating</th>
                    <th width="220">Actions</th>
                </tr>
            </thead>
            <tbody id="businessTable"></tbody>
        </table>
    </div>
</div>


<!-- ================= ADD MODAL ================= -->

<div class="modal fade" id="addBusinessModal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5>Add Business</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="addBusinessForm">
                    <input type="text" name="name" class="form-control mb-3" placeholder="Business Name" required>
                    <textarea name="address" class="form-control mb-3" placeholder="Address" required></textarea>
                    <input type="text" name="phone" class="form-control mb-3" placeholder="Phone" required>
                    <input type="email" name="email" class="form-control mb-3" placeholder="Email" required>
                    <button type="submit" class="btn btn-primary w-100">
                        Save Business
                    </button>
                </form>
            </div>
      </div>
    </div>
</div>


<!-- ================= EDIT MODAL ================= -->

<div class="modal fade" id="editBusinessModal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5>Edit Business</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="editBusinessForm">
                    <input type="hidden" name="id" id="edit_id">
                    <input type="text" name="name" id="edit_name" class="form-control mb-3" required>
                    <textarea name="address" id="edit_address" class="form-control mb-3" required></textarea>
                    <input type="text" name="phone" id="edit_phone" class="form-control mb-3" required>
                    <input type="email" name="email" id="edit_email" class="form-control mb-3" required>
                    <button type="submit" class="btn btn-success w-100">
                        Update Business
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>





<!-- ================= RATING MODAL ================= -->

<div class="modal fade" id="ratingModal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5>Submit Rating</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="ratingForm">
                    <input type="hidden" name="business_id" id="business_id">
                    <input type="text" name="name" class="form-control mb-3" placeholder="Your Name" required>
                    <input type="email" name="email" class="form-control mb-3" placeholder="Your Email" required>
                    <input type="text" name="phone" class="form-control mb-3" placeholder="Your Phone" required>
                    <div id="userRating" class="mb-3 rating-box"></div>
                    <input type="hidden" name="rating" id="rating_value">
                    <button type="submit" class="btn btn-warning w-100">
                        Submit Rating
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>



<script>

$(document).ready(function(){
    // ================= LOAD BUSINESS =================
    function loadBusinesses(){
        $.ajax({

            url:"ajax/crud.php",
            type:"POST",

            data:{
                action:"fetch"
            },
            success:function(data){
                $("#businessTable").html(data);
                // initialize rating after table load
                initializeRatings();
            }
        });
    }
    loadBusinesses();

    // ================= AVG RATING =================
    function initializeRatings(){
        $('.avg-rating').raty({
            readOnly:true,
            half:true,
            path:'img',
            score:function(){
                return $(this).attr("data-score");
            }
        });
    }

    // ================= USER RATING =================
    $('#userRating').raty({
        half:true,
        path:'img',
        click:function(score){
            $("#rating_value").val(score);
        }
    });

    //================= ADD BUSINESS =================
    $("#addBusinessForm").submit(function(e){
        e.preventDefault();
        let formData = $(this).serialize() + "&action=add";
        $.ajax({
            url:"ajax/crud.php",
            type:"POST",
            data:formData,
            success:function(){
                $("#addBusinessModal").modal('hide');
                $("#addBusinessForm")[0].reset();
                loadBusinesses();
            }
        });
    });

    // ================= OPEN EDIT =================
    $(document).on("click",".editBtn",function(){
        $("#edit_id").val($(this).data("id"));
        $("#edit_name").val($(this).data("name"));
        $("#edit_address").val($(this).data("address"));
        $("#edit_phone").val($(this).data("phone"));
        $("#edit_email").val($(this).data("email"));
        $("#editBusinessModal").modal("show");
    });
    // ================= UPDATE =================

    $("#editBusinessForm").submit(function(e){
        e.preventDefault();
        let formData = $(this).serialize() + "&action=update";
        $.ajax({
            url:"ajax/crud.php",
            type:"POST",
            data:formData,
            success:function(){
                $("#editBusinessModal").modal("hide");
                loadBusinesses();
            }
        });
    });

    // ================= DELETE =================
    $(document).on("click",".deleteBtn",function(){
        if(confirm("Delete this business?")){
            let id = $(this).data("id");
            $.ajax({
                url:"ajax/crud.php",
                type:"POST",
                data:{
                    action:"delete",
                    id:id
                },
                success:function(){
                    loadBusinesses();
                }
            });
        }
    });

    // ================= OPEN RATING MODAL =================

    $(document).on("click",".rateBtn",function(){
        let business_id = $(this).data("id");
        $("#business_id").val(business_id);
        $("#ratingModal").modal("show");
    });



    // ================= SAVE RATING =================

    $("#ratingForm").submit(function(e){
        e.preventDefault();
        let formData = $(this).serialize() + "&action=save_rating";
        $.ajax({
            url:"ajax/crud.php",
            type:"POST",
            data:formData,
            success:function(){
                $("#ratingModal").modal("hide");
                $("#ratingForm")[0].reset();
                loadBusinesses();
            }
        });
    });
});
</script>

</body>
</html>