<?php
/* Smarty version 5.4.1, created on 2024-10-25 11:31:11
  from 'file:changepassword.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.4.1',
  'unifunc' => 'content_671b655f6663c0_82862315',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'e17153a24f1966a71b138944327a0764fb44bfdd' => 
    array (
      0 => 'changepassword.tpl',
      1 => 1729848666,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
))) {
function content_671b655f6663c0_82862315 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = 'C:\\xampp\\htdocs\\oopbasis\\project\\template';
$_smarty_tpl->getInheritance()->init($_smarty_tpl, true);
?>


<?php 
$_smarty_tpl->getInheritance()->instanceBlock($_smarty_tpl, 'Block_777630491671b655f663b69_14348920', "content");
$_smarty_tpl->getInheritance()->endChild($_smarty_tpl, "template/layout.tpl", $_smarty_current_dir);
}
/* {block "content"} */
class Block_777630491671b655f663b69_14348920 extends \Smarty\Runtime\Block
{
public function callBlock(\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = 'C:\\xampp\\htdocs\\oopbasis\\project\\template';
?>

<form action="index.php?action=verwijderen" method="POST">
    <div class="mb-3">
        <label for="emailToRemove" class="form-label">Wachtwoord wij</label>
        <input type="email" name="email" class="form-control" id="emailToRemove">
    </div>
    <div class="mb-3">
            <label for="changeexampleInputPassword1" class="form-label">Password</label>
            <input type="password" name="password1" class="form-control" id="exampleInputPassword1">
        </div>
        <div class="mb-3">
            <label for="changeexampleInputPassword2" class="form-label">Password herhaal</label>
            <input type="password" name="password2" class="form-control" id="exampleInputPassword2">
        </div>
      
    <button type="submit" class="btn btn-change">Verwijder</button>
</form>


<?php
}
}
/* {/block "content"} */
}
