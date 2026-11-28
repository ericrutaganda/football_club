<?php
declare(strict_types=1);
class Player {
    private PDO $db;
    public function __construct(){ $this->db = Database::connection(); }
    public function all(string $search = '', string $position = ''): array {
        $conditions = [];
        $parameters = [];
        if ($search !== '') {
            $conditions[] = 'full_name LIKE ?';
            $parameters[] = '%' . $search . '%';
        }
        if (in_array($position, array_merge(player_positions(), legacy_player_positions()), true)) {
            $conditions[] = 'position = ?';
            $parameters[] = $position;
        }
        $sql = 'SELECT * FROM players' . ($conditions ? ' WHERE ' . implode(' AND ', $conditions) : '') . ' ORDER BY full_name';
        $statement = $this->db->prepare($sql);
        $statement->execute($parameters);
        return $statement->fetchAll();
    }
    public function find(int $id): ?array { $s=$this->db->prepare('SELECT * FROM players WHERE id=?');$s->execute([$id]);return $s->fetch() ?: null; }
    public function save(array $d, ?int $id=null): void {
        if ($id) { $s=$this->db->prepare('UPDATE players SET full_name=?,position=?,jersey_no=?,dob=?,phone=?,status=? WHERE id=?');$s->execute([$d['full_name'],$d['position'],$d['jersey_no'],$d['dob'] ?: null,$d['phone'],$d['status'],$id]);}
        else { $s=$this->db->prepare('INSERT INTO players(full_name,position,jersey_no,dob,phone,status) VALUES(?,?,?,?,?,?)');$s->execute([$d['full_name'],$d['position'],$d['jersey_no'],$d['dob'] ?: null,$d['phone'],$d['status']]);}
    }
    public function delete(int $id): void { $s=$this->db->prepare('DELETE FROM players WHERE id=?');$s->execute([$id]); }
}
