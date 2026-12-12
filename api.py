#!/usr/bin/env python3
"""Yordamchi modul: arizalarni CSV/Excel ga eksport qilish va statistika.
Foydalanish:
  python api.py export csv|xlsx <db_path>   -> stdout
  python api.py stats <db_path>             -> JSON
"""
import sys, sqlite3, csv, io, json

STATUS = {"new": "Yangi", "called": "Qo'ng'iroq qilindi", "enrolled": "Kursga yozildi", "cancelled": "Bekor qilindi"}
HEAD = ["ID", "Ism familiya", "Telefon", "Kurs", "Holat", "Vaqt"]

def rows(db):
    con = sqlite3.connect(db)
    q = """SELECT l.id,l.full_name,l.phone,COALESCE(c.title,''),l.status,l.created_at
           FROM leads l LEFT JOIN courses c ON c.id=l.course_id ORDER BY l.id DESC"""
    data = [(a, b, c, d, STATUS.get(e, e), f) for a, b, c, d, e, f in con.execute(q)]
    con.close()
    return data

def main():
    if len(sys.argv) < 3:
        sys.exit("usage: api.py export <csv|xlsx> <db> | stats <db>")
    cmd = sys.argv[1]
    if cmd == "export":
        fmt, db = sys.argv[2], sys.argv[3]
        data = rows(db)
        if fmt == "csv":
            buf = io.StringIO(); w = csv.writer(buf); w.writerow(HEAD); w.writerows(data)
            sys.stdout.write("\ufeff" + buf.getvalue())  # Excel uchun BOM
        else:
            from openpyxl import Workbook
            wb = Workbook(); ws = wb.active; ws.title = "Arizalar"; ws.append(HEAD)
            for r in data: ws.append(list(r))
            for col, wdt in zip("ABCDEF", (6, 26, 18, 24, 20, 20)): ws.column_dimensions[col].width = wdt
            bio = io.BytesIO(); wb.save(bio); sys.stdout.buffer.write(bio.getvalue())
    elif cmd == "stats":
        data = rows(sys.argv[2]); out = {"total": len(data), "by_status": {}, "by_course": {}}
        for r in data:
            out["by_status"][r[4]] = out["by_status"].get(r[4], 0) + 1
            out["by_course"][r[3]] = out["by_course"].get(r[3], 0) + 1
        print(json.dumps(out, ensure_ascii=False))

if __name__ == "__main__":
    main()
