<?php

require_once('vendor/autoload.php');

use Project7\User;
use Project7\UserList;
use Project7\Pin;
use Project7\PinList;
use Project7\Guess;
use Project7\GuessPin;
use Smarty\Smarty;
session_start();

$template = new Smarty();
$template->setTemplateDir('template/');

$userList = $_SESSION['userList'] ?? new UserList();
$pinLists = $_SESSION['pinList'] ?? new PinList();
$useres = $_SESSION['user'] ?? null;
$action = $_GET['action'] ?? null;

$template->assign('loggedin', $useres);

$availableColors = ['red', 'green', 'blue', 'yellow', 'orange', 'purple'];

$maxamountattempts = 4;

if (!isset($_SESSION['mastermind_secret'])) { // If the session mastermind_secret is not set, generate a new secret
    $randompinnumbergenerator = range(1, 4); // Generate a number from 1 to 4

    $_SESSION['mastermind_secret'] = array_map(function() use ($availableColors) { // Map the random number to a color
        return $availableColors[array_rand($availableColors)]; // Return a random color from the availableColors array
    }, $randompinnumbergenerator);

    $_SESSION['mastermind_attempts'] = []; // Empty the Attempts SESSION
    $_SESSION['mastermind_tries'] = 0; // Set the tries SESSION to 0
}


/*
 * Route handling based on the value of 'action' from the URL parameter.
 * index.php?action=registerForm displays the user registration form.
 */
