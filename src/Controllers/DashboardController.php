<?php
namespace App\Controllers;

use App\Models\{Course, Enrolment, Student};

class DashboardController extends Controller
{
    public function index(): void
    {
        $enrol = new Enrolment;
        $this->render('dashboard/index', [
            'title'   => 'Dashboard',
            'courses' => (new Course)->count(),
            'students' => (new Student)->count(),
            'stats'   => $enrol->stats(),
            'recent'  => array_slice($enrol->search(''), 0, 5),
        ]);
    }
}