<?php

namespace App\Http\Controllers;

use App\Models\AuditTrail;
use Illuminate\Http\Request;

class AuditTrailController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | HALAMAN HISTORY & AUDIT
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        // Menentukan tab aktif
        $tab = $this->resolveTab($request);

        // Menghitung total masing-masing kategori
        $counts = [

            'audit_trail' => AuditTrail::where(
                'category',
                AuditTrail::CATEGORY_AUDIT_TRAIL
            )->count(),

            'activity_log' => AuditTrail::where(
                'category',
                AuditTrail::CATEGORY_ACTIVITY_LOG
            )->count(),

        ];

        // Mengambil data sesuai filter
        $logs = $this->filteredQuery($request, $tab)
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.history-audit', [

            'logs' => $logs,

            'tab' => $tab,

            'counts' => $counts,

            'modules' => AuditTrail::MODULES,

        ]);
    }


    /*
    |--------------------------------------------------------------------------
    | MENENTUKAN TAB
    |--------------------------------------------------------------------------
    */

    private function resolveTab(Request $request): string
    {
        $tab = $request->query('tab', 'audit_trail');

        if (!in_array($tab, [
            'audit_trail',
            'activity_log'
        ], true)) {

            return 'audit_trail';
        }

        return $tab;
    }


    /*
    |--------------------------------------------------------------------------
    | QUERY FILTER DAN PENCARIAN
    |--------------------------------------------------------------------------
    */

    private function filteredQuery(
        Request $request,
        string $tab
    ) {

        $query = AuditTrail::query()
            ->where('category', $tab);


        // PENCARIAN PENGGUNA DAN DESKRIPSI

        $search = trim((string) $request->query('q', ''));

        $search = mb_substr($search, 0, 150);

        if ($search !== '') {

            $query->where(function ($builder) use ($search) {

                $builder->where(
                    'user_name',
                    'like',
                    '%' . $search . '%'
                );

                $builder->orWhere(
                    'description',
                    'like',
                    '%' . $search . '%'
                );

            });
        }


        // FILTER TANGGAL MULAI

        $from = $request->query('from');

        if ($this->validDate($from)) {

            $query->whereDate(
                'created_at',
                '>=',
                $from
            );
        }


        // FILTER TANGGAL SELESAI

        $to = $request->query('to');

        if ($this->validDate($to)) {

            if (!$this->validDate($from) || $to >= $from) {

                $query->whereDate(
                    'created_at',
                    '<=',
                    $to
                );
            }
        }


        // FILTER MODUL

        $module = $request->query('module');

        if (
            $module &&
            array_key_exists($module, AuditTrail::MODULES)
        ) {

            $query->where('module', $module);
        }


        // FILTER AKSI

        $action = $request->query('action');

        $allowedActions = [
            'create',
            'update',
            'delete',
            'login',
            'logout',
            'request_password_reset',
            'reset_password',
        ];

        if (in_array($action, $allowedActions, true)) {

            if (in_array($action, [
                'create',
                'update',
                'delete'
            ], true)) {

                // Contoh: create_katalog
                $query->where(
                    'action',
                    'like',
                    $action . '_%'
                );

            } else {

                // Contoh: login, logout, reset_password
                $query->where('action', $action);
            }
        }

        return $query;
    }


    /*
    |--------------------------------------------------------------------------
    | VALIDASI FORMAT TANGGAL
    |--------------------------------------------------------------------------
    */

    private function validDate($date): bool
    {
        if (!is_string($date) || $date === '') {
            return false;
        }

        $parsed = \DateTime::createFromFormat(
            '!Y-m-d',
            $date
        );

        return $parsed &&
            $parsed->format('Y-m-d') === $date;
    }


    /*
    |--------------------------------------------------------------------------
    | EXPORT CSV
    |--------------------------------------------------------------------------
    */

    public function export(Request $request)
    {
        $tab = $this->resolveTab($request);

        $logs = $this->filteredQuery($request, $tab)
            ->orderByDesc('created_at')
            ->orderByDesc('id');

        $filename = 'walkot-farm-' .
            $tab . '-' .
            now()->format('Ymd-His') .
            '.csv';

        return response()->streamDownload(

            function () use ($logs) {

                $handle = fopen('php://output', 'w');

                // BOM agar karakter Indonesia terbaca di Excel
                fwrite($handle, "\xEF\xBB\xBF");

                // Header CSV
                fputcsv($handle, [

                    'Waktu',
                    'Pengguna',
                    'Kategori',
                    'Aksi',
                    'Modul',
                    'Perubahan',
                    'Model',
                    'ID Data',
                    'IP Address',
                    'User Agent',
                    'Metadata',

                ]);

                // Mengambil semua hasil filter
                foreach ($logs->cursor() as $log) {

                    $metadata = $log->metadata ?: [];

                    fputcsv($handle, [

                        $this->safeCsv(
                            optional($log->created_at)
                                ->format('Y-m-d H:i:s')
                        ),

                        $this->safeCsv($log->user_name),

                        $this->safeCsv($log->category),

                        $this->safeCsv($log->action),

                        $this->safeCsv(
                            AuditTrail::MODULES[$log->module]
                                ?? $log->module
                        ),

                        $this->safeCsv($log->description),

                        $this->safeCsv($log->model_type),

                        $this->safeCsv($log->model_id),

                        $this->safeCsv(
                            data_get($metadata, 'ip')
                        ),

                        $this->safeCsv(
                            data_get($metadata, 'user_agent')
                        ),

                        $this->safeCsv(
                            json_encode(
                                $metadata,
                                JSON_UNESCAPED_UNICODE |
                                JSON_UNESCAPED_SLASHES
                            )
                        ),

                    ]);
                }

                fclose($handle);
            },

            $filename,

            [
                'Content-Type' => 'text/csv; charset=UTF-8',
            ]
        );
    }


    /*
    |--------------------------------------------------------------------------
    | PERLINDUNGAN CSV FORMULA INJECTION
    |--------------------------------------------------------------------------
    */

    private function safeCsv($value): string
    {
        if ($value === null) {
            return '';
        }

        $value = (string) $value;

        // Mencegah teks dieksekusi sebagai formula spreadsheet
        if (preg_match('/^\s*[=+\-@]/u', $value)) {

            return "'" . $value;
        }

        return $value;
    }
}