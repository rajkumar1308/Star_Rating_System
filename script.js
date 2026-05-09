$.ajax({
    url:"ajax/crud.php",
    type:"POST",
    data:{
        action:"add",
        name:name,
        address:address,
        phone:phone,
        email:email
    },
    success:function(response){
        loadBusinesses();
    }
});

function loadBusinesses(){

    $.ajax({
        url:"ajax/crud.php",
        type:"POST",
        data:{
            action:"fetch"
        },
        success:function(data){
            $("#businessTable").html(data);
        }
    });

}

$.ajax({
    url:"ajax/crud.php",
    type:"POST",
    data:{
        action:"delete",
        id:id
    },
    success:function(response){
        loadBusinesses();
    }
});

$.ajax({
    url:"ajax/crud.php",
    type:"POST",
    data:{
        action:"update",
        id:id,
        name:name,
        address:address,
        phone:phone,
        email:email
    },
    success:function(response){
        loadBusinesses();
    }
});