<?php
declare(strict_types=1);
require_once __DIR__ . '/lib.php';
require_once __DIR__ . '/layout.php';

$page = $_GET['page'] ?? 'dashboard';

if ($page === 'login') {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        csrf_check();
        $email = strtolower(post('email'));
        $u = one('SELECT id,name,email,password_hash,role,active FROM users WHERE email=?', [$email]);
        if (!$u || !$u['active'] || !password_verify(post('password'), $u['password_hash'])) {
            set_flash('error', 'Invalid email or password.');
            redirect('login');
        }
        session_regenerate_id(true);
        $_SESSION['user'] = ['id'=>$u['id'],'name'=>$u['name'],'email'=>$u['email'],'role'=>$u['role']];
        redirect('dashboard');
    }
    ?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Login · <?= e(APP_NAME) ?></title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link href="style.css" rel="stylesheet"></head><body class="d-flex align-items-center min-vh-100"><div class="container"><div class="col-md-5 mx-auto card p-4"><h3><?= e(APP_NAME) ?></h3><p class="text-muted">Sign in with a demo account.</p><?php if($m=flash('error')):?><div class="alert alert-danger"><?=e($m)?></div><?php endif;?><form method="post"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><label class="form-label">Email</label><input class="form-control mb-3" name="email" type="email" required><label class="form-label">Password</label><input class="form-control mb-3" name="password" type="password" required><button class="btn btn-primary w-100">Sign in</button></form><div class="small text-muted mt-3">Demo: admin@academy.test / Admin123!<br>reception@academy.test / Staff123!<br>instructor@academy.test / Staff123!</div></div></div></body></html>
<?php exit;
}

if ($page === 'logout') {
    $_SESSION = [];
    session_destroy();
    header('Location: index.php?page=login');
    exit;
}

$u = require_login();
if ($page === 'dashboard') {
    render_header('Dashboard', $u);
    $stats = [
        'students' => one('SELECT COUNT(*) c FROM students')['c'],
        'batches' => one('SELECT COUNT(*) c FROM batches WHERE active=1')['c'],
        'enrollments' => one('SELECT COUNT(*) c FROM enrollments WHERE status="active"')['c'],
        'outstanding' => one('SELECT COALESCE(SUM(e.agreed_fee-COALESCE(p.paid,0)),0) c FROM enrollments e LEFT JOIN (SELECT enrollment_id,SUM(amount) paid FROM payments GROUP BY enrollment_id)p ON p.enrollment_id=e.id WHERE e.status="active"')['c'],
    ];
    $alerts = all('SELECT e.id,s.name,b.batch_code,e.agreed_fee-COALESCE(p.paid,0) balance FROM enrollments e JOIN students s ON s.id=e.student_id JOIN batches b ON b.id=e.batch_id LEFT JOIN (SELECT enrollment_id,SUM(amount) paid FROM payments GROUP BY enrollment_id)p ON p.enrollment_id=e.id WHERE e.status="active" AND e.agreed_fee>COALESCE(p.paid,0) ORDER BY balance DESC LIMIT 5');
    ?>
    <h2>Dashboard</h2><div class="row g-3 my-2">
      <?php foreach(['students'=>'Students','batches'=>'Active batches','enrollments'=>'Active enrollments','outstanding'=>'Outstanding fees'] as $k=>$label): ?>
      <div class="col-md-3"><div class="card p-3"><div class="text-muted"><?=e($label)?></div><div class="stat"><?= $k==='outstanding'?'Rs. '.money((float)$stats[$k]):e((string)$stats[$k]) ?></div></div></div>
      <?php endforeach;?>
    </div>
    <div class="card p-3 mt-4"><h5>Outstanding fee alerts</h5><div class="table-responsive"><table class="table"><thead><tr><th>Student</th><th>Batch</th><th>Balance</th></tr></thead><tbody><?php foreach($alerts as $a):?><tr><td><?=e($a['name'])?></td><td><?=e($a['batch_code'])?></td><td>Rs. <?=money((float)$a['balance'])?></td></tr><?php endforeach;?></tbody></table></div></div>
    <?php
    render_footer(); exit;
}

