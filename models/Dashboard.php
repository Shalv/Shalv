<?php
class Dashboard extends BaseModel {
    public function admin(): array { return ['customers'=>$this->db->query('SELECT COUNT(*) c FROM customers')->fetch()['c'], 'open'=>$this->db->query('SELECT COUNT(*) c FROM tickets WHERE status NOT IN ("closed","resolved")')->fetch()['c'], 'resolved'=>$this->db->query('SELECT COUNT(*) c FROM tickets WHERE status IN ("closed","resolved")')->fetch()['c'], 'remaining'=>$this->db->query('SELECT COALESCE(SUM(balance_hours),0) c FROM contracts WHERE status="active"')->fetch()['c']]; }
    public function customer(int $id): array { $s=$this->db->prepare('SELECT COUNT(*) total, SUM(status NOT IN ("closed","resolved")) open, SUM(status="closed") closed FROM tickets WHERE customer_id=:id'); $s->execute(['id'=>$id]); $k=$s->fetch(); $c=(new Contract())->activeForCustomer($id); return ['tickets'=>$k,'contract'=>$c]; }
}
