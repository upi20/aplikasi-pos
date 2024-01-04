<?php

namespace App\Models\BusinessMatching;

use App\Models\Latsar\Latsar;
use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\Datatables\Datatables;
use Haruncpi\LaravelUserActivity\Traits\Loggable;

use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Worksheet\PageSetup;

class PengunjungTenant extends Model
{
    use HasFactory, Loggable;
    protected $fillable = [
        'tenant_id',
        'pengunjung_id',
        'waktu',
        'nilai_pelayanan',
        'nilai_produk',
        'nilai_promisi',
        'nilai_tampilan',
        'nilai_total',
        'nilai_saran',
    ];

    protected $primaryKey = 'id';
    protected $table = 'bm_pengunjung_tenant';
    const tableName = 'bm_pengunjung_tenant';

    public function pengunjung()
    {
        return $this->belongsTo(Pengunjung::class, 'pengunjung_id', 'id');
    }

    public function tenant()
    {
        return $this->belongsTo(Tenant::class, 'tenant_id', 'id');
    }

    public static function datatable(Request $request): mixed
    {
        $query = [];
        // list table
        $table = static::tableName;
        $t_pengunjung = Pengunjung::tableName;
        $t_tenant = Tenant::tableName;

        // cusotm query
        // ========================================================================================================
        // creted at and updated at
        $date_format_fun = function (string $select, string $format, string $alias) use ($table): array {
            $str = <<<SQL
                (DATE_FORMAT($table.$select, '$format'))
            SQL;
            return [$alias => $str, ($alias . '_alias') => $alias];
        };

        $c_created = 'created';
        $c_created_str = 'created_str';
        $c_updated = 'updated';
        $c_updated_str = 'updated_str';
        $query = array_merge($query, $date_format_fun('created_at', '%d-%b-%Y', $c_created));
        $query = array_merge($query, $date_format_fun('created_at', '%W, %d %M %Y %H:%i:%s', $c_created_str));
        $query = array_merge($query, $date_format_fun('updated_at', '%d-%b-%Y', $c_updated));
        $query = array_merge($query, $date_format_fun('updated_at', '%W, %d %M %Y %H:%i:%s', $c_updated_str));

        // tenant
        $c_tenant = 'tenant';
        $query[$c_tenant] = "$t_tenant.nama";
        $query["{$c_tenant}_alias"] = $c_tenant;

        // pengunjung
        $c_pengunjung = 'pengunjung';
        $query[$c_pengunjung] = "$t_pengunjung.nama";
        $query["{$c_pengunjung}_alias"] = $c_pengunjung;

        $c_pengunjung_no_whatsapp = 'pengunjung_no_whatsapp';
        $query[$c_pengunjung_no_whatsapp] = "$t_pengunjung.no_whatsapp";
        $query["{$c_pengunjung_no_whatsapp}_alias"] = $c_pengunjung_no_whatsapp;
        // ========================================================================================================


        // ========================================================================================================
        // select raw as alias
        $sraa = function (string $col) use ($query): string {
            return $query[$col] . ' as ' . $query[$col . '_alias'];
        };
        $model_filter = [
            $c_created,
            $c_created_str,
            $c_updated,
            $c_updated_str,
            $c_tenant,
            $c_pengunjung,
            $c_pengunjung_no_whatsapp,
        ];

        $to_db_raw = array_map(function ($a) use ($sraa) {
            return DB::raw($sraa($a));
        }, $model_filter);
        // ========================================================================================================


        // Select =====================================================================================================
        $model = static::select(array_merge([
            DB::raw("$table.*"),
        ], $to_db_raw))
            ->join($t_tenant, "$t_tenant.id", '=', "$table.tenant_id")
            ->join($t_pengunjung, "$t_pengunjung.id", '=', "$table.pengunjung_id");

        // Filter =====================================================================================================
        // filter check
        $f_c = function (string $param) use ($request): mixed {
            $filter = $request->filter;
            return isset($filter[$param]) ? $filter[$param] : false;
        };

        // filter custom
        $filters = ['tenant_id', 'pengunjung_id',];
        foreach ($filters as  $f) {
            if ($f_c($f) !== false) {
                $model->whereRaw("$table.$f='{$f_c($f)}'");
            }
        }
        // ========================================================================================================


        // ========================================================================================================
        $datatable = Datatables::of($model)->addIndexColumn();

        // search
        // ========================================================================================================
        $query_filter = $query;
        $datatable->filter(function ($query) use ($model_filter, $query_filter, $table) {
            $search = request('search');
            $search = isset($search['value']) ? $search['value'] : null;
            if ((is_null($search) || $search == '') && count($model_filter) > 0) return false;

            // tambah pencarian
            $static = new static();
            $search_add = $static->fillable;
            $search_add = array_map(function ($v) use ($table) {
                return "$table.$v";
            }, $search_add);
            $search_arr = array_merge($model_filter, $search_add);

            // pake or where
            $search_str = "(";
            foreach ($search_arr as $k => $v) {
                $or = (($k + 1) < count($search_arr)) ? 'or' : '';
                $column = isset($query_filter[$v]) ? $query_filter[$v] : $v;
                $search_str .= "$column like '%$search%' $or ";
            }

            $search_str .= ")";
            $query->whereRaw($search_str);
        });

        // create datatable
        return $datatable->make(true);
    }

