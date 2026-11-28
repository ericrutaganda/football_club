<?php
declare(strict_types=1);
class DashboardController extends Controller {
    public function index(): void {
        require_login();
        $db=Database::connection();
        $stats=[
            'players'=>(int)$db->query('SELECT COUNT(*) FROM players')->fetchColumn(),
            'staff'=>(int)$db->query("SELECT COUNT(*) FROM users WHERE role='staff'")->fetchColumn(),
            'upcoming'=>(int)$db->query("SELECT COUNT(*) FROM matches WHERE status='scheduled' AND match_date >= NOW()")->fetchColumn(),
            'completed'=>(int)$db->query("SELECT COUNT(*) FROM matches WHERE status='completed'")->fetchColumn(),
            'trainings'=>(int)$db->query('SELECT COUNT(*) FROM trainings')->fetchColumn()
        ];
        $upcoming=$db->query("SELECT * FROM matches WHERE match_date >= NOW() AND status='scheduled' ORDER BY match_date LIMIT 5")->fetchAll();
        $activity=$db->query('SELECT actor_username, activity, created_at FROM activity_logs ORDER BY created_at DESC, id DESC LIMIT 8')->fetchAll();
        $this->view('dashboard/index',['title'=>'Dashboard','stats'=>$stats,'upcoming'=>$upcoming,'activity'=>$activity]);
    }
}
