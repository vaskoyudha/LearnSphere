<?php
/**
 * HomeController - Handles landing page and public pages
 */

class HomeController extends Controller {
    private $kursusModel;
    private $kategoriModel;
    
    public function __construct() {
        $this->kursusModel = new Kursus();
        $this->kategoriModel = new Kategori();
    }
    
    /**
     * Landing page
     */
    public function index() {
        $featuredCourses = $this->kursusModel->getPublished(6);
        $categories = $this->kategoriModel->getAllWithCount();
        
        $this->view('home/index', [
            'featuredCourses' => $featuredCourses,
            'categories' => $categories
        ]);
    }
    
    /**
     * Browse all courses
     */
    public function courses() {
        $courses = $this->kursusModel->getPublished();
        $categories = $this->kategoriModel->all();
        
        $this->view('home/courses', [
            'courses' => $courses,
            'categories' => $categories
        ]);
    }
    
    /**
     * Course detail page
     */
    public function courseDetail($id) {
        $course = $this->kursusModel->getWithDetails($id);
        
        if (!$course) {
            $this->redirect(base_url());
            return;
        }
        
        // Get modules
        $modulModel = new Modul();
        $modules = $modulModel->where('id_kursus', $id);
        
        $this->view('home/course-detail', [
            'course' => $course,
            'modules' => $modules
        ]);
    }
}
