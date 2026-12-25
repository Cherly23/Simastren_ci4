<?php

namespace App\Controllers;

class Log extends BaseController
{
    private function dateRange($builder, string $column, array $filters): void
    {
        $dari   = trim((string) ($filters['dari'] ?? ''));
        $sampai = trim((string) ($filters['sampai'] ?? ''));

        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $dari)) {
            $builder->where($column . ' >=', $dari . ' 00:00:00');
        }
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $sampai)) {
            $builder->where($column . ' <=', $sampai . ' 23:59:59');
        }
    }

    public function login()
    {
        $filters = [
            'dari'   => trim((string) $this->request->getGet('dari')),
            'sampai' => trim((string) $this->request->getGet('sampai')),
            'q'      => trim((string) $this->request->getGet('q')),
            'status' => trim((string) $this->request->getGet('status')),
        ];

        $db = \Config\Database::connect();
        $builder = $db->table('log_login l')
            ->select('l.*, u.username')
            ->join('user u', 'u.email = l.email', 'left');

        $this->dateRange($builder, 'l.waktu_login', $filters);

        if (in_array($filters['status'], ['Sukses', 'Gagal', 'Logout'], true)) {
            $builder->where('l.status_login', $filters['status']);
        }
        if ($filters['q'] !== '') {
            $builder->groupStart()
                ->like('l.email', $filters['q'])
                ->orLike('u.username', $filters['q'])
                ->groupEnd();
        }

        $logs = $builder->orderBy('l.waktu_login', 'DESC')->limit(200)->get()->getResultArray();

        return view('log/login', [
            'title'   => 'Log Login',
            'logs'    => $logs,
            'filters' => $filters,
        ]);
    }

    public function santri()
    {
        $filters = [
            'dari'   => trim((string) $this->request->getGet('dari')),
            'sampai' => trim((string) $this->request->getGet('sampai')),
            'q'      => trim((string) $this->request->getGet('q')),
        ];

        $db = \Config\Database::connect();
        $builder = $db->table('log_santri l')
            ->select('l.*, u.username')
            ->join('user u', 'u.email = l.email', 'left');

        $this->dateRange($builder, 'l.waktu_perubahan', $filters);

        if ($filters['q'] !== '') {
            $builder->groupStart()
                ->like('l.email', $filters['q'])
                ->orLike('u.username', $filters['q'])
                ->orLike('l.keterangan', $filters['q'])
                ->groupEnd();
        }

        $logs = $builder->orderBy('l.waktu_perubahan', 'DESC')->limit(200)->get()->getResultArray();

        return view('log/santri', [
            'title'   => 'Log Perubahan Santri',
            'logs'    => $logs,
            'filters' => $filters,
        ]);
    }
}
