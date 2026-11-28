<?php
declare(strict_types=1);
class Training {
    private PDO $db;
    public function __construct(){ $this->db=Database::connection(); }
    public function all(string $search = ''): array {
        $sql = 'SELECT * FROM trainings';
        $parameters = [];
        if ($search !== '') {
            $sql .= ' WHERE title LIKE ? OR focus_area LIKE ? OR coach LIKE ?';
            $term = '%' . $search . '%';
            $parameters = [$term, $term, $term];
        }
        $statement = $this->db->prepare($sql . ' ORDER BY training_date DESC');
        $statement->execute($parameters);
        return $statement->fetchAll();
    }
    public function find(int $id): ?array{$s=$this->db->prepare('SELECT * FROM trainings WHERE id=?');$s->execute([$id]);return $s->fetch() ?: null;}
    public function save(array $d, ?int $id=null): void{
        if($id){$s=$this->db->prepare('UPDATE trainings SET title=?,training_date=?,location=?,coach=?,notes=?,focus_area=? WHERE id=?');$s->execute([$d['title'],$d['training_date'],$d['location'],$d['coach'],$d['notes'],$d['focus_area'],$id]);}
        else{$s=$this->db->prepare('INSERT INTO trainings(title,training_date,location,coach,notes,focus_area) VALUES(?,?,?,?,?,?)');$s->execute([$d['title'],$d['training_date'],$d['location'],$d['coach'],$d['notes'],$d['focus_area']]);}
    }
    public function delete(int $id): void{$s=$this->db->prepare('DELETE FROM trainings WHERE id=?');$s->execute([$id]);}
    public function recordAttendance(int $id, int $count): bool {
        $statement = $this->db->prepare('UPDATE trainings SET attendance_count = ? WHERE id = ?');
        $statement->execute([$count, $id]);
        return $statement->rowCount() > 0;
    }
}
