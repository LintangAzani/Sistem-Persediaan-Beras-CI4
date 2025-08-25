<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

/**
 * Class BaseController
 *
 * BaseController provides a convenient place for loading components
 * and performing functions that are needed by all your controllers.
 * Extend this class in any new controllers:
 *     class Home extends BaseController
 *
 * For security be sure to declare any new methods as protected or private.
 */
abstract class BaseController extends Controller
{
    /**
     * Instance of the main Request object.
     *
     * @var CLIRequest|IncomingRequest
     */
    protected $request;

    /**
     * An array of helpers to be loaded automatically upon
     * class instantiation. These helpers will be available
     * to all other controllers that extend BaseController.
     *
     * @var list<string>
     */
    protected $helpers = [];

    /**
     * Session instance
     */
    protected $session;

    /**
     * Array of controllers/methods that don't require authentication
     */
    protected $publicPages = [
        'login',
        'register', 
        'home',
        'auth',
        'welcome',
        'register',
        'regist'
    ];

    /**
     * @return void
     */
    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        // Do Not Edit This Line
        parent::initController($request, $response, $logger);

        // Preload any models, libraries, etc, here.
        $this->session = service('session');
        
        // Check authentication for protected pages
        $this->checkAuthentication();
    }

    /**
     * Check if user is authenticated for protected pages
     */
    protected function checkAuthentication()
    {
        // Get current controller name (lowercase)
        $router = service('router');
        $controllerName = strtolower(class_basename($router->controllerName()));
        
        // Skip authentication check for public pages and CLI requests
        if ($this->request instanceof CLIRequest || 
            in_array($controllerName, $this->publicPages)) {
            return;
        }

        // Check if user is logged in
        if (!$this->session->get('user_id') || !$this->session->get('is_logged_in')) {
            // Set flash data dan redirect
            $this->session->setFlashdata('error', 'Silakan login terlebih dahulu untuk mengakses halaman ini.');
            header('Location: ' . base_url('login'));
            exit();
        }

        // Optional: Check if session is still valid (example with last activity)
        $lastActivity = $this->session->get('last_activity');
        if ($lastActivity && (time() - $lastActivity > 3600)) { // 1 hour timeout
            $this->session->destroy();
            $this->session->setFlashdata('error', 'Session expired. Silakan login kembali.');
            header('Location: ' . base_url('login'));
            exit();
        }

        // Update last activity
        $this->session->set('last_activity', time());
    }

    /**
     * Helper method to check if user is logged in
     */
    protected function isLoggedIn()
    {
        return $this->session->get('is_logged_in') === true;
    }

    /**
     * Helper method to get current user data
     */
    protected function getCurrentUser()
    {
        if ($this->isLoggedIn()) {
            return [
                'id' => $this->session->get('user_id'),
                'username' => $this->session->get('username'),
                'role' => $this->session->get('role'),
                // Add other user data as needed
            ];
        }
        return null;
    }

    /**
     * Helper method to logout user
     */
    protected function logout()
    {
        $this->session->destroy();
        return redirect()->to(base_url('login'));
    }
}