if ($page === 'courses') {
    require_role(['admin','receptionist']);
    if ($_SERVER['REQUEST_METHOD']==='POST') {
        csrf_check(); $action=post('action');
        if ($action==='save') {
            $name=post('name'); $duration=post('duration'); $fee=post('fee');
            if ($name==='' || !is_numeric($fee) || (float)$fee<0) { set_flash('error','Valid course name and fee required.'); redirect('courses'); }
            if(post('id')) query('UPDATE courses SET name=?,duration=?,fee=? WHERE id=?',[$name,$duration,$fee,(int)post('id')]);
            else query('INSERT INTO courses(name,duration,fee) VALUES(?,?,?)',[$name,$duration,$fee]);
            set_flash('success','Course saved.'); redirect('courses');
        }
        if ($action==='toggle') { query('UPDATE courses SET active=IF(active=1,0,1) WHERE id=?',[(int)post('id')]); set_flash('success','Course status changed.'); redirect('courses'); }
    }
    render_header('Courses',$u); $rows=all('SELECT * FROM courses ORDER BY name');
    ?>
    <div class="d-flex justify-content-between"><h2>Courses</h2><button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#courseModal">Add course</button></div>
    <div class="card p-3 mt-3"><table class="table"><thead><tr><th>Name</th><th>Duration</th><th>Fee</th><th>Status</th><th>Action</th></tr></thead><tbody><?php foreach($rows as $r):?><tr><td><?=e($r['name'])?></td><td><?=e($r['duration'])?></td><td>Rs. <?=money((float)$r['fee'])?></td><td><?=status_badge($r['active']?'active':'inactive')?></td><td><button class="btn btn-sm btn-outline-primary" onclick='editCourse(<?=json_encode($r)?>)'>Edit</button><form method="post" class="d-inline"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><input type="hidden" name="action" value="toggle"><input type="hidden" name="id" value="<?=$r['id']?>"><button class="btn btn-sm btn-outline-secondary">Toggle</button></form></td></tr><?php endforeach;?></tbody></table></div>
    <div class="modal" id="courseModal"><div class="modal-dialog"><form method="post" class="modal-content"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><input type="hidden" name="action" value="save"><input type="hidden" name="id" id="course-id"><div class="modal-header"><h5>Course</h5></div><div class="modal-body"><label>Name</label><input class="form-control mb-2" name="name" id="course-name" required><label>Duration</label><input class="form-control mb-2" name="duration" id="course-duration" required><label>Fee</label><input class="form-control" name="fee" id="course-fee" type="number" min="0" step=".01" required></div><div class="modal-footer"><button class="btn btn-primary">Save</button></div></form></div></div>
    <script>function editCourse(r){document.getElementById('course-id').value=r.id;document.getElementById('course-name').value=r.name;document.getElementById('course-duration').value=r.duration;document.getElementById('course-fee').value=r.fee;new bootstrap.Modal(document.getElementById('courseModal')).show()}</script>
    <?php render_footer(); exit;
}

