<?php
declare(strict_types=1);
function validate_metadata(PDO $pdo): array {
    $data = ['title'=>trim($_POST['title']??''),'author'=>trim($_POST['author']??''),'category_id'=>filter_var($_POST['category_id']??'', FILTER_VALIDATE_INT),'era'=>trim($_POST['era']??''),'language'=>$_POST['language']??'','description'=>trim($_POST['description']??'')];
    foreach (['title'=>255,'author'=>200,'era'=>100,'description'=>60000] as $field=>$max) if ($data[$field] === '' || strlen($data[$field])>$max) throw new RuntimeException('Please complete all fields within their length limits.');
    if (!in_array($data['language'],['Sanskrit','Hindi','English','Multilingual'],true)) throw new RuntimeException('Choose a valid language.');
    $stmt=$pdo->prepare('SELECT id FROM categories WHERE id=?'); $stmt->execute([$data['category_id']]); if (!$stmt->fetch()) throw new RuntimeException('Choose a valid category.'); return $data;
}
function store_upload(string $key, bool $required, bool $pdf): ?string {
    $file=$_FILES[$key]??null; if (!$file || $file['error']===UPLOAD_ERR_NO_FILE) { if ($required) throw new RuntimeException('A PDF file is required.'); return null; }
    if ($file['error']!==UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])) throw new RuntimeException('Upload failed. Check the file size and try again.');
    $max=$pdf ? 20*1024*1024 : 3*1024*1024; if ($file['size']<=0 || $file['size']>$max) throw new RuntimeException($pdf ? 'PDF must be at most 20 MB.' : 'Cover must be at most 3 MB.');
    $mime=(new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']); $extension=strtolower(pathinfo($file['name'],PATHINFO_EXTENSION));
    if ($pdf) { if ($extension!=='pdf' || $mime!=='application/pdf' || file_get_contents($file['tmp_name'],false,null,0,5)!=='%PDF-') throw new RuntimeException('Upload a valid PDF file.'); $directory='uploads/pdfs/'; }
    else { $types=['jpg'=>'image/jpeg','jpeg'=>'image/jpeg','png'=>'image/png','webp'=>'image/webp']; if (!isset($types[$extension]) || $types[$extension]!==$mime || !@getimagesize($file['tmp_name'])) throw new RuntimeException('Cover must be a valid JPG, PNG, or WebP image.'); $directory='uploads/thumbnails/'; }
    $path=$directory.bin2hex(random_bytes(16)).'.'.$extension; if (!move_uploaded_file($file['tmp_name'],__DIR__.'/../'.$path)) throw new RuntimeException('Could not save the upload. Check directory permissions.'); return $path;
}
function remove_upload(?string $path): void {
    if (!$path || !preg_match('~^uploads/(pdfs|thumbnails)/[a-zA-Z0-9_-]+\.(pdf|jpg|jpeg|png|webp)$~i',$path)) return;
    $root=realpath(__DIR__.'/../uploads'); $file=realpath(__DIR__.'/../'.$path); if ($root && $file && str_starts_with($file,$root.DIRECTORY_SEPARATOR) && is_file($file)) unlink($file);
}
function metadata_form(array $categories, array $r=[]): void { ?><label>Title<input name="title" maxlength="255" required value="<?= e($r['title']??'') ?>"></label><label>Author or sage<input name="author" maxlength="200" required value="<?= e($r['author']??'') ?>"></label><label>Category<select name="category_id" required><option value="">Select a category</option><?php foreach ($categories as $c): ?><option value="<?= (int)$c['id'] ?>" <?= (string)$c['id']===(string)($r['category_id']??'')?'selected':'' ?>><?= e($c['name']) ?></option><?php endforeach; ?></select></label><label>Era<input name="era" maxlength="100" required value="<?= e($r['era']??'') ?>" placeholder="e.g. Classical period"></label><label>Language<select name="language" required><?php foreach (['Sanskrit','Hindi','English','Multilingual'] as $language): ?><option <?= $language===($r['language']??'')?'selected':'' ?>><?= e($language) ?></option><?php endforeach; ?></select></label><label>Description<textarea name="description" rows="5" required maxlength="60000"><?= e($r['description']??'') ?></textarea></label><?php }
