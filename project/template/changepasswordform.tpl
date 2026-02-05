{extends file="template/layout.tpl"}

{block name="content"}

<form action="index.php?action=changeNewPassword" method="POST">
    <div class="mb-3">
        <label for="changeEmail" class="form-label">User Email</label>
        <input type="email" name="email" class="form-control" id="changeEmail" required>
    </div>
    <div class="mb-3">
        <label for="oldpassword" class="form-label">Old password</label>
        <input type="password" name="mainpassword" class="form-control" id="oldpassword" required>
    </div>
    <div class="mb-3">
        <label for="newPassword1" class="form-label">New Password</label>
        <input type="password" name="password1" class="form-control" id="newPassword1" required>
    </div>
    <div class="mb-3">
        <label for="newPassword2" class="form-label">Repeat New Password</label>
        <input type="password" name="password2" class="form-control" id="newPassword2" required>
    </div>
    <button type="submit" class="btn btn-change">Change Password</button>
</form>
{/block}