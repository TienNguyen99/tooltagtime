import sys
import win32com.client
import pythoncom

if len(sys.argv) < 2:
    print("Thiếu tên sheet")
    sys.exit(1)

sheet_name = sys.argv[1]

try:
    pythoncom.CoInitialize()
    excel = win32com.client.GetActiveObject("Excel.Application")  # ⬅️ Lấy Excel đang chạy
    wb = excel.Workbooks(1)  # ⬅️ Lấy workbook đầu tiên đang mở (hoặc theo tên nếu muốn)
    ws = wb.Sheets(sheet_name)
    ws.PrintOut(From=1, To=1)
    print(f" Đã in sheet: {sheet_name}")
except Exception as e:
    print(f"Lỗi: {e}")
    sys.exit(1)
