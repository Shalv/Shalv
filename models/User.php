<?php
class User extends BaseModel {
    public function findByEmail(string $email): ?array { $s=$this->db->prepare('SELECT u.*, r.name role FROM users u JOIN roles r ON r.id=u.role_id WHERE u.email=:email AND u.active=1'); $s->execute(['email'=>$email]); return $s->fetch() ?: null; }
    public function create(array $d): int { $s=$this->db->prepare('INSERT INTO users(role_id,customer_id,name,email,password_hash,active) VALUES(:role_id,:customer_id,:name,:email,:password_hash,1)'); $s->execute($d); return (int)$this->db->lastInsertId(); }
}
