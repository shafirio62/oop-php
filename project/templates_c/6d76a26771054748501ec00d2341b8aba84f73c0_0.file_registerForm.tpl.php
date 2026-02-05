<?php
/* Smarty version 5.4.1, created on 2024-10-25 11:10:23
  from 'file:registerForm.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.4.1',
  'unifunc' => 'content_671b607fbebfc1_86831884',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '6d76a26771054748501ec00d2341b8aba84f73c0' => 
    array (
      0 => 'registerForm.tpl',
      1 => 1729847409,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
))) {
function content_671b607fbebfc1_86831884 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = 'C:\\xampp\\htdocs\\oopbasis\\project\\template';
$_smarty_tpl->getInheritance()->init($_smarty_tpl, true);
?>


<?php 
$_smarty_tpl->getInheritance()->instanceBlock($_smarty_tpl, 'Block_953418310671b607fbdfcb2_46129827', "content");
$_smarty_tpl->getInheritance()->endChild($_smarty_tpl, "template/layout.tpl", $_smarty_current_dir);
}
/* {block "content"} */
class Block_953418310671b607fbdfcb2_46129827 extends \Smarty\Runtime\Block
{
public function callBlock(\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = 'C:\\xampp\\htdocs\\oopbasis\\project\\template';
?>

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
<?php
}
}
/* {/block "content"} */
}
