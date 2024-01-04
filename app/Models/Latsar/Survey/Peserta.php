<?php

namespace App\Models\Latsar\Survey;

use App\Models\Latsar\Latsar;
use App\Models\Latsar\Peserta as LatsarPeserta;
use App\Models\Peserta as ModelsPeserta;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Haruncpi\LaravelUserActivity\Traits\Loggable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\PageSetup;

class Peserta extends Model
{
    use HasFactory, Loggable;

    protected $fillable = [
        // 'latsar_id',
        'kegiatan_id',
        'peserta_id',
        // 'peserta_latsar_id',
    ];

    protected $primaryKey = 'id';
    protected $table = 'latsar_survey_peserta';
    const tableName = 'latsar_survey_peserta';
    const image_folder = '/upload/latsar/survey/peserta';
    const image_default = 'upload/latsar/survey/peserta/default.jpg';
    const excel_folder = '/upload/latsar/survey/peserta';

    public function latsar()
    {
        return $this->belongsTo(Latsar::class, 'latsar_id', 'id');
    }

    public function survey()
    {
        return $this->belongsTo(Kegiatan::class, 'kegiatan_id', 'id');
    }

    public function peserta()
    {
        return $this->belongsTo(ModelsPeserta::class, 'peserta_id', 'id');
    }

    public function jawabans()
    {
        return $this->hasMany(Jawaban::class, 'peserta_kegiatan_id', 'id');
    }

    public static function datatable(Request $request)
    {
        $angkatan = $request->angkatan;
        $latsar_id = $request->latsar_id;
        $kegiatan_id = $request->kegiatan_id;
        $blokir = $request->blokir;
        $t_latsar_peserta = LatsarPeserta::tableName;

        // nilai
        $nilai = config('app.survey_kepuasan_nilai');
        $nilai_warna = config('app.survey_kepuasan_nilai_warna');

        // get all data pertanyaans
        $pertanyaans = Pertanyaan::whereKegiatanId($kegiatan_id)->orderBy('nomor')->get()->toArray();

        // get all data jawaban
        $jawabans = static::with(['jawabans'])->whereKegiatanId($kegiatan_id)->get()->toArray();

        // order berdasarkan urutan pertanyaan
        $jawabans = array_map(function ($j) use ($pertanyaans, $nilai, $nilai_warna) {
            $new_jawaban = [];
            foreach ($pertanyaans as $pertanyaan) {
                $found = null;
                $found_jawaban = null;
                foreach ($j['jawabans'] as $k => $jawaban) {
                    if ($jawaban['pertanyaan_id'] == $pertanyaan['id']) {
                        $found = $k;
                        if ($pertanyaan['type'] == 1) {
                            $jawaban['warna'] = null;
                            $jawaban['nilai'] = $jawaban['jawaban_esay'];
                        } else {
                            $jawaban['warna'] = $nilai_warna[$jawaban['jawaban']];
                            $jawaban['nilai'] = $nilai[$jawaban['jawaban']];
                        }
                        $found_jawaban = $jawaban;
                    }
                }

                if ($found != null) unset($j['jawabans'][$found]);
                $new_jawaban[] = $found_jawaban;
            }

            $j['jawabans'] = $new_jawaban;

            return $j;
        }, $jawabans);


        // get peserta
        $pesertas = LatsarPeserta::selectRaw("$t_latsar_peserta.*")->with(['peserta' => function ($query) {
            $query->select(['id', 'nama', 'email', 'blokir_catatan', 'blokir']);
        }])->where('angkatan', $angkatan)->where('latsar_id', $latsar_id)->orderBy('peserta_id');


        $pesertas = $pesertas->get();

        // body
        $body = [];
        foreach ($pesertas as $peserta) {
            if ((string)$blokir === "1") {
                if ($peserta->peserta->blokir == 0) continue;
            } else if ((string)$blokir === "0") {
                if ($peserta->peserta->blokir == 1) continue;
            }
            $jawaban = null;
            $found = null;
            foreach ($jawabans as $k => $j) {
                if ($j['peserta_id'] == $peserta->peserta_id) {
                    $found = $k;
                    $jawaban = $j['jawabans'];
                }
            }

            // jika jawaban sudah ditemukan maka hapus dari array
            if ($found != null) unset($jawabans[$found]);

            $body[] = array_merge($peserta->peserta->toArray(), ['jawabans' => $jawaban]);
        }

        $header = $pertanyaans;
        return compact('header', 'body');
    }

    public static function format(Request $request, Kegiatan $kegiatan)
    {
        $data = static::datatable($request);
        $details = $data['body'];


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
            'No',
            'Peserta',
        ];

        foreach ($data['header'] as $header) $headers[] = $header['pertanyaan'];

