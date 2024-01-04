<?php

namespace App\Models\Latsar\Absensi;

use App\Models\Latsar\Latsar;
use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Haruncpi\LaravelUserActivity\Traits\Loggable;
use Illuminate\Support\Str;
use App\Models\Latsar\Peserta as LatsarPeserta;
use App\Models\Latsar\PesertaDaftar;
use App\Models\Peserta as ModelsPeserta;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\PageSetup;

class Peserta extends Model
{
    use HasFactory, Sluggable, Loggable;

    protected $fillable = [
        'latsar_id',
        'peserta_id',
        'kegiatan_id',
        'peserta_latsar_id',
        'angkatan',
        'no',
        'waktu',
        'nilai',
    ];

    protected $primaryKey = 'id';
    protected $table = 'latsar_absensi_peserta';
    const tableName = 'latsar_absensi_peserta';
    const image_folder = '/upload/latsar/absensi/peserta';
    const image_default = 'upload/latsar/absensi/peserta/default.jpg';

    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'nama'
            ]
        ];
    }

    public function latsar()
    {
        $this->belongsTo(Latsar::class, 'latsar_id', 'id');
    }

    public function kegiatan()
    {
        return $this->belongsTo(Kegiatan::class, 'kegiatan_id', 'id');
    }

    public function peserta()
    {
        return $this->belongsTo(ModelsPeserta::class, 'peserta_id', 'id');
    }

    public static function datatable(Request $request)
    {
        $angkatan = $request->angkatan;
        $latsar_id = $request->latsar_id;
        $blokir = $request->blokir;
        // get kegiatan
        $kegiatans = Kegiatan::where('angkatan', $angkatan)->where('latsar_id', $latsar_id)->orderBy('tanggal')->get();

        $kegiatans = $kegiatans->map(function ($query) {
            $query->tanggal_str = carbon_parse($query->tanggal, 'd-m-Y');
            return $query;
        });

        // get peserta
        $pesertas = LatsarPeserta::with(['peserta', 'absensi_nilai.kegiatan' => function ($query) use ($latsar_id) {
            $query->where('latsar_id', $latsar_id);
        }])->where('angkatan', $angkatan)->where('latsar_id', $latsar_id)->orderBy('peserta_id')->get();

        // absensi
        $absensi = [];
        foreach ($pesertas as $v) {
            // sort kegiatan
            $peserta = $v->peserta;
            if ($blokir == 1) {
                if ($peserta->blokir == 0) continue;
            } else if ($blokir === "0") {
                if ($peserta->blokir == 1) continue;
            }

            // absensi
            $absensis = [];
            $sum = 0;
            $sum_str = "";
            foreach ($kegiatans as $k) {
                $nilai = null;
                foreach ($v->absensi_nilai ?? [] as $n) {
                    if ($n->kegiatan_id == $k->id) $nilai = $n;
                }
                if ($nilai != null) {
                    $sum += $nilai->nilai;
                    $sum_str .= (($sum_str == '' ? '' : " + ") . "{$nilai->kegiatan->nama}: $nilai->nilai");
                }
                $k->nilai = $nilai;
                $absensis[] = $k->toArray();
            }
            $peserta->absensis = $absensis;
            $peserta->nilai_sum = $sum;
            $peserta->nilai_sum_str = $sum_str;
            $absensi[] = $peserta->toArray();
        }
        $body = $absensi;
        $header = $kegiatans;
        return compact('header', 'body');
    }

    public static function get($time = null)
    {
        if ($time == null) $time = date('H:i:s');
        $get = Rule::whereRaw("'$time' <= sampai")->first();
        $nilai = 0;
        if ($get != null) $nilai = $get->nilai;
        return $nilai;
    }

    public static function makeKey(): string
    {
        $loop = true;
        $result = '';
        while ($loop) {
            $result = Str::uuid();
            $result = str_replace('$', '', $result);
            $result = str_replace('&', '', $result);
            $result = str_replace('/', '', $result);

            $cek = static::where('key', $result)->count();
            if ($cek <= 0) $loop = false;
        }

        return $result;
    }

    public static function format(Request $request)
    {
        $latsar_id = $request->latsar_id;
        $angkatan = $request->angkatan;
        $latsar = Latsar::find($latsar_id);

        $body = static::datatable($request);
        $details = $body['body'];


        // data body
        // $details = [];
        $bulan_array = [
            1 => 'Januari',
            2 => 'February',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember',
        ];
        $today_m = (int)Date("m");
        $today_d = (int)Date("d");
        $today_y = (int)Date("Y");

        $date = $today_d . " " . $bulan_array[$today_m] . " " . $today_y;

        // poin-poin header disini
        $headers = [
            'ID',
            'Nama',
        ];

        foreach ($body['header'] as $kegiatan) $headers[] = ($kegiatan->nama . "\n" . $kegiatan->tanggal);
        $headers[] = 'Jumlah';

        // laporan baru
        $row = 1;
        $col_start = "A";
        $col_end = chr(64 + count($headers));
        $title_excel = "Nilai Absensi Pelatihan Dasar {$latsar->nama} Angkatan {$angkatan}";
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
        $sheet->mergeCells($col_start . $row . ":" . $col_end . $row)->setCellValue("A$row", $title_excel);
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
        // $styleArray['fill']['startColor']['rgb'] = 'E5E7EB';
        // $sheet->getStyle($col_start . $row . ":" . $col_end . $row)->applyFromArray($styleArray);

        // apply header
        for ($i = 0; $i < count($headers); $i++) {
            $sheet->setCellValue(chr(65 + $i) . ($row - 1), $headers[$i]);
            // $sheet->setCellValue(chr(65 + $i) . $row, ($i + 1));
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
        $start_tabel = $row;
        foreach ($details as $detail) {
            $c = 0;
            $detail = (object)$detail;
            $sheet->setCellValue(chr(65 + $c) . "$row", $row - 4);
            $sheet->setCellValue(chr(65 + ++$c) . "$row", $detail->nama);
            $chr_start = chr(65 + $c);
            foreach ($detail->absensis as $nilai) {
                if ($nilai['nilai'] != null) {
                    $sheet->setCellValue(chr(65 + ++$c) . "$row", $nilai['nilai']['nilai']);
                } else {
                    ++$c;
                }
            }
            $sheet->setCellValue(chr(65 + ++$c) . "$row", "=SUM({$chr_start}{$row}:{$col_end}{$row})");

            if ($detail->blokir) {
                $spreadsheet->getActiveSheet()->getStyle($col_start . $row . ":" .  $col_end . $row)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('FF0000');
            }
            $row++;
        }

        // format
        $sheet->getStyle($col_start . $start_tabel . ":" . $col_start . $row - 1)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        // border all data
        $sheet->getStyle($col_start . $start_tabel . ":" . $col_end . $row - 1)->applyFromArray($styleArray);

        // $spreadsheet->getActiveSheet()->getStyle('B' . $start_tabel . ":B" . $row)->getNumberFormat()
        //     ->setFormatCode('0');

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

    public static function dataEdit($peserta_id, $latsar_id, $angkatan)
    {
        $kegiatans = Kegiatan::where('angkatan', $angkatan)->where('latsar_id', $latsar_id)->orderBy('tanggal')->get();

        $kegiatans = $kegiatans->map(function ($query) {
            $query->tanggal_str = carbon_parse($query->tanggal, 'd-m-Y');
            return $query;
        });

        $v = LatsarPeserta::with(['peserta', 'absensi_nilai' => function ($query) use ($latsar_id) {
            $query->where('latsar_id', $latsar_id);
        }])->where('angkatan', $angkatan)->where('latsar_id', $latsar_id)->where('peserta_id', $peserta_id)->first();

        // absensi
        $absensis = [];
        $sum = 0;
        foreach ($kegiatans as $k) {
            $nilai = null;
            foreach ($v->absensi_nilai ?? [] as $n) {
                if ($n->kegiatan_id == $k->id) $nilai = $n;
            }
            if ($nilai != null) $sum += $nilai->nilai;
            $k->nilai = $nilai;
            $absensis[] = $k->toArray();
        }

        $v->absensis = $absensis;

        unset($v->absensi_nilai);

        return $v;
    }
}
