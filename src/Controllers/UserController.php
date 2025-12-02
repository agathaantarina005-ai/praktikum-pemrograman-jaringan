<?php
namespace Src\Controllers;

use Src\Repositories\UserRepository;
use Src\Validation\Validator;
use Src\Middlewares\AuthMiddleware; 

class UserController extends BaseController {
    public function index() {
        // [Kode index() tetap sama, tanpa AuthMiddleware]
        
        $page = max(1, (int)($_GET['page'] ?? 1));
        $perPage = min(100, max(1, (int)($_GET['per_page'] ?? 10)));
        $search = $_GET['search'] ?? null;
        $sort = $_GET['sort'] ?? 'id';
        $order = $_GET['order'] ?? 'desc';
        
        $repo = new UserRepository($this->cfg);
        $result = $repo->paginate($page, $perPage, $search, $sort, $order);
        
        $this->ok($result);
    }
    
    public function show($id) {
        // Authentication required
        // AuthMiddleware::user($this->cfg); 
        
        $intId = (int)$id; // Pastikan ID adalah integer
        
        // --- DEBUGGING SEMENTARA UNTUK MEMASTIKAN ID TEPAT ---
        // echo "Mencari ID: " . $intId; 
        // die(); 
        // Hapus komentar pada 2 baris di atas, dan refresh browser Anda
        // Jika angka yang muncul adalah ID yang benar (misal: 2), berarti ID sudah terkirim.
        // --- LANJUTKAN KE REPOSITORY ---

        $repo = new UserRepository($this->cfg);
        $user = $repo->find($intId);
        
        $user ? $this->ok($user) : $this->error(404, 'User not found');
    }
    
    // [Fungsi store(), update(), destroy() tetap sama]
}