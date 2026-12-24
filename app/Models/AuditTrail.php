<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;

class AuditTrail extends Model
{
    protected $table = 'audit_trails';

    protected $fillable = [
        'user_id',
        'user_name',
        'category',
        'action',
        'module',
        'description',
        'model_type',
        'model_id',
        'metadata',
    ];

    protected $casts = [
        'metadata' => 'array',
    ];

    /*
    |--------------------------------------------------------------------------
    | KATEGORI LOG
    |--------------------------------------------------------------------------
    */

    public const CATEGORY_AUDIT_TRAIL = 'audit_trail';

    public const CATEGORY_ACTIVITY_LOG = 'activity_log';


    /*
    |--------------------------------------------------------------------------
    | DAFTAR MODUL
    |--------------------------------------------------------------------------
    */

    public const MODULES = [

        'auth' => 'Autentikasi',

        'dashboard' => 'Dashboard',

        'siap_panen' => 'Siap Panen',

        'katalog' => 'Katalog',

        'penjualan_stok' => 'Penjualan & Stok',

        'pengguna' => 'Pengguna & Hak Akses',

        'tanaman' => 'Data Tanaman',

        'berita' => 'Berita',

        'kegiatan' => 'Kegiatan',

    ];


    /*
    |--------------------------------------------------------------------------
    | RELASI USER
    |--------------------------------------------------------------------------
    */

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }


    /*
    |--------------------------------------------------------------------------
    | NORMALISASI ACTION
    |--------------------------------------------------------------------------
    */

    public static function normalizeAction(
        string $action,
        string $module
    ): string {

        $action = strtolower(trim($action));

        $module = strtolower(trim($module));

        // Login dan logout tidak perlu digabung dengan nama modul
        if (in_array($action, ['login', 'logout'], true)) {
            return $action;
        }

        // Alias aksi
        $aliases = [

            'store' => 'create',
            'create' => 'create',
            'add' => 'create',

            'edit' => 'update',
            'update' => 'update',

            'destroy' => 'delete',
            'delete' => 'delete',
            'remove' => 'delete',

        ];

        $normalized = $aliases[$action] ?? $action;

        // Gabungkan aksi CRUD dengan nama modul
        if (in_array($normalized, [
            'create',
            'update',
            'delete'
        ], true)) {

            return $normalized . '_' . $module;
        }

        // Aksi lain seperti reset_password tetap apa adanya
        return $normalized;
    }


    /*
    |--------------------------------------------------------------------------
    | MEMBERSIHKAN METADATA SENSITIF
    |--------------------------------------------------------------------------
    */

    private static function sanitizeMetadata(array $metadata): array
    {
        foreach ($metadata as $key => $value) {

            if (preg_match(
                '/password|token|secret|authorization|api[_-]?key/i',
                (string) $key
            )) {

                $metadata[$key] = '[REDACTED]';

            } elseif (is_array($value)) {

                $metadata[$key] = self::sanitizeMetadata($value);
            }
        }

        return $metadata;
    }


    /*
    |--------------------------------------------------------------------------
    | FUNGSI UTAMA PENCATATAN
    |--------------------------------------------------------------------------
    */

    public static function log(
        string $action,
        string $module,
        string $description,
        ?string $modelType = null,
        ?int $modelId = null,
        array $metadata = [],
        ?string $userName = null,
        string $category = 'audit_trail'
    ): self {

        // Mengambil pengguna yang sedang login
        $actor = Auth::user();

        // Mendukung pencatatan reset password
        // ketika pengguna belum login
        $metadataUserId = $metadata['user_id'] ?? null;

        unset($metadata['user_id']);

        $userId = $actor
            ? $actor->getAuthIdentifier()
            : $metadataUserId;

        // Mengambil informasi request
        $requestMetadata = [];

        if (app()->bound('request')) {

            $request = request();

            $requestMetadata = [
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ];
        }

        // Menggabungkan metadata
        $metadata = array_merge(
            $requestMetadata,
            $metadata
        );

        // Menghilangkan informasi sensitif
        $metadata = self::sanitizeMetadata($metadata);

        // Menyimpan log ke database
        return static::create([

            'user_id' => $userId,

            'user_name' => $userName !== null
                ? trim($userName)
                : optional($actor)->name,

            'category' => $category,

            'action' => self::normalizeAction(
                $action,
                $module
            ),

            'module' => strtolower(trim($module)),

            'description' => $description,

            'model_type' => $modelType,

            'model_id' => $modelId,

            'metadata' => $metadata,

        ]);
    }
}