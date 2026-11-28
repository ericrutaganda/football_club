<?php
declare(strict_types=1);
class MatchModel {
    private PDO $db;
    public function __construct(){ $this->db=Database::connection(); }
    public function all(string $search = '', string $status = ''): array {
        $conditions = [];
        $parameters = [];
        if ($search !== '') {
            $conditions[] = '(opponent LIKE ? OR venue LIKE ? OR competition LIKE ?)';
            $term = '%' . $search . '%';
            $parameters = [$term, $term, $term];
        }
        if (in_array($status, ['scheduled', 'completed', 'cancelled'], true)) {
            $conditions[] = 'status = ?';
            $parameters[] = $status;
        }
        $sql = 'SELECT * FROM matches' . ($conditions ? ' WHERE ' . implode(' AND ', $conditions) : '') . ' ORDER BY match_date DESC';
        $statement = $this->db->prepare($sql);
        $statement->execute($parameters);
        return $statement->fetchAll();
    }
    public function find(int $id): ?array { $s=$this->db->prepare('SELECT * FROM matches WHERE id=?');$s->execute([$id]);return $s->fetch() ?: null; }
    public function save(array $d, ?int $id=null): void {
        if($id){$s=$this->db->prepare('UPDATE matches SET opponent=?,match_date=?,venue=?,competition=?,our_score=?,opponent_score=?,status=? WHERE id=?');$s->execute([$d['opponent'],$d['match_date'],$d['venue'],$d['competition'],$d['our_score'],$d['opponent_score'],$d['status'],$id]);}
        else{$s=$this->db->prepare('INSERT INTO matches(opponent,match_date,venue,competition,our_score,opponent_score,status) VALUES(?,?,?,?,?,?,?)');$s->execute([$d['opponent'],$d['match_date'],$d['venue'],$d['competition'],$d['our_score'],$d['opponent_score'],$d['status']]);}
    }
    public function delete(int $id): void{$s=$this->db->prepare('DELETE FROM matches WHERE id=?');$s->execute([$id]);}
}
