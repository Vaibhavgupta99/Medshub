<style>
    body{
        background:#32aeb1;
        background:url('./assets/images/bg1.jpg');
        background-size:cover;
        background-repeat:no-repeat;
    }
    .c1{
        background-color:#f3f7fb;
        padding:20px;
        border-radius:10px;
        box-shadow: 2px 6px 12px 4px rgba(11,18,25,.1);
    }
    .cc{
        width:100%;
        text-align:center;
    }
    .btn{
        background:#0d6efd;
        border:none;
    }
    .c_main{
        height:100vh;
    }
    .txt_bold{
        font-weight:bold;
    }
    .shop_name{
        text-align:center;
        color:#32aeb1;
        text-shadow: 2px 2px rgba(11,18,25,.1);
    }

</style>

<form action="conn.php" method="post">
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-4 offset-lg-4 d-flex align-items-center justify-content-center c_main">            
        <div class="c1 w-100">
                <h2 class="shop_name">MedsHub</h2>
                <label class="mt-2 txt_bold">Name:</label>
                <input class="form-control mt-1 mb-3" type="text" name="name" placeholder="Enter your name">
                <label class="txt_bold">Password:</label>
                <input class="form-control mt-1 mb-3" type="password" name="pass" placeholder="Enter password">   
                <div class="cc">
                    <input class="btn btn-primary" type="submit" value="Login" name="login">
                </div>
            </div>        
        </div>
    </div>
</div>
</form>