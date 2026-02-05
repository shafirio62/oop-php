{extends file="template/layout.tpl"}

{block name="content"}
    <h1 class="mt-5">Registratie</h1>
    <form action="index.php?action=register" method="POST">
        <div class="mb-3">
            <label for="firstname" class="form-label">First Name</label>
            <input type="text" name="firstname" class="form-control" id="firstname">
        </div>
        <div class="mb-3">
            <label for="lastname" class="form-label">Last Name</label>
            <input type="text" name="lastname" class="form-control" id="lastname">
        </div>
        <div class="mb-3">
            <label for="exampleInputEmail1" class="form-label">Email address</label>
            <input type="email" name="email" class="form-control" id="exampleInputEmail1">
        </div>
        <div class="mb-3">
            <label for="exampleInputPassword1" class="form-label">Password</label>
            <input type="password" name="password1" class="form-control" id="exampleInputPassword1">
        </div>
        <div class="mb-3">
            <label for="exampleInputPassword2" class="form-label">Password herhaal</label>
            <input type="password" name="password2" class="form-control" id="exampleInputPassword2">
        </div>
        <button type="submit" class="btn btn-primary">Registreer</button>
    </form>
{/block}