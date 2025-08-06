<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ExcelPrintController extends Controller
{
    // File Excel cố định
    private $excelPath = 'C:\\Users\\your_user\\OneDrive\\Documents\\YourFile.xlsx';

    public function index()
    {
        // Lấy danh sách sheet bằng Python
        $sheets = [];
        $output = [];
        $returnCode = 0;

        exec('python ../scripts/list_sheets.py', $output, $returnCode);

        if ($returnCode === 0) {
            $sheets = $output;
        }

        return view('excel', ['sheets' => $sheets]);
    }

    public function print(Request $request)
    {
        $sheet = $request->input('sheet');

        // Gọi python in sheet
        $cmd = 'python ../scripts/print_excel.py ' . escapeshellarg($sheet);
        exec($cmd, $output, $returnCode);

        if ($returnCode === 0) {
            return back()->with('success', "Đã gửi lệnh in Sheet: $sheet");
        } else {
            return back()->with('error', "Lỗi khi in: " . implode("\n", $output));
        }
    }
}
