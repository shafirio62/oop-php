<?php
/* Smarty version 5.4.1, created on 2024-10-25 14:36:01
  from 'file:removeuser.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.4.1',
  'unifunc' => 'content_671b90b18f4a92_49992370',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'bbe1f9cbd375e11eaa17c3d21bb0adbe65253575' => 
    array (
      0 => 'removeuser.tpl',
      1 => 1729856089,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
))) {
function content_671b90b18f4a92_49992370 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = 'C:\\xampp\\htdocs\\oopbasis\\project\\template';
$_smarty_tpl->getInheritance()->init($_smarty_tpl, true);
?>


<?php 
$_smarty_tpl->getInheritance()->instanceBlock($_smarty_tpl, 'Block_123442920671b90b18eefe7_41286298', "content");
$_smarty_tpl->getInheritance()->endChild($_smarty_tpl, "template/layout.tpl", $_smarty_current_dir);
}
/* {block "content"} */
class Block_123442920671b90b18eefe7_41286298 extends \Smarty\Runtime\Block
{
public function callBlock(\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = 'C:\\xampp\\htdocs\\oopbasis\\project\\template';
?>

<form action="index.php?action=verwijderen" method="POST">
    <div class="mb-3">
        <label for="emailToRemove" class="form-label">Email of User to Remove</label>
        <input type="email" name="email" class="form-control" id="emailToRemove">
    </div>
    <button type="submit" class="btn btn-danger">Verwijder</button>
</form>


<?php
}
}
/* {/block "content"} */
}
