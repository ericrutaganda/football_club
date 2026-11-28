<?php
declare(strict_types=1);
class UserController extends Controller {
    private User $model;

    public function __construct() {
        $this->model = new User();
    }

    public function index(): void {
        require_manager();
        $search = query_string('search');
        $this->view('users/index', [
            'title' => 'Staff accounts',
            'users' => $this->model->allAccounts($search),
            'search' => $search
        ]);
    }

    public function form(): void {
        require_manager();
        $id = request_id($_GET, 'id');
        if ($id === false) {
            http_response_code(400);
            exit('Invalid staff account ID.');
        }
        $user = $id === null ? null : $this->model->find($id);
        if ($id !== null && $user === null) {
            http_response_code(404);
            exit('Staff account not found.');
        }
        $this->view('users/form', [
            'title' => $id === null ? 'Create staff account' : 'Edit staff account',
            'user' => $user
        ]);
    }

    public function save(): void {
        require_manager();
        verify_csrf();
        $id = request_id($_POST, 'id');
        $username = post('username');
        $email = post('email');
        $password = post_raw('password');
        $status = post('status', 'active');
        $existing = $id === null || $id === false ? null : $this->model->find($id);

        if ($id === false || ($id !== null && $existing === null)) {
            http_response_code($id === false ? 400 : 404);
            exit($id === false ? 'Invalid staff account ID.' : 'Staff account not found.');
        }
        if ($username === '' || strlen($username) > 100 || !filter_var($email, FILTER_VALIDATE_EMAIL)
            || strlen($email) > 150 || !in_array($status, ['active', 'inactive'], true)
            || ($id === null && $password === '')
            || ($password !== '' && (strlen($password) < 12 || strlen($password) > 72))) {
            flash('error', 'Enter a username, valid email, account status, and a password of 12 to 72 bytes for new accounts or password resets.');
            redirect('index.php?route=users/form' . ($id !== null ? '&id=' . $id : ''));
        }
        if ($this->model->usernameOrEmailExists($username, $email, $id)) {
            flash('error', 'That username or email is already in use.');
            redirect('index.php?route=users/form' . ($id !== null ? '&id=' . $id : ''));
        }

        $this->model->saveStaff($username, $email, $password === '' ? null : $password, $status, $id);
        log_activity(($id === null ? 'Staff account created: ' : 'Staff account updated: ') . $username);
        flash('success', $id === null ? 'Staff account created.' : 'Staff account updated.');
        redirect('index.php?route=users');
    }
}
