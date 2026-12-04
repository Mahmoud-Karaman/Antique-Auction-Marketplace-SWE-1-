<?php

require_once __DIR__ . '/../models/UserModel.php';

class UserController extends Controller
{
    private UserModel $userModel;
    private string $entryPoint = '/Antique-Auction-Marketplace-SWE-1--main/Main_project/public/index.php';

    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $this->userModel = new UserModel();
    }

    public function index(): void
    {
        $this->login();
    }

    public function register(): void
    {
        $this->view('User/register', [
            'pageTitle' => 'Register | Antique Auction Marketplace',
            'activePage' => 'register',
            'errors' => [],
            'old' => []
        ]);
    }

    public function storeRegister(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: {$this->entryPoint}?url=user/register");
            exit;
        }

        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $phone = trim($_POST['phone'] ?? '');
        $city = trim($_POST['city'] ?? '');
        $nationalId = trim($_POST['national_id'] ?? '');
        $typeUser = $_POST['type_user'] ?? 'Collector';

        $errors = [];

        if ($name === '') {
            $errors['name'] = 'Full name is required.';
        }
        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Please enter a valid email address.';
        }
        if (strlen($password) < 6) {
            $errors['password'] = 'Password must be at least 6 characters.';
        }
        if ($phone === '') {
            $errors['phone'] = 'Phone number is required.';
        }
        if ($city === '') {
            $errors['city'] = 'City is required.';
        }
        if ($nationalId === '') {
            $errors['national_id'] = 'National ID is required.';
        }

        $allowedRoles = ['Collector', 'Curator'];
        if (!in_array($typeUser, $allowedRoles, true)) {
            $typeUser = 'Collector';
        }

        if (empty($errors) && $this->userModel->existsByEmailOrNationalId($email, $nationalId)) {
            $errors['general'] = 'An account with this email or national ID already exists.';
        }

        if (!empty($errors)) {
            $this->view('User/register', [
                'pageTitle' => 'Register | Antique Auction Marketplace',
                'activePage' => 'register',
                'errors' => $errors,
                'old' => $_POST
            ]);
            return;
        }

        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
        $accountStatus = ($typeUser === 'Curator') ? 'Pending' : 'Active';

        $created = $this->userModel->createUser(
            $name,
            $email,
            $hashedPassword,
            $phone,
            $city,
            $nationalId,
            $typeUser,
            $accountStatus
        );

        if (!$created) {
            $this->view('User/register', [
                'pageTitle' => 'Register | Antique Auction Marketplace',
                'activePage' => 'register',
                'errors' => ['general' => 'Could not create account. Please try again.'],
                'old' => $_POST
            ]);
            return;
        }

        $_SESSION['flash_success'] = ($typeUser === 'Curator')
            ? 'Registration submitted! Your Curator account is pending admin approval.'
            : 'Account created successfully! Please log in.';

        header("Location: {$this->entryPoint}?url=user/login");
        exit;
    }

    public function login(): void
    {
        $flashSuccess = $_SESSION['flash_success'] ?? null;
        unset($_SESSION['flash_success']);

        $this->view('User/login', [
            'pageTitle' => 'Login | Antique Auction Marketplace',
            'activePage' => 'login',
            'errors' => [],
            'old' => [],
            'flashSuccess' => $flashSuccess
        ]);
    }

    public function doLogin(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: {$this->entryPoint}?url=user/login");
            exit;
        }

        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $errors = [];

        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Please enter a valid email address.';
        }
        if ($password === '') {
            $errors['password'] = 'Password is required.';
        }

        if (!empty($errors)) {
            $this->view('User/login', [
                'pageTitle' => 'Login | Antique Auction Marketplace',
                'activePage' => 'login',
                'errors' => $errors,
                'old' => $_POST
            ]);
            return;
        }

        $user = $this->userModel->findByEmail($email);

        if (!$user || !password_verify($password, $user['ThePassword'])) {
            $this->view('User/login', [
                'pageTitle' => 'Login | Antique Auction Marketplace',
                'activePage' => 'login',
                'errors' => ['login' => 'Invalid email or password.'],
                'old' => $_POST
            ]);
            return;
        }

        if ($user['AccountStatus'] !== 'Active') {
            $this->view('User/login', [
                'pageTitle' => 'Login | Antique Auction Marketplace',
                'activePage' => 'login',
                'errors' => ['login' => 'Your account is not active yet (Status: ' . $user['AccountStatus'] . ').'],
                'old' => $_POST
            ]);
            return;
        }

        $_SESSION['user'] = [
            'id' => $user['UserId'],
            'name' => $user['Name'],
            'email' => $user['Email'],
            'role' => $user['TypeUser'],
            'status' => $user['AccountStatus']
        ];

        header("Location: {$this->entryPoint}?url=home/index");
        exit;
    }

    public function logout(): void
    {
        $_SESSION = [];

        if (session_status() === PHP_SESSION_ACTIVE) {
            session_destroy();
        }

        header("Location: {$this->entryPoint}?url=user/login");
        exit;
    }
}