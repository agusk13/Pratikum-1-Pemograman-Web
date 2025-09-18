<?php

namespace App\Http\Controllers;

use App\Models\MahasiswaMagang;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExportController extends Controller
{
    public function exportCsv()
    {
        $fileName = 'mahasiswa_magang.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
        ];

        $columns = ['id','nama','nim','prodi','instansi_tujuan','tanggal_mulai','tanggal_selesai','created_at'];

        $callback = function() use ($columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            MahasiswaMagang::orderBy('id')->chunk(100, function($rows) use ($file) {
                foreach ($rows as $row) {
                    fputcsv($file, [
                        $row->id,
                        $row->nama,
                        $row->nim,
                        $row->prodi,
                        $row->instansi_tujuan,
                        $row->tanggal_mulai,
                        $row->tanggal_selesai,
                        $row->created_at,
                    ]);
                }
            });

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
