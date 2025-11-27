<?php

namespace App\Models;

use App\Database\Connection;

class User
{
    private $id = null;
    private $email;
    private $password;

    // Getters
    // Pour la session
    public function getId()
    {
        return $this->id;
    }

    public function getEmail()
    {
        return $this->email;
    }

    // Setters
    public function setEmail($email)
    {
        $this->email = $email;
    }

    public function setPassword($password)
    {
        $this->password = password_hash($password, PASSWORD_DEFAULT);
        return $this;
    }

    public function save()
    {
        $pdo = Connection::getInstance();
        $sql = "INSERT INTO users (email, password) VALUES (:email, :password)";
        $stmt = $pdo->prepare($sql);

        if ($stmt->execute([
            ':email' => $this->email,
            ':password' => $this->password
        ])) {
            // id pour la session lors de l'inscription / connexion
            $this->id = $pdo->lastInsertId();
            return true;
        }

        return false;
    }

    public static function findByEmail($email)
    {
        $pdo = Connection::getInstance();

        $sql = "SELECT * FROM users WHERE email = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$email]);

        $data = $stmt->fetch();

        if (!$data) {
            return null;
        }

        $user = new self();
        $user->id = $data['id'];
        $user->email = $data['email'];
        $user->password = $data['password'];

        return $user;
    }

    public static function findById($id)
    {
        $pdo = Connection::getInstance();

        $sql = "SELECT * FROM users WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id]);

        $data = $stmt->fetch();

        if (!$data) {
            return null;
        }

        $user = new self();
        $user->id = $data['id'];
        $user->email = $data['email'];
        $user->password = $data['password'];

        return $user;
    }

    public function verifyPassword($password)
    {
        return password_verify($password, $this->password);
    }
}
