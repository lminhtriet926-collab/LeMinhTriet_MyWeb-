<?php
require_once __DIR__ . "/../config/DatabasePDO.php";
require_once __DIR__ . "/../models/User.php";

class UserDAO
{
    private PDO $conn;

    public function __construct()
    {
        $this->conn = DatabasePDO::getConnection();
    }

    public function getAll(): array
    {
        $sql = "SELECT * FROM users ORDER BY id DESC";
        $stmt = $this->conn->query($sql);
        $users = [];

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $user = new User(
                $row["fullname"],
                $row["username"],
                $row["email"],
                $row["password_hash"]
            );
            $user->id = (int)$row["id"];
            $user->phone = $row["phone"];
            $user->address = $row["address"];
            $user->avatar = $row["avatar"];
            $user->role = $row["role"];
            $user->status = (int)$row["status"];
            $user->createdAt = $row["created_at"];
            $user->updatedAt = $row["updated_at"];
            $users[] = $user;
        }
        return $users;
    }

    public function getById(int $id): ?User
    {
        $sql = "SELECT * FROM users WHERE id = :id LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(["id" => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$row) {
            return null;
        }

        $user = new User(
            $row["fullname"],
            $row["username"],
            $row["email"],
            $row["password_hash"]
        );
        $user->id = (int)$row["id"];
        $user->phone = $row["phone"];
        $user->address = $row["address"];
        $user->avatar = $row["avatar"];
        $user->role = $row["role"];
        $user->status = (int)$row["status"];
        $user->createdAt = $row["created_at"];
        $user->updatedAt = $row["updated_at"];
        return $user;
    }

    public function insert(User $user): bool
    {
        $sql = "INSERT INTO users (fullname, username, email, password_hash, phone, address, avatar, role, status)
                VALUES (:fullname, :username, :email, :password_hash, :phone, :address, :avatar, :role, :status)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            "fullname" => $user->fullname,
            "username" => $user->username,
            "email" => $user->email,
            "password_hash" => password_hash($user->passwordHash, PASSWORD_DEFAULT),
            "phone" => $user->phone,
            "address" => $user->address,
            "avatar" => $user->avatar,
            "role" => $user->role,
            "status" => $user->status
        ]);
    }

    public function update(User $user): bool
    {
        if (!empty($user->passwordHash)) {
            $sql = "UPDATE users 
                    SET fullname = :fullname, username = :username, email = :email, 
                        password_hash = :password_hash, phone = :phone, address = :address, 
                        avatar = :avatar, role = :role, status = :status
                    WHERE id = :id";
            $params = [
                "fullname" => $user->fullname,
                "username" => $user->username,
                "email" => $user->email,
                "password_hash" => password_hash($user->passwordHash, PASSWORD_DEFAULT),
                "phone" => $user->phone,
                "address" => $user->address,
                "avatar" => $user->avatar,
                "role" => $user->role,
                "status" => $user->status,
                "id" => $user->id
            ];
        } else {
            $sql = "UPDATE users 
                    SET fullname = :fullname, username = :username, email = :email, 
                        phone = :phone, address = :address, avatar = :avatar, 
                        role = :role, status = :status
                    WHERE id = :id";
            $params = [
                "fullname" => $user->fullname,
                "username" => $user->username,
                "email" => $user->email,
                "phone" => $user->phone,
                "address" => $user->address,
                "avatar" => $user->avatar,
                "role" => $user->role,
                "status" => $user->status,
                "id" => $user->id
            ];
        }

        $stmt = $this->conn->prepare($sql);
        return $stmt->execute($params);
    }

    public function delete(int $id): bool
    {
        $sql = "DELETE FROM users WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(["id" => $id]);
        return $stmt->rowCount() > 0;
    }
}
