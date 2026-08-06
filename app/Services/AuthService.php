<?php

declare(strict_types=1);

namespace App\Services;

use App\Repositories\UserRepository;
use App\Repositories\ActivityLogRepository;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Exception;

/**
 * AuthService - Handles Firebase Authentication and session management.
 */
class AuthService
{
    protected UserRepository $userRepo;
    protected ActivityLogRepository $logRepo;

    public function __construct(UserRepository $userRepo, ActivityLogRepository $logRepo)
    {
        $this->userRepo = $userRepo;
        $this->logRepo = $logRepo;
    }

    /**
     * Login with email and password via Firebase Auth.
     */
    public function login(string $email, string $password): ?array
    {
        try {
            $auth = app('firebase.auth');
            $signInResult = $auth->signInWithEmailAndPassword($email, $password);

            $uid = $signInResult->firebaseUserId();
            $idToken = $signInResult->idToken();

            // Get user data from Realtime Database
            $userData = $this->userRepo->find($uid);

            if (!$userData) {
                return null;
            }

            // Store in Laravel session
            $sessionData = [
                'uid' => $uid,
                'email' => $userData['email'] ?? $email,
                'nama' => $userData['nama'] ?? '',
                'role' => $userData['role'] ?? 'pelanggan',
                'id_token' => $idToken,
            ];

            Session::put('user', $sessionData);
            Session::put('firebase_token', $idToken);

            // Log activity
            $this->logRepo->log($uid, $userData['nama'] ?? $email, 'Login', 'Masuk ke sistem');

            return $sessionData;
        } catch (Exception $e) {
            Log::error('AuthService login error: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Register a new user (pelanggan).
     */
    public function register(array $data): ?array
    {
        try {
            $auth = app('firebase.auth');

            // Create user in Firebase Auth
            $userProperties = [
                'email' => $data['email'],
                'password' => $data['password'],
                'displayName' => $data['nama'],
            ];

            $createdUser = $auth->createUser($userProperties);
            $uid = $createdUser->uid;

            // Save to Realtime Database
            $userData = [
                'uid' => $uid,
                'nama' => $data['nama'],
                'email' => $data['email'],
                'role' => 'pelanggan',
                'created_at' => now()->toIso8601String(),
            ];

            $this->userRepo->create($userData, $uid);

            // Also create customer record
            $customerData = [
                'customer_id' => $uid,
                'nama' => $data['nama'],
                'email' => $data['email'],
                'telepon' => $data['telepon'] ?? '',
                'alamat' => $data['alamat'] ?? '',
                'created_at' => now()->toIso8601String(),
            ];

            app(FirebaseService::class)->insert('customers', $customerData, $uid);

            // Log activity
            $this->logRepo->log($uid, $data['nama'], 'Register', 'Registrasi akun baru');

            return $userData;
        } catch (Exception $e) {
            Log::error('AuthService register error: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Logout current user.
     */
    public function logout(): void
    {
        $user = Session::get('user');
        if ($user) {
            $this->logRepo->log(
                $user['uid'],
                $user['nama'] ?? $user['email'],
                'Logout',
                'Keluar dari sistem'
            );
        }

        Session::forget('user');
        Session::forget('firebase_token');
        Session::flush();
    }

    /**
     * Get authenticated user from session.
     */
    public function getAuthUser(): ?array
    {
        return Session::get('user');
    }

    /**
     * Check if user is authenticated.
     */
    public function isAuthenticated(): bool
    {
        return Session::has('user');
    }

    /**
     * Send password reset email.
     */
    public function sendPasswordResetEmail(string $email): bool
    {
        try {
            $auth = app('firebase.auth');
            $auth->sendPasswordResetLink($email);
            return true;
        } catch (Exception $e) {
            Log::error('AuthService password reset error: ' . $e->getMessage());
            return false;
        }
    }
}
