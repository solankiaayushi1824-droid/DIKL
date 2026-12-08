#!/usr/bin/env python3
"""Generate clearly labeled demo PDFs; no external packages required."""
from pathlib import Path

entries = {'charaka-samhita':'Charaka Samhita','sushruta-samhita':'Sushruta Samhita','aryabhatiya':'Aryabhatiya','siddhanta-shiromani':'Siddhanta Shiromani','brihat-samhita':'Brihat Samhita','mayamata':'Mayamata','upanishads':'Upanishads','arthashastra':'Arthashastra','natya-shastra':'Natya Shastra','sangita-ratnakara':'Sangita Ratnakara'}
out = Path(__file__).resolve().parent.parent / 'uploads' / 'pdfs'
out.mkdir(parents=True, exist_ok=True)
for slug, title in entries.items():
    lines = [f'DIKL SAMPLE DOCUMENT: {title}', 'This is a placeholder PDF for demonstration and testing.', 'It is not an original manuscript, scan, or translation.', 'Replace it with a properly licensed or public-domain document.']
    stream = 'BT /F1 18 Tf 60 740 Td (' + lines[0] + ') Tj /F1 12 Tf ' + ''.join('0 -35 Td (' + line + ') Tj ' for line in lines[1:]) + 'ET'
    objects = [b'<< /Type /Catalog /Pages 2 0 R >>', b'<< /Type /Pages /Kids [3 0 R] /Count 1 >>', b'<< /Type /Page /Parent 2 0 R /MediaBox [0 0 612 792] /Resources << /Font << /F1 4 0 R >> >> /Contents 5 0 R >>', b'<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>', f'<< /Length {len(stream.encode())} >>\nstream\n{stream}\nendstream'.encode()]
    data = bytearray(b'%PDF-1.4\n'); offsets = [0]
    for i, obj in enumerate(objects, 1):
        offsets.append(len(data)); data.extend(f'{i} 0 obj\n'.encode()+obj+b'\nendobj\n')
    start=len(data); data.extend(f'xref\n0 {len(offsets)}\n0000000000 65535 f \n'.encode())
    for offset in offsets[1:]: data.extend(f'{offset:010d} 00000 n \n'.encode())
    data.extend(f'trailer\n<< /Size {len(offsets)} /Root 1 0 R >>\nstartxref\n{start}\n%%EOF\n'.encode())
    target=out / (slug+'.pdf')
    if not target.exists(): target.write_bytes(data)
print('Sample PDFs available in',out)
