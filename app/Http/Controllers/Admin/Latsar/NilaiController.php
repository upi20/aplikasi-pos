<?php

namespace App\Http\Controllers\Admin\Latsar;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Latsar\Absensi\Peserta as AbsensiPeserta;
use App\Models\Latsar\BudiPekerti\Peserta as BudiPekertiPeserta;
use App\Models\Latsar\Keaktifan\Peserta as KeaktifanPeserta;
use App\Models\Latsar\Kuis\Peserta as KuisPeserta;
use App\Models\Latsar\Latsar;
use App\Models\Latsar\Peserta as LatsarPeserta;
use App\Models\Latsar\Tugas\Peserta as TugasPeserta;
use App\Models\Peserta;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\PageSetup;

class NilaiController extends Controller
{
    public function index(Request $request)
    {
        $datatable = $this->datatable($request);
        $kriteria = $this->get_kriteria();
        $page_attr = adminBreadcumb(h_prefix());
        $angkatans = LatsarPeserta::distinct()->orderBy('angkatan', 'desc')->pluck('angkatan');
        $latsars = Latsar::orderBy('dibuka', 'desc')->orderBy('nama')->get();
        $latsar_id = $request->latsar_id ?? setting_get('latsar.pendaftaran.latsar_id');
        $angkatan = $request->angkatan ?? setting_get('latsar.pendaftaran.angkatan');
        $blokir = $request->blokir;
        $latsar = Latsar::findOrFail($latsar_id);
        $view = path_view('pages.admin.latsar.nilai');
        $data = compact('page_attr', 'view', 'kriteria', 'datatable', 'angkatans', 'latsars', 'latsar_id', 'angkatan', 'latsar', 'blokir');
        $data['compact'] = $data;
        return view($view, $data);
    }

    public function datatable(Request $request)
    {
        $latsar_id = $request->latsar_id ?? setting_get('latsar.pendaftaran.latsar_id');
        $angkatan = $request->angkatan ?? setting_get('latsar.pendaftaran.angkatan');
        $request->{'latsar_id'} = $latsar_id;
        $request->{'angkatan'} = $angkatan;
        $blokir = $request->blokir;
        $t_peserta = Peserta::tableName;
        $table = LatsarPeserta::tableName;

        // get semua data
        $pesertas = LatsarPeserta::where('angkatan', $angkatan)->where('latsar_id', $latsar_id)->orderBy('peserta_id');
        if ($blokir != null) {
            $pesertas->join($t_peserta, "$t_peserta.id", '=', "$table.peserta_id")->where("$t_peserta.blokir", $blokir);
        }
        $pesertas = $pesertas->get();

        $peserta_absensi = AbsensiPeserta::datatable($request);
        $peserta_kuis = KuisPeserta::datatable($request);
        $peserta_keaktifan = KeaktifanPeserta::datatable($request);
        $peserta_budi_pekerti = BudiPekertiPeserta::datatable($request);
        $peserta_tugas = TugasPeserta::datatable_v2($request);

        // 1 data alternatif
        $alternatifs = [];
        foreach ($pesertas as $i => $v) {
            // absensi
            $v->nilai_absensi = $peserta_absensi['body'][$i]['nilai_sum'];
            $v->nilai_absensi_str = $peserta_absensi['body'][$i]['nilai_sum_str'];
            $jumlah = $v->nilai_absensi;
            $jumlah_str = "Absensi: $v->nilai_absensi";

            // kuis
            $v->nilai_kuis = $peserta_kuis['body'][$i]['nilai_sum'];
            $v->nilai_kuis_str = $peserta_kuis['body'][$i]['nilai_sum_str'];
            $jumlah += $v->nilai_kuis;
            $jumlah_str .= " + Kuis: {$v->nilai_kuis}";

            // // budi_pekerti
            // $v->nilai_budi_pekerti = $peserta_budi_pekerti['body'][$i]['nilai_sum'];
            // $v->nilai_budi_pekerti_str = $peserta_budi_pekerti['body'][$i]['nilai_sum_str'];
            // $jumlah += $v->nilai_budi_pekerti;
            // $jumlah_str .= " + {$v->nilai_budi_pekerti}";

            // keaktifan
            $v->nilai_keaktifan = $peserta_keaktifan['body'][$i]['nilai_sum'];
            $v->nilai_keaktifan_str = $peserta_keaktifan['body'][$i]['nilai_sum_str'];
            $jumlah += $v->nilai_keaktifan;
            $jumlah_str .= " + Tugas: {$v->nilai_keaktifan}";

            // tugas
            $v->nilai_tugas = $peserta_tugas['body'][$i]['nilai_sum'];
            $v->nilai_tugas_str = $peserta_tugas['body'][$i]['nilai_sum_str'];
            $jumlah += $v->nilai_tugas;
            $jumlah_str .= " + Tugas Khusus: {$v->nilai_tugas}";

            // biodata
            $v->nama = $peserta_absensi['body'][$i]['nama'];
            $v->email = $peserta_absensi['body'][$i]['email'];
            $v->nopeserta = $peserta_absensi['body'][$i]['nopeserta'];
            $v->blokir = $peserta_absensi['body'][$i]['blokir'];
            $v->blokir_catatan = $peserta_absensi['body'][$i]['blokir_catatan'];
            $v->jumlah = $jumlah;
            $v->jumlah_str = $jumlah_str;

            $alternatifs[] = $v;
        }

        return $alternatifs;
    }

