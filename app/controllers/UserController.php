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
        $position = post('position');
        $password = post_raw('password');
        $status = post('status', 'active');
        $existing = $id === null || $id === false ? null : $this->model->find($id);

        if ($id === false || ($id !== null && $existing === null)) {
            http_response_code($id === false ? 400 : 404);
            exit($id === false ? 'Invalid staff account ID.' : 'Staff account not found.');
        }
        if ($username === '' || strlen($username) > 100 || !filter_var($email, FILTER_VALIDATE_EMAIL)
            || strlen($email) > 150 || !in_array($status, ['active', 'inactive'], true)
            || !in_array($position, staff_positions(), true)
            || ($id === null && $password === '')
            || ($password !== '' && !valid_temporary_password($password))) {
            flash('error', 'Enter a username, valid email and staff position. Temporary passwords must be at least 8 characters and include uppercase, lowercase, a number and a symbol.');
            redirect('index.php?route=users/form' . ($id !== null ? '&id=' . $id : ''));
        }
        if ($this->model->usernameOrEmailExists($username, $email, $id)) {
            flash('error', 'That username or email is already in use.');
            redirect('index.php?route=users/form' . ($id !== null ? '&id=' . $id : ''));
        }

        $this->model->saveStaff($username, $email, $position, $password === '' ? null : $password, $status, $id);
        log_activity(($id === null ? 'Staff account created: ' : 'Staff account updated: ') . $username);
        flash('success', $id === null ? 'Staff account created.' : 'Staff account updated.');
        redirect('index.php?route=users');
    }

    public function delete(): void {
        require_manager();
        verify_csrf();
        $id = request_id($_POST, 'id');
        if ($id === null || $id === false) {
            http_response_code(400);
            exit('Invalid staff account ID.');
        }
        $user = $this->model->find($id);
        if ($user === null) {
            http_response_code(404);
            exit('Staff account not found.');
        }
        if ($this->model->deactivateStaff($id)) {
            log_activity('Staff account deactivated: ' . $user['username']);
            flash('success', 'Staff account deactivated. Its record was retained.');
        } else {
            flash('success', 'Staff account was already inactive. Its record was retained.');
        }
        redirect('index.php?route=users');
    }
}
