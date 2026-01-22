<?php

namespace App\Excel;

use App\Models\FinalSurvey;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class GenerateMultipleChoiceExcel
{
    protected $course_id;
    protected $spreadsheet;
    protected $styleArray = [

        'borders' => [
            'outline' => [
                'borderStyle' => Border::BORDER_THIN,
                'color' => ['argb' => '000'],
            ],
        ],
    ];
    protected $arrPorcentage = [
        'q2' => [],
        'q3' => [],
        'q4' => [],
        'q5' => [],
        'q6' => [],
        'q7' => [],
        'q8' => [],
        'q9' => [],
    ];

    protected $count = 0;

    public function __construct($course_id)
    {
        $this->spreadsheet = new Spreadsheet();
        $this->course_id = $course_id;
    }

    public function generate()
    {
        $sheet = $this->spreadsheet->getActiveSheet();
        $fileName = 'reporte.xlsx';

        $this->getTHead($sheet);
        $this->tbody($sheet);
        $this->data();
        $this->fillCell($sheet);

        $writer = new Xlsx($this->spreadsheet);
        ob_end_clean();
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . urlencode($fileName) . '"');
        $writer->save('php://output');
    }

    public function getTHead($sheet)
    {
        $this->columnDimention();

        $this->spreadsheet->getActiveSheet()->mergeCells('A1:D1');
        $this->spreadsheet->getActiveSheet()->mergeCells('E1:H1');
        $this->spreadsheet->getActiveSheet()->mergeCells('I1:J1');
        $this->spreadsheet->getActiveSheet()->mergeCells('K1:N1');
        $this->spreadsheet->getActiveSheet()->mergeCells('O1:R1');
        $this->spreadsheet->getActiveSheet()->mergeCells('S1:V1');
        $this->spreadsheet->getActiveSheet()->mergeCells('W1:Z1');
        $this->spreadsheet->getActiveSheet()->mergeCells('AA1:AD1');


        $sheet->getStyle('A1:AD1')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('4972BB');
        $sheet->getStyle('A1:AD1')->getFont()->getColor()->setRGB('ffffff');

        $sheet->getStyle('A1')->applyFromArray($this->styleArray)->getAlignment()->setHorizontal('center');
        $sheet->getStyle('E1')->applyFromArray($this->styleArray)->getAlignment()->setHorizontal('center');
        $sheet->getStyle('I1')->applyFromArray($this->styleArray)->getAlignment()->setHorizontal('center');
        $sheet->getStyle('K1')->applyFromArray($this->styleArray)->getAlignment()->setHorizontal('center');
        $sheet->getStyle('O1')->applyFromArray($this->styleArray)->getAlignment()->setHorizontal('center');
        $sheet->getStyle('S1')->applyFromArray($this->styleArray)->getAlignment()->setHorizontal('center');
        $sheet->getStyle('W1')->applyFromArray($this->styleArray)->getAlignment()->setHorizontal('center');
        $sheet->getStyle('AA1')->applyFromArray($this->styleArray)->getAlignment()->setHorizontal('center');

        $sheet->setCellValue('S1', '¿Los ensayos te hicieron reflexionar y te ayudaron a retener y aplicar el conocimiento? Explica tu respuesta.');
        $sheet->setCellValue('W1', '¿Los demos te ayudaron a comprender mejor los conceptos y a aplicarlos a tu puesto? Explica tu respuesta.');
        $sheet->setCellValue('AA1', '¿Los ejercicios prácticos presenciales te ayudaron a aplicar los escenarios en tu puesto y en tu vida? Explica tu respuesta.');
        $sheet->setCellValue('A1', 'Califica el curso por su valor y utilidad.');
        $sheet->setCellValue('E1', '¿Sientes que puedes aplicar el curso a tu puesto y a tu vida? Explica tu respuesta');
        $sheet->setCellValue('I1', '¿Se te hizo práctico realizar el curso en línea? Explica tu respuesta');
        $sheet->setCellValue('K1', 'Califica la longitud del curso. Explica tu respuesta');
        $sheet->setCellValue('O1', 'Califica las referencias y los datos del curso. Explica tu respuesta.');
        $sheet->setCellValue('S1', '¿Los ensayos te hicieron reflexionar y te ayudaron a retener y aplicar el conocimiento? Explica tu respuesta.');
        $sheet->setCellValue('W1', '¿Los demos te ayudaron a comprender mejor los conceptos y a aplicarlos a tu puesto? Explica tu respuesta.');
        $sheet->setCellValue('AA1', '¿Los ejercicios prácticos presenciales te ayudaron a aplicar los escenarios en tu puesto y en tu vida? Explica tu respuesta.');
    }

    public function tbody($sheet)
    {
        $sheet->setCellValue('A2', ' Si mucho.');
        $sheet->setCellValue('B2', ' Algunas cosas');
        $sheet->setCellValue('C2', ' Muy pocas cosas');
        $sheet->setCellValue('D2', 'No');

        $sheet->setCellValue('E2', 'Mejor de lo esperado');
        $sheet->setCellValue('F2', '  Muy bueno');
        $sheet->setCellValue('G2', ' Bueno');
        $sheet->setCellValue('H2', ' No me gustó');

        $sheet->setCellValue('I2', 'Si');
        $sheet->setCellValue('J2', '  No');

        $sheet->setCellValue('K2', 'Mejor de lo esperado');
        $sheet->setCellValue('L2', '  Muy bien');
        $sheet->setCellValue('M2', ' Bien');
        $sheet->setCellValue('N2', '  Muy largo');

        $sheet->setCellValue('O2', 'Mejor de lo esperado');
        $sheet->setCellValue('P2', '  Muy bueno');
        $sheet->setCellValue('Q2', ' Bueno');
        $sheet->setCellValue('R2', ' No me gustó');


        $sheet->setCellValue('S2', 'Si');
        $sheet->setCellValue('T2', ' En su mayoría');
        $sheet->setCellValue('U2', '  Algunos');
        $sheet->setCellValue('V2', ' No');

        $sheet->setCellValue('W2', 'Si');
        $sheet->setCellValue('X2', ' En su mayoría');
        $sheet->setCellValue('Y2', '  Algunos');
        $sheet->setCellValue('Z2', ' No');

        $sheet->setCellValue('AA2', 'Si');
        $sheet->setCellValue('AB2', ' En su mayoría');
        $sheet->setCellValue('AC2', '  Algunos');
        $sheet->setCellValue('AD2', ' No');
    }

    public function columnDimention()
    {
        $this->spreadsheet->getActiveSheet()->getColumnDimension('A')->setWidth(20);
        $this->spreadsheet->getActiveSheet()->getColumnDimension('B')->setWidth(20);
        $this->spreadsheet->getActiveSheet()->getColumnDimension('C')->setWidth(20);
        $this->spreadsheet->getActiveSheet()->getColumnDimension('D')->setWidth(20);
        $this->spreadsheet->getActiveSheet()->getColumnDimension('E')->setWidth(20);
        $this->spreadsheet->getActiveSheet()->getColumnDimension('F')->setWidth(20);
        $this->spreadsheet->getActiveSheet()->getColumnDimension('G')->setWidth(20);
        $this->spreadsheet->getActiveSheet()->getColumnDimension('H')->setWidth(20);
        $this->spreadsheet->getActiveSheet()->getColumnDimension('I')->setWidth(20);
        $this->spreadsheet->getActiveSheet()->getColumnDimension('J')->setWidth(20);
        $this->spreadsheet->getActiveSheet()->getColumnDimension('K')->setWidth(20);
        $this->spreadsheet->getActiveSheet()->getColumnDimension('L')->setWidth(20);
        $this->spreadsheet->getActiveSheet()->getColumnDimension('M')->setWidth(20);
        $this->spreadsheet->getActiveSheet()->getColumnDimension('N')->setWidth(20);
        $this->spreadsheet->getActiveSheet()->getColumnDimension('O')->setWidth(20);
        $this->spreadsheet->getActiveSheet()->getColumnDimension('P')->setWidth(20);
        $this->spreadsheet->getActiveSheet()->getColumnDimension('Q')->setWidth(20);
        $this->spreadsheet->getActiveSheet()->getColumnDimension('R')->setWidth(20);
        $this->spreadsheet->getActiveSheet()->getColumnDimension('S')->setWidth(20);
        $this->spreadsheet->getActiveSheet()->getColumnDimension('T')->setWidth(20);
        $this->spreadsheet->getActiveSheet()->getColumnDimension('U')->setWidth(20);
        $this->spreadsheet->getActiveSheet()->getColumnDimension('V')->setWidth(20);
        $this->spreadsheet->getActiveSheet()->getColumnDimension('W')->setWidth(20);
        $this->spreadsheet->getActiveSheet()->getColumnDimension('X')->setWidth(20);
        $this->spreadsheet->getActiveSheet()->getColumnDimension('Y')->setWidth(20);
        $this->spreadsheet->getActiveSheet()->getColumnDimension('Z')->setWidth(20);
        $this->spreadsheet->getActiveSheet()->getColumnDimension('AA')->setWidth(20);
        $this->spreadsheet->getActiveSheet()->getColumnDimension('AB')->setWidth(20);
        $this->spreadsheet->getActiveSheet()->getColumnDimension('AC')->setWidth(20);
        $this->spreadsheet->getActiveSheet()->getColumnDimension('AD')->setWidth(20);
    }

    public function data()
    {


        $finalSurveys =  FinalSurvey::join('enlists', function ($join) {
            $join->on('final_surveys.enlist_id', '=', 'enlists.id');
        })->join('courses', function ($join) {
            $join->on('enlists.course_id', '=', 'courses.id');
        })->join('users', function ($join) {
            $join->on('enlists.user_id', '=', 'users.id');
            if ($this->course_id) {
                $join->where('enlists.course_id', $this->course_id);
                if ($this->course_id != 0) {
                    $join->where('enlists.course_id', $this->course_id);
                }
            }
        })->select([
            'final_surveys.id',
            'final_surveys.enlist_id',
            'enlists.user_id',
            'enlists.course_id',
            'final_surveys.q2',
            'final_surveys.q3',
            'final_surveys.q4',
            'final_surveys.q5',
            'final_surveys.q6',
            'final_surveys.q7',
            'final_surveys.q8',
            'final_surveys.q9',
            'users.id as user_id',
            'users.name',
            'users.last_name',
            'courses.id as course_id',
            DB::raw("JSON_UNQUOTE (json_extract(courses.title,'$.es')) as title")
        ])->get();

        $finalSurveys->each(function ($query) {
            $this->fill('q2', $query->q2);
            $this->fill('q3', $query->q3);
            $this->fill('q4', $query->q4);
            $this->fill('q5', $query->q5);
            $this->fill('q6', $query->q6);
            $this->fill('q7', $query->q7);
            $this->fill('q8', $query->q8);
            $this->fill('q9', $query->q9);
            $this->count++;
        });
    }

    
    public function fillCell($sheet)
    {
        $sheet->setCellValue("A3", $this->getData('equal4', 'q2') . '%');
        $sheet->setCellValue("B3", $this->getData('equal3', 'q2') . '%');
        $sheet->setCellValue("C3", $this->getData('equal2', 'q2') . '%');
        $sheet->setCellValue("D3", $this->getData('equal1', 'q2') . '%');

        $sheet->setCellValue("E3", $this->getData('equal4', 'q3') . '%');
        $sheet->setCellValue("F3", $this->getData('equal3', 'q3') . '%');
        $sheet->setCellValue("G3", $this->getData('equal2', 'q3') . '%');
        $sheet->setCellValue("H3", $this->getData('equal1', 'q3') . '%');

        $sheet->setCellValue("I3", $this->getData('equal2', 'q4') . '%');
        $sheet->setCellValue("J3", $this->getData('equal3', 'q4') . '%');

        $sheet->setCellValue("K3", $this->getData('equal4', 'q5') . '%');
        $sheet->setCellValue("L3", $this->getData('equal3', 'q5') . '%');
        $sheet->setCellValue("M3", $this->getData('equal2', 'q5') . '%');
        $sheet->setCellValue("N3", $this->getData('equal1', 'q5') . '%');

        $sheet->setCellValue("O3", $this->getData('equal4', 'q6') . '%');
        $sheet->setCellValue("P3", $this->getData('equal3', 'q6') . '%');
        $sheet->setCellValue("Q3", $this->getData('equal2', 'q6') . '%');
        $sheet->setCellValue("R3", $this->getData('equal1', 'q6') . '%');

        $sheet->setCellValue("S3", $this->getData('equal4', 'q7') . '%');
        $sheet->setCellValue("T3", $this->getData('equal3', 'q7') . '%');
        $sheet->setCellValue("U3", $this->getData('equal2', 'q7') . '%');
        $sheet->setCellValue("V3", $this->getData('equal1', 'q7') . '%');

        $sheet->setCellValue("W3", $this->getData('equal4', 'q8') . '%');
        $sheet->setCellValue("X3", $this->getData('equal3', 'q8') . '%');
        $sheet->setCellValue("Y3", $this->getData('equal2', 'q8') . '%');
        $sheet->setCellValue("Z3", $this->getData('equal1', 'q8') . '%');

        $sheet->setCellValue("AA3", $this->getData('equal4', 'q9') . '%');
        $sheet->setCellValue("AB3", $this->getData('equal3', 'q9') . '%');
        $sheet->setCellValue("AC3", $this->getData('equal2', 'q9') . '%');
        $sheet->setCellValue("AD3", $this->getData('equal1', 'q9') . '%');
    }

    public function fill($key, $question)
    {
        if ($question == 1) {
            if (array_key_exists('equal1', $this->arrPorcentage[$key])) {
                $this->arrPorcentage[$key]['equal1'] = $this->arrPorcentage[$key]['equal1'] + 1;
            } else {
                $this->arrPorcentage[$key]['equal1'] = 1;
            }
        }
        if ($question == 2) {
            if (array_key_exists('equal2', $this->arrPorcentage[$key])) {
                $this->arrPorcentage[$key]['equal2'] = $this->arrPorcentage[$key]['equal2'] + 1;
            } else {
                $this->arrPorcentage[$key]['equal2'] = 1;
            }
        }
        if ($question == 3) {
            if (array_key_exists('equal3', $this->arrPorcentage[$key])) {
                $this->arrPorcentage[$key]['equal3'] = $this->arrPorcentage[$key]['equal3'] + 1;
            } else {
                $this->arrPorcentage[$key]['equal3'] = 1;
            }
        }
        if ($question == 4) {
            if (array_key_exists('equal4', $this->arrPorcentage[$key])) {
                $this->arrPorcentage[$key]['equal4'] = $this->arrPorcentage[$key]['equal4'] + 1;
            } else {
                $this->arrPorcentage[$key]['equal4'] = 1;
            }
        }
    }
    public function getData($equal, $key)
    {
        if (array_key_exists($equal, $this->arrPorcentage[$key])) {
            return round(($this->arrPorcentage[$key][$equal] * 100) / $this->count, 2);
        } else {
            return 0;
        }
    }
}
