USE dikl;
INSERT IGNORE INTO categories (id,name) VALUES
(1,'Ayurveda & Holistic Health'),(2,'Ancient Mathematics & Astronomy'),(3,'Vastu & Temple Architecture'),(4,'Classical Literature & Philosophy'),(5,'Arts, Music & Natya Shastra');
-- Sample PDFs are clearly marked placeholders, not scans or translations of these works.
INSERT IGNORE INTO resources (id,title,author,category_id,era,language,description,pdf_path) VALUES
(1,'Charaka Samhita','Charaka',1,'Classical period','Sanskrit','A foundational Ayurvedic compendium associated with internal medicine, diagnosis, and health. The included PDF is a project placeholder, not the original text.','uploads/pdfs/charaka-samhita.pdf'),
(2,'Sushruta Samhita','Sushruta',1,'Classical period','Sanskrit','An influential Ayurvedic compendium known for its discussions of surgery and medical practice. The included PDF is a project placeholder.','uploads/pdfs/sushruta-samhita.pdf'),
(3,'Aryabhatiya','Aryabhata',2,'5th century CE','Sanskrit','A concise mathematical and astronomical work covering calculation, time, and planetary models. The included PDF is a project placeholder.','uploads/pdfs/aryabhatiya.pdf'),
(4,'Siddhanta Shiromani','Bhaskara II',2,'12th century CE','Sanskrit','A major astronomical treatise with sections on arithmetic, algebra, planetary mathematics, and the sphere. The included PDF is a project placeholder.','uploads/pdfs/siddhanta-shiromani.pdf'),
(5,'Brihat Samhita','Varahamihira',2,'6th century CE','Sanskrit','An encyclopedic Sanskrit work addressing astronomy, astrology, and a wide range of other subjects. The included PDF is a project placeholder.','uploads/pdfs/brihat-samhita.pdf'),
(6,'Mayamata','Traditional authorship',3,'Medieval period','Sanskrit','A Sanskrit treatise on architecture and settlement planning associated with Vastu traditions. The included PDF is a project placeholder.','uploads/pdfs/mayamata.pdf'),
(7,'Upanishads','Various sages',4,'Ancient period','Sanskrit','A diverse collection of philosophical texts exploring knowledge, the self, and ultimate reality. The included PDF is a project placeholder.','uploads/pdfs/upanishads.pdf'),
(8,'Arthashastra','Kautilya',4,'Ancient period','Sanskrit','A treatise on statecraft, governance, economics, and political strategy traditionally attributed to Kautilya. The included PDF is a project placeholder.','uploads/pdfs/arthashastra.pdf'),
(9,'Natya Shastra','Bharata Muni',5,'Classical period','Sanskrit','An influential treatise on performance, theatre, dance, music, and aesthetics. The included PDF is a project placeholder.','uploads/pdfs/natya-shastra.pdf'),
(10,'Sangita Ratnakara','Sharngadeva',5,'13th century CE','Sanskrit','A significant Sanskrit treatise on music and performance traditions. The included PDF is a project placeholder.','uploads/pdfs/sangita-ratnakara.pdf');