        // laporan baru
        $row = 1;
        $col_start = "A";
        $col_end = chr(64 + count($headers));
        $title_excel = "Hasil {$kegiatan->nama} {$kegiatan->latsar->nama} {$kegiatan->angkatan}";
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
        foreach ($details as $k => $detail) {
            $c = 0;
            $row++;
            $detail = (object)$detail;
            $sheet->setCellValue(chr(65 + $c) . "$row", $k + 1);
            $sheet->setCellValue(chr(65 + ++$c) . "$row", $detail->nama);
            $chr_start = chr(65 + $c);

            foreach ($detail->jawabans ?? [] as $jawaban) {
                $sheet->setCellValue(chr(65 + ++$c) . "$row", $jawaban['nilai']);
            }

            if (is_null($detail->jawabans)) {
                for ($i = 1; $i <= count($data['header']); $i++) $sheet->setCellValue(chr(65 + ++$c) . "$row", '');
            }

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
            // $spreadsheet->getActiveSheet()->getColumnDimension(chr($i))->setAutoSize(true);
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

    public static function import(Request $request)
    {
        // setup
        $excel = null;
        $error = null;
        $start = 5;
        $file_excel = '';
        $latsar_id = $request->latsar_id;
        $angkatan = $request->angkatan;
        $latsar = Latsar::find($latsar_id);
        $kegiatans = Kegiatan::where('angkatan', $angkatan)->where('latsar_id', $latsar_id)->orderBy('tanggal')->get();

        try {
            if ($file = $request->file('file')) {
                $excel = date('Ymdhis-') . $latsar->slug  .  '.' .  $file->getClientOriginalExtension();
                $folder = public_path(static::excel_folder);
                $file->move(public_path(static::excel_folder), $excel);

                $file_excel = "$folder/$excel";

                $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($file_excel);
                $workSheet = $spreadsheet->getActiveSheet();
                $array_from_excel = $workSheet->toArray();
            }
        } catch (\Throwable $th) {
            $error = $th;
            delete_file($file_excel);
        }
        if (is_null($excel)) {
            return [
                'status' => false,
                'error' => response()->json(['message' => 'File Not found', 'error' => $error], 400),
                'excel' => $file_excel
            ];
        }


        DB::beginTransaction();
        foreach ($array_from_excel as $i => $v) {
            if ($i < $start) continue;
            if ($v[0] == null) continue;

            $peserta_id = $v[0];
            $peserta_latsar = LatsarPeserta::where('peserta_id', $peserta_id)->where('latsar_id', $latsar_id)->where('angkatan', $angkatan)->first();
            if (is_null($peserta_latsar)) continue;

            foreach ($kegiatans as $j => $kegiatan) {

                // cek data
                $peserta_nilai = static::where('peserta_id', $peserta_id)
                    ->where('kegiatan_id', $kegiatan->id)
                    ->where('latsar_id', $latsar_id)
                    ->where('peserta_latsar_id', $peserta_latsar->id)
                    ->first();

                if (is_null($peserta_nilai)) {
                    $peserta_nilai = new static();
                    $peserta_nilai->peserta_id = $peserta_id;
                    $peserta_nilai->kegiatan_id = $kegiatan->id;
                    $peserta_nilai->peserta_latsar_id = $peserta_latsar->id;
                    $peserta_nilai->latsar_id = $latsar_id;
                }

                // simpan nilai
                $nilai = $v[$j + 2];
                $peserta_nilai->nilai = $nilai;
                $peserta_nilai->finish = 1;
                if ($nilai == null && $peserta_nilai->id != null) {
                    $peserta_nilai->delete();
                } else if ($nilai != null) {
                    $peserta_nilai->save();
                }
            }
        }
        DB::commit();

        delete_file($file_excel);
        return ['status' => true];
    }

    public static function dataEdit($peserta_id, $latsar_id, $angkatan)
    {
        $kegiatans = Kegiatan::where('angkatan', $angkatan)->where('latsar_id', $latsar_id)->orderBy('tanggal')->get();

        $kegiatans = $kegiatans->map(function ($query) {
            $query->tanggal_str = carbon_parse($query->tanggal, 'd-m-Y');
            return $query;
        });

        $v = LatsarPeserta::with(['peserta', 'survey_nilai' => function ($query) use ($latsar_id) {
            $query->where('latsar_id', $latsar_id);
        }])->where('angkatan', $angkatan)->where('latsar_id', $latsar_id)->where('peserta_id', $peserta_id)->first();

        // absensi
        $surveyes = [];
        $sum = 0;
        foreach ($kegiatans as $k) {
            $nilai = null;
            foreach ($v->survey_nilai ?? [] as $n) {
                if ($n->kegiatan_id == $k->id) $nilai = $n;
            }
            if ($nilai != null) $sum += $nilai->nilai;
            $k->nilai = $nilai;
            $surveyes[] = $k->toArray();
        }

        $v->surveyes = $surveyes;

        unset($v->survey_nilai);

        return $v;
    }
}
