<?php

namespace Project7;

class UserList
{
    private array $users = [];

    public function addUser(User $user)
    {
        $this->users[] = $user;
    }
    public function removeUserByEmail(string $email): bool
    {
        foreach ($this->users as $key => $user) {
            if ($user->getEmail() === $email) {
                unset($this->users[$key]);
                $this->users = array_values($this->users); // Re-index the array
                return true;
            }
        }
        return false; // User not found
    }

    public function changePasswordByEmail(string $email, string $newPassword): bool
    {
        foreach ($this->users as $key => $user) {
            if ($user->getEmail() === $email) {
                $this->users[$key]->setPassword($newPassword); // Add setPassword() method in User class
                return true;
            }
        }
        return false; // User not found
    }

    
    public function CheckUserEmail(string $email): bool
    {
        foreach ($this->users as $user) {
            if ($user->getEmail() === $email) {
                return true;
            }
        }
        return false;
    }

    public function findUserByEmail(string $email)
    {
        foreach($this->users as $user) {
            if($user->getEmail() === $email) {
                return $user;
            }
        }
        return null;
    }

    public function GetMainPassword(string $email, string $password): string
    {
        foreach ($this->users as $user) {
            if ($user->getEmail() === $email) {
                return $user->checkPassword( $password );
            }
    }
    return null;
    }
    
}