    public function get_kriteria()
    {
        $kriteria['absensi']['bobot'] = setting_get('latsar.spk.kriteria.absensi.bobot', 25);
        $kriteria['absensi']['nama'] = setting_get('latsar.spk.kriteria.absensi.nama', 'Absensi');
        $kriteria['kuis']['bobot'] = setting_get('latsar.spk.kriteria.kuis.bobot', 25);
        $kriteria['kuis']['nama'] = setting_get('latsar.spk.kriteria.kuis.nama', 'Kuis');
        // $kriteria['budi_pekerti']['bobot'] = setting_get('latsar.spk.kriteria.budi_pekerti.bobot', 25);
        // $kriteria['budi_pekerti']['nama'] = setting_get('latsar.spk.kriteria.budi_pekerti.nama', 'Budi Pekerti');
        $kriteria['keaktifan']['bobot'] = setting_get('latsar.spk.kriteria.keaktifan.bobot', 25);
        $kriteria['keaktifan']['nama'] = setting_get('latsar.spk.kriteria.keaktifan.nama', 'Tugas');
        $kriteria['tugas']['bobot'] = setting_get('latsar.spk.kriteria.tugas.bobot', 25);
        $kriteria['tugas']['nama'] = setting_get('latsar.spk.kriteria.tugas.nama', 'NIB dan Compro');

        return $kriteria;
    }

    public function export(Request $request)
    {
        $kriteria = $this->get_kriteria();
        $latsar_id = $request->latsar_id ?? setting_get('latsar.pendaftaran.latsar_id');
        $angkatan = $request->angkatan ?? setting_get('latsar.pendaftaran.angkatan');
        $latsar = Latsar::find($latsar_id);
        $body = $this->datatable($request);
        $details = $body;

        // poin-poin header disini
        $headers = [
            'No',
            'No Peserta',
            'Nama',
        ];

        foreach ($kriteria as $kegiatan) $headers[] = $kegiatan['nama'];
        $headers[] = 'Jumlah';

        // laporan baru
        $row = 1;
        $col_start = "A";
        $col_end = chr(64 + count($headers));
        $title_excel = "Akumulasi Nilai Peserta Latsar {$latsar->nama} Angkatan {$angkatan}";
        // Header excel ================================================================================================
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Dokumen Properti
        $spreadsheet->getProperties()
            ->setCreator("Administrator")
            ->setLastModifiedBy("Administrator")
            ->setTitle($title_excel)
            ->setSubject("Administrator")
            ->setDescription($title_excel)
            ->setKeywords("Laporan, Report")
            ->setCategory("Laporan, Report");

        // set default font
        $spreadsheet->getDefaultStyle()->getFont()->setName('Calibri');
        $spreadsheet->getDefaultStyle()->getFont()->setSize(11);

        // header 2 ====================================================================================================
        $row += 1;
        $sheet->mergeCells($col_start . $row . ":" . $col_end . $row)
            ->setCellValue("A$row", $title_excel);
        $sheet->getStyle($col_start . $row . ":" . $col_end . $row)->applyFromArray([
            "font" => [
                "bold" => true,
                "size" => 13
            ],
            "alignment" => [
                "horizontal" => Alignment::HORIZONTAL_CENTER,
            ],
        ]);

        // Tabel =======================================================================================================
        // Tabel Header
        $row += 2;
        $styleArray = [
            'font' => [
                'bold' => true,
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                ],
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => [
                    'rgb' => '93C5FD',
                ]
            ],
        ];
        $sheet->getStyle($col_start . $row . ":" . $col_end . $row)->applyFromArray($styleArray);
        $sheet->getStyle($col_start . $row . ":" . $col_end . $row)->getAlignment()->setWrapText(true);
        $row++;
        $styleArray['fill']['startColor']['rgb'] = 'E5E7EB';
        $sheet->getStyle($col_start . $row . ":" . $col_end . $row)->applyFromArray($styleArray);