    public static function export(Request $request)
    {
        $is_tenant = false;
        $getTenant = [];
        if (isset($request->filter['tenant_id'])) {
            $getTenant = Tenant::find($request->filter['tenant_id']);
            if ($getTenant != null) $is_tenant = true;
        }

        // data
        $datatable = static::datatable($request);
        $details = $datatable->getData()->data;

        // poin-poin header disini
        $headers = [
            'No',
            'Waktu',
            'Pengunjung',
            'Tenant',
            __('peserta.bm.nilai_pelayanan'),
            __('peserta.bm.nilai_produk'),
            __('peserta.bm.nilai_promisi'),
            __('peserta.bm.nilai_tampilan'),
            __('peserta.bm.nilai_total'),
            __('peserta.bm.nilai_saran',),
        ];

        if ($is_tenant) array_splice($headers, 3, 1);

        // laporan baru
        $row = 1;
        $col_start = "A";
        $col_end = chr(64 + count($headers));
        $title_excel = "Export Akumulasi Nilai Tenant" . ($is_tenant ? " $getTenant->nama" : '');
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
        $row++;

        // apply header
        for ($i = 0; $i < count($headers); $i++) {
            $sheet->setCellValue(chr(65 + $i) . ($row - 1), $headers[$i]);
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
                'wrapText' => FALSE,
                'vertical' => Alignment::VERTICAL_TOP
            ]
        ];
        $start_tabel = $row;
        foreach ($details as $detail) {
            $c = 0;
            $detail = (object)$detail;
            $sheet->setCellValue(chr(65 + $c) . "$row", ($row - 4));
            $sheet->setCellValue(chr(65 + ++$c) . "$row", $detail->waktu);
            $sheet->setCellValue(chr(65 + ++$c) . "$row", $detail->pengunjung);
            if (!$is_tenant) $sheet->setCellValue(chr(65 + ++$c) . "$row", $detail->tenant);
            $sheet->setCellValue(chr(65 + ++$c) . "$row", $detail->nilai_pelayanan);
            $sheet->setCellValue(chr(65 + ++$c) . "$row", $detail->nilai_produk);
            $sheet->setCellValue(chr(65 + ++$c) . "$row", $detail->nilai_promisi);
            $sheet->setCellValue(chr(65 + ++$c) . "$row", $detail->nilai_tampilan);
            $sheet->setCellValue(chr(65 + ++$c) . "$row", $detail->nilai_total);
            $sheet->setCellValue(chr(65 + ++$c) . "$row", $detail->nilai_saran);
            $row++;
        }

        $row--;
        // format
        // nomor center
        $sheet->getStyle($col_start . $start_tabel . ":" . $col_start . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        // border all data
        $sheet->getStyle($col_start . $start_tabel . ":" . $col_end . $row)->applyFromArray($styleArray);
        $spreadsheet->getActiveSheet()->getStyle('B' . $start_tabel . ":B" . $row)->getNumberFormat()->setFormatCode('0');


        // function for width column
        function w($width)
        {
            return 0.71 + $width;
        }

        // set width column
        for ($i = 65; $i < (65 + count($headers) - 1); $i++) {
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