switch ($action) {

    case 'mastermind':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $guess = $_POST['color']; // Grabs the array of colors from the form
            $_SESSION['mastermind_tries']++; // attempts wordt verhoogd
            $feedback = []; // Feedback wordt leeg

            foreach ($guess as $index => $color) { // for each loops through the guess array
                if ($color === $_SESSION['mastermind_secret'][$index]) { // If the color is correct and in the correct position
                    $feedback[] = 'Correct, '; // If the color is correct, add the string: 'Correct, ' to the feedback array
                } elseif (in_array($color, $_SESSION['mastermind_secret'])) {
                    $feedback[] = 'Pin Wrong Position, '; // If the color is correct but in the wrong position, add the string: 'Pin Wrong Position, ' to the feedback array
                } else {
                    $feedback[] = 'Incorrect, '; // If the color is Incorrect, add the string: 'Incorrect, ' to the feedback array
                }
            }
    
            $_SESSION['mastermind_attempts'][] = ['guess' => $guess, 'feedback' => $feedback]; // Add the guess/feedback to the SESSION and assign/displays it to the mastermind.tpl
    
            if ($feedback === ['Correct, ', 'Correct, ', 'Correct, ', 'Correct, ']) { // if the feedback array cotains 4 times the string: 'Correct, ' the game is won
                $_SESSION['mastermind_game_over'] = true; // Sets the game_over session to true
                $template->assign('revealpins', $_SESSION['mastermind_secret']); // Assign the SESSION secret to the mastermind.tpl
            } elseif ($_SESSION['mastermind_tries'] > $maxamountattempts) { // If the amount of tries is greater than the maxamountattempts, the game is lost
                $_SESSION['mastermind_game_over'] = true; // Sets the game_over session to true
                $template->assign('revealpins', $_SESSION['mastermind_secret']); // Assign the SESSION secret to the mastermind.tpl
            }
        }
       
        $template->assign('revealpins', $_SESSION['mastermind_secret']); // Always assign revealpins to template to ensure it is available
   
        $template->assign('attempts', $_SESSION['mastermind_attempts']); // Assign the SESSION attempts to the mastermind.tpl
        $template->assign('game_over', $_SESSION['mastermind_game_over'] ?? false); // Assign the SESSION game_over to the mastermind.tpl
        $template->assign('tries', $_SESSION['mastermind_tries']); // Assign the SESSION tries to the mastermind.tpl
        $template->display('mastermind.tpl');
        break;
    

    case 'registerForm':
        $template->display('registerForm.tpl');
        break;

    case 'register':
        print_r($_POST);

        if (
            !empty($_POST['firstname']) && !empty($_POST['lastname']) && !empty($_POST['email']) &&
            !empty($_POST['password1']) && !empty($_POST['password2']) &&
            $_POST['password1'] == $_POST['password2']
        ) 
        {   $template->assign('message', 'U bent geregistereerd');
            $checkemail = $_POST['email'];
            if ($userList->CheckUserEmail($checkemail)) {
                $template->assign('error', "Email already exists.");
            } else {
                $user = new User($_POST['firstname'], $_POST['lastname'], $_POST['email'], $_POST['password1']);
                $userList->addUser($user);
                $template->assign('message', 'U bent nog niet geregistereerd');
            }
            $template->display('layout.tpl');
        } else {
        }
        break;
    case 'loginForm':
        $template->display('loginForm.tpl');
        break;
    case "login":
        if (!empty($_POST['email']) && !empty($_POST['password'])) {
            // correct
            // users staan in userList
            $useres  = $userList->findUserByEmail($_POST['email']);
            if ($useres) {
                if ($useres->checkPassword($_POST['password'])) {
                    // correct password
                    $_SESSION['user'] = $useres;
                    $template->assign('message', 'Je bent ingelogd');
                } else {
                    // foutmelding
                    $template->assign('message', 'wachtwoord is niet correct');
                }
            } else {
                $template->assign('message', 'Geen user bekend met dit email adres');
            }
        } else {
            // foutmelding weergeven
            $template->assign('message', 'formulier niet geheel ingevuld');
        }
        $template->display('login.tpl');
        break;
    case 'logout':
        $useres->logout();
        $template->assign('message', 'Je bent uitgelogd');
        $template->display('login.tpl');
        break;

    case 'removeForm':
        $template->display('removeuser.tpl');
        break;


    case 'delete':
        if (!empty($_POST['email'])) {
            $emailToRemove = $_POST['email'];
            if ($userList->removeUserByEmail($emailToRemove)) {
                $template->assign('message', "User with email {$emailToRemove} was removed successfully.");
            } else {
                $template->assign('error', "User with email {$emailToRemove} was not found.");
            }
        } else {
            $template->assign('error', "Please provide a valid email to remove.");
        }
        $template->display('layout.tpl');
        break;


    case 'changepassword':
        $template->display('changepasswordform.tpl');
        break;

    case 'boardStart':
        if (isset($_POST['boardButton'])) {
            $template->display('guessForm.tpl');
        } else {
            $template->assign('revealpins', $_SESSION['mastermind_secret']);
            $template->display('mastermind.tpl');
        }
        break;

    case 'resetMastermind':
        unset($_SESSION['mastermind_secret'], $_SESSION['mastermind_attempts'], $_SESSION['mastermind_tries'], $_SESSION['mastermind_game_over']);
        header("Location: index.php?action=mastermind");
        break;


    case 'changeNewPassword':
        if (!empty($_POST['email']) && !empty($_POST['password1']) && !empty($_POST['password2']) && !empty($_POST['mainpassword'])) {
            $emailmain = $_POST['email'];
            $oldPassword = $_POST['mainpassword'];
            $currentPassword = $userList->GetMainPassword($emailmain, $oldPassword); 

            // Check if the entered current password matches the stored password
            if ($currentPassword) {
                // Check if the new passwords match
                if ($_POST['password1'] === $_POST['password2']) {
                    $emailToChange = $_POST['email'];
                    $newPassword = $_POST['password1'];

                    // Attempt to change the password
                    if ($userList->changePasswordByEmail($emailToChange, $newPassword)) {
                        $template->assign('message', "Password for user with email {$emailToChange} was changed successfully.");
                    } else {
                        $template->assign('error', "User with email {$emailToChange} was not found.");
                    }
                } else {
                    $template->assign('error', "New passwords do not match.");
                }
            } else {
                $template->assign('error', "Current password is incorrect.");
            }
        } else {
            $template->assign('error', "Please provide an email, current password, and matching new passwords.");
        }

        $template->display('layout.tpl');
        break;

        case 'changeNewPassword':
    if (!empty($_POST['email']) && !empty($_POST['password1']) && !empty($_POST['password2']) && !empty($_POST['mainpassword'])) {
        $email = $_POST['email'];
        $oldPasswordInput = $_POST['mainpassword'];
        $newPassword = $_POST['password1'];
        $confirmPassword = $_POST['password2'];

        // Fetch the stored (hashed) password for comparison
        $storedPasswordHash = $userList->GetMainPassword($email);

        if ($storedPasswordHash && password_verify($oldPasswordInput, $storedPasswordHash)) {
            // Check if new passwords match
            if ($newPassword === $confirmPassword) {
                // Hash the new password before saving
                $newPasswordHash = password_hash($newPassword, PASSWORD_DEFAULT);
                
                // Attempt to change the password in the database
                if ($userList->changePasswordByEmail($email, $newPasswordHash)) {
                    $template->assign('message', "Password for user with email {$email} was changed successfully.");
                } else {
                    $template->assign('error', "User with email {$email} was not found.");
                }
            } else {
                $template->assign('error', "New passwords do not match.");
            }
        } else {
            $template->assign('error', "Current password is incorrect.");
        }
    } else {
        $template->assign('error', "Please provide an email, current password, and matching new passwords.");
    }

    $template->display('layout.tpl');
    break;



    case 'addPinForm':
        $template->assign('pinColor');
        $template->assign('showPinSVG', true);
        $template->display('addpinform.tpl');
        break;

    case 'addPin':
        if (!empty($_POST['pin']) && !empty($_POST['color'])) {
            $pin = new Pin($_POST['pin'], $_POST['color']);
            $pinLists->addPin($pin);


            $template->assign('pinValue', $_POST['pin']);
            $template->assign('pinColor', $_POST['color']);
            $template->assign('showPinSVG', true);
            $template->assign('pinAdded', true);

            $template->assign('pins', $pinLists->getPins());
        } else {
            $amountpingenerate = 4;
            $maxpinrandomnumber = 10;

            for ($x = 0; $x < $amountpingenerate; $x++) {
            $randompinnumber = rand(1, $maxpinrandomnumber);
            $randompincolorarray = array("red", "green", "blue", "yellow", "brown");
            
            $randomcolorindex = array_rand($randompincolorarray);
            $randompincolor = $randompincolorarray[$randomcolorindex]; 
            
            $pin = new Pin($randompinnumber, $randompincolor);
            $pinLists->addPin($pin);
        
            $template->assign('pinValue', $randompinnumber);
            $template->assign('pinColor', $randompincolor);
            $template->assign('showPinSVG', true);
            $template->assign('pinAdded', true);

            $template->assign('pins', $pinLists->getPins());
            }
        }
        
        $template->display('layout.tpl');
        break;

    case 'guessForm':
        $template->display('guessForm.tpl');
        break;

    case 'Guessing':
        if (!empty($_POST['pin']) && !empty($_POST['color'])) {
            $guess = new Guess($_POST['pin'], $_POST['color']);
            $guessPin = new GuessPin($pinLists);

            if ($guessPin->checkGuess($guess)) {
                $template->assign('message', "Congratulations! Your guess is correct.");
            } else {
                $template->assign('error', "Incorrect guess. Try again.");
            }
        } else {
            $template->assign('error', "Please enter both a pin and a color.");
        }
        $template->display('layout.tpl');
        break;

    default:
        $template->display('layout.tpl');
}

$_SESSION['userList'] = $userList;
$_SESSION['pinList'] = $pinLists;

var_dump($_SESSION['mastermind_secret']);
var_dump($_SESSION['userList']);
var_dump($_SESSION['pinList']);
echo "<pre>";