        // apply header
        for ($i = 0; $i < count($headers); $i++) {
            $sheet->setCellValue(chr(65 + $i) . ($row - 1), $headers[$i]);
            $sheet->setCellValue(chr(65 + $i) . $row, ($i + 1));
        }

        // tabel body
        $styleArray = [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['argb' => '000000'],
                ],
            ],
            "alignment" => [
                'wrapText' => TRUE,
                'vertical' => Alignment::VERTICAL_TOP
            ]
        ];
        $start_tabel = $row + 1;
        foreach ($details as $detail) {
            $c = 0;
            $row++;
            $detail = (object)$detail;
            $sheet->setCellValue(chr(65 + $c) . "$row", ($row - 5));
            $sheet->setCellValue(chr(65 + ++$c) . "$row", $detail->nopeserta);
            $sheet->setCellValue(chr(65 + ++$c) . "$row", $detail->nama);
            $chr_start = chr(65 + $c);
            foreach ($kriteria as $i => $k) {
                $sheet->setCellValue(chr(65 + ++$c) . "$row", $detail["nilai_$i"]);
            }
            $sheet->setCellValue(chr(65 + ++$c) . "$row", "=SUM({$chr_start}{$row}:{$col_end}{$row})");

            if ($detail->blokir) {
                $spreadsheet->getActiveSheet()->getStyle($col_start . $row . ":" .  $col_end . $row)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('FF0000');
            }
        }

        // format
        $sheet->getStyle($col_start . $start_tabel . ":" . $col_start . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // border all data
        $sheet->getStyle($col_start . $start_tabel . ":" . $col_end . $row)->applyFromArray($styleArray);


        // function for width column
        function w($width)
        {
            return 0.71 + $width;
        }

        // set width column
        for ($i = 65; $i < (65 + count($headers)); $i++) {
            $spreadsheet->getActiveSheet()->getColumnDimension(chr($i))->setAutoSize(true);
        }

        // set  printing area
        $spreadsheet->getActiveSheet()->getPageSetup()->setPrintArea($col_start . '1:' . $col_end . $row);
        $spreadsheet->getActiveSheet()->getPageSetup()
            ->setOrientation(PageSetup::ORIENTATION_PORTRAIT);
        $spreadsheet->getActiveSheet()->getPageSetup()
            ->setPaperSize(PageSetup::PAPERSIZE_A4);

        // margin
        $spreadsheet->getActiveSheet()->getPageMargins()->setTop(1);
        $spreadsheet->getActiveSheet()->getPageMargins()->setRight(0);
        $spreadsheet->getActiveSheet()->getPageMargins()->setLeft(0);
        $spreadsheet->getActiveSheet()->getPageMargins()->setBottom(0);

        // page center on
        $spreadsheet->getActiveSheet()->getPageSetup()->setHorizontalCentered(true);
        $spreadsheet->getActiveSheet()->getPageSetup()->setVerticalCentered(false);

        // simpan langsung
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $title_excel . '.xlsx"');
        header('Cache-Control: max-age=0');
        $writer = IOFactory::createWriter($spreadsheet, 'Xlsx');
        $writer->save('php://output');
        exit;
        die;
    }
}
