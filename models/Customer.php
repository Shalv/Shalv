<?php
class Customer extends BaseModel {
    public function all(): array { return $this->db->query('SELECT c.*, COALESCE(ct.balance_hours,0) balance_hours FROM customers c LEFT JOIN contracts ct ON ct.customer_id=c.id AND ct.status="active" ORDER BY c.company_name')->fetchAll(); }
    public function find(int $id): ?array { $s=$this->db->prepare('SELECT * FROM customers WHERE id=:id'); $s->execute(['id'=>$id]); return $s->fetch() ?: null; }
    public function create(array $d): int { $s=$this->db->prepare('INSERT INTO customers(customer_code,company_name,gst_number,pan_number,address,city,state,country,pincode,primary_contact,designation,mobile,email,status,logo_path) VALUES(:customer_code,:company_name,:gst_number,:pan_number,:address,:city,:state,:country,:pincode,:primary_contact,:designation,:mobile,:email,:status,:logo_path)'); $s->execute($d); return (int)$this->db->lastInsertId(); }
}
