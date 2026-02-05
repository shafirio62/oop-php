<?php
/* Smarty version 5.4.1, created on 2024-11-05 14:11:57
  from 'file:loginForm.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.4.1',
  'unifunc' => 'content_672a199dad4bd7_23649296',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '728e65a257b9b8910ba62292b71077043d8ab767' => 
    array (
      0 => 'loginForm.tpl',
      1 => 1730812242,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
))) {
function content_672a199dad4bd7_23649296 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = 'C:\\xampp\\htdocs\\oopbasis\\project\\template';
$_smarty_tpl->getInheritance()->init($_smarty_tpl, true);
?>


<?php 
$_smarty_tpl->getInheritance()->instanceBlock($_smarty_tpl, 'Block_478244103672a199dacdcd6_18666489', "content");
$_smarty_tpl->getInheritance()->endChild($_smarty_tpl, "template/layout.tpl", $_smarty_current_dir);
}
/* {block "content"} */
class Block_478244103672a199dacdcd6_18666489 extends \Smarty\Runtime\Block
{
public function callBlock(\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = 'C:\\xampp\\htdocs\\oopbasis\\project\\template';
?>

    <h1 class="mt-5">Login</h1>
    <form action="index.php?action=login" method="POST">
        <div class="mb-3">
            <label for="exampleInputEmail1" class="form-label">Email address</label>
            <input type="email" name="email" class="form-control" id="exampleInputEmail1">
        </div>
        <div class="mb-3">
            <label for="exampleInputPassword1" class="form-label">Password</label>
            <input type="password" name="password" class="form-control" id="exampleInputPassword1">
        </div>
        <button type="submit" class="btn btn-primary">Login</button>
    </form>
<?php
}
}
/* {/block "content"} */
}
