<?php

namespace App\Controllers;

use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Auth Controller - Handles user authentication (login, register, logout, dashboard)
 * 
 * This controller manages user authentication including:
 * - User registration with validation
 * - User login with security checks
 * - Session management
 * - Protected dashboard access
 * - Secure logout functionality
 */
class Auth extends BaseController
{
    protected $session; 
    protected $validation; 
    protected $db;
    protected $userModel;

    public function __construct()
    {
        // Initialize services
        $this->session = \Config\Services::session();
        $this->validation = \Config\Services::validation();
        $this->db = \Config\Database::connect();
        
        // Set validation rules globally
        $this->setValidationRules();
    }

    /**
     * Set global validation rules for authentication
     */
    private function setValidationRules(): void
    {
        $this->validation->setRule('name', 'Full Name', 'required|min_length[3]|max_length[100]|alpha_numeric_space');
        $this->validation->setRule('email', 'Email Address', 'required|valid_email|max_length[100]');
        $this->validation->setRule('password', 'Password', 'required|min_length[6]|max_length[255]');
        $this->validation->setRule('password_confirm', 'Password Confirmation', 'required|matches[password]');
        $this->validation->setRule('login', 'Login', 'required|min_length[3]|max_length[100]');
    }

    /**
     * User registration - handles both GET (show form) and POST (process form)
     * 
     * @return string|RedirectResponse
     */
    public function register()
    {
        // If user is already logged in, redirect to dashboard
        if ($this->isLoggedIn()) {
            return redirect()->to(base_url('dashboard'))->with('info', 'You are already logged in.');
        }

        // Check if the form was submitted (POST request)
        if ($this->request->getMethod() === 'POST') {
            
            // Set specific validation rules for registration
            $rules = [
                'name'             => 'required|min_length[3]|max_length[100]|alpha_numeric_space',
                'email'            => 'required|valid_email|is_unique[users.email]|max_length[100]',
                'password'         => 'required|min_length[6]|max_length[255]',
                'password_confirm' => 'required|matches[password]'
            ];

            $messages = [
                'name' => [
                    'required'            => 'Full name is required.',
                    'min_length'          => 'Name must be at least 3 characters long.',
                    'max_length'          => 'Name cannot exceed 100 characters.',
                    'alpha_numeric_space' => 'Name can only contain letters, numbers, and spaces.'
                ],
                'email' => [
                    'required'    => 'Email address is required.',
                    'valid_email' => 'Please enter a valid email address.',
                    'is_unique'   => 'This email address is already registered.',
                    'max_length'  => 'Email address cannot exceed 100 characters.'
                ],
                'password' => [
                    'required'   => 'Password is required.',
                    'min_length' => 'Password must be at least 6 characters long.',
                    'max_length' => 'Password cannot exceed 255 characters.'
                ],
                'password_confirm' => [
                    'required' => 'Password confirmation is required.',
                    'matches'  => 'Password confirmation does not match the password.'
                ]
            ];

            // Validate the form data
            if ($this->validate($rules, $messages)) {
                
                try {
                    // Sanitize and prepare user data
                    $userData = [
                        'name'       => trim($this->request->getPost('name')),
                        'email'      => strtolower(trim($this->request->getPost('email'))),
                        'password'   => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
                        'role'       => 'user',
                        'created_at' => date('Y-m-d H:i:s'),
                        'updated_at' => date('Y-m-d H:i:s')
                    ];

                    // Save the user data to the users table
                    $builder = $this->db->table('users');
                    
                    if ($builder->insert($userData)) {
                        $this->session->setFlashdata('success', 'Registration successful! Please login with your credentials.');
                        return redirect()->to(base_url('login'));
                    } else {
                        $this->session->setFlashdata('error', 'Registration failed. Please try again.');
                    }
                    
                } catch (\Exception $e) {
                    // Log the error for debugging
                    log_message('error', 'Registration error: ' . $e->getMessage());
                    $this->session->setFlashdata('error', 'An error occurred during registration. Please try again.');
                }
            } else {
                // Validation failed - set errors and redirect back to form
                $this->session->setFlashdata('errors', $this->validation->getErrors());
                return redirect()->back()->withInput();
            }
        }

        return view('auth/register');
    }