if ($page === 'batches') {
    require_role(['admin','receptionist']);
    if ($_SERVER['REQUEST_METHOD']==='POST') {
        csrf_check();
        if(post('action')==='save') {
            $params=[post('batch_code'),(int)post('course_id'),(int)post('instructor_id'),post('start_date'),post('end_date'),(int)post('capacity')];
            if(post('id')) query('UPDATE batches SET batch_code=?,course_id=?,instructor_id=?,start_date=?,end_date=?,capacity=? WHERE id=?',array_merge($params,[(int)post('id')]));
            else query('INSERT INTO batches(batch_code,course_id,instructor_id,start_date,end_date,capacity) VALUES(?,?,?,?,?,?)',$params);
            set_flash('success','Batch saved.'); redirect('batches');
        }
    }
    render_header('Batches',$u); $rows=all('SELECT b.*,c.name course,i.name instructor FROM batches b JOIN courses c ON c.id=b.course_id JOIN instructors i ON i.id=b.instructor_id ORDER BY b.start_date DESC'); $courses=all('SELECT id,name FROM courses WHERE active=1'); $instructors=all('SELECT id,name FROM instructors');
    ?>
    <div class="d-flex justify-content-between"><h2>Batches</h2><button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#batchModal">Add batch</button></div><div class="card p-3 mt-3"><table class="table"><thead><tr><th>Code</th><th>Course</th><th>Instructor</th><th>Dates</th><th>Capacity</th><th>Action</th></tr></thead><tbody><?php foreach($rows as $r):?><tr><td><?=e($r['batch_code'])?></td><td><?=e($r['course'])?></td><td><?=e($r['instructor'])?></td><td><?=e($r['start_date'])?>–<?=e($r['end_date'])?></td><td><?=$r['capacity']?></td><td><button class="btn btn-sm btn-outline-primary" onclick='editBatch(<?=json_encode($r)?>)'>Edit</button></td></tr><?php endforeach;?></tbody></table></div>
    <div class="modal" id="batchModal"><div class="modal-dialog"><form method="post" class="modal-content"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><input type="hidden" name="action" value="save"><input type="hidden" name="id" id="batch-id"><div class="modal-body"><label>Batch code</label><input class="form-control mb-2" name="batch_code" id="batch-code" required><label>Course</label><select class="form-control mb-2" name="course_id" id="batch-course" required><?php foreach($courses as $c):?><option value="<?=$c['id']?>"><?=e($c['name'])?></option><?php endforeach;?></select><label>Instructor</label><select class="form-control mb-2" name="instructor_id" id="batch-instructor" required><?php foreach($instructors as $i):?><option value="<?=$i['id']?>"><?=e($i['name'])?></option><?php endforeach;?></select><label>Start</label><input class="form-control mb-2" name="start_date" id="batch-start" type="date" required><label>End</label><input class="form-control mb-2" name="end_date" id="batch-end" type="date" required><label>Capacity</label><input class="form-control" name="capacity" id="batch-capacity" type="number" min="1" required></div><div class="modal-footer"><button class="btn btn-primary">Save</button></div></form></div></div>
    <script>function editBatch(r){document.getElementById('batch-id').value=r.id;document.getElementById('batch-code').value=r.batch_code;document.getElementById('batch-course').value=r.course_id;document.getElementById('batch-instructor').value=r.instructor_id;document.getElementById('batch-start').value=r.start_date;document.getElementById('batch-end').value=r.end_date;document.getElementById('batch-capacity').value=r.capacity;new bootstrap.Modal(document.getElementById('batchModal')).show()}</script>
    <?php render_footer(); exit;
}

if ($page === 'students') {
    require_role(['admin','receptionist']);
    if ($_SERVER['REQUEST_METHOD']==='POST') {
        csrf_check(); $name=post('name'); $phone=post('phone'); $no=post('student_no');
        if($name==='' || $no==='') {set_flash('error','Student number and name required.');redirect('students');}
        query('INSERT INTO students(student_no,name,phone) VALUES(?,?,?)',[$no,$name,$phone]); set_flash('success','Student registered.'); redirect('students');
    }
    render_header('Students',$u); $search=$_GET['q']??''; $rows=all('SELECT * FROM students WHERE student_no LIKE ? OR name LIKE ? OR phone LIKE ? ORDER BY name LIMIT 50',['%'.$search.'%','%'.$search.'%','%'.$search.'%']);
    ?>
    <h2>Students</h2><form class="d-flex gap-2 my-3"><input type="hidden" name="page" value="students"><input class="form-control" name="q" value="<?=e($search)?>" placeholder="Search code, name or phone"><button class="btn btn-secondary">Search</button></form><div class="card p-3"><table class="table"><thead><tr><th>Student no.</th><th>Name</th><th>Phone</th></tr></thead><tbody><?php foreach($rows as $r):?><tr><td><?=e($r['student_no'])?></td><td><?=e($r['name'])?></td><td><?=e($r['phone'])?></td></tr><?php endforeach;?></tbody></table></div><form method="post" class="card p-3 mt-3"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><h5>Register student</h5><input class="form-control mb-2" name="student_no" placeholder="Student number" required><input class="form-control mb-2" name="name" placeholder="Full name" required><input class="form-control mb-2" name="phone" placeholder="Phone"><button class="btn btn-primary">Register</button></form>
    <?php render_footer(); exit;
}

