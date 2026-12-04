<?php

namespace App\Http\Controllers;

use App\Exports\AttendanceExport;
use App\Exports\SchedulesExport;
use App\Exports\StudentsExport;
use App\Imports\EskulsImport;
use App\Imports\SchedulesImport;
use App\Imports\StudentsImport;
use App\Imports\UsersImport;
use App\Models\Attendance;
use App\Models\Eskul;
use App\Models\Pegawai;
use App\Models\Rayon;
use App\Models\Role;
use App\Models\Schedule;
use App\Models\Student;
use App\Models\StudentEskul;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Maatwebsite\Excel\Facades\Excel;

class AdminController extends Controller
{
    // =========================================================
    // 1. MANAJEMEN EKSTRAKURIKULER & SENBUD
    // =========================================================
    public function eskulIndex()
    {
        $eskuls = Eskul::with('instruktur')->withCount('students')->paginate(10)->withQueryString();
        $instructors = User::whereHas('role', fn($q) => $q->whereRaw('LOWER(name) LIKE ?', ['%instruktur%']))->orderBy('name')->get();
        return view('admin.eskul.index', compact('eskuls', 'instructors'));
    }

    public function eskulStore(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'type' => 'required|in:ESKUL,SENBUD,PRODUKTIF,PRAMUKA',
            'instruktur_id' => 'required|exists:users,id',
        ]);

        $instructor = User::findOrFail($validated['instruktur_id']);
        if (!$instructor->isInstruktur()) {
            return back()->withErrors(['instruktur_id' => 'Pengguna yang dipilih harus memiliki akun dengan role Instruktur.']);
        }

        Eskul::create($validated);
        Cache::forget('admin_eskuls_all');
        Cache::forget('student_clash_count');
        return back()->with('success', 'Ekstrakurikuler berhasil ditambahkan.');
    }

    public function eskulUpdate(Request $request, Eskul $eskul)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'type' => 'required|in:ESKUL,SENBUD,PRODUKTIF,PRAMUKA',
            'instruktur_id' => 'required|exists:users,id',
        ]);

        $instructor = User::findOrFail($validated['instruktur_id']);
        if (!$instructor->isInstruktur()) {
            return back()->withErrors(['instruktur_id' => 'Pengguna yang dipilih harus memiliki akun dengan role Instruktur.']);
        }

        $eskul->update($validated);
        Cache::forget('admin_eskuls_all');
        Cache::forget('student_clash_count');
        return back()->with('success', 'Data ekstrakurikuler berhasil diperbarui.');
    }

    public function eskulDestroy(Eskul $eskul)
    {
        if ($eskul->students()->exists() || $eskul->schedules()->exists() || $eskul->sanggas()->exists()) {
            return back()->with('error', 'Ekstrakurikuler tidak dapat dihapus karena masih memiliki siswa terdaftar, jadwal, atau sangga.');
        }
        $eskul->delete();
        Cache::forget('admin_eskuls_all');
        Cache::forget('student_clash_count');
        Cache::forget('student_clash_ids');
        return back()->with('success', 'Ekstrakurikuler berhasil dihapus.');
    }

    // =========================================================
    // 2. MANAJEMEN SISWA
    // =========================================================
    public function studentIndex(Request $request)
    {
        $search = $request->get('search');
        $rayonId = $request->get('rayon_id');

        $query = Student::with(['rayon', 'eskuls']);
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('nis', 'like', "%{$search}%");
            });
        }
        if ($rayonId) {
            $query->where('rayon_id', $rayonId);
        }

        $students = $query->paginate(10)->withQueryString();
        $rayons = Rayon::all();
        $eskuls = Eskul::with('instruktur')->get();

        // 100% PHP Logic: calculate and enrich student status & categories in backend
        $students->getCollection()->transform(function ($student) {
            $eskuls = $student->eskuls ?? collect();
            $eskulList = $eskuls->filter(fn($e) => in_array($e->type, ['ESKUL', 'PRAMUKA']) || (!in_array($e->type, ['SENBUD', 'PRODUKTIF'])))->values();
            $senbudList = $eskuls->filter(fn($e) => $e->type === 'SENBUD')->values();
            $produktifList = $eskuls->filter(fn($e) => $e->type === 'PRODUKTIF')->values();

            $student->has_eskul = $eskulList->isNotEmpty();
            $student->has_senbud = $senbudList->isNotEmpty();
            $student->has_produktif = $produktifList->isNotEmpty();
            $student->is_complete = $student->has_eskul && $student->has_senbud;
            $student->eskul_items = $eskulList;
            $student->senbud_items = $senbudList;
            $student->produktif_items = $produktifList;
            $student->primary_eskul_id = $eskulList->first()?->id ? (string)$eskulList->first()->id : '';
            $student->primary_senbud_id = $senbudList->first()?->id ? (string)$senbudList->first()->id : '';
            $student->primary_produktif_id = $produktifList->first()?->id ? (string)$produktifList->first()->id : '';

            return $student;
        });

        // 100% PHP Logic: divide eskuls into categorized options for dropdowns
        $eskulOptions = $eskuls->filter(fn($e) => in_array($e->type, ['ESKUL', 'PRAMUKA']) || (!in_array($e->type, ['SENBUD', 'PRODUKTIF'])))->values();
        $senbudOptions = $eskuls->filter(fn($e) => $e->type === 'SENBUD')->values();
        $produktifOptions = $eskuls->filter(fn($e) => $e->type === 'PRODUKTIF')->values();

        // Detect students with clashing recurring weekly schedules
        $clashedStudentIds = Cache::remember('student_clash_ids', 60, function () {
            return collect(Eskul::detectStudentClashes())->pluck('student_id')->unique()->values()->all();
        });
        $clashCount = count($clashedStudentIds);

        $gformSpreadsheetUrl = Cache::get('gform_spreadsheet_url', '');
        $search = $search ?? '';

        return view('admin.students.index', compact('students', 'rayons', 'eskuls', 'eskulOptions', 'senbudOptions', 'produktifOptions', 'clashCount', 'clashedStudentIds', 'gformSpreadsheetUrl', 'search'));
    }

    public function studentStore(Request $request)
    {
        $validated = $request->validate([
            'nis' => 'required|string|max:20|unique:students,nis',
            'name' => 'required|string|max:150',
            'rayon_id' => 'required|exists:rayons,id',
            'selected_eskul' => 'nullable',
            'selected_senbud' => 'nullable',
            'selected_produktif' => 'nullable',
            'eskul_ids' => 'nullable|array',
            'eskul_ids.*' => 'exists:eskuls,id',
        ]);

        $student = Student::create([
            'nis' => $validated['nis'],
            'name' => $validated['name'],
            'rayon_id' => $validated['rayon_id'],
        ]);

        // 100% PHP Logic: combine individual dropdowns or eskul_ids array
        $syncIds = $validated['eskul_ids'] ?? [];
        if (empty($syncIds)) {
            $syncIds = array_values(array_filter([
                $request->input('selected_eskul'),
                $request->input('selected_senbud'),
                $request->input('selected_produktif'),
            ]));
        }

        if (!empty($syncIds)) {
            $student->eskuls()->sync($syncIds);
        }

        Cache::forget('student_clash_count');

        return back()->with('success', 'Data siswa berhasil ditambahkan.');
    }

    public function studentUpdate(Request $request, Student $student)
    {
        $validated = $request->validate([
            'nis' => 'required|string|max:20|unique:students,nis,' . $student->id,
            'name' => 'required|string|max:150',
            'rayon_id' => 'required|exists:rayons,id',
            'selected_eskul' => 'nullable',
            'selected_senbud' => 'nullable',
            'selected_produktif' => 'nullable',
            'eskul_ids' => 'nullable|array',
            'eskul_ids.*' => 'exists:eskuls,id',
        ]);

        $student->update([
            'nis' => $validated['nis'],
            'name' => $validated['name'],
            'rayon_id' => $validated['rayon_id'],
        ]);

        // 100% PHP Logic: combine individual dropdowns or eskul_ids array
        $syncIds = $validated['eskul_ids'] ?? null;
        if ($syncIds === null) {
            $syncIds = array_values(array_filter([
                $request->input('selected_eskul'),
                $request->input('selected_senbud'),
                $request->input('selected_produktif'),
            ]));
        }

        $student->eskuls()->sync($syncIds);

        Cache::forget('student_clash_count');
        Cache::forget('student_clash_ids');

        return back()->with('success', 'Data siswa berhasil diperbarui.');
    }

    public function studentDestroy(Student $student)
    {
        DB::transaction(function () use ($student) {
            DB::table('sangga_members')->where('student_id', $student->id)->delete();
            DB::table('sanggas')->where('pic_student_id', $student->id)->update(['pic_student_id' => null]);
            $student->attendances()->delete();
            $student->eskuls()->detach();
            $student->delete();
        });
        Cache::forget('student_clash_count');
        Cache::forget('student_clash_ids');
        return back()->with('success', 'Data siswa beserta riwayat presensinya berhasil dihapus.');
    }

    // =========================================================
    // 3. MANAJEMEN RAYON
    // =========================================================
    public function rayonIndex()
    {
        $rayons = Rayon::with(['pembimbingSiswa', 'students'])->paginate(10)->withQueryString();
        $psUsers = User::whereHas('role', fn($q) => $q->where('name', 'like', '%ps%')->orWhere('name', 'like', '%pembimbing%'))->get();
        return view('admin.rayons.index', compact('rayons', 'psUsers'));
    }

    public function rayonStore(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:50',
            'ps_id' => 'required|exists:users,id',
        ]);

        Rayon::create($validated);
        return back()->with('success', 'Rayon berhasil ditambahkan.');
    }

    public function rayonUpdate(Request $request, Rayon $rayon)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:50',
            'ps_id' => 'required|exists:users,id',
        ]);

        $rayon->update($validated);
        return back()->with('success', 'Data rayon berhasil diperbarui.');
    }

    public function rayonDestroy(Rayon $rayon)
    {
        if ($rayon->students()->exists()) {
            return back()->with('error', 'Rayon tidak dapat dihapus karena masih memiliki siswa terdaftar. Pindahkan siswa terlebih dahulu.');
        }
        $rayon->delete();
        return back()->with('success', 'Rayon berhasil dihapus.');
    }

    // =========================================================
    // 4. MANAJEMEN PEGAWAI & PENGGUNA / STAF (Role -> Pegawai -> User)
    // =========================================================
    public function pegawaiIndex(Request $request)
    {
        $search = trim((string) $request->get('search', ''));
        $roleFilter = $request->get('role_id');

        $query = Pegawai::with(['role', 'user'])->orderBy('nama');
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('nip', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('jabatan', 'like', "%{$search}%");
            });
        }
        if (!empty($roleFilter)) {
            $query->where('role_id', $roleFilter);
        }

        $pegawaiList = $query->paginate(10)->withQueryString();
        $roles = Role::orderBy('id')->get();
        $totalPegawai = Pegawai::count();
        $withUserCount = Pegawai::has('user')->count();
        $withoutUserCount = max(0, $totalPegawai - $withUserCount);

        return view('admin.pegawai.index', compact(
            'pegawaiList',
            'roles',
            'search',
            'roleFilter',
            'totalPegawai',
            'withUserCount',
            'withoutUserCount'
        ));
    }

    public function pegawaiStore(Request $request)
    {
        $validated = $request->validate([
            'nip' => 'nullable|string|max:50|unique:pegawai,nip',
            'nama' => 'required|string|max:255',
            'email' => 'nullable|email|max:255|unique:pegawai,email',
            'no_hp' => 'nullable|string|max:30',
            'jabatan' => 'nullable|string|max:100',
            'role_id' => 'required|exists:roles,id',
        ]);

        $role = Role::find($validated['role_id']);
        Pegawai::create([
            'nip' => !empty($validated['nip']) ? $validated['nip'] : null,
            'nama' => $validated['nama'],
            'email' => !empty($validated['email']) ? $validated['email'] : null,
            'no_hp' => !empty($validated['no_hp']) ? $validated['no_hp'] : null,
            'jabatan' => !empty($validated['jabatan']) ? $validated['jabatan'] : ($role?->name ?? 'Pegawai'),
            'role_id' => $validated['role_id'],
        ]);

        return back()->with('success', 'Data pegawai berhasil ditambahkan. Anda dapat membuat akun login user untuk pegawai tersebut.');
    }

    public function pegawaiUpdate(Request $request, Pegawai $pegawai)
    {
        $validated = $request->validate([
            'nip' => 'nullable|string|max:50|unique:pegawai,nip,' . $pegawai->id,
            'nama' => 'required|string|max:255',
            'email' => 'nullable|email|max:255|unique:pegawai,email,' . $pegawai->id,
            'no_hp' => 'nullable|string|max:30',
            'jabatan' => 'nullable|string|max:100',
            'role_id' => 'required|exists:roles,id',
        ]);

        $role = Role::find($validated['role_id']);
        $pegawai->update([
            'nip' => !empty($validated['nip']) ? $validated['nip'] : null,
            'nama' => $validated['nama'],
            'email' => !empty($validated['email']) ? $validated['email'] : null,
            'no_hp' => !empty($validated['no_hp']) ? $validated['no_hp'] : null,
            'jabatan' => !empty($validated['jabatan']) ? $validated['jabatan'] : ($role?->name ?? $pegawai->jabatan),
            'role_id' => $validated['role_id'],
        ]);

        // Sinkronkan akun user yang terhubung ke pegawai ini
        if ($pegawai->user) {
            $userSync = [
                'name' => $pegawai->nama,
                'role_id' => $pegawai->role_id,
            ];
            if ($pegawai->email && !User::where('email', $pegawai->email)->where('id', '!=', $pegawai->user->id)->exists()) {
                $userSync['email'] = $pegawai->email;
            }
            $pegawai->user->update($userSync);
        }

        return back()->with('success', 'Data pegawai & hak akses role berhasil diperbarui.');
    }

    public function pegawaiDestroy(Pegawai $pegawai)
    {
        if ($pegawai->user && $pegawai->user->id === auth()->id()) {
            return back()->with('error', 'Anda tidak dapat menghapus data pegawai akun Anda sendiri.');
        }
        if ($pegawai->user) {
            return back()->with('error', 'Pegawai masih memiliki akun User aktif. Hapus akun User terlebih dahulu pada menu Akun Pengguna.');
        }

        $pegawai->delete();
        return back()->with('success', 'Data pegawai berhasil dihapus.');
    }

    public function pegawaiCreateUser(Request $request, Pegawai $pegawai)
    {
        if ($pegawai->user) {
            return back()->with('error', 'Pegawai ini sudah memiliki akun User aktif.');
        }

        $validated = $request->validate([
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
        ]);

        DB::transaction(function () use ($pegawai, $validated) {
            if (!$pegawai->email) {
                $pegawai->update(['email' => $validated['email']]);
            }

            User::create([
                'name' => $pegawai->nama,
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role_id' => $pegawai->role_id,
                'pegawai_id' => $pegawai->id,
            ]);
        });

        return back()->with('success', "Akun login user untuk {$pegawai->nama} berhasil dibuat.");
    }

    private function createPegawaiWithUser(string $name, string $email, string $password, int $roleId, ?int $existingPegawaiId = null): User
    {
        return DB::transaction(function () use ($name, $email, $password, $roleId, $existingPegawaiId) {
            if ($existingPegawaiId) {
                $pegawai = Pegawai::findOrFail($existingPegawaiId);
                $pegawai->update([
                    'nama' => $name ?: $pegawai->nama,
                    'email' => $pegawai->email ?: $email,
                    'role_id' => $roleId ?: $pegawai->role_id,
                ]);
            } else {
                $role = Role::find($roleId);
                $pegawai = Pegawai::firstOrCreate(
                    ['email' => $email],
                    [
                        'nama' => $name,
                        'jabatan' => $role?->name ?? 'Pegawai',
                        'role_id' => $roleId,
                    ]
                );
            }

            return User::create([
                'name' => $pegawai->nama,
                'email' => $email,
                'password' => Hash::make($password),
                'role_id' => $pegawai->role_id ?? $roleId,
                'pegawai_id' => $pegawai->id,
            ]);
        });
    }

    public function userIndex()
    {
        $users = User::with(['role', 'pegawai.role'])->paginate(10)->withQueryString();
        $roles = Role::orderBy('id')->get();
        $availablePegawai = Pegawai::with('role')->doesntHave('user')->orderBy('nama')->get();
        $allPegawai = Pegawai::with('role')->orderBy('nama')->get();

        return view('admin.users.index', compact('users', 'roles', 'availablePegawai', 'allPegawai'));
    }

    public function userStore(Request $request)
    {
        $validated = $request->validate([
            'pegawai_id' => 'nullable|exists:pegawai,id',
            'name' => 'required_without:pegawai_id|nullable|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'role_id' => 'required_without:pegawai_id|nullable|exists:roles,id',
        ]);

        $pegawai = !empty($validated['pegawai_id']) ? Pegawai::find($validated['pegawai_id']) : null;
        if ($pegawai && $pegawai->user) {
            return back()->with('error', 'Pegawai yang dipilih sudah memiliki akun login.');
        }

        $name = trim((string) ($validated['name'] ?? $pegawai?->nama ?? ''));
        $roleId = (int) ($validated['role_id'] ?? $pegawai?->role_id ?? 3);

        $this->createPegawaiWithUser(
            $name,
            $validated['email'],
            $validated['password'],
            $roleId,
            $pegawai?->id
        );

        return back()->with('success', 'Pengguna berhasil ditambahkan dan terhubung dengan data Pegawai.');
    }

    public function userUpdate(Request $request, User $user)
    {
        $validated = $request->validate([
            'pegawai_id' => 'nullable|exists:pegawai,id',
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|min:6',
            'role_id' => 'required|exists:roles,id',
        ]);

        $pegawaiId = $validated['pegawai_id'] ?? $user->pegawai_id;
        if ($pegawaiId) {
            $pegawai = Pegawai::find($pegawaiId);
            if ($pegawai) {
                $pegawai->update([
                    'nama' => $validated['name'],
                    'role_id' => $validated['role_id'],
                    'email' => $pegawai->email ?: $validated['email'],
                ]);
            }
        }

        $updateData = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role_id' => $validated['role_id'],
            'pegawai_id' => $pegawaiId,
        ];

        if (!empty($validated['password'])) {
            $updateData['password'] = Hash::make($validated['password']);
        }

        $user->update($updateData);
        return back()->with('success', 'Data pengguna & pegawai terkait berhasil diperbarui.');
    }

    public function userDestroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }
        $user->delete();
        return back()->with('success', 'Pengguna berhasil dihapus.');
    }

    // =========================================================
    // 4B. MANAJEMEN INSTRUKTUR (KHUSUS ROLE INSTRUKTUR)
    // =========================================================
    public function instructorIndex()
    {
        $instructors = User::whereHas('role', fn($q) => $q->whereRaw('LOWER(name) LIKE ?', ['%instruktur%']))
            ->with(['role', 'eskuls'])
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.instructors.index', compact('instructors'));
    }

    public function instructorStore(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
        ]);

        $instrukturRole = Role::whereRaw('LOWER(name) LIKE ?', ['%instruktur%'])->first()
            ?? Role::find(3);

        $this->createPegawaiWithUser(
            $validated['name'],
            $validated['email'],
            $validated['password'],
            (int) $instrukturRole->id
        );

        return back()->with('success', 'Akun Instruktur berhasil ditambahkan.');
    }

    public function instructorUpdate(Request $request, User $user)
    {
        if (!$user->isInstruktur()) {
            return back()->with('error', 'Target pengguna bukan akun Instruktur / Pembina.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|min:6',
        ]);

        $updateData = [
            'name' => $validated['name'],
            'email' => $validated['email'],
        ];

        if (!empty($validated['password'])) {
            $updateData['password'] = Hash::make($validated['password']);
        }

        $user->update($updateData);
        if ($user->pegawai) {
            $user->pegawai->update(['nama' => $validated['name']]);
        }
        return back()->with('success', 'Data Akun Instruktur berhasil diperbarui.');
    }

    public function instructorDestroy(User $user)
    {
        if (!$user->isInstruktur()) {
            return back()->with('error', 'Target pengguna bukan akun Instruktur / Pembina.');
        }
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }
        if ($user->eskuls()->exists()) {
            return back()->with('error', 'Akun instruktur tidak dapat dihapus karena masih mengampu cabang eskul. Ganti pengampu eskul terlebih dahulu.');
        }
        $user->delete();
        return back()->with('success', 'Akun Instruktur berhasil dihapus.');
    }

    // =========================================================
    // 4C. MANAJEMEN AKUN PS (PEMBIMBING SISWA) FROM RAYON PAGE
    // =========================================================
    public function createPsUser(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
        ]);

        $psRole = Role::whereRaw('LOWER(name) LIKE ?', ['%pembimbing%'])
            ->orWhereRaw('LOWER(name) LIKE ?', ['%ps%'])
            ->first() ?? Role::find(4);

        $this->createPegawaiWithUser(
            $validated['name'],
            $validated['email'],
            $validated['password'],
            (int) $psRole->id
        );

        return back()->with('success', 'Akun Guru Pembimbing Siswa (PS) berhasil dibuat.');
    }

    // =========================================================
    // 5. MANAJEMEN JADWAL RUTIN MINGGUAN (PER HARI) & RUANGAN
    // =========================================================
    public function scheduleIndex(Request $request)
    {
        $typeFilter = strtoupper((string) $request->get('type', 'ALL'));
        $dayFilter = $request->get('day');
        $search = trim((string) $request->get('search', ''));

        $totalEskuls = Eskul::count();
        $totalScheduled = Eskul::whereNotNull('day_of_week')->count();
        $eskulCount = Eskul::whereIn('type', ['ESKUL', 'PRAMUKA', 'PRODUKTIF'])->whereNotNull('day_of_week')->count();
        $senbudCount = Eskul::where('type', 'SENBUD')->whereNotNull('day_of_week')->count();

        $query = Eskul::with('instruktur')->withCount(['students', 'schedules']);
        if ($typeFilter !== 'ALL' && in_array($typeFilter, ['ESKUL', 'SENBUD', 'PRAMUKA', 'PRODUKTIF'])) {
            $query->where('type', $typeFilter);
        }
        if (!empty($dayFilter) && is_numeric($dayFilter)) {
            $query->where('day_of_week', (int) $dayFilter);
        }
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%")
                    ->orWhereHas('instruktur', fn($iq) => $iq->where('name', 'like', "%{$search}%"));
            });
        }

        $schedules = $query->orderByRaw('CASE WHEN day_of_week IS NULL THEN 8 ELSE day_of_week END')
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        $eskuls = Eskul::with('instruktur')->orderBy('name')->get();

        return view('admin.schedules.index', compact(
            'schedules',
            'eskuls',
            'totalEskuls',
            'totalScheduled',
            'eskulCount',
            'senbudCount',
            'typeFilter',
            'dayFilter',
            'search'
        ));
    }

    public function scheduleStore(Request $request)
    {
        $validated = $request->validate([
            'eskul_id' => 'required|exists:eskuls,id',
            'day_of_week' => 'required|integer|min:1|max:7',
            'start_time' => 'required',
            'end_time' => 'required|after:start_time',
            'location' => 'required|string|max:100',
        ], [
            'end_time.after' => 'Jam selesai harus lebih lambat dari jam mulai.',
        ]);

        $eskul = Eskul::findOrFail($validated['eskul_id']);
        $eskul->update([
            'day_of_week' => (int) $validated['day_of_week'],
            'start_time' => $validated['start_time'],
            'end_time' => $validated['end_time'],
            'location' => $validated['location'],
        ]);
        $eskul->ensureTodaySchedule();

        Cache::forget('student_clash_count');
        Cache::forget('student_clash_ids');
        return back()->with('success', "Jadwal rutin {$eskul->name} berhasil diatur untuk setiap hari {$eskul->day_name}.");
    }

    public function scheduleUpdate(Request $request, $id)
    {
        $validated = $request->validate([
            'eskul_id' => 'nullable|exists:eskuls,id',
            'day_of_week' => 'required|integer|min:1|max:7',
            'start_time' => 'required',
            'end_time' => 'required|after:start_time',
            'location' => 'required|string|max:100',
        ], [
            'end_time.after' => 'Jam selesai harus lebih lambat dari jam mulai.',
        ]);

        $targetEskulId = $validated['eskul_id'] ?? $id;
        $eskul = Eskul::findOrFail($targetEskulId);
        $eskul->update([
            'day_of_week' => (int) $validated['day_of_week'],
            'start_time' => $validated['start_time'],
            'end_time' => $validated['end_time'],
            'location' => $validated['location'],
        ]);
        $eskul->ensureTodaySchedule();

        Cache::forget('student_clash_count');
        Cache::forget('student_clash_ids');
        return back()->with('success', "Jadwal rutin {$eskul->name} berhasil diperbarui ({$eskul->day_name}).");
    }

    public function scheduleDestroy($id)
    {
        $eskul = Eskul::findOrFail($id);
        $eskul->update([
            'day_of_week' => null,
            'start_time' => null,
            'end_time' => null,
            'location' => null,
        ]);

        Cache::forget('student_clash_count');
        Cache::forget('student_clash_ids');
        return back()->with('success', "Jadwal rutin mingguan {$eskul->name} berhasil dikosongkan (riwayat presensi lama tetap aman).");
    }

    // =========================================================
    // 6. REKAPITULASI & LAPORAN PRESENSI LENGKAP
    // =========================================================
    public function rekapitulasiIndex()
    {
        $eskuls = Eskul::with('instruktur')->withCount('students')->paginate(10)->withQueryString();
        $totalPresensi = Attendance::count();
        $hadirCount = Attendance::where('status', 'HADIR')->count();
        $globalAttendance = $totalPresensi > 0 ? round(($hadirCount / $totalPresensi) * 100, 1) : 0;

        return view('admin.rekap.index', compact('eskuls', 'totalPresensi', 'hadirCount', 'globalAttendance'));
    }

    // =========================================================
    // 7. IMPORT DATA DARI EXCEL
    // =========================================================
    public function importStudents(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv|max:5120',
        ]);

        $import = new StudentsImport();
        Excel::import($import, $request->file('file'));

        $imported = $import->getImportedCount();
        $skipped = $import->getSkippedCount();

        return back()->with('success', "Import selesai: {$imported} siswa berhasil ditambahkan" . ($skipped > 0 ? ", {$skipped} data dilewati (duplikat/invalid)." : '.'));
    }

    public function importUsers(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv|max:5120',
        ]);

        $import = new UsersImport();
        Excel::import($import, $request->file('file'));

        $imported = $import->getImportedCount();
        $skipped = $import->getSkippedCount();

        return back()->with('success', "Import selesai: {$imported} pengguna berhasil ditambahkan" . ($skipped > 0 ? ", {$skipped} data dilewati." : '.'));
    }

    public function importEskuls(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv|max:5120',
        ]);

        $import = new EskulsImport();
        Excel::import($import, $request->file('file'));

        $imported = $import->getImportedCount();
        $skipped = $import->getSkippedCount();

        return back()->with('success', "Import selesai: {$imported} eskul berhasil ditambahkan" . ($skipped > 0 ? ", {$skipped} data dilewati." : '.'));
    }

    public function importSchedules(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv|max:5120',
        ]);

        $import = new SchedulesImport();
        Excel::import($import, $request->file('file'));

        $imported = $import->getImportedCount();
        $skipped = $import->getSkippedCount();

        return back()->with('success', "Import selesai: {$imported} sesi jadwal berhasil ditambahkan" . ($skipped > 0 ? ", {$skipped} data dilewati (nama eskul tidak ditemukan / format tanggal tidak valid)." : '.'));
    }

    // =========================================================
    // 8. EXPORT LAPORAN ABSENSI & JADWAL KE EXCEL
    // =========================================================
    public function exportSchedules(Request $request)
    {
        $eskulId = $request->get('eskul_id');
        $filename = 'Jadwal_Pertemuan_Eskul_SIBAS_' . date('Y-m-d_His') . '.xlsx';

        return Excel::download(new SchedulesExport($eskulId), $filename);
    }

    public function exportAttendance(Request $request)
    {
        $eskulId = $request->get('eskul_id');
        $scheduleId = $request->get('schedule_id');

        $filename = 'Rekap_Absensi_SIBAS_' . date('Y-m-d_His') . '.xlsx';

        return Excel::download(new AttendanceExport($eskulId, $scheduleId), $filename);
    }

    public function exportStudents(Request $request)
    {
        $rayonId = $request->get('rayon_id');
        $filename = 'Data_Siswa_Eskul_SIBAS_' . date('Y-m-d_His') . '.xlsx';

        return Excel::download(new StudentsExport($rayonId), $filename);
    }

    // =========================================================
    // 8.1 SINKRONISASI GOOGLE SPREADSHEET (GFORM RESPONSES)
    // =========================================================
    public function syncGoogleSheet(Request $request)
    {
        $request->validate([
            'sheet_url' => 'required|url',
        ], [
            'sheet_url.required' => 'Link Google Spreadsheet wajib diisi.',
            'sheet_url.url' => 'Format URL Google Spreadsheet tidak valid.',
        ]);

        $url = trim($request->input('sheet_url'));

        // Extract spreadsheet ID and GID
        if (!preg_match('/spreadsheets\/d\/([a-zA-Z0-9-_]+)/', $url, $matches)) {
            return back()->withErrors(['sheet_url' => 'URL Google Spreadsheet tidak valid. Pastikan link memiliki format: https://docs.google.com/spreadsheets/d/...']);
        }

        $sheetId = $matches[1];
        $gid = '0';
        if (preg_match('/[#&?]gid=([0-9]+)/', $url, $gidMatches)) {
            $gid = $gidMatches[1];
        }

        // Construct CSV export URL
        $csvUrl = "https://docs.google.com/spreadsheets/d/{$sheetId}/export?format=csv&gid={$gid}";

        try {
            $response = Http::timeout(25)
                ->withHeaders([
                    'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64)',
                ])
                ->get($csvUrl);

            if (!$response->successful()) {
                return back()->withErrors(['sheet_url' => 'Gagal mengakses Google Spreadsheet (HTTP ' . $response->status() . '). Pastikan akses spreadsheet diatur ke "Siapa saja yang memiliki link" (Public) atau sudah dipublikasikan ke web.']);
            }

            $csvData = $response->body();
            if (empty(trim($csvData)) || str_contains($csvData, '<!DOCTYPE html>') || str_contains($csvData, '<html')) {
                return back()->withErrors(['sheet_url' => 'Google Spreadsheet memerlukan izin akses. Silakan buka Google Spreadsheet > Bagikan > Ubah Akses Umum ke "Siapa saja yang memiliki link" (Pelihat), lalu coba sinkronkan kembali.']);
            }

            // Cache the URL for future ease
            Cache::forever('gform_spreadsheet_url', $url);

            // Process spreadsheet data directly using Maatwebsite Laravel Excel
            $tempPath = storage_path('app/temp_sheet_' . uniqid() . '.csv');
            file_put_contents($tempPath, $csvData);

            $import = new StudentsImport();
            Excel::import($import, $tempPath);
            @unlink($tempPath);

            $imported = $import->getImportedCount();
            $skipped = $import->getSkippedCount();

            Cache::forget('student_clash_count');

            return back()->with('success', "Sinkronisasi Google Spreadsheet berhasil via Laravel Excel! {$imported} siswa berhasil diproses" . ($skipped > 0 ? ", {$skipped} data dilewati/invalid." : '.'));
        } catch (\Exception $e) {
            return back()->withErrors(['sheet_url' => 'Terjadi kesalahan saat sinkronisasi: ' . $e->getMessage()]);
        }
    }

    public function gformWebhook(Request $request)
    {
        $configuredSecret = (string) config('services.gform.webhook_secret', '');
        if ($configuredSecret === '') {
            return response()->json([
                'status' => 'error',
                'message' => 'Webhook belum dikonfigurasi. Atur GFORM_WEBHOOK_SECRET di .env.',
            ], 503);
        }

        $providedToken = (string) (
            $request->header('X-Webhook-Token')
            ?? $request->bearerToken()
            ?? $request->input('webhook_secret', '')
        );

        if ($providedToken === '' || !hash_equals($configuredSecret, $providedToken)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Unauthorized: Token webhook tidak valid.',
            ], 401);
        }

        $nis = trim($request->input('nis', ''));
        $name = trim($request->input('name', $request->input('nama', '')));
        $rayonName = trim($request->input('rayon', ''));
        $eskulName = trim($request->input('eskul', $request->input('ekstrakurikuler', '')));
        $senbudName = trim($request->input('senbud', $request->input('seni_budaya', '')));

        if (empty($nis) || empty($name)) {
            return response()->json(['status' => 'error', 'message' => 'NIS dan Nama Siswa wajib diisi'], 422);
        }

        $rayon = null;
        if (!empty($rayonName)) {
            $rayon = Rayon::whereRaw('LOWER(name) = ?', [strtolower($rayonName)])->first();
            if (!$rayon) {
                $psUser = User::where('role_id', 4)->first();
                $rayon = Rayon::create([
                    'name' => $rayonName,
                    'ps_id' => $psUser ? $psUser->id : 1,
                ]);
            }
        } else {
            $rayon = Rayon::first();
        }

        $student = Student::where('nis', $nis)->first();
        if ($student) {
            $student->update(['name' => $name, 'rayon_id' => $rayon ? $rayon->id : $student->rayon_id]);
        } else {
            $student = Student::create(['nis' => $nis, 'name' => $name, 'rayon_id' => $rayon ? $rayon->id : 1]);
        }

        $eskulIds = [];
        if (!empty($eskulName)) {
            $eskul = Eskul::where('type', '!=', 'SENBUD')
                ->where(function ($q) use ($eskulName) {
                    $q->whereRaw('LOWER(name) = ?', [strtolower($eskulName)])
                      ->orWhere('name', 'like', "%{$eskulName}%");
                })->first();
            if (!$eskul) {
                $instruktur = User::where('role_id', 3)->first();
                $eskul = Eskul::create([
                    'name' => $eskulName,
                    'type' => str_contains(strtolower($eskulName), 'pramuka') ? 'PRAMUKA' : 'ESKUL',
                    'instruktur_id' => $instruktur ? $instruktur->id : 1,
                ]);
            }
            $eskulIds[] = $eskul->id;
        }

        if (!empty($senbudName)) {
            $senbud = Eskul::where('type', 'SENBUD')
                ->where(function ($q) use ($senbudName) {
                    $q->whereRaw('LOWER(name) = ?', [strtolower($senbudName)])
                      ->orWhere('name', 'like', "%{$senbudName}%");
                })->first();
            if (!$senbud) {
                $instruktur = User::where('role_id', 3)->first();
                $senbud = Eskul::create([
                    'name' => $senbudName,
                    'type' => 'SENBUD',
                    'instruktur_id' => $instruktur ? $instruktur->id : 1,
                ]);
            }
            $eskulIds[] = $senbud->id;
        }

        if (!empty($eskulIds)) {
            $student->eskuls()->syncWithoutDetaching($eskulIds);
        }

        return response()->json([
            'status' => 'success',
            'message' => "Data siswa {$student->name} (NIS: {$student->nis}) berhasil disinkronkan ke SIBAS.",
            'student_id' => $student->id,
        ]);
    }

    // =========================================================
    // 9. GALERI FOTO KEGIATAN (Card View)
    // =========================================================
    public function galeriIndex()
    {
        $schedules = Schedule::with(['eskul.instruktur', 'attendances'])
            ->whereNotNull('photo_url')
            ->orderBy('activity_date', 'desc')
            ->paginate(10)
            ->withQueryString();

        // Enrich each schedule with attendance summary
        $schedules->getCollection()->transform(function ($schedule) {
            $total = $schedule->attendances->count();
            $hadir = $schedule->attendances->where('status', 'HADIR')->count();
            $tidakHadir = $total - $hadir;

            $schedule->attendance_summary = [
                'total' => $total,
                'hadir' => $hadir,
                'tidak_hadir' => $tidakHadir,
                'percentage' => $total > 0 ? round(($hadir / $total) * 100) : 0,
            ];

            return $schedule;
        });

        // Pantau juga sesi yang belum mengunggah foto dokumentasi
        $pendingSchedules = Schedule::with(['eskul.instruktur'])
            ->whereNull('photo_url')
            ->orderBy('activity_date', 'desc')
            ->take(12)
            ->get();

        $totalPendingPhotos = Schedule::whereNull('photo_url')->count();

        return view('admin.galeri.index', compact('schedules', 'pendingSchedules', 'totalPendingPhotos'));
    }

    public function galeriDetail($schedule_id)
    {
        $schedule = Schedule::with([
            'eskul.instruktur',
            'attendances.student.rayon',
            'sanggaRooms.sangga',
        ])->findOrFail($schedule_id);

        $attendances = $schedule->attendances;
        $total = $attendances->count();
        $hadir = $attendances->where('status', 'HADIR')->count();

        $summary = [
            'total' => $total,
            'hadir' => $hadir,
            'sakit' => $attendances->where('status', 'SAKIT')->count(),
            'izin' => $attendances->where('status', 'IZIN')->count(),
            'alpa' => $attendances->where('status', 'ALPA')->count(),
            'dispen' => $attendances->where('status', 'DISPEN')->count(),
            'percentage' => $total > 0 ? round(($hadir / $total) * 100) : 0,
        ];

        return view('admin.galeri.detail', compact('schedule', 'summary'));
    }

    // =========================================================
    // 10. DETEKSI JADWAL SISWA BERTABRAKAN
    // =========================================================
    public function clashDetection()
    {
        $clashes = Eskul::detectStudentClashes();

        $totalClashes = count($clashes);
        $uniqueStudents = collect($clashes)->pluck('student_id')->unique()->count();

        $perPage = 10;
        $currentPage = \Illuminate\Pagination\LengthAwarePaginator::resolveCurrentPage();
        $clashCollection = collect($clashes);
        $clashes = new \Illuminate\Pagination\LengthAwarePaginator(
            $clashCollection->slice(($currentPage - 1) * $perPage, $perPage)->values(),
            $clashCollection->count(),
            $perPage,
            $currentPage,
            ['path' => request()->url(), 'query' => request()->query()]
        );

        return view('admin.clash.index', compact('clashes', 'totalClashes', 'uniqueStudents'));
    }
}
