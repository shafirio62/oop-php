<?php
/* Smarty version 5.4.1, created on 2024-11-15 09:56:27
  from 'file:mastermind.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.4.1',
  'unifunc' => 'content_67370cbb150a50_34660162',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'c8b3f36b969479ea494495637d29d6113f465cd7' => 
    array (
      0 => 'mastermind.tpl',
      1 => 1731659465,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
))) {
function content_67370cbb150a50_34660162 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = 'C:\\xampp\\htdocs\\oopbasis\\project\\template';
$_smarty_tpl->getInheritance()->init($_smarty_tpl, true);
?>


<?php 
$_smarty_tpl->getInheritance()->instanceBlock($_smarty_tpl, 'Block_73731869967370cbab29ea7_46025848', "content");
$_smarty_tpl->getInheritance()->endChild($_smarty_tpl, "template/layout.tpl", $_smarty_current_dir);
}
/* {block "content"} */
class Block_73731869967370cbab29ea7_46025848 extends \Smarty\Runtime\Block
{
public function callBlock(\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = 'C:\\xampp\\htdocs\\oopbasis\\project\\template';
?>

<h1>Mastermind Game</h1>

<?php if ((null !== ($_smarty_tpl->getValue('game_over') ?? null)) && !$_smarty_tpl->getValue('game_over')) {?>     <p>Attempt { $tries }</p>

    <?php if ((null !== ($_smarty_tpl->getValue('attempts') ?? null)) && $_smarty_tpl->getSmarty()->getModifierCallback('count')($_smarty_tpl->getValue('attempts')) > 0) {?>         <h2>Previous Attempts</h2>
        <div class="attempts-container">
            <?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('attempts'), 'attempt');
$foreach0DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('attempt')->value) {
$foreach0DoElse = false;
?>                 <div class="attempt">
                    <div class="guess">
                        <?php if ((null !== ($_smarty_tpl->getValue('attempt')['guess'] ?? null))) {?>                             <?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('attempt')['guess'], 'color');
$foreach1DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('color')->value) {
$foreach1DoElse = false;
?>                                 <span style="display: inline-block; width: 50px; height: 50px; background-color: <?php echo (($tmp = $_smarty_tpl->getValue('color') ?? null)===null||$tmp==='' ? '' ?? null : $tmp);?>
; border-radius: 50%; margin-right: 5px;"></span>
                            <?php
}
$_smarty_tpl->getSmarty()->getRuntime('Foreach')->restore($_smarty_tpl, 1);?>
                        <?php }?>
                        <?php if ((null !== ($_smarty_tpl->getValue('attempt')['feedback'] ?? null))) {?>                             <?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('attempt')['feedback'], 'result');
$foreach2DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('result')->value) {
$foreach2DoElse = false;
?>                                 <span> <?php echo (($tmp = $_smarty_tpl->getValue('result') ?? null)===null||$tmp==='' ? '' ?? null : $tmp);?>
 </span>                             <?php
}
$_smarty_tpl->getSmarty()->getRuntime('Foreach')->restore($_smarty_tpl, 1);?>
                        <?php }?>
                    </div>
                </div>
            <?php
}
$_smarty_tpl->getSmarty()->getRuntime('Foreach')->restore($_smarty_tpl, 1);?>
        </div>
    <?php }
} else { ?>
    <?php if ((null !== ($_smarty_tpl->getValue('attempts') ?? null)) && $_smarty_tpl->getSmarty()->getModifierCallback('count')($_smarty_tpl->getValue('attempts')) > 0 && $_smarty_tpl->getValue('attempts')[$_smarty_tpl->getSmarty()->getModifierCallback('count')($_smarty_tpl->getValue('attempts'))-1]['feedback'] == array('Correct, ','Correct, ','Correct, ','Correct, ')) {?> 
            <h2>You Won!</h2>
        <p>Congratulations! You guessed the correct colors!</p>
        <div class="answer">
                <?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('revealpins'), 'color');
$foreach3DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('color')->value) {
$foreach3DoElse = false;
?>                     <span style="display: inline-block; width: 50px; height: 50px; background-color: <?php echo (($tmp = $_smarty_tpl->getValue('color') ?? null)===null||$tmp==='' ? '' ?? null : $tmp);?>
; border-radius: 50%; margin-right: 5px;"></span>
                                    <?php
}
$_smarty_tpl->getSmarty()->getRuntime('Foreach')->restore($_smarty_tpl, 1);?>
        </div>
    <?php } else { ?>         <h2>Game Over!</h2>
        <p>Sorry, you've used all attempts. The correct colors were:</p>
        <div class="answer">
                <?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('revealpins'), 'color');
$foreach4DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('color')->value) {
$foreach4DoElse = false;
?>                     <span style="display: inline-block; width: 50px; height: 50px; background-color: <?php echo (($tmp = $_smarty_tpl->getValue('color') ?? null)===null||$tmp==='' ? '' ?? null : $tmp);?>
; border-radius: 50%; margin-right: 5px;"></span>
                                    <?php
}
$_smarty_tpl->getSmarty()->getRuntime('Foreach')->restore($_smarty_tpl, 1);?>
        </div>
    <?php }?>
    <a href="index.php?action=resetMastermind" class="btn btn-secondary mt-3">Play Again</a> <?php }?>

    <form method="POST" action="index.php?action=mastermind">
    <?php
$_smarty_tpl->assign('i', null);$_smarty_tpl->tpl_vars['i']->step = 1;$_smarty_tpl->tpl_vars['i']->total = (int) ceil(($_smarty_tpl->tpl_vars['i']->step > 0 ? 4+1 - (1) : 1-(4)+1)/abs($_smarty_tpl->tpl_vars['i']->step));
if ($_smarty_tpl->tpl_vars['i']->total > 0) {
for ($_smarty_tpl->tpl_vars['i']->value = 1, $_smarty_tpl->tpl_vars['i']->iteration = 1;$_smarty_tpl->tpl_vars['i']->iteration <= $_smarty_tpl->tpl_vars['i']->total;$_smarty_tpl->tpl_vars['i']->value += $_smarty_tpl->tpl_vars['i']->step, $_smarty_tpl->tpl_vars['i']->iteration++) {
$_smarty_tpl->tpl_vars['i']->first = $_smarty_tpl->tpl_vars['i']->iteration === 1;$_smarty_tpl->tpl_vars['i']->last = $_smarty_tpl->tpl_vars['i']->iteration === $_smarty_tpl->tpl_vars['i']->total;?>
        <div class="form-group">
            <label for="color<?php echo $_smarty_tpl->getValue('i');?>
">Color <?php echo $_smarty_tpl->getValue('i');?>
</label>
            <select name="color[]" id="color<?php echo $_smarty_tpl->getValue('i');?>
" class="form-control" required>
                <option value="" disabled selected>Select a color</option>
                <option value="red">Red</option>
                <option value="green">Green</option>
                <option value="blue">Blue</option>
                <option value="yellow">Yellow</option>
                <option value="orange">Orange</option>
                <option value="purple">Purple</option>
            </select>
        </div>
    <?php }
}
?>
    <button type="submit" class="btn btn-primary mt-2">Submit Guess</button>
    </form>

<?php
}
}
/* {/block "content"} */
}