if ($page === 'admissions') {
    require_role(['admin','receptionist']);
    if ($_SERVER['REQUEST_METHOD']==='POST') {
        csrf_check(); $student=(int)post('student_id'); $batch=(int)post('batch_id');
        $b=one('SELECT b.*,c.fee FROM batches b JOIN courses c ON c.id=b.course_id WHERE b.id=?',[$batch]);
        $count=(int)one('SELECT COUNT(*) c FROM enrollments WHERE batch_id=? AND status!="cancelled"',[$batch])['c'];
        if(!$b || $count >= (int)$b['capacity']) {set_flash('error','Batch not found or full.');redirect('admissions');}
        if(one('SELECT id FROM enrollments WHERE student_id=? AND batch_id=? AND status!="cancelled"',[$student,$batch])) {set_flash('error','Student already enrolled in this batch.');redirect('admissions');}
        query('INSERT INTO enrollments(student_id,batch_id,enrolled_on,agreed_fee,status) VALUES(?, ?, CURDATE(), ?, "active")',[$student,$batch,$b['fee']]); set_flash('success','Admission saved.'); redirect('admissions');
    }
    render_header('Admissions',$u); $rows=all('SELECT e.*,s.student_no,s.name student,b.batch_code,c.name course FROM enrollments e JOIN students s ON s.id=e.student_id JOIN batches b ON b.id=e.batch_id JOIN courses c ON c.id=b.course_id ORDER BY e.id DESC'); $students=all('SELECT id,student_no,name FROM students ORDER BY name'); $batches=all('SELECT b.id,b.batch_code,c.name course FROM batches b JOIN courses c ON c.id=b.course_id WHERE b.active=1');
    ?>
    <h2>Admissions</h2><form method="post" class="card p-3 my-3"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><div class="row g-2"><div class="col-md-5"><select class="form-control" name="student_id" required><option value="">Select student</option><?php foreach($students as $s):?><option value="<?=$s['id']?>"><?=e($s['student_no'].' — '.$s['name'])?></option><?php endforeach;?></select></div><div class="col-md-5"><select class="form-control" name="batch_id" required><option value="">Select batch</option><?php foreach($batches as $b):?><option value="<?=$b['id']?>"><?=e($b['batch_code'].' — '.$b['course'])?></option><?php endforeach;?></select></div><div class="col-md-2"><button class="btn btn-primary w-100">Enroll</button></div></div></form><div class="card p-3"><table class="table"><thead><tr><th>Student</th><th>Batch</th><th>Course</th><th>Agreed fee</th><th>Status</th></tr></thead><tbody><?php foreach($rows as $r):?><tr><td><?=e($r['student'].' ('.$r['student_no'].')')?></td><td><?=e($r['batch_code'])?></td><td><?=e($r['course'])?></td><td>Rs. <?=money((float)$r['agreed_fee'])?></td><td><?=status_badge($r['status'])?></td></tr><?php endforeach;?></tbody></table></div>
    <?php render_footer(); exit;
}

