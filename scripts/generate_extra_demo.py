#!/usr/bin/env python3
"""Create additional sample PDFs and idempotent SQL for a local DIKL demo."""
import json
from pathlib import Path
from textwrap import wrap

root=Path(__file__).resolve().parent.parent
entries=json.loads((root/'scripts/extra_demo_data.json').read_text())
out=root/'uploads/pdfs'; out.mkdir(parents=True,exist_ok=True)
def quote(value): return "'" + str(value).replace("'", "''") + "'"
rows=[]
for entry in entries:
    lines=['DIKL DEMO RESOURCE: '+entry['title'], 'Author / attribution: '+entry['author'], 'Category: '+entry['category'], 'Era: '+entry['era'], 'Catalogue language: '+entry['language'], '', 'ABOUT THIS ENTRY']
    lines += wrap(entry['description'],76)
    lines += ['', 'STUDY PROMPTS', '1. What historical context is associated with this subject?', '2. Which ideas or practices would you research further?', '3. How might primary sources help you check this description?', '', 'DEMONSTRATION ONLY', 'This English placeholder is not the original work or a translation.', 'The language shown in the catalogue describes the represented resource.', 'Replace this file with an appropriately licensed document for real use.']
    def pdf_escape(value): return value.replace('\\','\\\\').replace('(','\\(').replace(')','\\)')
    commands=['BT','/F1 15 Tf','54 750 Td']
    for idx,line in enumerate(lines):
        if idx==1: commands += ['/F1 11 Tf']
        if idx: commands += ['0 -24 Td']
        commands += ['('+pdf_escape(line)+') Tj']
    commands += ['ET']; stream='\n'.join(commands).encode('latin-1',errors='replace')
    objects=[b'<< /Type /Catalog /Pages 2 0 R >>',b'<< /Type /Pages /Kids [3 0 R] /Count 1 >>',b'<< /Type /Page /Parent 2 0 R /MediaBox [0 0 612 792] /Resources << /Font << /F1 4 0 R >> >> /Contents 5 0 R >>',b'<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>',b'<< /Length '+str(len(stream)).encode()+b' >>\nstream\n'+stream+b'\nendstream']
    pdf=bytearray(b'%PDF-1.4\n'); offsets=[0]
    for i,obj in enumerate(objects,1): offsets.append(len(pdf)); pdf.extend(f'{i} 0 obj\n'.encode()+obj+b'\nendobj\n')
    start=len(pdf); pdf.extend(f'xref\n0 {len(offsets)}\n0000000000 65535 f \n'.encode())
    for offset in offsets[1:]: pdf.extend(f'{offset:010d} 00000 n \n'.encode())
    pdf.extend(f'trailer\n<< /Size {len(offsets)} /Root 1 0 R >>\nstartxref\n{start}\n%%EOF\n'.encode())
    target=out/(entry['slug']+'.pdf')
    if not target.exists(): target.write_bytes(pdf)
    title, author, cat, era, language, desc = [quote(entry[k]) for k in ('title','author','category','era','language','description')]
    path=quote('uploads/pdfs/'+entry['slug']+'.pdf')
    rows.append(f"INSERT INTO resources (title,author,category_id,era,language,description,pdf_path,views_count) SELECT {title},{author},id,{era},{language},{desc},{path},{int(entry['views'])} FROM categories WHERE name={cat} AND NOT EXISTS (SELECT 1 FROM resources WHERE title={title} AND author={author});")
header="""-- Optional local demo data. All accounts and notes are fictional.
-- Demo password for both accounts: Demo@12345 (local development only).
USE dikl;
INSERT IGNORE INTO users (name,email,password_hash,role) VALUES
('Demo Student','student@dikl.demo','$2y$10$TcRNhocb.t/eSTrHFo5RoeT4GP0MKw4iJFA9EvZExrqfmNT6s7UwC','student'),
('Demo Librarian','admin@dikl.demo','$2y$10$TcRNhocb.t/eSTrHFo5RoeT4GP0MKw4iJFA9EvZExrqfmNT6s7UwC','admin');
"""
footer="""
INSERT IGNORE INTO bookmarks (user_id,resource_id)
SELECT u.id,r.id FROM users u JOIN resources r ON r.title IN ('Charaka Samhita','Aryabhatiya','Mayamata','Natya Shastra','Indian Knowledge Systems: Sample Glossary') WHERE u.email='student@dikl.demo';
INSERT IGNORE INTO notes (user_id,resource_id,content)
SELECT u.id,r.id, CASE r.title
 WHEN 'Charaka Samhita' THEN 'Review the historical context of this compendium and compare the structure of its sections.'
 WHEN 'Aryabhatiya' THEN 'Study how mathematical methods and astronomy are presented. Find a reliable translation for closer reading.'
 WHEN 'Mayamata' THEN 'Note the role of measurement and planning in architectural traditions.'
 WHEN 'Natya Shastra' THEN 'Explore the relationship between performance, expression, and aesthetic experience.'
 END FROM users u JOIN resources r ON r.title IN ('Charaka Samhita','Aryabhatiya','Mayamata','Natya Shastra') WHERE u.email='student@dikl.demo';
"""
(root/'database/demo_data.sql').write_text(header+'\n'.join(rows)+'\n'+footer)
print(f'Prepared {len(entries)} additional demo resources and PDFs.')
