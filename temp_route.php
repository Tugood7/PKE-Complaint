
/**
 * [FITUR REPAIR] Rute sementara buat benerin role kalau habis migrasi database
 * Bapak tinggal akses: https://callpke.webuir.com/perbaiki-role
 */
Route::get('/perbaiki-role', function() {
    $user = auth()->user();
    if (!$user) return "Bapak login dulu ya baru akses ini!";
    
    try {
        // Cek email, kalau admin@pke.com paksa jadi admin
        if ($user->email === 'admin@pke.com') {
            $user->assignRole('admin');
            $user->update(['role' => 'admin']);
            return "Role Admin Berhasil Diperbaiki! Silakan buka Dashboard.";
        }

        // Default buat user lain jadi resident
        $user->assignRole('resident');
        $user->update(['role' => 'resident']);
        return "Role Resident Berhasil Diperbaiki!";
    } catch (\Exception $e) {
        return "Gagal perbaiki role: " . $e->getMessage();
    }
})->middleware('auth');
