<?php
class Worklog extends BaseModel { public function create(array $d): int { $s=$this->db->prepare('INSERT INTO worklogs(ticket_id,engineer_id,work_date,start_time,end_time,hours_spent,activity_notes,billable) VALUES(:ticket_id,:engineer_id,:work_date,:start_time,:end_time,:hours_spent,:activity_notes,:billable)'); $s->execute($d); return (int)$this->db->lastInsertId(); } }
