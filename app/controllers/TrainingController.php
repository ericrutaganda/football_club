<?php
declare(strict_types=1);
class TrainingController extends Controller {
    private Training $model;
    public function __construct(){ $this->model=new Training(); }
    public function index(): void{
        require_login();
        $search=query_string('search');
        $this->view('trainings/index',['title'=>'Training','trainings'=>$this->model->all($search),'search'=>$search]);
    }
    public function form(): void{
        require_manager();
        $id=request_id($_GET,'id');
        if($id===false){http_response_code(400);exit('Invalid training session ID.');}
        $id=$id??0;
        $training=$id?$this->model->find($id):null;
        if($id&&!$training){http_response_code(404);exit('Training session not found.');}
        $this->view('trainings/form',['title'=>$id?'Edit training':'Add training','training'=>$training]);
    }
    public function save(): void{
        require_manager();verify_csrf();
        $date=parse_datetime_local(post('training_date'));
        $d=['title'=>post('title'),'training_date'=>$date,'location'=>post('location'),'coach'=>post('coach'),'notes'=>post('notes'),'focus_area'=>post('focus_area')];
        $id=request_id($_POST,'id');
        if($d['title']===''||strlen($d['title'])>150||$date===null||$d['location']===''||strlen($d['location'])>150||strlen($d['coach'])>120||strlen($d['focus_area'])>255||strlen($d['notes'])>65535||$d['focus_area']===''||$id===false){
            flash('error','Enter a title, focus area, valid date and time, and location.');
            redirect('index.php?route=trainings/form'.(is_int($id)?'&id='.$id:''));
        }
        if($id!==null&&!$this->model->find($id)){http_response_code(404);exit('Training session not found.');}
        $this->model->save($d,$id);
        log_activity(($id === null ? 'Training added: ' : 'Training updated: ') . $d['title']);
        flash('success','Training saved.');redirect('index.php?route=trainings');
    }
    public function delete(): void{
        require_manager();verify_csrf();
        $id=request_id($_POST,'id');
        if($id===null||$id===false){http_response_code(400);exit('Invalid training session ID.');}
        $training=$this->model->find($id);
        if(!$training){http_response_code(404);exit('Training session not found.');}
        $this->model->delete($id);
        log_activity('Training deleted: ' . $training['title']);
        flash('success','Training deleted.');redirect('index.php?route=trainings');
    }
    public function attendance(): void {
        require_login();verify_csrf();
        $id=request_id($_POST,'id');
        $count=filter_var(post('attendance_count'),FILTER_VALIDATE_INT);
        if($id===null||$id===false||$count===false||$count<0||$count>9999){
            http_response_code(400);
            exit('Enter a valid training session and attendance count.');
        }
        $training=$this->model->find($id);
        if(!$training){http_response_code(404);exit('Training session not found.');}
        $this->model->recordAttendance($id,$count);
        log_activity('Training attendance recorded: ' . $training['title'] . ' (' . $count . ')');
        flash('success','Training attendance recorded.');
        redirect('index.php?route=trainings');
    }
}
