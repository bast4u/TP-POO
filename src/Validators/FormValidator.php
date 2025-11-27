<?php

namespace App\Validators;

use App\Models\User;

class FormValidator
{
    private $errors = [];

    /**
     * Valide un email
     */
    public function validateEmail($email)
    {
        if (empty($email)) {
            $this->errors[] = "L'email est requis.";
            return false;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->errors[] = "L'email n'est pas valide.";
            return false;
        }

        return true;
    }

    public function validateUniqueEmail($email)
    {
        if (User::findByEmail($email) !== null) {
            $this->errors[] = "Cet email est déjà utilisé.";
            return false;
        }
        return true;
    }

    /**
     * Valide un mot de passe
     */
    public function validatePassword($password)
    {
        if (empty($password)) {
            $this->errors[] = "Le mot de passe est requis.";
            return false;
        }

        if (iconv_strlen($password) < 8) {
            $this->errors[] = "Le mot de passe doit contenir au moins 8 caractères.";
            return false;
        }

        return true;
    }

    /**
     * Vérifie que deux mots de passe correspondent
     */
    public function validatePasswordMatch($password, $confirmPassword)
    {
        if ($password !== $confirmPassword) {
            $this->errors[] = "Les mots de passe ne correspondent pas.";
            return false;
        }

        return true;
    }

    /**
     * Récupère toutes les erreurs
     */
    public function getErrors()
    {
        return $this->errors;
    }

    /**
     * Vérifie s'il y a des erreurs
     */
    public function hasErrors()
    {
        return !empty($this->errors);
    }
}