if ($page === 'fees') {
    require_role(['admin','receptionist']);
    if ($_SERVER['REQUEST_METHOD']==='POST') {
        csrf_check(); $id=(int)post('enrollment_id'); $amount=(float)post('amount');
        $e=one('SELECT e.agreed_fee,COALESCE(SUM(p.amount),0) paid FROM enrollments e LEFT JOIN payments p ON p.enrollment_id=e.id WHERE e.id=? GROUP BY e.id,e.agreed_fee',[$id]);
        if(!$e || $amount<=0 || $amount > ((float)$e['agreed_fee']-(float)$e['paid'])) {set_flash('error','Payment invalid or overpaid.');redirect('fees');}
        $receipt='RCT-'.$date=date('Ymd').'-'.str_pad((string)$id,4,'0',STR_PAD_LEFT).'-'.random_int(100,999);
        query('INSERT INTO payments(enrollment_id,amount,paid_on,receipt_no) VALUES(?,?,CURDATE(),?)',[$id,$amount,$receipt]); set_flash('success','Payment saved. Receipt '.$receipt); redirect('fees');
    }
    render_header('Fees',$u); $rows=all('SELECT e.id,s.name student,b.batch_code,e.agreed_fee,COALESCE(SUM(p.amount),0) paid FROM enrollments e JOIN students s ON s.id=e.student_id JOIN batches b ON b.id=e.batch_id LEFT JOIN payments p ON p.enrollment_id=e.id GROUP BY e.id,s.name,b.batch_code,e.agreed_fee ORDER BY e.id DESC');
    ?>
    <h2>Fees</h2><div class="card p-3"><table class="table"><thead><tr><th>Student</th><th>Batch</th><th>Agreed</th><th>Paid</th><th>Balance</th><th>Payment</th></tr></thead><tbody><?php foreach($rows as $r):$bal=(float)$r['agreed_fee']-(float)$r['paid'];?><tr><td><?=e($r['student'])?></td><td><?=e($r['batch_code'])?></td><td><?=money((float)$r['agreed_fee'])?></td><td><?=money((float)$r['paid'])?></td><td><?=money($bal)?></td><td><?php if($bal>0):?><form method="post" class="d-flex gap-1"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><input type="hidden" name="enrollment_id" value="<?=$r['id']?>"><input class="form-control form-control-sm" name="amount" type="number" min=".01" max="<?=$bal?>" step=".01" required><button class="btn btn-sm btn-primary">Pay</button></form><?php else:?><?=status_badge('paid')?><?php endif;?></td></tr><?php endforeach;?></tbody></table></div>
    <?php render_footer(); exit;
}

if ($page === 'attendance') {
    require_role(['admin','instructor']);
    $assigned = $u['role']==='admin' ? '' : ' AND b.instructor_id=(SELECT id FROM instructors WHERE user_id='.$u['id'].')';
    $batches=all('SELECT b.id,b.batch_code FROM batches b WHERE b.active=1'.$assigned);
    $batch=(int)($_GET['batch_id']??($batches[0]['id']??0)); $date=$_GET['date']??date('Y-m-d');
    if($_SERVER['REQUEST_METHOD']==='POST') {
        csrf_check(); $batch=(int)post('batch_id'); $date=post('date');
        if($u['role']==='instructor' && !one('SELECT id FROM batches b JOIN instructors i ON i.id=b.instructor_id WHERE b.id=? AND i.user_id=?',[$batch,$u['id']])) {http_response_code(403);exit('Access denied.');}
        foreach($_POST['status']??[] as $enrollment=>$status) {
            if(!in_array($status,['present','absent','late'],true)) continue;
            if (one('SELECT id FROM attendance WHERE enrollment_id=? AND date=?',[(int)$enrollment,$date])) {
                set_flash('error','Duplicate attendance rejected for an enrollment/date.');
                redirect('attendance','', ['batch_id'=>$batch,'date'=>$date]);
            }
            query('INSERT INTO attendance(enrollment_id,date,status) VALUES(?,?,?)',[(int)$enrollment,$date,$status]);
        }
        set_flash('success','Attendance saved.'); redirect('attendance','', ['batch_id'=>$batch,'date'=>$date]);
    }
    render_header('Attendance',$u); $roster=all('SELECT e.id,s.name,COALESCE(a.status,"") status FROM enrollments e JOIN students s ON s.id=e.student_id LEFT JOIN attendance a ON a.enrollment_id=e.id AND a.date=? WHERE e.batch_id=? AND e.status="active" ORDER BY s.name',[$date,$batch]);
    ?>
    <h2>Attendance</h2><form class="row g-2 my-3"><input type="hidden" name="page" value="attendance"><div class="col-md-5"><select class="form-control" name="batch_id"><?php foreach($batches as $b):?><option value="<?=$b['id']?>" <?=$batch==$b['id']?'selected':''?>><?=e($b['batch_code'])?></option><?php endforeach;?></select></div><div class="col-md-4"><input class="form-control" type="date" name="date" value="<?=e($date)?>"></div><div class="col-md-3"><button class="btn btn-secondary w-100">Load roster</button></div></form><?php if($batch):?><form method="post" class="card p-3"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><input type="hidden" name="batch_id" value="<?=$batch?>"><input type="hidden" name="date" value="<?=e($date)?>"><table class="table"><thead><tr><th>Student</th><th>Status</th></tr></thead><tbody><?php foreach($roster as $r):?><tr><td><?=e($r['name'])?></td><td><select class="form-control" name="status[<?=$r['id']?>]"><option value="">Not marked</option><?php foreach(['present','absent','late'] as $s):?><option <?=$r['status']===$s?'selected':''?>><?=$s?></option><?php endforeach;?></select></td></tr><?php endforeach;?></tbody></table><button class="btn btn-primary">Save attendance</button></form><?php endif;?>
    <?php render_footer(); exit;
}

