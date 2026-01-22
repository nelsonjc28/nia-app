<?php

namespace App\Excel;

use App\Models\FinalSurvey;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class FinalSurveyExcel
{
    
    protected $course_id;
    protected $spreadsheet;
    protected $finalSurveys;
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
        $this->data($sheet);

        $writer = new Xlsx($this->spreadsheet);
        ob_end_clean();
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . urlencode($fileName) . '"');
        $writer->save('php://output');
    }

    public function getTHead($sheet)
    {
        $this->columnDimention();

        $sheet->getStyle('A1:R1')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('4972BB');
        $sheet->getStyle('A1:R1')->getFont()->getColor()->setRGB('ffffff');

        $sheet->getStyle('A1')->applyFromArray($this->styleArray)->getAlignment()->setHorizontal('center');
        $sheet->getStyle('B1')->applyFromArray($this->styleArray)->getAlignment()->setHorizontal('center');
        $sheet->getStyle('C1')->applyFromArray($this->styleArray)->getAlignment()->setHorizontal('center');
        $sheet->getStyle('D1')->applyFromArray($this->styleArray)->getAlignment()->setHorizontal('center');
        $sheet->getStyle('E1')->applyFromArray($this->styleArray)->getAlignment()->setHorizontal('center');
        $sheet->getStyle('F1')->applyFromArray($this->styleArray)->getAlignment()->setHorizontal('center');
        $sheet->getStyle('G1')->applyFromArray($this->styleArray)->getAlignment()->setHorizontal('center');
        $sheet->getStyle('H1')->applyFromArray($this->styleArray)->getAlignment()->setHorizontal('center');
        $sheet->getStyle('I1')->applyFromArray($this->styleArray)->getAlignment()->setHorizontal('center');
        $sheet->getStyle('J1')->applyFromArray($this->styleArray)->getAlignment()->setHorizontal('center');
        $sheet->getStyle('K1')->applyFromArray($this->styleArray)->getAlignment()->setHorizontal('center');
        $sheet->getStyle('L1')->applyFromArray($this->styleArray)->getAlignment()->setHorizontal('center');
        $sheet->getStyle('M1')->applyFromArray($this->styleArray)->getAlignment()->setHorizontal('center');
        $sheet->getStyle('N1')->applyFromArray($this->styleArray)->getAlignment()->setHorizontal('center');
        $sheet->getStyle('O1')->applyFromArray($this->styleArray)->getAlignment()->setHorizontal('center');
        $sheet->getStyle('P1')->applyFromArray($this->styleArray)->getAlignment()->setHorizontal('center');
        $sheet->getStyle('Q1')->applyFromArray($this->styleArray)->getAlignment()->setHorizontal('center');
        $sheet->getStyle('R1')->applyFromArray($this->styleArray)->getAlignment()->setHorizontal('center');


        $sheet->setCellValue('A1', 'Usuario');
        $sheet->setCellValue('B1', '¿Qué fue lo que más te gusto del curso?.');
        $sheet->setCellValue('C1', 'Califica el curso por su valor y utilidad.');
        $sheet->setCellValue('D1', '¿Sientes que puedes aplicar el curso a tu puesto y a tu vida?');
        $sheet->setCellValue('E1', 'Explica tu respuesta');
        $sheet->setCellValue('F1', '¿Se te hizo práctico realizar el curso en línea?');
        $sheet->setCellValue('G1', ' Explica tu respuesta');
        $sheet->setCellValue('H1', 'Califica la longitud del curso.');
        $sheet->setCellValue('I1', 'Explica tu respuesta');
        $sheet->setCellValue('J1', 'Califica las referencias y los datos del curso.');
        $sheet->setCellValue('K1', 'Explica tu respuesta.');
        $sheet->setCellValue('L1', '¿Los ensayos te hicieron reflexionar y te ayudaron a retener y aplicar el conocimiento?');
        $sheet->setCellValue('M1', 'Explica tu respuesta.');
        $sheet->setCellValue('N1', '¿Los demos te ayudaron a comprender mejor los conceptos y a aplicarlos a tu puesto?');
        $sheet->setCellValue('O1', 'Explica tu respuesta.');
        $sheet->setCellValue('P1', '¿Los ejercicios prácticos presenciales te ayudaron a aplicar los escenarios en tu puesto y en tu vida?');
        $sheet->setCellValue('Q1', 'Explica tu respuesta.');
        $sheet->setCellValue('R1', '¿Qué mejorarías del curso?');
    }
    
    public function columnDimention()
    {
        $this->spreadsheet->getActiveSheet()->getColumnDimension('A')->setWidth(40);
        $this->spreadsheet->getActiveSheet()->getColumnDimension('B')->setWidth(40);
        $this->spreadsheet->getActiveSheet()->getColumnDimension('C')->setWidth(40);
        $this->spreadsheet->getActiveSheet()->getColumnDimension('D')->setWidth(60);
        $this->spreadsheet->getActiveSheet()->getColumnDimension('E')->setWidth(40);
        $this->spreadsheet->getActiveSheet()->getColumnDimension('F')->setWidth(40);
        $this->spreadsheet->getActiveSheet()->getColumnDimension('G')->setWidth(40);
        $this->spreadsheet->getActiveSheet()->getColumnDimension('H')->setWidth(40);
        $this->spreadsheet->getActiveSheet()->getColumnDimension('I')->setWidth(40);
        $this->spreadsheet->getActiveSheet()->getColumnDimension('J')->setWidth(40);
        $this->spreadsheet->getActiveSheet()->getColumnDimension('K')->setWidth(40);
        $this->spreadsheet->getActiveSheet()->getColumnDimension('M')->setWidth(60);
        $this->spreadsheet->getActiveSheet()->getColumnDimension('N')->setWidth(40);
        $this->spreadsheet->getActiveSheet()->getColumnDimension('O')->setWidth(60);
        $this->spreadsheet->getActiveSheet()->getColumnDimension('P')->setWidth(40);
        $this->spreadsheet->getActiveSheet()->getColumnDimension('Q')->setWidth(40);
        $this->spreadsheet->getActiveSheet()->getColumnDimension('R')->setWidth(40);
    }

    public function data($sheet)
    {
        $i = 2;

        $this->finalSurveys = FinalSurvey::join('enlists', function ($join) {
            $join->on('final_surveys.enlist_id', '=', 'enlists.id');
        })->join('courses', function ($join) {
            $join->on('enlists.course_id', '=', 'courses.id');
            if ($this->course_id != 0) {
                $join->where('enlists.course_id', $this->course_id);
            }
        })->join('users', function ($join) {
            $join->on('enlists.user_id', '=', 'users.id');
           
        })->select([
            'final_surveys.id',
            'final_surveys.enlist_id',
            'enlists.user_id',
            'enlists.course_id',
            'final_surveys.q1',
            'final_surveys.q2',
            'final_surveys.q3',
            'final_surveys.q3_explanation',
            'final_surveys.q4',
            'final_surveys.q4_explanation',
            'final_surveys.q5',
            'final_surveys.q5_explanation',
            'final_surveys.q6',
            'final_surveys.q6_explanation',
            'final_surveys.q7',
            'final_surveys.q7_explanation',
            'final_surveys.q8',
            'final_surveys.q8_explanation',
            'final_surveys.q9',
            'final_surveys.q9_explanation',
            'final_surveys.q10',
            'users.id as user_id',
            'users.name',
            'users.last_name',
            'courses.id as course_id',
            DB::raw("JSON_UNQUOTE (json_extract(courses.title,'$.es')) as title")
        ])->get();
        
        $this->finalSurveys->each(function ($finalSurvey) use (&$i, $sheet) {
            $sheet->setCellValue("A{$i}", $finalSurvey->name.' '.$finalSurvey->last_name);
            $sheet->setCellValue("B{$i}", $finalSurvey->q1);
            $sheet->setCellValue("C{$i}", $this->q2($finalSurvey->q2));
            $sheet->setCellValue("D{$i}", $this->q3($finalSurvey->q3));
            $sheet->setCellValue("E{$i}", $finalSurvey->q3_explanation);
            $sheet->setCellValue("F{$i}", $this->q4($finalSurvey->q4));
            $sheet->setCellValue("G{$i}", $this->q4($finalSurvey->q4_explanation));
            $sheet->setCellValue("H{$i}", $this->q4($finalSurvey->q5));
            $sheet->setCellValue("I{$i}", $finalSurvey->q5_explanation);
            $sheet->setCellValue("J{$i}", $this->q3($finalSurvey->q6));
            $sheet->setCellValue("K{$i}", $finalSurvey->q6_explanation);
            $sheet->setCellValue("L{$i}", $this->q7($finalSurvey->q7));
            $sheet->setCellValue("M{$i}", $finalSurvey->q7_explanation);
            $sheet->setCellValue("N{$i}", $this->q7($finalSurvey->q8));
            $sheet->setCellValue("O{$i}", $finalSurvey->q8_explanation);
            $sheet->setCellValue("P{$i}", $this->q7($finalSurvey->q9));
            $sheet->setCellValue("Q{$i}", $finalSurvey->q9_explanation);
            $sheet->setCellValue("R{$i}", $finalSurvey->q10);
          
            $i++;
        });
    }

    public function q2($val)
    {
        if ($val = 4) {
            return ' Si mucho.';
        }
        if ($val = 3) {
            return ' Algunas cosas';
        }
        if ($val = 2) {
            return ' Muy pocas cosas';
        }
        if ($val = 1) {
            return 'No';
        }
    }
    public function q3($val)
    {
        if ($val = 4) {
            return 'Mejor de lo esperado';
        }
        if ($val = 3) {
            return '  Muy bueno';
        }
        if ($val = 2) {
            return ' Bueno';
        }
        if ($val = 1) {
            return ' No me gustó';
        }
    }

    public function q4($val)
    {
        if ($val = 2) {
            return 'Si';
        }
        if ($val = 1) {
            return ' No';
        }
    }

    public function q5($val)
    {
        if ($val = 4) {
            return 'Mejor de lo esperado';
        }
        if ($val = 3) {
            return '  Muy bien';
        }
        if ($val = 2) {
            return ' Bien';
        }
        if ($val = 1) {
            return ' Muy largo';
        }
    }

    public function q7($val)
    {
        if ($val = 4) {
            return 'Si';
        }
        if ($val = 3) {
            return ' En su mayoría';
        }
        if ($val = 2) {
            return '  Algunos';
        }
        if ($val = 1) {
            return ' No';
        }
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
            return ($this->arrPorcentage[$key][$equal] * 100) / $this->count;
        } else {
            return 0;
        }
    }
}
