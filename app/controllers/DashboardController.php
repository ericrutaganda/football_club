<?php
declare(strict_types=1);
class DashboardController extends Controller {
    public function index(): void {
        require_login();
        $db=Database::connection();
        $isManager=is_manager();
        $stats=[
            'players'=>(int)$db->query('SELECT COUNT(*) FROM players')->fetchColumn(),
            'staff'=>(int)$db->query("SELECT COUNT(*) FROM users WHERE role='staff'")->fetchColumn(),
            'upcoming'=>(int)$db->query("SELECT COUNT(*) FROM matches WHERE status='scheduled' AND match_date >= NOW()")->fetchColumn(),
            'completed'=>(int)$db->query("SELECT COUNT(*) FROM matches WHERE status='completed'")->fetchColumn(),
            'trainings'=>(int)$db->query('SELECT COUNT(*) FROM trainings')->fetchColumn(),
            'upcomingTrainings'=>(int)$db->query('SELECT COUNT(*) FROM trainings WHERE training_date >= NOW()')->fetchColumn()
        ];
        $upcoming=$db->query("SELECT * FROM matches WHERE match_date >= NOW() AND status='scheduled' ORDER BY match_date LIMIT 5")->fetchAll();
        $upcomingTrainings=$db->query('SELECT title, training_date, location, focus_area FROM trainings WHERE training_date >= NOW() ORDER BY training_date LIMIT 4')->fetchAll();
        $activity=$isManager
            ? $db->query('SELECT actor_username, activity, created_at FROM activity_logs ORDER BY created_at DESC, id DESC LIMIT 8')->fetchAll()
            : [];
        $this->view('dashboard/index',[
            'title'=>'Dashboard',
            'isManager'=>$isManager,
            'stats'=>$stats,
            'upcoming'=>$upcoming,
            'upcomingTrainings'=>$upcomingTrainings,
            'activity'=>$activity
        ]);
    }
}
