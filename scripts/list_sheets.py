import openpyxl

excel_path = r'C:\Users\Tien\OneDrive\Triển khai đơn hàng từ lệnh 1000 2025.xlsx'

try:
    wb = openpyxl.load_workbook(excel_path, read_only=True)
    for sheet in wb.sheetnames:
        print(sheet)
    wb.close()
except Exception as e:
    print("ERROR:", e)