if ($page === 'assessments') {
    require_role(['admin','instructor']);
    if($_SERVER['REQUEST_METHOD']==='POST') {
        csrf_check(); $action=post('action');
        if($action==='create') {
            $batch=(int)post('batch_id');
            if($u['role']==='instructor' && !one('SELECT b.id FROM batches b JOIN instructors i ON i.id=b.instructor_id WHERE b.id=? AND i.user_id=?',[$batch,$u['id']])) {http_response_code(403);exit('Access denied.');}
            query('INSERT INTO assessments(batch_id,title,max_marks) VALUES(?,?,?)',[$batch,post('title'),(int)post('max_marks')]);set_flash('success','Assessment created.');redirect('assessments');
        }
        if($action==='result') {
            $assessment=(int)post('assessment_id'); $marks=(float)post('marks');
            $a=one('SELECT max_marks,batch_id FROM assessments WHERE id=?',[$assessment]);
            if($u['role']==='instructor' && !one('SELECT b.id FROM batches b JOIN instructors i ON i.id=b.instructor_id WHERE b.id=? AND i.user_id=?',[(int)$a['batch_id'],$u['id']])) {http_response_code(403);exit('Access denied.');}
            $max=(int)$a['max_marks'];if($marks<0||$marks>$max){set_flash('error','Marks exceed maximum.');redirect('assessments');}query('INSERT INTO results(assessment_id,enrollment_id,marks) VALUES(?,?,?) ON DUPLICATE KEY UPDATE marks=?',[$assessment,(int)post('enrollment_id'),$marks,$marks]);set_flash('success','Result saved.');redirect('assessments');
        }
    }
    render_header('Assessments',$u); $batches=$u['role']==='instructor'?all('SELECT b.id,b.batch_code FROM batches b JOIN instructors i ON i.id=b.instructor_id WHERE b.active=1 AND i.user_id=?',[$u['id']]):all('SELECT id,batch_code FROM batches WHERE active=1'); $assessments=$u['role']==='instructor'?all('SELECT a.*,b.batch_code FROM assessments a JOIN batches b ON b.id=a.batch_id JOIN instructors i ON i.id=b.instructor_id WHERE i.user_id=? ORDER BY a.id DESC',[$u['id']]):all('SELECT a.*,b.batch_code FROM assessments a JOIN batches b ON b.id=a.batch_id ORDER BY a.id DESC'); $assessment=(int)($_GET['assessment_id']??($assessments[0]['id']??0)); $roster=$assessment?all('SELECT e.id,s.name,COALESCE(r.marks,"") marks FROM enrollments e JOIN students s ON s.id=e.student_id LEFT JOIN results r ON r.enrollment_id=e.id AND r.assessment_id=? WHERE e.batch_id=(SELECT batch_id FROM assessments WHERE id=?) AND e.status="active" ORDER BY s.name',[$assessment,$assessment]):[];
    ?>
    <h2>Assessments</h2><form method="post" class="card p-3 my-3"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><input type="hidden" name="action" value="create"><div class="row g-2"><div class="col-md-4"><select class="form-control" name="batch_id"><?php foreach($batches as $b):?><option value="<?=$b['id']?>"><?=e($b['batch_code'])?></option><?php endforeach;?></select></div><div class="col-md-4"><input class="form-control" name="title" placeholder="Assessment title" required></div><div class="col-md-2"><input class="form-control" name="max_marks" type="number" min="1" placeholder="Max marks" required></div><div class="col-md-2"><button class="btn btn-primary w-100">Create</button></div></div></form><div class="card p-3"><table class="table"><thead><tr><th>Batch</th><th>Title</th><th>Max</th></tr></thead><tbody><?php foreach($assessments as $a):?><tr><td><?=e($a['batch_code'])?></td><td><a href="index.php?page=assessments&assessment_id=<?=$a['id']?>"><?=e($a['title'])?></a></td><td><?=$a['max_marks']?></td></tr><?php endforeach;?></tbody></table></div>    <?php if($assessment):?><div class="card p-3 mt-3"><h5>Enter results</h5><?php foreach($roster as $r):?><form method="post" class="row mb-2"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><input type="hidden" name="action" value="result"><input type="hidden" name="assessment_id" value="<?=$assessment?>"><input type="hidden" name="enrollment_id" value="<?=$r['id']?>"><div class="col-md-8"><?=e($r['name'])?></div><div class="col-md-3"><input class="form-control" name="marks" type="number" step=".01" value="<?=e((string)$r['marks'])?>" required></div><div class="col-md-1"><button class="btn btn-primary">Save</button></div></form><?php endforeach;?></div><?php endif;?>
    <?php render_footer(); exit;
}

