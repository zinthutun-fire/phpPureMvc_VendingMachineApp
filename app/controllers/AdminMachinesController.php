<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Machine;

class AdminMachinesController extends Controller
{
    public function index()
    {
        $this->requireRole('admin');
        $machines = Machine::all($this->config);
        $this->render('backend/admin/machines/list', ['machines' => $machines]);
    }

    public function create()
    {
        $this->requireRole('admin');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? '');
            $location = trim($_POST['location'] ?? '');
            $errors = [];
            if ($name === '') { $errors[] = 'Name is required.'; }
            if (strlen($name) > 255) { $errors[] = 'Name must be 255 characters or less.'; }
            if ($location !== '' && strlen($location) > 512) { $errors[] = 'Location must be 512 characters or less.'; }
            if (!empty($errors)) {
                $this->render('backend/admin/machines/form', ['machine' => ['name'=>$name,'location'=>$location], 'errors' => $errors]);
                return;
            }
            Machine::create(['name' => $name, 'location' => $location], $this->config);
            $this->redirect($this->url('admin/machines'));
            return;
        }
        $this->render('backend/admin/machines/form', ['machine' => null]);
    }

    public function edit($id = null)
    {
        $this->requireRole('admin');
        if ($id === null) { $id = $_GET['id'] ?? null; }
        $machine = Machine::find($id, $this->config);
        if (!$machine) { echo 'Not found'; return; }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? '');
            $location = trim($_POST['location'] ?? '');
            $errors = [];
            if ($name === '') { $errors[] = 'Name is required.'; }
            if (strlen($name) > 255) { $errors[] = 'Name must be 255 characters or less.'; }
            if ($location !== '' && strlen($location) > 512) { $errors[] = 'Location must be 512 characters or less.'; }
            if (!empty($errors)) {
                $this->render('backend/admin/machines/form', ['machine' => ['id'=>$id,'name'=>$name,'location'=>$location], 'errors' => $errors]);
                return;
            }
            Machine::update($id, ['name' => $name, 'location' => $location], $this->config);
            $this->redirect($this->url('admin/machines'));
            return;
        }
        $this->render('backend/admin/machines/form', ['machine' => $machine]);
    }

    public function delete($id = null)
    {
        $this->requireRole('admin');
        if ($id === null) { $id = $_GET['id'] ?? null; }
        if ($id) { Machine::delete($id, $this->config); }
        $this->redirect($this->url('admin/machines'));
    }
}
