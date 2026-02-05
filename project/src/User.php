<?php

namespace Project7;

class User
{
    private string $firstName;
    private string $lastName;
    private string $email;
    private string $password;

    public function __construct(string $firstName, string $lastName, string $email, string $password)
    {
        $this->firstName = $firstName;
        $this->lastName = $lastName;
        $this->email = $email;
        $this->password = password_hash($password, PASSWORD_DEFAULT);
    }
    
    public function getEmail(): string
    {
        return $this->email;
    }
    public function checkPassword(string $password): bool
    {
        if(password_verify($password, $this->password))
        {
            return true;
        }else{
            return false;
        }
    }

    public function logout()
    {
        $_SESSION['user'] = null;
        unset($_SESSION['user']);
    }

        
    public function getPassword(): string
    {
        return $this->password;
    }

    public function setPassword(string $password): void
    {
    $this->password = $password;
    }

}