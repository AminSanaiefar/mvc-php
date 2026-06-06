<?php

class User {
    private $table = 'users';
    private $uploadDir = 'uploads/users/';

    public $id;
    public $username;
    public $email;
    public $password;
    public $first_name;
    public $last_name;
    public $phone;
    public $birthday;
    public $organization;
    public $location;
    public $profile_image;
    public $created_at;
    public $updated_at;
    private $conn;
    public function __construct() {
        $this->conn = Database::getInstance()->getConnection();
    }

    public function store () {
        $query = "INSERT INTO $this->table (username, password, email) VALUES (:username, :password, :email)";
        $stmt = $this->conn->prepare($query);
        $this->username = sanitize($this->username);
        $this->email = sanitize($this->email);
        $this->password = sanitize($this->password);
        $hashedPassword = password_hash($this->password, PASSWORD_BCRYPT);

        $stmt->bindParam(':username', $this->username);
        $stmt->bindParam(':email', $this->email);
        $stmt->bindParam(':password', $hashedPassword);
        return $stmt->execute();
    }

    public function login() {
        $query = "SELECT * FROM $this->table WHERE email = :email";
        $this->email = sanitize($this->email);
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':email', $this->email);
        $stmt->execute();
        $dbUser = $stmt->fetch(PDO::FETCH_OBJ);

        if($dbUser && password_verify($this->password, $dbUser->password)) {
            $this->id = $dbUser->id;
            $this->username = $dbUser->username;
            $this->email = $dbUser->email;
            $this->first_name = $dbUser->first_name;
            $this->last_name = $dbUser->last_name;
            $this->phone = $dbUser->phone;
            $this->birthday = $dbUser->birthday;
            $this->organization = $dbUser->organization;
            $this->location = $dbUser->location;
            $this->profile_image = $dbUser->profile_image;
            $this->created_at = $dbUser->created_at;
            $this->updated_at = $dbUser->updated_at;
            return true;
        }
        return false;
    }

    public function getUserById($userId) {
        $query = "SELECT * FROM " . $this->table . " WHERE id = :userId";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':userId', $userId);
        $result = $stmt->execute();
        if ($result) {
            return $stmt->fetch(PDO::FETCH_OBJ);
        }
        return false;
    }

    public function update($userId, $data) {
        $fields = [];
        // creating Fields To prepare the statement
        foreach($data as $key => $value) {
            $fields[] = "{$key} = :{$key}";
        }

        $query = "UPDATE ".$this->table." SET " . implode(',', $fields) . " WHERE id = :userId";
        $stmt = $this->conn->prepare($query);

        // Binding parameters
        foreach($data as $key => $value) {
            if ($value === '') {
                $stmt->bindValue(':' . $key, null, PDO::PARAM_NULL);
            } else {
                $stmt->bindValue(':' . $key, $value);
            }
        }
        $stmt->bindValue(':userId', $userId, PDO::PARAM_INT);
        return $stmt->execute();
    }
    public function handleImageUpload($image) {

        if ($image['error'] === 0) {
            $targetFile = $this->uploadDir.DIRECTORY_SEPARATOR.basename($image['name']);
            $fileType = pathinfo($targetFile, PATHINFO_EXTENSION);
            if (in_array($fileType, array("jpg", "jpeg", "png", "gif"))) {
                if ($image['size'] <= 2100000) {
                    $targetFile = $targetFile . uniqid("", true) . "-" . time() . "." . $fileType;
                    if (move_uploaded_file($image['tmp_name'], $targetFile)) {
                        return $targetFile;
                    } else {
                        return "error: Profile image could not be uploaded. ".$targetFile;
                    }
                } else {
                    return "error: Image size is bigger than 2MB.";
                }
            } else {
                return "error: Image format not allowed. allowed formats: jpg, jpeg, png, gif.";
            }
        } else {
            return "error: image could not be uploaded. code: ".$image['error'];
        }
    }

    public function updatePassword($userId, $newPassword) {
        $hashedPassword = password_hash($newPassword, PASSWORD_BCRYPT);
        $query = "UPDATE {$this->table} SET password = :newPassword WHERE id = :userId";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':newPassword', $hashedPassword, PDO::PARAM_STR);
        $stmt->bindParam(':userId', $userId, PDO::PARAM_INT);
        return $stmt->execute();
    }
}