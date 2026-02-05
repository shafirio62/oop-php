<?php
/* Smarty version 5.4.1, created on 2024-10-25 14:36:20
  from 'file:changepasswordform.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.4.1',
  'unifunc' => 'content_671b90c4c35956_89275850',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'a8919d1da7fc778f7a3506127f635a2877320589' => 
    array (
      0 => 'changepasswordform.tpl',
      1 => 1729856089,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
))) {
function content_671b90c4c35956_89275850 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = 'C:\\xampp\\htdocs\\oopbasis\\project\\template';
$_smarty_tpl->getInheritance()->init($_smarty_tpl, true);
?>


<?php 
$_smarty_tpl->getInheritance()->instanceBlock($_smarty_tpl, 'Block_2100977047671b90c4c2fda2_80008052', "content");
$_smarty_tpl->getInheritance()->endChild($_smarty_tpl, "template/layout.tpl", $_smarty_current_dir);
}
/* {block "content"} */
class Block_2100977047671b90c4c2fda2_80008052 extends \Smarty\Runtime\Block
{
public function callBlock(\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = 'C:\\xampp\\htdocs\\oopbasis\\project\\template';
?>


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
<?php
}
}
/* {/block "content"} */
}