    /**
     * User login - handles both GET (show form) and POST (authenticate user)
     * 
     * @return string|RedirectResponse
     */
    public function login()
    {
        // If user is already logged in, redirect to dashboard
        if ($this->isLoggedIn()) {
            return redirect()->to(base_url('dashboard'))->with('info', 'You are already logged in.');
        }

        // Check for a POST request
        if ($this->request->getMethod() === 'POST') {
            
            // Get and sanitize login credentials
            $login = trim($this->request->getPost('login'));
            $password = $this->request->getPost('password');

            // Basic validation
            if (empty($login) || empty($password)) {
                $this->session->setFlashdata('error', 'Please enter both login and password.');
                return view('auth/login');
            }

            // Check for hardcoded admin login (for development/testing)
            if ($login === 'admin' && $password === 'admin123') {
                $this->createAdminSession();
                $this->session->setFlashdata('success', 'Welcome back, Administrator!');
                return redirect()->to(base_url('dashboard'));
            }

            // Check the database for a user using email or name
            $user = $this->findUserByLogin($login);

            // If user exists, verify the submitted password against the stored hash
            if ($user && password_verify($password, $user['password'])) {
                $this->createUserSession($user);
                $this->session->setFlashdata('success', 'Welcome back, ' . $user['name'] . '!');
                return redirect()->to(base_url('dashboard'));
            } else {
                // Log failed login attempt
                log_message('info', 'Failed login attempt for: ' . $login);
                $this->session->setFlashdata('error', 'Invalid login credentials.');
            }
        }

        return view('auth/login');
    }

    /**
     * User logout - destroys session and redirects to login
     * 
     * @return RedirectResponse
     */
    public function logout(): RedirectResponse
    {
        // Log the logout action
        $userName = $this->session->get('name', 'Unknown User');
        log_message('info', 'User logged out: ' . $userName);
        
        // Destroy the session
        $this->session->destroy(); 
        $this->session->setFlashdata('success', 'You have been logged out successfully.');
        
        return redirect()->to(base_url('login'));
    }

    /**
     * Dashboard - shows user dashboard after login
     * 
     * @return string|RedirectResponse
     */
    public function dashboard()
    {
        // Check if user is logged in
        if (!$this->isLoggedIn()) {
            $this->session->setFlashdata('error', 'Please login to access the dashboard.');
            return redirect()->to(base_url('login'));
        }

        // Get user data from session
        $userData = $this->getCurrentUser();
        
        // Prepare data for the view
        $data = [
            'user' => $userData,
            'title' => 'RESTAURO - Dashboard'
        ];

        return view('auth/dashboard', $data);
    }

    /**
     * Check if user is logged in
     * 
     * @return bool
     */
    private function isLoggedIn(): bool
    {
        return $this->session->get('isLoggedIn') === true;
    }

    /**
     * Get current logged-in user data
     * 
     * @return array
     */
    public function getCurrentUser(): array
    {
        return [
            'userID' => $this->session->get('userID'),
            'name'   => $this->session->get('name'),
            'email'  => $this->session->get('email'),
            'role'   => $this->session->get('role')
        ];
    }

    /**
     * Find user by login (email or name)
     * 
     * @param string $login
     * @return array|null
     */
    private function findUserByLogin(string $login): ?array
    {
        $builder = $this->db->table('users');
        $user = $builder->where('email', $login)
                       ->orWhere('name', $login)
                       ->get()
                       ->getRowArray();
        
        return $user;
    }

    /**
     * Create admin session
     * 
     * @return void
     */
    private function createAdminSession(): void
    {
        $sessionData = [
            'userID'     => 1,
            'name'       => 'Administrator',
            'email'      => 'admin@restauro.com',
            'role'       => 'admin',
            'isLoggedIn' => true,
            'login_time' => time()
        ];
        $this->session->set($sessionData);
    }

    /**
     * Create user session
     * 
     * @param array $user
     * @return void
     */
    private function createUserSession(array $user): void
    {
        $sessionData = [
            'userID'     => $user['id'],
            'name'       => $user['name'],
            'email'      => $user['email'],
            'role'       => $user['role'],
            'isLoggedIn' => true,
            'login_time' => time()
        ];
        $this->session->set($sessionData);
    }

    /**
     * Check if user has specific role
     * 
     * @param string $role
     * @return bool
     */
    public function hasRole(string $role): bool
    {
        return $this->isLoggedIn() && $this->session->get('role') === $role;
    }

    /**
     * Check if user is admin
     * 
     * @return bool
     */
    public function isAdmin(): bool
    {
        return $this->hasRole('admin');
    }

    /**
     * Get user login time
     * 
     * @return int|null
     */
    public function getLoginTime(): ?int
    {
        return $this->session->get('login_time');
    }

    /**
     * Get session duration in minutes
     * 
     * @return int
     */
    public function getSessionDuration(): int
    {
        $loginTime = $this->getLoginTime();
        if (!$loginTime) {
            return 0;
        }
        
        return (int) ((time() - $loginTime) / 60);
    }
}