if ($page === 'reports') {
    require_role(['admin']);
    render_header('Reports',$u); $admissions=all('SELECT b.batch_code,c.name course,COUNT(e.id) enrolled FROM batches b JOIN courses c ON c.id=b.course_id LEFT JOIN enrollments e ON e.batch_id=b.id AND e.status!="cancelled" GROUP BY b.id,b.batch_code,c.name'); $attendance=all('SELECT s.name,ROUND(100*SUM(a.status="present")/NULLIF(COUNT(a.id),0),1) pct FROM students s JOIN enrollments e ON e.student_id=s.id LEFT JOIN attendance a ON a.enrollment_id=e.id GROUP BY s.id,s.name HAVING COUNT(a.id)>0'); $results=all('SELECT s.name,a.title,r.marks,a.max_marks FROM results r JOIN assessments a ON a.id=r.assessment_id JOIN enrollments e ON e.id=r.enrollment_id JOIN students s ON s.id=e.student_id ORDER BY s.name');
    ?>
    <h2>Reports</h2><button class="btn btn-secondary no-print mb-3" onclick="window.print()">Print report</button><div class="card p-3 mb-3"><h5>Admissions by batch</h5><table class="table"><tr><th>Batch</th><th>Course</th><th>Enrolled</th></tr><?php foreach($admissions as $r):?><tr><td><?=e($r['batch_code'])?></td><td><?=e($r['course'])?></td><td><?=$r['enrolled']?></td></tr><?php endforeach;?></table></div><div class="card p-3 mb-3"><h5>Attendance percentage</h5><table class="table"><tr><th>Student</th><th>Present %</th></tr><?php foreach($attendance as $r):?><tr><td><?=e($r['name'])?></td><td><?=$r['pct']?>%</td></tr><?php endforeach;?></table></div><div class="card p-3"><h5>Assessment results</h5><table class="table"><tr><th>Student</th><th>Assessment</th><th>Marks</th></tr><?php foreach($results as $r):?><tr><td><?=e($r['name'])?></td><td><?=e($r['title'])?></td><td><?=$r['marks']?> / <?=$r['max_marks']?></td></tr><?php endforeach;?></table></div>
    <?php render_footer(); exit;
}

http_response_code(404);
exit('Page not found.');
